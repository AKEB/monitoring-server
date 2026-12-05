<?php

error_reporting(E_ALL);

class MonitorsTest extends PHPUnit\Framework\TestCase {

	function test_type_constants() {
		$this->assertSame(0, \Monitors::TYPE_HTTPS);
		$this->assertSame(1, \Monitors::TYPE_FOLDER);
		$this->assertSame(2, \Monitors::TYPE_TCP);
		$this->assertSame(3, \Monitors::TYPE_PING);
		$this->assertSame(4, \Monitors::TYPE_DOCKER);
		$this->assertSame(5, \Monitors::TYPE_EXPORTER_DISK);
		$this->assertSame(6, \Monitors::TYPE_EXPORTER_MEMORY);
		$this->assertSame(7, \Monitors::TYPE_EXPORTER_CPU);
		$this->assertSame(8, \Monitors::TYPE_HTTP_JSON);
		$this->assertSame(9, \Monitors::TYPE_EXTERNAL);
		$this->assertSame(10, \Monitors::TYPE_SERVER_OFFLINE);
		$this->assertSame(11, \Monitors::TYPE_SERVER_CPU);
		$this->assertSame(12, \Monitors::TYPE_SERVER_MEMORY);
		$this->assertSame(13, \Monitors::TYPE_SERVER_DISK);
		$this->assertSame(14, \Monitors::TYPE_SERVER_CONTAINER);
		$this->assertSame(15, \Monitors::TYPE_SERVER_NET_RX);
		$this->assertSame(16, \Monitors::TYPE_SERVER_NET_TX);
		$this->assertSame(17, \Monitors::TYPE_SERVER_PORT);
		$this->assertSame(18, \Monitors::TYPE_UDP);
		$this->assertSame(19, \Monitors::TYPE_SERVER_TEMP);
		$this->assertSame(20, \Monitors::TYPE_SERVER_UPTIME);
		$this->assertSame(21, \Monitors::TYPE_SERVER_CONTAINER_CPU);
		$this->assertSame(22, \Monitors::TYPE_SERVER_CONTAINER_MEMORY);
		$this->assertSame(23, \Monitors::TYPE_SERVER_SYSTEMD);
		$this->assertSame(24, \Monitors::TYPE_SERVER_SYSTEMD_CPU);
		$this->assertSame(25, \Monitors::TYPE_SERVER_SYSTEMD_MEMORY);
		$this->assertSame(26, \Monitors::TYPE_DOMAIN);
		$this->assertSame(27, \Monitors::TYPE_DNS);
		$this->assertSame(28, \Monitors::TYPE_HTTP_KEYWORD);
		$this->assertSame(29, \Monitors::TYPE_SMTP);
		$this->assertSame(30, \Monitors::TYPE_NTP);
		$this->assertSame(31, \Monitors::TYPE_WEBSOCKET);
		$this->assertSame(32, \Monitors::TYPE_MYSQL);
		$this->assertSame(33, \Monitors::TYPE_POSTGRES);
		$this->assertSame(34, \Monitors::TYPE_REDIS);
		$this->assertSame(35, \Monitors::TYPE_MONGODB);
		$this->assertSame(36, \Monitors::TYPE_SFTP);
		$this->assertSame(37, \Monitors::TYPE_SNMP);
		$this->assertSame(38, \Monitors::TYPE_RADIUS);
		$this->assertSame(39, \Monitors::TYPE_GRPC_KEYWORD);
		$this->assertSame(40, \Monitors::TYPE_MQTT);
		$this->assertSame(41, \Monitors::TYPE_RABBITMQ);
		$this->assertSame(42, \Monitors::TYPE_KAFKA_PRODUCER);
		$this->assertSame(-1, \Monitors::EXTERNAL_WORKER_ID);
		$this->assertSame(-2, \Servers::SERVER_WORKER_ID);
	}

	function test_type_hash_excludes_exporter_cpu() {
		$keys = array_keys(\Monitors::type_hash());
		sort($keys);
		$this->assertSame([0, 1, 2, 3, 4, 5, 6, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42], $keys);
		$this->assertArrayNotHasKey(\Monitors::TYPE_EXPORTER_CPU, \Monitors::type_hash());
	}

	function test_http_parity_helpers() {
		$this->assertTrue(\Monitors::is_http_request_type(\Monitors::TYPE_HTTPS));
		$this->assertTrue(\Monitors::is_http_request_type(\Monitors::TYPE_HTTP_JSON));
		$this->assertTrue(\Monitors::is_http_request_type(\Monitors::TYPE_HTTP_KEYWORD));
		$this->assertTrue(\Monitors::is_http_request_type(\Monitors::TYPE_WEBSOCKET));
		$this->assertFalse(\Monitors::is_http_request_type(\Monitors::TYPE_TCP));
		$this->assertSame('form', \Monitors::normalize_http_body_encoding('FORM'));
		$this->assertSame('json', \Monitors::normalize_http_body_encoding('nope'));
		$this->assertSame('bearer', \Monitors::normalize_auth_method('Bearer'));
		$this->assertSame('none', \Monitors::normalize_auth_method('x'));
		$this->assertSame('client_secret_post', \Monitors::normalize_oauth_auth_method('client_secret_post'));
		$this->assertSame('starttls', \Monitors::normalize_smtp_security('STARTTLS'));
	}

