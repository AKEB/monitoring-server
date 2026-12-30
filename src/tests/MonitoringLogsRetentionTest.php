<?php

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

class MonitoringLogsRetentionTest extends PHPUnit\Framework\TestCase {
	#[RunInSeparateProcess]
	#[PreserveGlobalState(false)]
	public function testRollingRetentionAndDailyTotals(): void {
		if (!extension_loaded('pdo_sqlite')) $this->markTestSkipped('Requires pdo_sqlite');
		class_alias(RetentionLogStore::class, 'MonitoringLogs');
		date_default_timezone_set('Europe/Moscow');
		$db = RetentionLogStore::$db = new PDO('sqlite::memory:');
		$db->sqliteCreateFunction('CEIL', 'ceil', 1);
		$db->exec('CREATE TABLE logs (id INTEGER PRIMARY KEY, monitor_id INTEGER DEFAULT 91,
			worker_id INTEGER DEFAULT 2, update_time INTEGER, status INTEGER, total_time_us INTEGER)');
		$now = strtotime('2026-12-30 13:30:00');
		$cutoff = $now - 48 * 3600;
		$insert = $db->prepare('INSERT INTO logs (update_time, status, total_time_us) VALUES (?, ?, ?)');
		for ($i = 1; $i <= 1001; $i++) {
			$insert->execute([$cutoff - $i, 1, 1000]);
		}
		$insert->execute([$cutoff, 0, 3000]);
		$insert->execute([$cutoff + 60, 1, 2000]);
		$insert->execute([$now - 86400, 1, 1000]);
		$insert->execute([$now, 1, 1000]);

		$day = strtotime('today', $cutoff);
		RetentionAggregateStore::$days[$day] = ['id' => 1, 'total_count' => 999];
		RetentionAggregateStore::$fail = true;
		try {
			RetentionAggregateStore::archiveCompletedDays($now);
			self::fail('Expected a failed save to stop cleanup');
		} catch (RuntimeException $e) {
			self::assertStringContainsString('Failed to save', $e->getMessage());
		}
		self::assertSame(1005, $db->query('SELECT COUNT(*) FROM logs')->fetchColumn());

		RetentionAggregateStore::$fail = false;
		RetentionAggregateStore::archiveCompletedDays($now);
		self::assertSame([$cutoff, $cutoff + 60, $now - 86400, $now],
			$db->query('SELECT update_time FROM logs ORDER BY update_time')->fetchAll(PDO::FETCH_COLUMN));
		$days = RetentionAggregateStore::$days;
		self::assertCount(2, $days);
		self::assertSame(1003, $days[$day]['total_count']);
		self::assertSame(1, $days[$day]['error_count']);
		self::assertSame(1006, $days[$day]['sum_total_time_ms']);

		RetentionAggregateStore::archiveCompletedDays($now + 60);
		self::assertSame($cutoff + 60, $db->query('SELECT MIN(update_time) FROM logs')->fetchColumn());
		self::assertSame($days, RetentionAggregateStore::$days);
	}
}

class RetentionLogStore {
	public const STATUS_GOOD = 1, STATUS_FAIL = 0;
	public static PDO $db;

	public static function data($ref, $where, $fields): array {
		return self::$db->query("SELECT $fields FROM logs WHERE 1 $where")->fetchAll(PDO::FETCH_ASSOC);
	}

	public static function delete($ref, $where): int {
		// SQLite supports LIMIT in SELECT on all builds.
		return self::$db->exec("DELETE FROM logs WHERE id IN (SELECT id FROM logs WHERE 1 $where)");
	}
}

class RetentionAggregateStore extends MonitoringLogsAggregate {
	public static array $days = [];
	public static bool $fail = false;

	public static function get($ref = false, ...$args) {
		return self::$days[$ref['time']] ?? null;
	}

	public static function save($param, ...$args): int|bool {
		if (self::$fail) return false;
		self::$days[$param['time']] = $param + ['id' => 1];
		return true;
	}
}
