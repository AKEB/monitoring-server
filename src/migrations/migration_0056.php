<?php
class Migration_0056 {
	static public $previous = [
		'migration_0055',
	];

	static function install() {
		global $db;
		$db->execSQL("
			ALTER TABLE `monitoring_monitor`
			ADD `alert_confirm_count` TINYINT UNSIGNED NOT NULL DEFAULT 1 AFTER `alert_fail_mode`,
			ADD `alert_confirm_streak` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `alert_confirm_count`
		");
	}

	static function uninstall() {
		global $db;
		$db->execSQL("
			ALTER TABLE `monitoring_monitor`
			DROP `alert_confirm_streak`,
			DROP `alert_confirm_count`
		");
	}
}