	function test_udp_is_not_server_type() {
		$this->assertFalse(\Monitors::is_server_type(\Monitors::TYPE_UDP));
		$this->assertArrayHasKey(\Monitors::TYPE_UDP, \Monitors::type_hash());
	}

	function test_server_port_is_server_type_not_metric() {
		$this->assertTrue(\Monitors::is_server_type(\Monitors::TYPE_SERVER_PORT));
		$this->assertFalse(\Monitors::is_metric_value_type(\Monitors::TYPE_SERVER_PORT));
		$this->assertTrue(\Monitors::hides_response_time_ui(\Monitors::TYPE_SERVER_PORT));
		$this->assertSame('tcp', \Monitors::normalize_port_protocol('TCP'));
		$this->assertSame('udp', \Monitors::normalize_port_protocol('udp'));
		$this->assertSame('tcp', \Monitors::normalize_port_protocol('other'));
		$this->assertSame(['tcp' => 'TCP', 'udp' => 'UDP'], \Monitors::port_protocol_hash());
	}

	function test_alert_fail_threshold() {
		$this->assertFalse(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_ANY, 0, 10));
		$this->assertFalse(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_ANY, 1, 0));
		$this->assertTrue(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_ANY, 2, 10));
		$this->assertTrue(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_MAJORITY, 1, 2));
		$this->assertFalse(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_MAJORITY, 1, 3));
		$this->assertTrue(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_MAJORITY, 2, 3));
		$this->assertTrue(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_ALL, 2, 2));
		$this->assertFalse(\Monitors::is_alert_fail_threshold(\Monitors::ALERT_FAIL_MODE_ALL, 1, 2));
	}

	function test_clamp_alert_confirm_count() {
		$this->assertSame(1, \Monitors::clamp_alert_confirm_count(0));
		$this->assertSame(1, \Monitors::clamp_alert_confirm_count(-5));
		$this->assertSame(1, \Monitors::clamp_alert_confirm_count(1));
		$this->assertSame(3, \Monitors::clamp_alert_confirm_count(3));
		$this->assertSame(20, \Monitors::clamp_alert_confirm_count(20));
		$this->assertSame(20, \Monitors::clamp_alert_confirm_count(99));
	}

	function test_next_alert_confirm_streak() {
		$good = \MonitoringLogs::STATUS_GOOD;
		$fail = \MonitoringLogs::STATUS_FAIL;
		$mixed = \Monitors::ALERT_ROUND_MIXED;

		// N=1: flip immediately on opposite round
		$r = \Monitors::next_alert_confirm_streak($good, $fail, 0, 1);
		$this->assertSame(['streak' => 1, 'should_flip' => true, 'aligned' => false], $r);
		$r = \Monitors::next_alert_confirm_streak($fail, $good, 0, 1);
		$this->assertSame(['streak' => 1, 'should_flip' => true, 'aligned' => false], $r);

		// N=3: flip only on 3rd consecutive opposite round
		$r = \Monitors::next_alert_confirm_streak($good, $fail, 0, 3);
		$this->assertSame(['streak' => 1, 'should_flip' => false, 'aligned' => false], $r);
		$r = \Monitors::next_alert_confirm_streak($good, $fail, 1, 3);
		$this->assertSame(['streak' => 2, 'should_flip' => false, 'aligned' => false], $r);
		$r = \Monitors::next_alert_confirm_streak($good, $fail, 2, 3);
		$this->assertSame(['streak' => 3, 'should_flip' => true, 'aligned' => false], $r);

		// Aligned round resets streak
		$r = \Monitors::next_alert_confirm_streak($good, $good, 2, 3);
		$this->assertSame(['streak' => 0, 'should_flip' => false, 'aligned' => true], $r);
		$r = \Monitors::next_alert_confirm_streak($fail, $fail, 5, 3);
		$this->assertSame(['streak' => 0, 'should_flip' => false, 'aligned' => true], $r);

		// Mixed resets without flip
		$r = \Monitors::next_alert_confirm_streak($good, $mixed, 2, 3);
		$this->assertSame(['streak' => 0, 'should_flip' => false, 'aligned' => false], $r);
		$r = \Monitors::next_alert_confirm_streak($fail, $mixed, 2, 3);
		$this->assertSame(['streak' => 0, 'should_flip' => false, 'aligned' => false], $r);
	}

	function test_response_code_hash_shape() {
		$hash = \Monitors::response_code_hash();
		$this->assertSame('100-199', $hash[1]);
		$this->assertSame('200-299', $hash[2]);
		$this->assertSame(200, $hash[200]);
		$this->assertSame(599, $hash[599]);
		$this->assertCount(505, $hash);
	}

	function test_ssl_cert_expire_days() {
		$this->assertSame([15, 7, 6, 5, 4, 3, 2, 1], \Monitors::ssl_cert_expire_alert_days_list());
		$this->assertSame('15,7,6,5,4,3,2,1', \Monitors::ssl_cert_expire_alert_days_default());
		$this->assertSame([15, 7, 6, 5, 4, 3, 2, 1], \Monitors::parse_ssl_cert_expire_alert_days(null));
		$this->assertSame([15, 7, 6, 5, 4, 3, 2, 1], \Monitors::parse_ssl_cert_expire_alert_days(''));
		$this->assertSame([15, 3], \Monitors::parse_ssl_cert_expire_alert_days('15, 3, 99'));
		$this->assertSame([15, 7, 6, 5, 4, 3, 2, 1], \Monitors::parse_ssl_cert_expire_alert_days('99'));
	}

	function test_domain_expire_days() {
		$this->assertSame([14, 7, 6, 5, 4, 3, 2, 1, 0], \Monitors::domain_expire_alert_days_list());
		$this->assertSame('14,7,6,5,4,3,2,1,0', \Monitors::domain_expire_alert_days_default());
		$this->assertSame([14, 7], \Monitors::parse_domain_expire_alert_days('14, 7, 99'));
		$this->assertSame(14, \Monitors::domain_expire_alert_days_max('14,7,0'));
		$this->assertTrue(\Monitors::is_metric_value_type(\Monitors::TYPE_DOMAIN));
		$this->assertSame('days', \Monitors::metric_chart_unit(\Monitors::TYPE_DOMAIN));
		$this->assertFalse(\Monitors::is_server_type(\Monitors::TYPE_DOMAIN));
		$this->assertFalse(\Monitors::is_server_type(\Monitors::TYPE_DNS));
	}

	function test_dns_helpers() {
		$this->assertSame('AAAA', \Monitors::normalize_dns_record_type('aaaa'));
		$this->assertSame('A', \Monitors::normalize_dns_record_type('bogus'));
		$this->assertSame('doh', \Monitors::normalize_dns_transport('DoH'));
		$this->assertSame('auto', \Monitors::normalize_dns_transport('nope'));
		$this->assertSame('exact_set', \Monitors::normalize_dns_match_mode(''));
		$this->assertSame('nxdomain', \Monitors::normalize_dns_match_mode('NXDOMAIN'));
		$this->assertSame("1.2.3.4\n5.6.7.8", \Monitors::normalize_dns_expected("1.2.3.4\n\n5.6.7.8\n"));
		$this->assertArrayHasKey('Google', \Monitors::dns_doh_presets());
		$resolvers = \Monitors::dns_resolver_presets();
		$this->assertArrayHasKey('Google (8.8.8.8)', $resolvers);
		$this->assertSame('8.8.8.8', $resolvers['Google (8.8.8.8)']);
		$this->assertSame('1.1.1.1', $resolvers['Cloudflare (1.1.1.1)']);
	}

	function test_http_methods() {
		$this->assertSame([
			'GET' => 'GET',
			'HEAD' => 'HEAD',
			'POST' => 'POST',
			'PUT' => 'PUT',
			'DELETE' => 'DELETE',
			'CONNECT' => 'CONNECT',
			'OPTIONS' => 'OPTIONS',
			'TRACE' => 'TRACE',
			'PATCH' => 'PATCH',
		], \Monitors::HTTP_methods());
	}

	function test_get_leaf_monitor_ids_under_expands_folder_recursively() {
		$hash = [
			10 => ['id' => 10, 'title' => 'root', 'type' => \Monitors::TYPE_FOLDER, 'parent_id' => 0],
			11 => ['id' => 11, 'title' => 'nested', 'type' => \Monitors::TYPE_FOLDER, 'parent_id' => 10],
			12 => ['id' => 12, 'title' => 'ping', 'type' => \Monitors::TYPE_PING, 'parent_id' => 11],
			13 => ['id' => 13, 'title' => 'https', 'type' => \Monitors::TYPE_HTTPS, 'parent_id' => 10],
			14 => ['id' => 14, 'title' => 'other', 'type' => \Monitors::TYPE_TCP, 'parent_id' => 0],
		];

		$ids = \Monitors::get_leaf_monitor_ids_under(10, $hash);
		sort($ids);
		$this->assertSame([12, 13], $ids);

		$this->assertSame([12], \Monitors::get_leaf_monitor_ids_under(11, $hash));
		$this->assertSame([14], \Monitors::get_leaf_monitor_ids_under(14, $hash));
		$this->assertSame([], \Monitors::get_leaf_monitor_ids_under(999, $hash));
		$this->assertSame([], \Monitors::get_leaf_monitor_ids_under(0, $hash));
	}
}
