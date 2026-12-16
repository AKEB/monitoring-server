<?php

use App\Sharing;
use PHPUnit\Framework\TestCase;

final class SharingTest extends TestCase {
	private function user(string $subject, int $id, array $rights): array {
		$flags = array_fill_keys([READ, WRITE, DELETE, ACCESS_READ, ACCESS_WRITE, ACCESS_CHANGE], 0);
		return [
			'id' => 17, 'groups' => [Groups::DEFAULT_GROUP_ID => 'default'],
			'permissions' => [$subject => [$id => $rights + $flags]],
		];
	}

	public function testSharingIsScopedToOneResource(): void {
		foreach (['monitor', 'worker', 'server'] as $subject) {
			$owner = $this->user($subject, 42, [READ => 1, WRITE => 1, ACCESS_READ => 1, ACCESS_WRITE => 1]);
			self::assertTrue(Sharing::canShare($subject, 42, $owner));
			self::assertFalse(Sharing::canShare($subject, 43, $owner));
			self::assertFalse(Sharing::canShare($subject, 0, $owner));
			self::assertFalse(Sharing::canShare($subject, -1, $owner));
			foreach ([0, 1] as $edit) {
				self::assertFalse(Sharing::canShare($subject, 42, $this->user($subject, 42, [READ => 1, WRITE => $edit])));
			}
		}
		$admin = ['id' => 1, 'groups' => [Groups::ADMIN_GROUP_ID => 'admin']];
		self::assertFalse(Sharing::canShare('agent_key_hash', 42, $admin));
		self::assertFalse(Sharing::canShare('worker_key_hash', 42, $admin));
	}

	public function testOnlySimpleGrantsCanBeChanged(): void {
		foreach (['user', 'group'] as $type) {
			$row = ['object' => $type, 'object_id' => 9, READ => 1, WRITE => 0];
			self::assertTrue(Sharing::manageable($row, 17, false));
			self::assertTrue(Sharing::manageable([WRITE => 1] + $row, 17, true));
			self::assertFalse(Sharing::manageable([WRITE => 1] + $row, 17, false));
			foreach ([DELETE, ACCESS_READ, ACCESS_WRITE, ACCESS_CHANGE] as $right) {
				self::assertFalse(Sharing::manageable([$right => 1] + $row, 17, true));
			}
			foreach ([READ, WRITE] as $right) {
				self::assertFalse(Sharing::manageable([$right => 2] + $row, 17, true));
			}
		}
		self::assertFalse(Sharing::manageable(['object' => 'user', 'object_id' => 17] + $row, 17, true));
	}

	public function testSharedChildKeepsItsPathWithoutSharingSiblings(): void {
		$tree = [];
		foreach ([10 => 0, 11 => 10, 12 => 11, 13 => 11, 14 => 10, 15 => 14] as $id => $parent) {
			$tree[$id] = ['id' => $id, 'parent_id' => $parent, 'title' => "Item $id",
				'type' => in_array($id, [10, 11, 14], true) ? Monitors::TYPE_FOLDER : Monitors::TYPE_HTTPS];
		}
		$hash = new ReflectionProperty(Monitors::class, 'monitors_hash');
		$access = new ReflectionProperty(Monitors::class, 'monitorsForAccess');
		$original = [$hash->getValue(), $access->getValue()];
		try {
			$hash->setValue(null, $tree);
			$access->setValue(null, []);
			$user = $this->user('monitor', 12, [READ => 1, WRITE => 1]);
			$user['permissions'] = Monitors::getUserPermissions($user);
			self::assertSame([11 => true, 10 => true], Monitors::navigationFolders($tree, $user));
			self::assertSame([12], array_keys($user['permissions']['monitor']));
			self::assertFalse(Sharing::canShare('monitor', 11, $user));
			$access->setValue(null, []);
			$user = $this->user('monitor', 11, [READ => 1]);
			$user['permissions'] = Monitors::getUserPermissions($user);
			self::assertSame([11, 12, 13], array_keys($user['permissions']['monitor']));
			self::assertFalse(Sessions::checkPermission('monitor', 12, WRITE, $user));
			self::assertSame([], Monitors::navigationFolders($tree, ['id' => 17, 'permissions' => []]));
		} finally {
			$hash->setValue(null, $original[0]);
			$access->setValue(null, $original[1]);
		}
	}
}
