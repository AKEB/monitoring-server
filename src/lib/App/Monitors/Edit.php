<?php
namespace App\Monitors;

class Edit extends \Routing_Parent implements \Routing_Interface {
	private int $parent_id = 0;
	private int $monitor_id = 0;
	private array $breadcrumb = [];
	private array $monitor = [];
	private bool $can_read = false;
	private bool $can_write = false;
	private bool $can_create = false;
	private array $workers_hash = [];
	private array $notify_hash = [];
	private array $tags_hash = [];

	public function Run(int $monitor_id=0, int $parent_id=0) {
		$this->monitor_id = intval($monitor_id ?? 0);
		$this->parent_id = intval($parent_id ?? 0);
		$this->check_auth();
		$this->check_permissions();

		if (isset($_POST) && $_POST) {
			if (isset($_POST['method']) && $_POST['method'] == 'ajaxDockerContainers') {
				\Csrf::requirePost();
				$this->ajaxDockerContainers(intval($_POST['selectedDocker']), trim($_POST['selectedContainer']));
				exit;
			}
			if (isset($_POST['method']) && $_POST['method'] == 'ajaxServerDisks') {
				\Csrf::requirePost();
				$this->ajaxServerDisks(intval($_POST['selectedServer'] ?? 0), trim(strval($_POST['selectedMount'] ?? '')));
				exit;
			}
			if (isset($_POST['method']) && $_POST['method'] == 'ajaxServerContainers') {
				\Csrf::requirePost();
				$this->ajaxServerContainers(intval($_POST['selectedServer'] ?? 0), trim(strval($_POST['selectedContainer'] ?? '')));
				exit;
			}
			if (isset($_POST['method']) && $_POST['method'] == 'ajaxServerSensors') {
				\Csrf::requirePost();
				$this->ajaxServerSensors(intval($_POST['selectedServer'] ?? 0), trim(strval($_POST['selectedSensor'] ?? '')));
				exit;
			}
			if (isset($_POST['method']) && $_POST['method'] == 'ajaxServerSystemd') {
				\Csrf::requirePost();
				$this->ajaxServerSystemd(intval($_POST['selectedServer'] ?? 0), trim(strval($_POST['selectedUnit'] ?? '')));
				exit;
			}
		}

		$this->processRequest();
		$this->get_data();
		$this->get_breadcrumb();
		$this->template = new \Template('Monitor edit');
		$this->print_header();
		$this->print_breadcrumb();
		$this->print_forms();
		$this->print_javascript();
	}

	private function ajaxDockerContainers(?int $docker_id, ?string $container) {
		$container ??= '';
		echo '<option value="" '.($container == '' ? 'selected' : '').'>-- None --</option>';
		if (!isset($docker_id)) {
			return;
		}
		if (!$docker_id) {
			return;
		}
		if (!\Sessions::checkPermission(\Dockers::PERMISSION_ACCESS, $docker_id, READ)) {
			return;
		}
		$docker = \Dockers::get(['id' => $docker_id]);
		if (!$docker) {
			return;
		}
		if (!$docker['container_states']) {
			return;
		}
		$docker['container_states'] = @json_decode($docker['container_states'], true);
		if (!is_array($docker['container_states']) || !$docker['container_states']) {
			return;
		}

		foreach($docker['container_states'] as $v) {
			$name = htmlspecialchars($v['name']);
			echo '<option value="'.$name.'" '.($container == $name ? 'selected' : '').'>'.$name.'</option>';
		}

		return;
	}

	private function ajaxServerDisks(int $server_id, string $mount): void {
		echo '<option value="" '.($mount === '' ? 'selected' : '').'>'.htmlspecialchars(\T::Monitor_Edit_DiskMountMax(), ENT_QUOTES, 'UTF-8').'</option>';
		if ($server_id < 1) {
			return;
		}
		if (!\Sessions::checkPermission(\Servers::PERMISSION_ACCESS, $server_id, READ)) {
			return;
		}
		$server = \Servers::get(['id' => $server_id]);
		if (!$server || empty($server['last_payload'])) {
			return;
		}
		$payload = @json_decode(strval($server['last_payload']), true);
		$disks = is_array($payload['disks'] ?? null) ? $payload['disks'] : [];
		foreach ($disks as $d) {
			if (!is_array($d)) {
				continue;
			}
			$name = strval($d['mount'] ?? '');
			if ($name === '') {
				continue;
			}
			$label = $name.' ('.number_format(floatval($d['used_pct'] ?? 0), 1).'%)';
			$selected = ($mount === $name) ? ' selected' : '';
			echo '<option value="'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'"'.$selected.'>'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</option>';
		}
	}

	private function ajaxServerContainers(int $server_id, string $container): void {
		echo '<option value="" '.($container === '' ? 'selected' : '').'>-- None --</option>';
		if ($server_id < 1) {
			return;
		}
		if (!\Sessions::checkPermission(\Servers::PERMISSION_ACCESS, $server_id, READ)) {
			return;
		}
		$server = \Servers::get(['id' => $server_id]);
		if (!$server || empty($server['last_payload'])) {
			return;
		}
		$payload = @json_decode(strval($server['last_payload']), true);
		$docker = is_array($payload['docker'] ?? null) ? $payload['docker'] : [];
		$containers = is_array($docker['containers'] ?? null) ? $docker['containers'] : [];
		foreach ($containers as $c) {
			if (!is_array($c)) {
				continue;
			}
			$name = strval($c['name'] ?? '');
			if ($name === '') {
				continue;
			}
			$state = strval($c['state'] ?? '');
			$label = $name.($state !== '' ? ' ['.$state.']' : '');
			$selected = ($container === $name) ? ' selected' : '';
			echo '<option value="'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'"'.$selected.'>'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</option>';
		}
	}

	private function ajaxServerSensors(int $server_id, string $sensor): void {
		echo '<option value="" '.($sensor === '' ? 'selected' : '').'>'.htmlspecialchars(\T::Monitor_Edit_TempSensorMax(), ENT_QUOTES, 'UTF-8').'</option>';
		if ($server_id < 1) {
			return;
		}
		if (!\Sessions::checkPermission(\Servers::PERMISSION_ACCESS, $server_id, READ)) {
			return;
		}
		$server = \Servers::get(['id' => $server_id]);
		if (!$server || empty($server['last_payload'])) {
			return;
		}
		$payload = @json_decode(strval($server['last_payload']), true);
		$temps = is_array($payload['temperatures'] ?? null) ? $payload['temperatures'] : [];
		foreach ($temps as $t) {
			if (!is_array($t)) {
				continue;
			}
			$name = strval($t['sensor'] ?? '');
			if ($name === '') {
				continue;
			}
			$label = $name.' ('.number_format(floatval($t['temp_c'] ?? 0), 1).'°C)';
			$selected = ($sensor === $name) ? ' selected' : '';
			echo '<option value="'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'"'.$selected.'>'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</option>';
		}
	}

	private function ajaxServerSystemd(int $server_id, string $unit): void {
		echo '<option value="" '.($unit === '' ? 'selected' : '').'>-- None --</option>';
		if ($server_id < 1) {
			return;
		}
		if (!\Sessions::checkPermission(\Servers::PERMISSION_ACCESS, $server_id, READ)) {
			return;
		}
		$server = \Servers::get(['id' => $server_id]);
		if (!$server || empty($server['last_payload'])) {
			return;
		}
		$payload = @json_decode(strval($server['last_payload']), true);
		$systemd = is_array($payload['systemd'] ?? null) ? $payload['systemd'] : [];
		$units = is_array($systemd['units'] ?? null) ? $systemd['units'] : [];
		foreach ($units as $u) {
			if (!is_array($u)) {
				continue;
			}
			$name = strval($u['name'] ?? '');
			if ($name === '') {
				continue;
			}
			$state = trim(strval($u['active_state'] ?? '').'/'.strval($u['sub_state'] ?? ''), '/');
			$label = $name.($state !== '' ? ' ['.$state.']' : '');
			$selected = ($unit === $name) ? ' selected' : '';
			echo '<option value="'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'"'.$selected.'>'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</option>';
		}
	}

	protected function handlePostData(array $data) {
		// Обработка POST данных
		if (!isset($data)) return;
		$this->save_monitor($data);
	}

	private function save_monitor(array $data) {
		if (!isset($data)) return;
		if (!$data) return;

		$params = [];
		do {
			if (isset($data['id']) && $data['id'] && $data['id'] != '') {
				$data['id'] = trim($data['id']);
				if ($this->monitor_id != intval($data['id'])) {
					$this->error = \T::Monitor_Edit_MonitorNotFound();
					break;
				}
				$params['id'] = intval($data['id']);
			}
			if (isset($data['title'])) {
				$data['title'] = trim($data['title']);
				if (!\EntityValidation::isTitleLengthValid($data['title'])) {
					$this->error = \T::Monitor_Edit_NameLengthError();
					break;
				}
				$params['title'] = $data['title'];
			}
			if (isset($data['type'])) {
				$data['type'] = trim($data['type']);
				$params['type'] = intval($data['type']);
			}
			$params['status'] = \EntityValidation::normalizeSwitchStatus($data['status'] ?? 0);
			$params['api_enabled'] = \EntityValidation::normalizeApiEnabled(
				intval($params['type'] ?? ($data['type'] ?? 0)),
				$data['api_enabled'] ?? 0
			);
			$params['badge_enabled'] = \EntityValidation::normalizeSwitchStatus($data['badge_enabled'] ?? 0);
			if (intval($params['type'] ?? ($data['type'] ?? 0)) === \Monitors::TYPE_FOLDER) {
				$params['badge_enabled'] = 0;
			}
			$params['api_description_ru'] = isset($data['api_description_ru']) ? trim($data['api_description_ru']) : '';
			$params['api_description_en'] = isset($data['api_description_en']) ? trim($data['api_description_en']) : '';

			if (isset($data['send_repeat_minute'])) {
				$data['send_repeat_minute'] = trim($data['send_repeat_minute']);
				$params['send_repeat_minute'] = intval($data['send_repeat_minute']);
			}
			if (isset($data['alert_fail_mode'])) {
				$alert_fail_mode = intval($data['alert_fail_mode']);
				$params['alert_fail_mode'] = isset(\Monitors::alert_fail_mode_hash()[$alert_fail_mode])
					? $alert_fail_mode
					: \Monitors::ALERT_FAIL_MODE_MAJORITY;
			} else {
				$params['alert_fail_mode'] = \Monitors::ALERT_FAIL_MODE_MAJORITY;
			}
			if (isset($data['alert_confirm_count'])) {
				$params['alert_confirm_count'] = \Monitors::clamp_alert_confirm_count(intval($data['alert_confirm_count']));
			} else {
				$params['alert_confirm_count'] = \Monitors::ALERT_CONFIRM_COUNT_MIN;
			}
			if (isset($data['repeat_seconds'])) {
				$data['repeat_seconds'] = trim($data['repeat_seconds']);
				$params['repeat_seconds'] = \EntityValidation::clampRepeatSeconds(intval($data['repeat_seconds']));
			}
			if (isset($data['timeout'])) {
				$data['timeout'] = trim($data['timeout']);
				$params['timeout'] = intval($data['timeout']);
			}

			if (isset($data['signature_id'])) {
				$params['signature_id'] = intval($data['signature_id']);
				if ($params['signature_id'] > 0) {
					if (!\Sessions::checkPermission(\Signatures::PERMISSION_ACCESS, $params['signature_id'], READ)) {
						$this->error = \T::Monitor_Edit_PermissionDenied();
						break;
					}
					$signature = \Signatures::get(['id' => $params['signature_id']]);
					if (!$signature) {
						$params['signature_id'] = 0;
					}
				}
			} else {
				$params['signature_id'] = 0;
			}

			foreach (['notify_success_text', 'notify_fail_text'] as $notifyTextField) {
				if (array_key_exists($notifyTextField, $data)) {
					$params[$notifyTextField] = mb_substr(trim(strval($data[$notifyTextField])), 0, 65000);
				} else {
					$params[$notifyTextField] = '';
				}
			}
			// Ensure DNS TEXT columns are present on INSERT for any type (strict SQL).
			if (!isset($params['id'])) {
				$params['dns_expected'] = \Monitors::normalize_dns_expected($data['dns_expected'] ?? '');
				$params['dns_record_type'] = \Monitors::normalize_dns_record_type($data['dns_record_type'] ?? 'A');
				$params['dns_resolver'] = trim(strval($data['dns_resolver'] ?? ''));
				$params['dns_transport'] = \Monitors::normalize_dns_transport($data['dns_transport'] ?? 'auto');
				$params['dns_doh_url'] = trim(strval($data['dns_doh_url'] ?? ''));
				$params['dns_match_mode'] = \Monitors::normalize_dns_match_mode($data['dns_match_mode'] ?? 'exact_set');
				$params['domain_expire_alert_days'] = \Monitors::domain_expire_alert_days_default();
				$params['request_body'] = strval($data['request_body'] ?? '');
				$params['http_body_encoding'] = \Monitors::normalize_http_body_encoding($data['http_body_encoding'] ?? 'json');
				$params['auth_method'] = \Monitors::normalize_auth_method($data['auth_method'] ?? 'none');
				$params['basic_auth_user'] = trim(strval($data['basic_auth_user'] ?? ''));
				$params['basic_auth_pass'] = strval($data['basic_auth_pass'] ?? '');
				$params['bearer_token'] = strval($data['bearer_token'] ?? '');
				$params['oauth_client_id'] = trim(strval($data['oauth_client_id'] ?? ''));
				$params['oauth_client_secret'] = strval($data['oauth_client_secret'] ?? '');
				$params['oauth_token_url'] = trim(strval($data['oauth_token_url'] ?? ''));
				$params['oauth_scopes'] = trim(strval($data['oauth_scopes'] ?? ''));
				$params['oauth_audience'] = trim(strval($data['oauth_audience'] ?? ''));
				$params['oauth_auth_method'] = \Monitors::normalize_oauth_auth_method($data['oauth_auth_method'] ?? 'client_secret_basic');
				$params['http_tls_ca'] = strval($data['http_tls_ca'] ?? '');
				$params['http_tls_cert'] = strval($data['http_tls_cert'] ?? '');
				$params['http_tls_key'] = strval($data['http_tls_key'] ?? '');
				$params['cache_bust'] = (isset($data['cache_bust']) && $data['cache_bust'] == 'true') ? 1 : 0;
				$params['keyword'] = strval($data['keyword'] ?? '');
				$params['keyword_invert'] = (isset($data['keyword_invert']) && $data['keyword_invert'] == 'true') ? 1 : 0;
				$params['smtp_security'] = \Monitors::normalize_smtp_security($data['smtp_security'] ?? 'none');
				$params['ntp_max_offset_ms'] = intval($data['ntp_max_offset_ms'] ?? 5000);
				$params['db_name'] = trim(strval($data['db_name'] ?? ''));
				$params['db_query'] = strval($data['db_query'] ?? '');
				$params['db_expected'] = strval($data['db_expected'] ?? '');
				$params['sftp_private_key'] = strval($data['sftp_private_key'] ?? '');
				$params['sftp_path'] = trim(strval($data['sftp_path'] ?? ''));
				$params['snmp_community'] = trim(strval($data['snmp_community'] ?? 'public'));
				$params['snmp_oid'] = trim(strval($data['snmp_oid'] ?? ''));
				$params['snmp_expected'] = strval($data['snmp_expected'] ?? '');
				$params['radius_secret'] = strval($data['radius_secret'] ?? '');
				$params['kafka_brokers'] = strval($data['kafka_brokers'] ?? '');
				$params['kafka_topic'] = trim(strval($data['kafka_topic'] ?? ''));
				$params['kafka_message'] = strval($data['kafka_message'] ?? '');
			}

			if (\Monitors::is_http_request_type(intval($data['type']))) {
				if (isset($data['url'])) {
					$data['url'] = trim($data['url']);
					$params['url'] = $data['url'];
				}
				if (isset($data['method'])) {
					$data['method'] = trim($data['method']);
					$params['method'] = $data['method'];
				}
				if (isset($data['max_redirects'])) {
					$data['max_redirects'] = trim($data['max_redirects']);
					$params['max_redirects'] = intval($data['max_redirects']);
				}
				if (isset($data['ssl_verify']) && $data['ssl_verify'] == 'true') {
					$params['ssl_verify'] = 1;
				} else {
					$params['ssl_verify'] = 0;
				}
				if (isset($data['ssl_verify_host']) && $data['ssl_verify_host'] == 'true') {
					$params['ssl_verify_host'] = 1;
				} else {
					$params['ssl_verify_host'] = 0;
				}

				if (isset($data['ssl_cert_expire_alert']) && $data['ssl_cert_expire_alert'] == 'true') {
					$params['ssl_cert_expire_alert'] = 1;
				} else {
					$params['ssl_cert_expire_alert'] = 0;
				}

				$allowed_ssl_days = \Monitors::ssl_cert_expire_alert_days_list();
				if (isset($data['ssl_cert_expire_alert_days']) && is_array($data['ssl_cert_expire_alert_days'])) {
					$ssl_days = array_map('intval', array_map('trim', $data['ssl_cert_expire_alert_days']));
					$ssl_days = array_values(array_intersect($ssl_days, $allowed_ssl_days));
					$params['ssl_cert_expire_alert_days'] = $ssl_days
						? implode(',', $ssl_days)
						: \Monitors::ssl_cert_expire_alert_days_default();
				} else {
					$params['ssl_cert_expire_alert_days'] = \Monitors::ssl_cert_expire_alert_days_default();
				}

				if (isset($data['response_code'])) {
					$data['response_code'] = array_map('intval',array_map('trim',$data['response_code']));
					$params['response_code'] = implode(',', $data['response_code']);
				}
				if (isset($data['proxy_host'])) {
					$data['proxy_host'] = trim($data['proxy_host']);
					$params['proxy_host'] = $data['proxy_host'];
				}
				if (isset($data['proxy_type'])) {
					$data['proxy_type'] = trim($data['proxy_type']);
					$params['proxy_type'] = intval($data['proxy_type']);
				}
				if (isset($data['request_headers'])) {
					$data['request_headers'] = trim($data['request_headers']);
					$params['request_headers'] = $data['request_headers'];
				}
				$params['request_body'] = strval($data['request_body'] ?? '');
				$params['http_body_encoding'] = \Monitors::normalize_http_body_encoding($data['http_body_encoding'] ?? 'json');
				$params['auth_method'] = \Monitors::normalize_auth_method($data['auth_method'] ?? 'none');
				$params['basic_auth_user'] = trim(strval($data['basic_auth_user'] ?? ''));
				$params['basic_auth_pass'] = strval($data['basic_auth_pass'] ?? '');
				$params['bearer_token'] = strval($data['bearer_token'] ?? '');
				$params['oauth_client_id'] = trim(strval($data['oauth_client_id'] ?? ''));
				$params['oauth_client_secret'] = strval($data['oauth_client_secret'] ?? '');
				$params['oauth_token_url'] = trim(strval($data['oauth_token_url'] ?? ''));
				$params['oauth_scopes'] = trim(strval($data['oauth_scopes'] ?? ''));
				$params['oauth_audience'] = trim(strval($data['oauth_audience'] ?? ''));
				$params['oauth_auth_method'] = \Monitors::normalize_oauth_auth_method($data['oauth_auth_method'] ?? 'client_secret_basic');
				$params['http_tls_ca'] = strval($data['http_tls_ca'] ?? '');
				$params['http_tls_cert'] = strval($data['http_tls_cert'] ?? '');
				$params['http_tls_key'] = strval($data['http_tls_key'] ?? '');
				$params['cache_bust'] = (isset($data['cache_bust']) && $data['cache_bust'] == 'true') ? 1 : 0;
				$params['keyword'] = strval($data['keyword'] ?? '');
				$params['keyword_invert'] = (isset($data['keyword_invert']) && $data['keyword_invert'] == 'true') ? 1 : 0;
				if (isset($data['json_path'])) {
					$data['json_path'] = trim($data['json_path']);
					$params['json_path'] = $data['json_path'];
				}
				if (isset($data['json_expected_value'])) {
					$data['json_expected_value'] = trim($data['json_expected_value']);
					$params['json_expected_value'] = $data['json_expected_value'];
				}
				if (isset($data['json_expected_type'])) {
					$data['json_expected_type'] = trim($data['json_expected_type']);
					$params['json_expected_type'] = $data['json_expected_type'];
				}
			} elseif ($data['type'] == \Monitors::TYPE_SMTP) {
				if (isset($data['host'])) {
					$params['host'] = trim($data['host']);
				}
				$params['port'] = intval($data['port'] ?? 25);
				$params['smtp_security'] = \Monitors::normalize_smtp_security($data['smtp_security'] ?? 'none');
			} elseif ($data['type'] == \Monitors::TYPE_NTP) {
				if (isset($data['host'])) {
					$params['host'] = trim($data['host']);
				}
				$params['port'] = intval($data['port'] ?? 123);
				$params['ntp_max_offset_ms'] = intval($data['ntp_max_offset_ms'] ?? 5000);
			} elseif ($data['type'] == \Monitors::TYPE_EXPORTER_DISK || $data['type'] == \Monitors::TYPE_EXPORTER_MEMORY || $data['type'] == \Monitors::TYPE_EXPORTER_CPU) {
				if (isset($data['host'])) {
					$data['host'] = trim($data['host']);
					$params['host'] = $data['host'];
				}
				if (isset($data['port'])) {
					$data['port'] = trim($data['port']);
					$params['port'] = intval($data['port']);
				}
				if (isset($data['value'])) {
					$data['value'] = trim($data['value']);
					$params['value'] = intval($data['value']);
				}
				if (isset($data['proxy_host'])) {
					$data['proxy_host'] = trim($data['proxy_host']);
					$params['proxy_host'] = $data['proxy_host'];
				}
				if (isset($data['proxy_type'])) {
					$data['proxy_type'] = trim($data['proxy_type']);
					$params['proxy_type'] = intval($data['proxy_type']);
				}
			} elseif ($data['type'] == \Monitors::TYPE_TCP || $data['type'] == \Monitors::TYPE_UDP) {
				if (isset($data['host'])) {
					$data['host'] = trim($data['host']);
					$params['host'] = $data['host'];
				}
				if (isset($data['port'])) {
					$data['port'] = trim($data['port']);
					$params['port'] = intval($data['port']);
				}
			} elseif ($data['type'] == \Monitors::TYPE_PING) {
				if (isset($data['host'])) {
					$data['host'] = trim($data['host']);
					$params['host'] = $data['host'];
				}
			} elseif (intval($data['type']) == \Monitors::TYPE_DOMAIN) {
				if (isset($data['host'])) {
					$params['host'] = strtolower(trim(strval($data['host'])));
				}
				$allowed_domain_days = \Monitors::domain_expire_alert_days_list();
				if (isset($data['domain_expire_alert_days']) && is_array($data['domain_expire_alert_days'])) {
					$domain_days = array_map('intval', array_map('trim', $data['domain_expire_alert_days']));
					$domain_days = array_values(array_intersect($domain_days, $allowed_domain_days));
					$params['domain_expire_alert_days'] = $domain_days
						? implode(',', $domain_days)
						: \Monitors::domain_expire_alert_days_default();
				} else {
					$params['domain_expire_alert_days'] = \Monitors::domain_expire_alert_days_default();
				}
				if (!isset($data['repeat_seconds'])) {
					$params['repeat_seconds'] = 3600;
				}
				if (!isset($data['send_repeat_minute'])) {
					$params['send_repeat_minute'] = 1440;
				}
				if (!isset($data['timeout'])) {
					$params['timeout'] = 30;
				}
			} elseif (intval($data['type']) == \Monitors::TYPE_DNS) {
				if (isset($data['host'])) {
					$params['host'] = trim(strval($data['host']));
				}
				$params['dns_record_type'] = \Monitors::normalize_dns_record_type($data['dns_record_type'] ?? 'A');
				$params['dns_resolver'] = trim(strval($data['dns_resolver'] ?? ''));
				$params['dns_transport'] = \Monitors::normalize_dns_transport($data['dns_transport'] ?? 'auto');
				$params['dns_doh_url'] = trim(strval($data['dns_doh_url'] ?? ''));
				$params['dns_match_mode'] = \Monitors::normalize_dns_match_mode($data['dns_match_mode'] ?? 'exact_set');
				$params['dns_expected'] = \Monitors::normalize_dns_expected($data['dns_expected'] ?? '');
				if (isset($data['port'])) {
					$params['port'] = intval($data['port']);
				} elseif ($params['dns_transport'] === 'dot') {
					$params['port'] = 853;
				} elseif ($params['dns_transport'] !== 'doh') {
					$params['port'] = 53;
				}
			} elseif ($data['type'] == \Monitors::TYPE_DOCKER) {
				if (isset($data['docker'])) {
					$data['docker'] = trim($data['docker']);
					$params['docker'] = intval($data['docker']);
					if (!\Sessions::checkPermission(\Dockers::PERMISSION_ACCESS, $params['docker'], READ)) {
						$this->error = \T::Monitor_Edit_PermissionDenied();
						break;
					}
					$docker = \Dockers::get(['id' => $params['docker']]);
					if (!$docker) {
						$this->error = \T::Monitor_Edit_DockerNotFound();
						break;
					}
					$params['repeat_seconds'] = intval($docker['repeat_seconds']);
					$params['timeout'] = intval($docker['timeout']);
				}
				if (isset($data['container'])) {
					$data['container'] = trim($data['container']);
					$params['container'] = $data['container'];
				}

			} elseif (intval($data['type']) == \Monitors::TYPE_EXTERNAL) {
				$params['repeat_seconds'] = 60;
				$params['timeout'] = 60;
				$data['workers'] = [];
			} elseif (\Monitors::is_server_type(intval($data['type']))) {
				$data['workers'] = [];
				$params['repeat_seconds'] = 60;
				$params['timeout'] = 60;
				if (isset($data['server'])) {
					$params['server'] = intval(trim(strval($data['server'])));
					if ($params['server'] < 1 || !\Sessions::checkPermission(\Servers::PERMISSION_ACCESS, $params['server'], READ)) {
						$this->error = \T::Monitor_Edit_PermissionDenied();
						break;
					}
					if (!\Servers::get(['id' => $params['server']])) {
						$this->error = \T::Monitor_Edit_ServerNotFound();
						break;
					}
				}
				$typeInt = intval($data['type']);
				if (isset($data['value'])) {
					$params['value'] = intval(trim(strval($data['value'])));
				} elseif ($typeInt === \Monitors::TYPE_SERVER_OFFLINE) {
					$params['value'] = 3;
				} elseif ($typeInt === \Monitors::TYPE_SERVER_UPTIME) {
					$params['value'] = 5;
				} elseif ($typeInt === \Monitors::TYPE_SERVER_TEMP) {
					$params['value'] = 80;
				} elseif ($typeInt === \Monitors::TYPE_SERVER_SYSTEMD_MEMORY) {
					$params['value'] = 512;
				} elseif (\Monitors::is_server_net_type($typeInt)) {
					$params['value'] = 100;
				} else {
					$params['value'] = 90;
				}
				if ($typeInt === \Monitors::TYPE_SERVER_DISK) {
					$params['container'] = isset($data['disk_mount'])
						? trim(strval($data['disk_mount']))
						: (isset($data['container']) ? trim(strval($data['container'])) : '');
				} elseif ($typeInt === \Monitors::TYPE_SERVER_TEMP) {
					$params['container'] = isset($data['temp_sensor'])
						? trim(strval($data['temp_sensor']))
						: (isset($data['container']) ? trim(strval($data['container'])) : '');
				} elseif (\Monitors::is_server_container_metric_type($typeInt) || $typeInt === \Monitors::TYPE_SERVER_CONTAINER) {
					$params['container'] = isset($data['agent_container'])
						? trim(strval($data['agent_container']))
						: (isset($data['container']) ? trim(strval($data['container'])) : '');
					if ($params['container'] === '') {
						$this->error = \T::Monitor_Edit_ContainerRequired();
						break;
					}
				} elseif ($typeInt === \Monitors::TYPE_SERVER_SYSTEMD || \Monitors::is_server_systemd_metric_type($typeInt)) {
					$params['container'] = isset($data['systemd_unit'])
						? trim(strval($data['systemd_unit']))
						: (isset($data['container']) ? trim(strval($data['container'])) : '');
					if ($params['container'] === '') {
						$this->error = \T::Monitor_Edit_UnitRequired();
						break;
					}
				} else {
					$params['container'] = '';
				}
				if ($typeInt === \Monitors::TYPE_SERVER_PORT) {
					$port = isset($data['port']) ? intval(trim(strval($data['port']))) : 0;
					if ($port < 1 || $port > 65535) {
						$this->error = \T::Monitor_Edit_PortRequired();
						break;
					}
					$params['port'] = $port;
					$params['port_protocol'] = \Monitors::normalize_port_protocol($data['port_protocol'] ?? 'tcp');
				} else {
					$params['port_protocol'] = 'tcp';
				}
			}

			$oldParent = intval($this->monitor['parent_id'] ?? 0);
			if ($oldParent && !\Sessions::checkPermission(\Monitors::PERMISSION_ACCESS, $oldParent, READ)) {
				$params['parent_id'] = $oldParent;
			} elseif (isset($data['parent_id'])) {
				$data['parent_id'] = trim($data['parent_id']);
				$params['parent_id'] = intval($data['parent_id']);
			} else {
				$params['parent_id'] = $this->parent_id;
			}
			$workers_hash = [];
			$all_jobs = \Workers::data(false, ' ORDER BY `title` ASC', '`id`, `title`');
			if ($all_jobs) {
				foreach($all_jobs as $v) {
					$workers_hash[$v['id']] = \Sessions::checkPermission(\Workers::PERMISSION_ACCESS, $v['id'], READ);
				}
			}
			$notify_hash = [];
			$all_notify = \Notify::data(false, ' ORDER BY `title` ASC', '`id`, `title`');
			if ($all_notify) {
				foreach($all_notify as $v) {
					$notify_hash[$v['id']] = \Sessions::checkPermission(\Notify::PERMISSION_ACCESS, $v['id'], READ);
				}
			}
			$tags_hash = [];
			foreach (\MonitorTags::data(false, ' ORDER BY `title` ASC', '`id`, `title`') ?: [] as $v) {
				$tags_hash[intval($v['id'])] = \Sessions::checkPermission(\MonitorTags::PERMISSION_ACCESS, intval($v['id']), READ);
			}
			if (!isset($data['tags']) || !is_array($data['tags'])) {
				$data['tags'] = [];
			}
			$data['tags'] = array_values(array_filter(array_map('intval', $data['tags'])));

			if ($params['parent_id'] && $params['parent_id'] !== $oldParent
				&& !\Sessions::checkPermission(\Monitors::PERMISSION_ACCESS, $params['parent_id'], READ)) {
				$this->error = \T::Monitor_Edit_PermissionDenied();
				break;
			}
			$parentForInherit = intval($params['parent_id'] ?? $this->parent_id);

			// Inherited from parent folders — never persist on this monitor.
			$inherited_notify = \MonitoringNotify::getInheritedNotifyIds($parentForInherit);
			if (!isset($data['notify']) || !is_array($data['notify'])) {
				$data['notify'] = [];
			}
			if ($inherited_notify) {
				$data['notify'] = array_values(array_filter(
					array_map('intval', $data['notify']),
					static fn(int $nid): bool => $nid > 0 && !isset($inherited_notify[$nid])
				));
			}

			$saveType = intval($params['type'] ?? ($this->monitor['type'] ?? 0));
			$inherited_workers = [];
			if (\MonitoringJobs::monitorInheritsFolderWorkers($saveType)) {
				$inherited_workers = \MonitoringJobs::getInheritedWorkerIds($parentForInherit);
			}
			if (!isset($data['workers']) || !is_array($data['workers'])) {
				$data['workers'] = [];
			}
			if ($inherited_workers) {
				$data['workers'] = array_values(array_filter(
					array_map('intval', $data['workers']),
					static fn(int $wid): bool => $wid > 0 && !isset($inherited_workers[$wid])
				));
			}

			$old_monitor = [];
			$update_jobs = [];
			$update_notify = [];
			$update_tags = [];
			if (isset($params['id']) && $params['id']) {
				if (!$this->can_write) {
					$this->error = \T::Monitor_Edit_PermissionDenied();
					break;
				}
				$old_monitor = \Monitors::get(['id' => $params['id']]);
				if (!$old_monitor) {
					$this->error = \T::Monitor_Edit_MonitorNotFound();
					break;
				}
				$new_type = intval($params['type'] ?? $old_monitor['type'] ?? 0);
				if ($new_type == \Monitors::TYPE_EXTERNAL) {
					$data['workers'] = [];
					$params['repeat_seconds'] = 60;
					$params['timeout'] = 60;
					$old_hash = trim(strval($old_monitor['external_hash'] ?? ''));
					if (intval($old_monitor['type']) != \Monitors::TYPE_EXTERNAL || $old_hash === '') {
						$params['external_hash'] = \ExternalMonitors::generateHash();
						$params['external_status'] = \ExternalMonitors::STATUS_UNSET;
						$params['external_log'] = '';
					}
				} elseif (intval($old_monitor['type']) == \Monitors::TYPE_EXTERNAL) {
					$params['external_hash'] = '';
					$params['external_status'] = \ExternalMonitors::STATUS_UNSET;
					$params['external_log'] = '';
				}
				if (\Monitors::is_server_type($new_type)) {
					$data['workers'] = [];
					$params['repeat_seconds'] = 60;
					$params['timeout'] = 60;
				} elseif (\Monitors::is_server_type(intval($old_monitor['type'] ?? 0))) {
					// Leaving server-agent types: drop leftover server link (virtual job cleaned after save).
					$params['server'] = 0;
				}
				$old_jobs = get_hash(\MonitoringJobs::data(['monitor_id' => $params['id']]), 'worker_id', 'monitor_id');
				foreach($old_jobs as $worker_id=>$_) {
					if (intval($worker_id) === \Monitors::EXTERNAL_WORKER_ID) continue;
					if (!isset($workers_hash[$worker_id]) || !$workers_hash[$worker_id]) continue;
					if (!in_array($worker_id, $data['workers'])) {
						$update_jobs[$worker_id] = -1;
					}
				}
				if ($data['workers']) {
					foreach($data['workers'] as $worker_id) {
						if (!isset($workers_hash[$worker_id]) || !$workers_hash[$worker_id]) continue;
						if (isset($update_jobs[$worker_id])) continue;
						if (isset($old_jobs[$worker_id]) && $old_jobs[$worker_id]) continue;
						$update_jobs[$worker_id] = 1;
					}
				}

				$old_notify = get_hash(\MonitoringNotify::data(['monitor_id' => $params['id']]), 'notify_id', 'monitor_id');
				foreach($old_notify as $notify_id=>$monitor_id) {
					if (!isset($notify_hash[$notify_id]) || !$notify_hash[$notify_id]) continue;
					if (!in_array($notify_id, $data['notify'])) {
						$update_notify[$notify_id] = -1;
					}
				}
				if ($data['notify']) {
					foreach($data['notify'] as $notify_id) {
						if (!isset($notify_hash[$notify_id]) || !$notify_hash[$notify_id]) continue;
						if (isset($update_notify[$notify_id])) continue;
						if (isset($old_notify[$notify_id]) && $old_notify[$notify_id]) continue;
						$update_notify[$notify_id] = 1;
					}
				}

				$old_tags = [];
				foreach (\MonitoringMonitorTags::tagIdsForMonitor(intval($params['id'])) as $tid) {
					$old_tags[$tid] = true;
				}
				foreach ($old_tags as $tag_id => $_) {
					if (!isset($tags_hash[$tag_id]) || !$tags_hash[$tag_id]) continue;
					if (!in_array($tag_id, $data['tags'], true)) {
						$update_tags[$tag_id] = -1;
					}
				}
				foreach ($data['tags'] as $tag_id) {
					if (!isset($tags_hash[$tag_id]) || !$tags_hash[$tag_id]) continue;
					if (isset($update_tags[$tag_id])) continue;
					if (isset($old_tags[$tag_id])) continue;
					$update_tags[$tag_id] = 1;
				}

				if (array_key_exists('badge_enabled', $params)) {
					$wantBadge = intval($params['badge_enabled']) === 1;
					$hadBadge = intval($old_monitor['badge_enabled'] ?? 0) === 1;
					$oldHash = trim(strval($old_monitor['badge_hash'] ?? ''));
					if ($wantBadge && (!$hadBadge || $oldHash === '' || !\BadgeSvg::isValidHash($oldHash))) {
						$params['badge_hash'] = \BadgeSvg::generateHash();
					} elseif (!$wantBadge) {
						$params['badge_hash'] = null;
					}
				}

				foreach($params as $k=>$v) {
					if (($old_monitor[$k] ?? null) == $v) {
						unset($params[$k]);
					}
				}
				if (!$params && !$update_jobs && !$update_notify && !$update_tags) {
					$this->success = \T::Monitor_Edit_NotingChanged();
					break;
				}
				$params['id'] = $old_monitor['id'];
			} else {
				if (!\Sessions::checkPermission(\Monitors::PERMISSION_CREATE, 0, WRITE)) {
					$this->error = \T::Monitor_Create_PermissionDenied();
					break;
				}
				if (intval($params['type'] ?? $data['type'] ?? 0) == \Monitors::TYPE_EXTERNAL) {
					$data['workers'] = [];
					$params['repeat_seconds'] = 60;
					$params['timeout'] = 60;
					$params['external_hash'] = \ExternalMonitors::generateHash();
					$params['external_status'] = \ExternalMonitors::STATUS_UNSET;
					$params['external_log'] = '';
				}
				if (\Monitors::is_server_type(intval($params['type'] ?? $data['type'] ?? 0))) {
					$data['workers'] = [];
					$params['repeat_seconds'] = 60;
					$params['timeout'] = 60;
				}
				if ($data['workers']) {
					foreach($data['workers'] as $worker_id) {
						if (!isset($workers_hash[$worker_id]) || !$workers_hash[$worker_id]) continue;
						if (isset($update_jobs[$worker_id])) continue;
						$update_jobs[$worker_id] = 1;
					}
				}
				if ($data['notify']) {
					foreach($data['notify'] as $notify_id) {
						if (!isset($notify_hash[$notify_id]) || !$notify_hash[$notify_id]) continue;
						if (isset($update_notify[$notify_id])) continue;
						$update_notify[$notify_id] = 1;
					}
				}
				foreach ($data['tags'] as $tag_id) {
					if (!isset($tags_hash[$tag_id]) || !$tags_hash[$tag_id]) continue;
					$update_tags[$tag_id] = 1;
				}
				if (intval($params['badge_enabled'] ?? 0) === 1) {
					$params['badge_hash'] = \BadgeSvg::generateHash();
				} else {
					$params['badge_hash'] = null;
				}
				$params['create_time'] = time();
			}
			$params['update_time'] = time();

			$monitor_id = 0;
			if (isset($params['id']) && $params['id']) {
				// Update
				$params['_mode'] = \DB\Common::CSMODE_UPDATE;
				$monitor_id = \Monitors::save($params);
				$new_monitor = \Monitors::get(['id' => $params['id']]);
				\Logs::update_log(\Monitors::LOGS_OBJECT, $params['id'], $old_monitor, $new_monitor,[
					'_save_fields' => ['id', 'title'],
				]);
				$monitor = \Monitors::get(['id' => $monitor_id]);
				if (!$monitor) {
					$this->error = \T::Monitor_Edit_MonitorNotFound();
					break;
				}
				foreach ($update_jobs as $worker_id=>$status) {
					if ($status < 0) {
						$old_job = \MonitoringJobs::get([
							'monitor_id' => $params['id'],
							'worker_id' => $worker_id,
						]);
						if (isset($old_job['id']) && $old_job['id']) {
							\MonitoringJobs::delete($old_job['id']);
							$log_id = \Logs::delete_log(\MonitoringJobs::LOGS_OBJECT, $old_job['id'], $old_job);
							\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $params['id']);
							\Logs::add_tag($log_id, \Workers::LOGS_OBJECT, $worker_id);
						}
					} else {
						$job = [
							'monitor_id' => $params['id'],
							'worker_id' => $worker_id,
							'create_time' => time(),
							'update_time' => time(),
						];
						$job['id'] = \MonitoringJobs::save($job);
						$log_id = \Logs::create_log(\MonitoringJobs::LOGS_OBJECT, $job['id'],$job);
						\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $params['id']);
						\Logs::add_tag($log_id, \Workers::LOGS_OBJECT, $worker_id);
					}
				}

				foreach ($update_notify as $notify_id=>$status) {
					if ($status < 0) {
						$old_notify = \MonitoringNotify::get([
							'monitor_id' => $params['id'],
							'notify_id' => $notify_id,
						]);
						if (isset($old_notify['id']) && $old_notify['id']) {
							\MonitoringNotify::delete($old_notify['id']);
							$log_id = \Logs::delete_log(\MonitoringNotify::LOGS_OBJECT, $old_notify['id'], $old_notify);
							\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $params['id']);
							\Logs::add_tag($log_id, \Notify::LOGS_OBJECT, $notify_id);
						}
					} else {
						$notify = [
							'monitor_id' => $params['id'],
							'notify_id' => $notify_id,
							'create_time' => time(),
							'update_time' => time(),
						];
						$notify['id'] = \MonitoringNotify::save($notify);
						$log_id = \Logs::create_log(\MonitoringNotify::LOGS_OBJECT, $notify['id'], $notify);
						\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $params['id']);
						\Logs::add_tag($log_id, \Notify::LOGS_OBJECT, $notify_id);
					}
				}
				\Api\V2\Relations::applyMonitorTags(intval($params['id']), $update_tags);
			} else {
				// Create
				$params['response_code'] = $params['response_code']??'';
				$params['request_headers'] = $params['request_headers'] ?? '';
				$params['external_log'] = $params['external_log'] ?? '';
				$params['_mode'] = \DB\Common::CSMODE_INSERT;
				$monitor_id = \Monitors::save($params);
				$monitor = \Monitors::get(['id' => $monitor_id]);
				$log_id = \Logs::create_log(\Monitors::LOGS_OBJECT, $monitor_id, $monitor);
				if (!$monitor) {
					$this->error = \T::Monitor_Edit_MonitorNotFound();
					break;
				}
				foreach ($update_jobs as $worker_id=>$status) {
					$job = [
						'monitor_id' => $monitor_id,
						'worker_id' => $worker_id,
						'create_time' => time(),
						'update_time' => time(),
					];
					$job['id'] = \MonitoringJobs::save($job);
					$log_id = \Logs::create_log(\MonitoringJobs::LOGS_OBJECT, $job['id'], $job);
					\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $monitor_id);
					\Logs::add_tag($log_id, \Workers::LOGS_OBJECT, $worker_id);
				}

				foreach ($update_notify as $notify_id=>$status) {
					$notify = [
						'monitor_id' => $monitor_id,
						'notify_id' => $notify_id,
						'create_time' => time(),
						'update_time' => time(),
					];
					$notify['id'] = \MonitoringNotify::save($notify);
					$log_id = \Logs::create_log(\MonitoringNotify::LOGS_OBJECT, $notify['id'], $notify);
					\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $monitor_id);
					\Logs::add_tag($log_id, \Notify::LOGS_OBJECT, $notify_id);
				}
				\Api\V2\Relations::applyMonitorTags(intval($monitor_id), $update_tags);

				if (!\Sessions::in_group(\Groups::ADMIN_GROUP_ID, intval(\Sessions::currentUser()['id']))) {
					$permissions = \Monitors::permissions_hash();
					foreach($permissions as $permission => $_) {
						$object_permission = [
							'object' => 'user',
							'object_id' => intval(\Sessions::currentUser()['id']),
							'subject' => $permission,
							'subject_id' => $monitor_id,
							READ => 1,
							WRITE => 1,
							DELETE => 1,
							ACCESS_READ => 1,
							ACCESS_WRITE => 1,
							ACCESS_CHANGE => 1,
							'create_time' => time(),
							'update_time' => time(),
							'_mode' => \DB\Common::CSMODE_INSERT,
						];
						$object_permission['id'] = \ObjectPermissions::save($object_permission);
						$log_id = \Logs::create_log(\ObjectPermissions::LOGS_OBJECT, $object_permission['id'], $object_permission);
						\Logs::add_tag($log_id, \Monitors::LOGS_OBJECT, $monitor_id);
					}
				}
			}
			if ($monitor_id) {
				$monitor = \Monitors::get(['id' => $monitor_id]);
				if (intval($monitor['type']) == \Monitors::TYPE_EXTERNAL) {
					\ExternalMonitors::clearRealJobs(intval($monitor_id));
					\ExternalMonitors::ensureVirtualJob(intval($monitor_id));
				} else {
					\ExternalMonitors::removeVirtualJob(intval($monitor_id));
				}
				if (\Monitors::is_server_type(intval($monitor['type']))) {
					\ServerAgent::clearRealJobs(intval($monitor_id));
					\ServerAgent::ensureVirtualJob(intval($monitor_id));
				} else {
					\ServerAgent::removeVirtualJob(intval($monitor_id));
				}
				if ($monitor['type'] == \Monitors::TYPE_FOLDER && !$old_monitor) {
					common_redirect('/admin/monitors/'.$monitor['id'].'/');
				} elseif (intval($monitor['type']) == \Monitors::TYPE_EXTERNAL) {
					// Stay on edit page so callback URLs are visible right after create.
					common_redirect('/admin/monitors/'.$monitor['parent_id'].'/edit/'.$monitor_id.'/');
				} else {
					common_redirect('/admin/monitors/'.$monitor['parent_id'].'/');
				}
				// common_redirect('/admin/monitors/'.$this->parent_id.'/edit/' . $monitor_id . '/');
			} else {
				common_redirect('/admin/monitors/'.$this->parent_id.'/');
			}
		} while(false);
		foreach($data as $key => $value) {
			$this->monitor[$key] = $value;
		}
	}

	private function check_permissions() {
		if ($this->monitor_id) {
			$this->monitor = \Monitors::get(['id' => $this->monitor_id]);
			if (!$this->monitor) {
				common_redirect('/admin/monitors/'.$this->parent_id.'/');
			}
			$this->can_read = \Sessions::checkPermission(\Monitors::PERMISSION_ACCESS, $this->monitor_id, READ);
			if (!$this->can_read) {
				e403();
			}
			$this->can_write = \Sessions::checkPermission(\Monitors::PERMISSION_ACCESS, $this->monitor_id, WRITE);
		} else {
			$this->can_create = \Sessions::checkPermission(\Monitors::PERMISSION_CREATE, 0, WRITE);
			if (!$this->can_create) {
				e403();
			}
		}
	}

	private function get_data() {
		if (!isset($this->monitor['id'])) $this->monitor['id'] = '';

		if ($this->monitor['id']) {
			$this->monitor['create_date'] = (
				isset($this->monitor['create_time']) && $this->monitor['create_time'] > 0 ?
				\UserTime::format(intval($this->monitor['create_time'])) : ''
			);
			$this->monitor['update_date'] = (
				isset($this->monitor['update_time']) && $this->monitor['update_time'] > 0 ?
				\UserTime::format(intval($this->monitor['update_time'])) : ''
			);
			if (intval($this->monitor['type'] ?? 0) == \Monitors::TYPE_EXTERNAL) {
				if (trim(strval($this->monitor['external_hash'] ?? '')) === '') {
					$hash = \ExternalMonitors::generateHash();
					\Monitors::save([
						'id' => intval($this->monitor['id']),
						'external_hash' => $hash,
						'external_status' => \ExternalMonitors::STATUS_UNSET,
						'repeat_seconds' => 60,
						'timeout' => 60,
						'update_time' => time(),
						'_mode' => \DB\Common::CSMODE_UPDATE,
					]);
					$this->monitor['external_hash'] = $hash;
					$this->monitor['external_status'] = \ExternalMonitors::STATUS_UNSET;
				}
				\ExternalMonitors::ensureVirtualJob(intval($this->monitor['id']));
			}
			$this->monitor['workers'] = [];
			$jobs = \MonitoringJobs::data(['monitor_id' => $this->monitor['id']], false, '`worker_id`');
			if ($jobs) {
				foreach($jobs as $v) {
					$this->monitor['workers'][$v['worker_id']] = true;
				}
			}
			$this->monitor['notify'] = [];
			$notify = \MonitoringNotify::data(['monitor_id' => $this->monitor['id']], false, '`notify_id`');
			if ($notify) {
				foreach($notify as $v) {
					$this->monitor['notify'][$v['notify_id']] = true;
				}
			}
			$this->monitor['tags'] = [];
			foreach (\MonitoringMonitorTags::tagIdsForMonitor(intval($this->monitor['id'])) as $tid) {
				$this->monitor['tags'][$tid] = true;
			}
			$this->monitor['badge_enabled'] ??= 0;
			$parentForInherit = intval($this->monitor['parent_id'] ?? $this->parent_id);
			// Show workers/notifies enabled on ancestor folders as checked (locked later).
			// Server-agent monitors never inherit workers from folders.
			if (\MonitoringJobs::monitorInheritsFolderWorkers(intval($this->monitor['type'] ?? 0))) {
				$inherited_workers = \MonitoringJobs::getInheritedWorkerIds($parentForInherit);
				foreach ($inherited_workers as $worker_id => $_) {
					$this->monitor['workers'][$worker_id] = true;
				}
			}
			$inherited_notify = \MonitoringNotify::getInheritedNotifyIds($parentForInherit);
			foreach ($inherited_notify as $notify_id => $_) {
				$this->monitor['notify'][$notify_id] = true;
			}
			if (isset($this->monitor['response_code']) && !is_array($this->monitor['response_code'])) {
				$this->monitor['response_code'] = explode(',', $this->monitor['response_code']??'');
			}
			if (!isset($this->monitor['ssl_cert_expire_alert_days']) || !is_array($this->monitor['ssl_cert_expire_alert_days'])) {
				$this->monitor['ssl_cert_expire_alert_days'] = \Monitors::parse_ssl_cert_expire_alert_days(
					is_string($this->monitor['ssl_cert_expire_alert_days'] ?? null)
						? $this->monitor['ssl_cert_expire_alert_days']
						: null
				);
			}
			if (!isset($this->monitor['domain_expire_alert_days']) || !is_array($this->monitor['domain_expire_alert_days'])) {
				$this->monitor['domain_expire_alert_days'] = \Monitors::parse_domain_expire_alert_days(
					is_string($this->monitor['domain_expire_alert_days'] ?? null)
						? $this->monitor['domain_expire_alert_days']
						: null
				);
			}

		} else {
			$this->monitor['status'] ??= \Monitors::STATUS_ENABLED;
			$this->monitor['api_enabled'] ??= 0;
			$this->monitor['badge_enabled'] ??= 0;
			$this->monitor['tags'] ??= [];
			$this->monitor['api_description_ru'] ??= '';
			$this->monitor['api_description_en'] ??= '';
			$this->monitor['type'] ??= \Monitors::TYPE_FOLDER;
			$this->monitor['method'] ??= 'GET';
			$this->monitor['url'] ??= 'https://';
			$this->monitor['timeout'] ??= 15;
			$this->monitor['max_redirects'] ??= 10;
			$this->monitor['send_repeat_minute'] ??= 15;
			$this->monitor['alert_fail_mode'] ??= \Monitors::ALERT_FAIL_MODE_MAJORITY;
			$this->monitor['alert_confirm_count'] ??= \Monitors::ALERT_CONFIRM_COUNT_MIN;
			$this->monitor['repeat_seconds'] ??= 60;
			$this->monitor['ssl_verify'] ??= 1;
			$this->monitor['ssl_verify_host'] ??= 1;
			$this->monitor['ssl_cert_expire_alert'] ??= 1;
			$this->monitor['ssl_cert_expire_alert_days'] ??= \Monitors::ssl_cert_expire_alert_days_list();
			$this->monitor['proxy_type'] ??= 0;
			$this->monitor['workers'] ??= [];
			$this->monitor['notify'] ??= [];
			$this->monitor['docker'] ??= 0;
			$this->monitor['container'] ??= '';
			$this->monitor['server'] ??= 0;
			$this->monitor['response_code'] ??= [2];
			$this->monitor['parent_id'] ??= $this->parent_id;
			// Create form: show inherited workers/notifies from the target parent folder.
			// Server-agent types never inherit workers (field is hidden for those types).
			$parentForInherit = intval($this->monitor['parent_id']);
			if (\MonitoringJobs::monitorInheritsFolderWorkers(intval($this->monitor['type'] ?? 0))) {
				$inherited_workers = \MonitoringJobs::getInheritedWorkerIds($parentForInherit);
				foreach ($inherited_workers as $worker_id => $_) {
					$this->monitor['workers'][$worker_id] = true;
				}
			}
			$inherited_notify = \MonitoringNotify::getInheritedNotifyIds($parentForInherit);
			foreach ($inherited_notify as $notify_id => $_) {
				$this->monitor['notify'][$notify_id] = true;
			}
			$this->monitor['signature_id'] ??= 0;
			$this->monitor['notify_success_text'] ??= '';
			$this->monitor['notify_fail_text'] ??= '';
			$this->monitor['value'] ??= 80;
			$this->monitor['request_headers'] ??= '';
			$this->monitor['json_path'] ??= '';
			$this->monitor['json_expected_value'] ??= 'true';
			$this->monitor['json_expected_type'] ??= 'bool';
			$this->monitor['domain_expire_alert_days'] ??= \Monitors::domain_expire_alert_days_list();
			$this->monitor['dns_record_type'] ??= 'A';
			$this->monitor['dns_resolver'] ??= '';
			$this->monitor['dns_transport'] ??= 'auto';
			$this->monitor['dns_doh_url'] ??= '';
			$this->monitor['dns_match_mode'] ??= 'exact_set';
			$this->monitor['dns_expected'] ??= '';
		}

		$parentForInherit = intval($this->monitor['parent_id'] ?? $this->parent_id);
		$inherited_workers = [];
		if (\MonitoringJobs::monitorInheritsFolderWorkers(intval($this->monitor['type'] ?? 0))) {
			$inherited_workers = \MonitoringJobs::getInheritedWorkerIds($parentForInherit);
		}
		$inherited_workers_label = htmlspecialchars(\T::Monitor_Edit_WorkersInherited());
		$this->workers_hash = [];
		$data = \Workers::data(false, ' ORDER BY `title` ASC', '`id`, `title`');
		if ($data) {
			foreach($data as $v) {
				$can_access = \Sessions::checkPermission(\Workers::PERMISSION_ACCESS, $v['id'], READ);
				$is_inherited = isset($inherited_workers[$v['id']]);
				$title = htmlspecialchars($v['title']);
				if ($is_inherited) {
					$title .= ' <span class="text-muted small">('.$inherited_workers_label.')</span>';
				}
				$this->workers_hash[$v['id']] = [
					'title' => $title,
					// Inherited: show checked but locked (disabled input is not submitted).
					'enable' => $can_access && !$is_inherited,
				];
			}
		}

		$this->notify_hash = [];
		$inherited_notify = \MonitoringNotify::getInheritedNotifyIds($parentForInherit);
		$inherited_label = htmlspecialchars(\T::Monitor_Edit_NotifyInherited());
		$data = \Notify::data(false, ' ORDER BY `title` ASC', '`id`, `title`');
		if ($data) {
			foreach($data as $v) {
				$can_access = \Sessions::checkPermission(\Notify::PERMISSION_ACCESS, $v['id'], READ);
				$is_inherited = isset($inherited_notify[$v['id']]);
				$title = htmlspecialchars($v['title']);
				if ($is_inherited) {
					$title .= ' <span class="text-muted small">('.$inherited_label.')</span>';
				}
				$this->notify_hash[$v['id']] = [
					'title' => $title,
					// Inherited: show checked but locked (disabled input is not submitted).
					'enable' => $can_access && !$is_inherited,
				];
			}
		}

		$this->tags_hash = [];
		foreach (\MonitorTags::readable_hash() as $tid => $title) {
			$this->tags_hash[$tid] = [
				'title' => htmlspecialchars($title),
				'enable' => true,
			];
		}
	}

	private function get_breadcrumb() {
		$data_hash = \Monitors::get_hash();
		$folders = [];
		$parent_id = $this->parent_id;
		while(true && $parent_id) {
			$folders[] = [
				'id' => $data_hash[$parent_id]['id'],
				'title' => $data_hash[$parent_id]['title'],
			];
			if (!$data_hash[$parent_id]['parent_id']) break;
			$parent_id = $data_hash[$parent_id]['parent_id'];

		}
		$folders[] = [
			'id' => 0,
			'title' => \T::Monitor_Table_Root(),
		];
		$this->breadcrumb = array_reverse($folders);
	}

	private function print_header() {
		?>
		<?php \Ui::print_section_title('bi bi-question-octagon', \T::Monitor_PageTitle()); ?>
		<div class="clearfix"></div>
		<?php
	}

	private function print_breadcrumb() {
		?>
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<?php
				$last_index = count($this->breadcrumb) - 1;
				// if ($last_index > 0) {
					foreach($this->breadcrumb as $k=>$item) {
						echo '<li class="breadcrumb-item'.($k == $last_index ? ' active" aria-current="page':'').'"><a href="/admin/monitors/'.($item['id'] ? $item['id'].'/':'').'">'.htmlspecialchars($item['title']).'</a></li>';
					}
				// }
				?>
			</ol>
		</nav>
		<?php
	}
	private function print_forms() {
		?>
		<div class="row d-flex justify-content-center">
			<div class="card bg-transparent col-xl-10 p-4 mt-2 mb-3">
				<div class="card-header bg-transparent"><h3>
					<?php
					if ($this->monitor['id']) {
						echo \T::Monitor_Edit_EditTitle(htmlspecialchars($this->monitor['title'] ?? '', ENT_QUOTES, 'UTF-8'), $this->monitor['id']);
					} else {
						echo \T::Monitor_Edit_CreateTitle();
					}
					?>
				</h3></div>
				<form class="card-body needs-validation" method="post" novalidate>
					<?= \Csrf::field(); ?>
					<input type="hidden" name="id" value="<?=$this->monitor['id'];?>"/>
					<?php
					echo $this->template->html_input("title", htmlspecialchars($this->monitor['title'] ?? '', ENT_QUOTES, 'UTF-8'), \T::Monitor_Edit_Title(), true, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('type', \Monitors::type_hash(), $this->monitor['type']??0, \T::Monitor_Edit_Type(), true,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("status", intval($this->monitor['status']??0), \T::Monitor_Edit_Status(), false,[
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("api_enabled", intval($this->monitor['api_enabled']??0), \T::Monitor_Edit_ApiEnabled(), false,[
						'readonly' => !($this->can_write || $this->can_create),
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_DOCKER.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_EXTERNAL.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS,
					]);
					echo $this->template->html_switch("badge_enabled", intval($this->monitor['badge_enabled']??0), \T::Monitor_Edit_BadgeEnabled(), false,[
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$badgeUrl = '';
					if (!empty($this->monitor['id']) && intval($this->monitor['badge_enabled'] ?? 0) === 1) {
						$badgeUrl = \BadgeSvg::badgeUrl(strval($this->monitor['badge_hash'] ?? ''));
					}
					if ($badgeUrl !== '') {
						$copy_btn = '<button class="btn btn-outline-secondary copy-external-url" type="button" tabindex="-1" title="Copy"><i class="bi bi-clipboard"></i></button>';
						echo '<div class="badge-url-dependence mb-2">';
						echo '<p class="text-muted small mb-1">'.\T::Monitor_Edit_BadgeUrlHint().'</p>';
						echo $this->template->html_input("badge_url", htmlspecialchars($badgeUrl, ENT_QUOTES, 'UTF-8'), \T::Monitor_Edit_BadgeUrl(), false, [
							'type' => 'textarea',
							'rows' => '2',
							'class1' => 'col-12',
							'class2' => 'col-12',
							'readonly' => true,
							'add_after' => $copy_btn,
						]);
						echo '<p class="text-muted small">Markdown: <code>![status]('.$badgeUrl.')</code></p>';
						echo '</div>';
					}
					$api_description_class = 'api-description-dependence';
					echo $this->template->html_input("api_description_ru", htmlspecialchars(strval($this->monitor['api_description_ru']??''), ENT_QUOTES, 'UTF-8'), \T::Monitor_Edit_ApiDescriptionRu(), false, [
						'type' => 'textarea',
						'rows' => '4',
						'cols' => '60',
						'global-class' => $api_description_class,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("api_description_en", htmlspecialchars(strval($this->monitor['api_description_en']??''), ENT_QUOTES, 'UTF-8'), \T::Monitor_Edit_ApiDescriptionEn(), false, [
						'type' => 'textarea',
						'rows' => '4',
						'cols' => '60',
						'global-class' => $api_description_class,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);

					echo $this->template->html_input("url", $this->monitor['url']??'https://', \T::Monitor_Edit_Url(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_HTTP_KEYWORD.' type-'.\Monitors::TYPE_WEBSOCKET,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					$external_urls = \ExternalMonitors::urlsForMonitor($this->monitor ?? []);
					if (!empty($this->monitor['id']) && !empty($external_urls['ok'])) {
						echo '<div class="type-dependence type-'.\Monitors::TYPE_EXTERNAL.' mb-3">';
						echo '<p class="text-muted">'.\T::Monitor_Edit_ExternalUrlsHint().'</p>';
						$copy_btn = '<button class="btn btn-outline-secondary copy-external-url" type="button" tabindex="-1" title="Copy"><i class="bi bi-clipboard"></i></button>';
						echo $this->template->html_input("external_ok_url", htmlspecialchars($external_urls['ok'], ENT_QUOTES, 'UTF-8'), \T::Monitor_Edit_ExternalOkUrl(), false, [
							'type' => 'textarea',
							'rows' => '3',
							'class1' => 'col-12',
							'class2' => 'col-12',
							'readonly' => true,
							'add_after' => $copy_btn,
						]);
						echo $this->template->html_input("external_fail_url", htmlspecialchars($external_urls['fail'], ENT_QUOTES, 'UTF-8'), \T::Monitor_Edit_ExternalFailUrl(), false, [
							'type' => 'textarea',
							'rows' => '3',
							'class1' => 'col-12',
							'class2' => 'col-12',
							'readonly' => true,
							'add_after' => $copy_btn,
						]);
						echo '</div>';
					}

					echo $this->template?->html_select('docker', \Dockers::subject_hash(), $this->monitor['docker']??0, \T::Monitor_Edit_Docker(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DOCKER,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					echo $this->template?->html_select('container', [], $this->monitor['container']??'', \T::Monitor_Edit_Container(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DOCKER,
						'readonly' => !($this->can_write || $this->can_create),
						'with-undefined' => true,
						'global-id' => 'container-div',
					]);

					$server_type_class = 'type-dependence';
					foreach (\Monitors::server_types() as $st) {
						$server_type_class .= ' type-'.$st;
					}
					echo $this->template?->html_select('server', \Servers::options_hash_for_user(), $this->monitor['server']??0, \T::Monitor_Edit_Server(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $server_type_class,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					$disk_mount_options = ['' => \T::Monitor_Edit_DiskMountMax()];
					echo $this->template?->html_select('disk_mount', $disk_mount_options, $this->monitor['container']??'', \T::Monitor_Edit_DiskMount(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_DISK,
						'readonly' => !($this->can_write || $this->can_create),
						'global-id' => 'server-disk-div',
					]);

					echo $this->template?->html_select('temp_sensor', ['' => \T::Monitor_Edit_TempSensorMax()], $this->monitor['container']??'', \T::Monitor_Edit_TempSensor(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_TEMP,
						'readonly' => !($this->can_write || $this->can_create),
						'global-id' => 'server-temp-div',
					]);

					$agent_container_types = 'type-dependence type-'.\Monitors::TYPE_SERVER_CONTAINER
						.' type-'.\Monitors::TYPE_SERVER_CONTAINER_CPU
						.' type-'.\Monitors::TYPE_SERVER_CONTAINER_MEMORY;
					echo $this->template?->html_select('agent_container', [], $this->monitor['container']??'', \T::Monitor_Edit_AgentContainer(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $agent_container_types,
						'readonly' => !($this->can_write || $this->can_create),
						'with-undefined' => true,
						'global-id' => 'server-container-div',
					]);

					$systemd_types = 'type-dependence type-'.\Monitors::TYPE_SERVER_SYSTEMD
						.' type-'.\Monitors::TYPE_SERVER_SYSTEMD_CPU
						.' type-'.\Monitors::TYPE_SERVER_SYSTEMD_MEMORY;
					echo $this->template?->html_select('systemd_unit', [], $this->monitor['container']??'', \T::Monitor_Edit_SystemdUnit(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $systemd_types,
						'readonly' => !($this->can_write || $this->can_create),
						'with-undefined' => true,
						'global-id' => 'server-systemd-div',
					]);

					echo $this->template->html_input("host", $this->monitor['host']??'', \T::Monitor_Edit_Host(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_SMTP.' type-'.\Monitors::TYPE_NTP.' type-'.\Monitors::TYPE_MYSQL.' type-'.\Monitors::TYPE_POSTGRES.' type-'.\Monitors::TYPE_REDIS.' type-'.\Monitors::TYPE_MONGODB.' type-'.\Monitors::TYPE_SFTP.' type-'.\Monitors::TYPE_SNMP.' type-'.\Monitors::TYPE_RADIUS.' type-'.\Monitors::TYPE_MQTT.' type-'.\Monitors::TYPE_RABBITMQ,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("host", $this->monitor['host']??'', \T::Monitor_Edit_Domain(), false, [
						'id' => 'host_domain',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DOMAIN,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("host", $this->monitor['host']??'', \T::Monitor_Edit_DnsName(), false, [
						'id' => 'host_dns',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
						'placeholder' => 'example.com',
					]);

					echo $this->template->html_input("port", $this->monitor['port']??'', \T::Monitor_Edit_Port(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_SERVER_PORT.' type-'.\Monitors::TYPE_SMTP.' type-'.\Monitors::TYPE_NTP.' type-'.\Monitors::TYPE_MYSQL.' type-'.\Monitors::TYPE_POSTGRES.' type-'.\Monitors::TYPE_REDIS.' type-'.\Monitors::TYPE_MONGODB.' type-'.\Monitors::TYPE_SFTP.' type-'.\Monitors::TYPE_SNMP.' type-'.\Monitors::TYPE_RADIUS.' type-'.\Monitors::TYPE_MQTT.' type-'.\Monitors::TYPE_RABBITMQ,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					echo $this->template?->html_select('port_protocol', \Monitors::port_protocol_hash(), $this->monitor['port_protocol']??'tcp', \T::Monitor_Edit_PortProtocol(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_PORT,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					$curType = intval($this->monitor['type'] ?? -1);
					$offlineDefault = ($curType === \Monitors::TYPE_SERVER_OFFLINE)
						? strval($this->monitor['value'] ?? '3')
						: '3';
					$pctTypes = [
						\Monitors::TYPE_SERVER_CPU, \Monitors::TYPE_SERVER_MEMORY, \Monitors::TYPE_SERVER_DISK,
						\Monitors::TYPE_EXPORTER_DISK, \Monitors::TYPE_EXPORTER_MEMORY, \Monitors::TYPE_EXPORTER_CPU,
						\Monitors::TYPE_SERVER_CONTAINER_CPU, \Monitors::TYPE_SERVER_CONTAINER_MEMORY,
						\Monitors::TYPE_SERVER_SYSTEMD_CPU,
					];
					$pctDefault = in_array($curType, $pctTypes, true)
						? strval($this->monitor['value'] ?? '80')
						: '90';
					$netDefault = \Monitors::is_server_net_type($curType)
						? strval($this->monitor['value'] ?? '100')
						: '100';
					$tempDefault = ($curType === \Monitors::TYPE_SERVER_TEMP)
						? strval($this->monitor['value'] ?? '80')
						: '80';
					$uptimeDefault = ($curType === \Monitors::TYPE_SERVER_UPTIME)
						? strval($this->monitor['value'] ?? '5')
						: '5';
					$memMbDefault = ($curType === \Monitors::TYPE_SERVER_SYSTEMD_MEMORY)
						? strval($this->monitor['value'] ?? '512')
						: '512';
					echo $this->template->html_input("value", $offlineDefault, \T::Monitor_Edit_OfflineMinutes(), false, [
						'id' => 'value_offline',
						'type' => 'number',
						'min' => '1',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_OFFLINE,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("value", $uptimeDefault, \T::Monitor_Edit_UptimeMinutes(), false, [
						'id' => 'value_uptime',
						'type' => 'number',
						'min' => '1',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_UPTIME,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("value", $tempDefault, \T::Monitor_Edit_TempThreshold(), false, [
						'id' => 'value_temp',
						'type' => 'number',
						'min' => '1',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_TEMP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$pctClass = 'type-dependence type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU
						.' type-'.\Monitors::TYPE_SERVER_CPU.' type-'.\Monitors::TYPE_SERVER_MEMORY.' type-'.\Monitors::TYPE_SERVER_DISK
						.' type-'.\Monitors::TYPE_SERVER_CONTAINER_CPU.' type-'.\Monitors::TYPE_SERVER_CONTAINER_MEMORY
						.' type-'.\Monitors::TYPE_SERVER_SYSTEMD_CPU;
					echo $this->template->html_input("value", $pctDefault, \T::Monitor_Edit_Value(), false, [
						'id' => 'value_pct',
						'type' => 'number',
						'min' => '1',
						'max' => '100',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $pctClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("value", $memMbDefault, \T::Monitor_Edit_MemoryMB(), false, [
						'id' => 'value_mem_mb',
						'type' => 'number',
						'min' => '1',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_SYSTEMD_MEMORY,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("value", $netDefault, \T::Monitor_Edit_ValueMbps(), false, [
						'id' => 'value_net',
						'type' => 'number',
						'min' => '1',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SERVER_NET_RX.' type-'.\Monitors::TYPE_SERVER_NET_TX,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					echo $this->template->html_params("workers[]", $this->workers_hash, $this->monitor['workers']??[], \T::Monitor_Edit_Workers(),false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_FOLDER.' type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					echo $this->template->html_params("notify[]", $this->notify_hash, $this->monitor['notify']??[], \T::Monitor_Edit_Notify(),false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_params("tags[]", $this->tags_hash, $this->monitor['tags']??[], \T::Monitor_Edit_Tags(),false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);

					$httpTypeClass = 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_HTTP_KEYWORD.' type-'.\Monitors::TYPE_WEBSOCKET;
					echo $this->template?->html_select('method', \Monitors::HTTP_methods(), $this->monitor['method']??'', \T::Monitor_Edit_Method(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("timeout", $this->monitor['timeout']??0, \T::Monitor_Edit_Timeout(), false, [
						'type' => 'number',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("repeat_seconds", $this->monitor['repeat_seconds']??0, \T::Monitor_Edit_RepeatSeconds(), false, [
						'type' => 'number',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("max_redirects", $this->monitor['max_redirects']??0, \T::Monitor_Edit_MaxRedirects(), false, [
						'type' => 'number',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$send_repeat_type_class = 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_DOCKER.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_EXTERNAL.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS;
					foreach (\Monitors::server_types() as $st) {
						$send_repeat_type_class .= ' type-'.$st;
					}
					echo $this->template->html_input("send_repeat_minute", $this->monitor['send_repeat_minute']??0, \T::Monitor_Edit_SendRepeatMinute(), false, [
						'type' => 'number',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $send_repeat_type_class,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('alert_fail_mode', \Monitors::alert_fail_mode_hash(), intval($this->monitor['alert_fail_mode']??\Monitors::ALERT_FAIL_MODE_MAJORITY), \T::Monitor_Edit_AlertFailMode(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_DOCKER.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("alert_confirm_count", intval($this->monitor['alert_confirm_count']??\Monitors::ALERT_CONFIRM_COUNT_MIN), \T::Monitor_Edit_AlertConfirmCount(), false, [
						'type' => 'number',
						'min' => \Monitors::ALERT_CONFIRM_COUNT_MIN,
						'max' => \Monitors::ALERT_CONFIRM_COUNT_MAX,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $send_repeat_type_class,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo '<div class="mb-3 row '.$send_repeat_type_class.'"><div class="col-xs-12 col-sm-12 col-md-3"></div><div class="col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6"><p class="form-text text-muted mb-0">'.\T::Monitor_Edit_AlertConfirmCountHint().'</p></div></div>';
					echo $this->template?->html_select('response_code[]', \Monitors::response_code_hash(), $this->monitor['response_code']??[], \T::Monitor_Edit_ResponseCode(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'multiple' => 'multiple',
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("ssl_verify", intval($this->monitor['ssl_verify']??0), \T::Monitor_Edit_SSLVerify(), false,[
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("ssl_verify_host", intval($this->monitor['ssl_verify_host']??0), \T::Monitor_Edit_SSLVerifyHost(), false,[
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("ssl_cert_expire_alert", intval($this->monitor['ssl_cert_expire_alert']??0), \T::Monitor_Edit_SSLCertExpireAlert(), false,[
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('ssl_cert_expire_alert_days[]', \Monitors::ssl_cert_expire_alert_days_hash(), $this->monitor['ssl_cert_expire_alert_days']??[], \T::Monitor_Edit_SSLCertExpireAlertDays(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'multiple' => 'multiple',
						'global-class' => $httpTypeClass.' ssl-alert-days-dependence',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('domain_expire_alert_days[]', \Monitors::domain_expire_alert_days_hash(), $this->monitor['domain_expire_alert_days']??[], \T::Monitor_Edit_DomainExpireAlertDays(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'multiple' => 'multiple',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DOMAIN,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('dns_record_type', \Monitors::dns_record_type_hash(), $this->monitor['dns_record_type']??'A', \T::Monitor_Edit_DnsRecordType(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('dns_transport', \Monitors::dns_transport_hash(), $this->monitor['dns_transport']??'auto', \T::Monitor_Edit_DnsTransport(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$resolver_presets = ['' => '—'] + \Monitors::dns_resolver_presets();
					echo $this->template?->html_select('dns_resolver_preset', $resolver_presets, '', \T::Monitor_Edit_DnsResolverPreset(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS.' dns-resolver-dependence',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("dns_resolver", $this->monitor['dns_resolver']??'', \T::Monitor_Edit_DnsResolver(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS.' dns-resolver-dependence',
						'readonly' => !($this->can_write || $this->can_create),
						'placeholder' => '8.8.8.8 / 2001:4860:4860::8888',
					]);
					$dns_port_default = intval($this->monitor['port'] ?? 0);
					if ($dns_port_default < 1) {
						$dns_port_default = (($this->monitor['dns_transport'] ?? 'auto') === 'dot') ? 853 : 53;
					}
					echo $this->template->html_input("port", strval($dns_port_default), \T::Monitor_Edit_DnsResolverPort(), false, [
						'id' => 'port_dns',
						'type' => 'number',
						'min' => '1',
						'max' => '65535',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS.' dns-resolver-dependence',
						'readonly' => !($this->can_write || $this->can_create),
						'placeholder' => '53',
					]);
					$doh_presets = ['' => '—'] + \Monitors::dns_doh_presets();
					echo $this->template?->html_select('dns_doh_preset', $doh_presets, '', \T::Monitor_Edit_DnsDohPreset(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS.' dns-doh-dependence',
						'readonly' => !($this->can_write || $this->can_create),
						'global-id' => 'dns-doh-preset-div',
					]);
					echo $this->template->html_input("dns_doh_url", $this->monitor['dns_doh_url']??'', \T::Monitor_Edit_DnsDohUrl(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS.' dns-doh-dependence',
						'readonly' => !($this->can_write || $this->can_create),
						'placeholder' => 'https://dns.google/dns-query',
						'global-id' => 'dns-doh-url-div',
					]);
					echo $this->template?->html_select('dns_match_mode', \Monitors::dns_match_mode_hash(), $this->monitor['dns_match_mode']??'exact_set', \T::Monitor_Edit_DnsMatchMode(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("dns_expected", $this->monitor['dns_expected']??'', \T::Monitor_Edit_DnsExpected(), false, [
						'type' => 'textarea',
						'rows' => '4',
						'cols' => '60',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_DNS,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo '<div class="mb-3 row type-dependence type-'.\Monitors::TYPE_DNS.'"><div class="col-xs-12 col-sm-12 col-md-3"></div><div class="col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6"><p class="form-text text-muted mb-0">'.\T::Monitor_Edit_DnsExpectedHint().'</p></div></div>';
					echo $this->template->html_input("request_headers", $this->monitor['request_headers']??'', \T::Monitor_Edit_RequestHeaders(), false, [
						'type' => 'textarea',
						'rows' => '4',
						'cols' => '60',
						'global-class' => $httpTypeClass,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("request_body", $this->monitor['request_body']??'', \T::Monitor_Edit_RequestBody(), false, [
						'type' => 'textarea',
						'rows' => '6',
						'cols' => '60',
						'global-class' => $httpTypeClass.' http-body-dependence',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('http_body_encoding', \Monitors::http_body_encoding_hash(), $this->monitor['http_body_encoding']??'json', \T::Monitor_Edit_HttpBodyEncoding(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' http-body-dependence',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('auth_method', \Monitors::auth_method_hash(), $this->monitor['auth_method']??'none', \T::Monitor_Edit_AuthMethod(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$credTypeClass = $httpTypeClass.' type-'.\Monitors::TYPE_MYSQL.' type-'.\Monitors::TYPE_POSTGRES.' type-'.\Monitors::TYPE_REDIS.' type-'.\Monitors::TYPE_MONGODB.' type-'.\Monitors::TYPE_SFTP.' type-'.\Monitors::TYPE_RADIUS.' type-'.\Monitors::TYPE_MQTT.' type-'.\Monitors::TYPE_RABBITMQ;
					echo $this->template->html_input("basic_auth_user", $this->monitor['basic_auth_user']??'', \T::Monitor_Edit_BasicAuthUser(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $credTypeClass.' auth-dependence auth-basic',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("basic_auth_pass", $this->monitor['basic_auth_pass']??'', \T::Monitor_Edit_BasicAuthPass(), false, [
						'type' => 'password',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $credTypeClass.' auth-dependence auth-basic',
						'readonly' => !($this->can_write || $this->can_create),
						'autocomplete' => 'new-password',
					]);
					echo $this->template->html_input("bearer_token", $this->monitor['bearer_token']??'', \T::Monitor_Edit_BearerToken(), false, [
						'type' => 'password',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-bearer',
						'readonly' => !($this->can_write || $this->can_create),
						'autocomplete' => 'new-password',
					]);
					echo $this->template->html_input("oauth_token_url", $this->monitor['oauth_token_url']??'', \T::Monitor_Edit_OAuthTokenUrl(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-oauth2_cc',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("oauth_client_id", $this->monitor['oauth_client_id']??'', \T::Monitor_Edit_OAuthClientId(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-oauth2_cc',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("oauth_client_secret", $this->monitor['oauth_client_secret']??'', \T::Monitor_Edit_OAuthClientSecret(), false, [
						'type' => 'password',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-oauth2_cc',
						'readonly' => !($this->can_write || $this->can_create),
						'autocomplete' => 'new-password',
					]);
					echo $this->template->html_input("oauth_scopes", $this->monitor['oauth_scopes']??'', \T::Monitor_Edit_OAuthScopes(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-oauth2_cc',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("oauth_audience", $this->monitor['oauth_audience']??'', \T::Monitor_Edit_OAuthAudience(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-oauth2_cc',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('oauth_auth_method', \Monitors::oauth_auth_method_hash(), $this->monitor['oauth_auth_method']??'client_secret_basic', \T::Monitor_Edit_OAuthAuthMethod(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $httpTypeClass.' auth-dependence auth-oauth2_cc',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("http_tls_ca", $this->monitor['http_tls_ca']??'', \T::Monitor_Edit_HttpTlsCa(), false, [
						'type' => 'textarea',
						'rows' => '3',
						'global-class' => $httpTypeClass.' auth-dependence auth-mtls',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("http_tls_cert", $this->monitor['http_tls_cert']??'', \T::Monitor_Edit_HttpTlsCert(), false, [
						'type' => 'textarea',
						'rows' => '3',
						'global-class' => $httpTypeClass.' auth-dependence auth-mtls',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("http_tls_key", $this->monitor['http_tls_key']??'', \T::Monitor_Edit_HttpTlsKey(), false, [
						'type' => 'textarea',
						'rows' => '3',
						'global-class' => $httpTypeClass.' auth-dependence auth-mtls',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("cache_bust", intval($this->monitor['cache_bust']??0), \T::Monitor_Edit_CacheBust(), false,[
						'global-class' => $httpTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("keyword", $this->monitor['keyword']??'', \T::Monitor_Edit_Keyword(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTP_KEYWORD,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_switch("keyword_invert", intval($this->monitor['keyword_invert']??0), \T::Monitor_Edit_KeywordInvert(), false,[
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTP_KEYWORD,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('smtp_security', \Monitors::smtp_security_hash(), $this->monitor['smtp_security']??'none', \T::Monitor_Edit_SmtpSecurity(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SMTP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("ntp_max_offset_ms", $this->monitor['ntp_max_offset_ms']??5000, \T::Monitor_Edit_NtpMaxOffsetMs(), false, [
						'type' => 'number',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_NTP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$dbTypeClass = 'type-dependence type-'.\Monitors::TYPE_MYSQL.' type-'.\Monitors::TYPE_POSTGRES.' type-'.\Monitors::TYPE_REDIS.' type-'.\Monitors::TYPE_MONGODB;
					echo $this->template->html_input("db_name", $this->monitor['db_name']??'', \T::Monitor_Edit_DbName(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $dbTypeClass,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("db_query", $this->monitor['db_query']??'', \T::Monitor_Edit_DbQuery(), false, [
						'type' => 'textarea',
						'rows' => '3',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_MYSQL.' type-'.\Monitors::TYPE_POSTGRES,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("db_expected", $this->monitor['db_expected']??'', \T::Monitor_Edit_DbExpected(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_MYSQL.' type-'.\Monitors::TYPE_POSTGRES,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("sftp_private_key", $this->monitor['sftp_private_key']??'', \T::Monitor_Edit_HttpTlsKey(), false, [
						'type' => 'textarea',
						'rows' => '3',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SFTP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("sftp_path", $this->monitor['sftp_path']??'', \T::Monitor_Edit_Url(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SFTP,
						'readonly' => !($this->can_write || $this->can_create),
						'placeholder' => '/remote/path',
					]);
					echo $this->template->html_input("snmp_community", $this->monitor['snmp_community']??'public', 'SNMP community', false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SNMP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("snmp_oid", $this->monitor['snmp_oid']??'', 'SNMP OID', false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SNMP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("snmp_expected", $this->monitor['snmp_expected']??'', 'SNMP expected', false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_SNMP,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("radius_secret", $this->monitor['radius_secret']??'', 'RADIUS secret', false, [
						'type' => 'password',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_RADIUS,
						'readonly' => !($this->can_write || $this->can_create),
						'autocomplete' => 'new-password',
					]);
					echo $this->template->html_input("kafka_brokers", $this->monitor['kafka_brokers']??'', 'Kafka brokers', false, [
						'type' => 'textarea',
						'rows' => '3',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_KAFKA_PRODUCER,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("kafka_topic", $this->monitor['kafka_topic']??'', 'Kafka topic', false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_KAFKA_PRODUCER,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("kafka_message", $this->monitor['kafka_message']??'', 'Kafka message', false, [
						'type' => 'textarea',
						'rows' => '3',
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_KAFKA_PRODUCER,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("json_path", $this->monitor['json_path']??'', \T::Monitor_Edit_JSONPath(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTP_JSON,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("json_expected_value", $this->monitor['json_expected_value']??'', \T::Monitor_Edit_JSONExpectedValue(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTP_JSON,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('json_expected_type', [
						'string' => 'string',
						'number' => 'number',
						'bool' => 'bool',
					], $this->monitor['json_expected_type']??'bool', \T::Monitor_Edit_JSONExpectedType(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTP_JSON,
						'readonly' => !($this->can_write || $this->can_create),
					]);

					$signature_type_class = 'type-dependence type-'.\Monitors::TYPE_TCP.' type-'.\Monitors::TYPE_UDP.' type-'.\Monitors::TYPE_PING.' type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_DOCKER.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU.' type-'.\Monitors::TYPE_EXTERNAL.' type-'.\Monitors::TYPE_DOMAIN.' type-'.\Monitors::TYPE_DNS;
					foreach (\Monitors::server_types() as $st) {
						$signature_type_class .= ' type-'.$st;
					}
					$signatures_list = \Signatures::active_list();
					$current_signature_id = intval($this->monitor['signature_id'] ?? 0);
					if ($current_signature_id > 0 && !isset($signatures_list[$current_signature_id])) {
						if (\Sessions::checkPermission(\Signatures::PERMISSION_ACCESS, $current_signature_id, READ)) {
							$current_sig = \Signatures::get(['id' => $current_signature_id]);
							if ($current_sig) {
								$signatures_list[$current_signature_id] = [
									'id' => $current_signature_id,
									'project' => (string)($current_sig['project'] ?? ''),
									'title' => (string)($current_sig['title'] ?? ''),
									'text' => (string)($current_sig['text'] ?? ''),
								];
							} else {
								$current_signature_id = 0;
							}
						} else {
							$current_signature_id = 0;
						}
					}
					$signature_projects = [];
					foreach ($signatures_list as $sig) {
						$project = (string)($sig['project'] ?? '');
						$key = $project === '' ? '__empty__' : $project;
						$signature_projects[$key] = $project !== '' ? $project : \T::Monitor_Edit_SignatureEmptyProject();
					}
					$selected_project = '';
					$selected_project_key = '';
					$selected_text = '';
					if ($current_signature_id > 0 && isset($signatures_list[$current_signature_id])) {
						$selected_project = (string)$signatures_list[$current_signature_id]['project'];
						$selected_project_key = $selected_project === '' ? '__empty__' : $selected_project;
						$selected_text = (string)$signatures_list[$current_signature_id]['text'];
					}
					$signature_titles = [0 => \T::Monitor_Edit_SignatureNone()];
					foreach ($signatures_list as $sig) {
						if ((string)($sig['project'] ?? '') !== $selected_project) continue;
						$signature_titles[intval($sig['id'])] = (string)$sig['title'];
					}
					echo $this->template?->html_select('signature_project', $signature_projects, $selected_project_key, \T::Monitor_Edit_SignatureProject(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $signature_type_class,
						'readonly' => !($this->can_write || $this->can_create),
						'with-undefined' => true,
						'undefined-value' => '',
						'undefined-title' => \T::Monitor_Edit_SignatureNone(),
					]);
					echo $this->template?->html_select('signature_id', $signature_titles, $current_signature_id, \T::Monitor_Edit_SignatureTitle(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => $signature_type_class,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("signature_text", $selected_text, \T::Monitor_Edit_SignatureText(), false, [
						'type' => 'textarea',
						'rows' => '5',
						'cols' => '60',
						'global-class' => $signature_type_class,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => true,
					]);
					$signature_link_style = $current_signature_id > 0 ? '' : 'display:none;';
					echo '<div class="mb-3 row '.$signature_type_class.'" id="signature-edit-link-row" style="'.$signature_link_style.'">';
					echo '<label class="col-xs-12 col-sm-12 col-md-3 col-form-label"></label>';
					echo '<div class="col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6">';
					echo '<a href="/admin/signatures/edit/'.$current_signature_id.'/" id="signature-edit-link" target="_blank" rel="noopener">'.\T::Monitor_Edit_SignatureEditLink().'</a>';
					echo '</div></div>';
					echo '<script type="application/json" id="signatures-data">'.json_encode(array_values($signatures_list), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).'</script>';

					echo $this->template->html_input("notify_success_text", $this->monitor['notify_success_text']??'', \T::Monitor_Edit_NotifySuccessText(), false, [
						'type' => 'textarea',
						'rows' => '4',
						'cols' => '60',
						'global-class' => $signature_type_class,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template->html_input("notify_fail_text", $this->monitor['notify_fail_text']??'', \T::Monitor_Edit_NotifyFailText(), false, [
						'type' => 'textarea',
						'rows' => '4',
						'cols' => '60',
						'global-class' => $signature_type_class,
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo '<div class="mb-3 row '.$signature_type_class.'">';
					echo '<label class="col-xs-12 col-sm-12 col-md-3 col-form-label"></label>';
					echo '<div class="col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6 text-muted small">'.\T::Monitor_Edit_NotifyCustomTextsHint().'</div>';
					echo '</div>';

					echo $this->template->html_input("proxy_host", $this->monitor['proxy_host']??'', \T::Monitor_Edit_ProxyHost(), false, [
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					echo $this->template?->html_select('proxy_type', \Monitors::proxy_type_hash(), $this->monitor['proxy_type']??0, \T::Monitor_Edit_ProxyType(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'global-class' => 'type-dependence type-'.\Monitors::TYPE_HTTPS.' type-'.\Monitors::TYPE_HTTP_JSON.' type-'.\Monitors::TYPE_EXPORTER_DISK.' type-'.\Monitors::TYPE_EXPORTER_MEMORY.' type-'.\Monitors::TYPE_EXPORTER_CPU,
						'readonly' => !($this->can_write || $this->can_create),
					]);
					$folders = \Monitors::get_folder_hash_options_hash();
					$currentParent = intval($this->monitor['parent_id'] ?? 0);
					$privateParent = $currentParent && $this->monitor_id && !\Sessions::checkPermission(\Monitors::PERMISSION_ACCESS, $currentParent, READ);
					if ($privateParent) {
						$folders = [$currentParent => \Monitors::get_monitor_title_with_folders($currentParent)];
					}
					echo $this->template?->html_select('parent_id', $folders, $this->monitor['parent_id']??0, \T::Monitor_Edit_ParentFolder(), false,[
						'class2' => 'col-xs-12 col-sm-12 col-md-9 col-lg-8 col-xl-7 col-xxl-6',
						'readonly' => $privateParent || !($this->can_write || $this->can_create),
					]);
					if ($this->monitor['id']) {
						echo $this->template->html_input("create_date", $this->monitor['create_date']??'', \T::Monitor_Edit_CreateTime(), false, ['readonly' => true]);
						echo $this->template->html_input("update_date", $this->monitor['update_date']??'', \T::Monitor_Edit_UpdateTime(), false, ['readonly' => true]);
					}
					?>
					<?php if ($this->can_write || $this->can_create) {
						?>
						<div class="d-flex flex-row-reverse">
							<button type="submit" class="btn btn-primary" name="<?=$this->monitor['id'] ? 'editMonitor' : 'createMonitor';?>" value="true"><?=($this->monitor['id'] ? \T::Monitor_Edit_ChangeButton() : \T::Monitor_Edit_CreateButton());?></button>
						</div>
						<?php
					}
					?>
				</form>
			</div>
		</div>
		<?php
	}

	private function print_javascript() {
		?>
		<script nonce="<?=\CSP::nonceRandom();?>">
			let monitorDockerXhr = null;
			let monitorDisksXhr = null;
			let monitorContainersXhr = null;
			let monitorDisksReqSeq = 0;
			let monitorContainersReqSeq = 0;

			function monitor_apply_select_options($el, html) {
				if (!$el || !$el.length) return;
				if (typeof html !== 'string' || html.indexOf('<option') === -1) return;
				const hadPicker = !!$el.data('selectpicker');
				if (hadPicker) {
					$el.selectpicker('destroy');
				}
				$el.html(html);
				if (!$el.hasClass('selectpicker')) {
					$el.addClass('selectpicker');
				}
				$el.selectpicker();
			}

			function monitor_type_select() {
				const selected_type = $('#type').val();
				$('.type-dependence').each(function(){
					$(this).hide();
				});
				$('.type-' + selected_type).each(function(){
					$(this).show();
				});
				// Only the visible "value" input should submit (offline minutes vs %).
				$('input[name="value"]').each(function(){
					const $wrap = $(this).closest('.type-dependence');
					$(this).prop('disabled', !$wrap.is(':visible'));
				});
				// Domain/DNS (and other types) share name="host" / name="port" — only visible inputs submit.
				$('input[name="host"], input[name="port"]').each(function(){
					const $wrap = $(this).closest('.type-dependence');
					$(this).prop('disabled', !$wrap.is(':visible'));
				});
				monitor_api_fields_toggle();
				monitor_auth_fields_toggle();
				monitor_dns_transport_fields_toggle();
				monitor_ssl_alert_days_toggle();
				monitor_http_body_fields_toggle();
				<?php if (empty($this->monitor['id'])): ?>
				if (selected_type == '<?=intval(\Monitors::TYPE_DOMAIN);?>') {
					$('#repeat_seconds').val(3600);
					$('#send_repeat_minute').val(1440);
					$('#timeout').val(30);
				}
				<?php endif; ?>
				if (selected_type == '<?=intval(\Monitors::TYPE_SERVER_DISK);?>') {
					monitor_server_disks_select();
				}
				if (selected_type == '<?=intval(\Monitors::TYPE_SERVER_CONTAINER);?>'
					|| selected_type == '<?=intval(\Monitors::TYPE_SERVER_CONTAINER_CPU);?>'
					|| selected_type == '<?=intval(\Monitors::TYPE_SERVER_CONTAINER_MEMORY);?>') {
					monitor_server_containers_select();
				}
				if (selected_type == '<?=intval(\Monitors::TYPE_SERVER_TEMP);?>') {
					monitor_server_sensors_select();
				}
				if (selected_type == '<?=intval(\Monitors::TYPE_SERVER_SYSTEMD);?>'
					|| selected_type == '<?=intval(\Monitors::TYPE_SERVER_SYSTEMD_CPU);?>'
					|| selected_type == '<?=intval(\Monitors::TYPE_SERVER_SYSTEMD_MEMORY);?>') {
					monitor_server_systemd_select();
				}
			}

			function monitor_http_type_vals() {
				return [
					'<?=intval(\Monitors::TYPE_HTTPS);?>',
					'<?=intval(\Monitors::TYPE_HTTP_JSON);?>',
					'<?=intval(\Monitors::TYPE_HTTP_KEYWORD);?>',
					'<?=intval(\Monitors::TYPE_WEBSOCKET);?>'
				];
			}

			function monitor_api_fields_toggle() {
				const enabled = $('#api_enabled').is(':checked');
				const isFolder = $('#type').val() == '<?=intval(\Monitors::TYPE_FOLDER);?>';
				$('.api-description-dependence').toggle(enabled && !isFolder);
			}

			function monitor_auth_fields_toggle() {
				const auth = ($('#auth_method').val() || 'none').toString();
				const type = String($('#type').val());
				const isHttp = monitor_http_type_vals().indexOf(type) >= 0;
				$('.auth-dependence').each(function() {
					const $el = $(this);
					if (!isHttp) {
						// DB/SFTP/etc reuse basic_auth_* — leave visibility to type-dependence.
						return;
					}
					const forType = $el.hasClass('type-' + type);
					const forAuth = $el.hasClass('auth-' + auth);
					$el.toggle(forType && forAuth);
				});
			}

			function monitor_dns_transport_fields_toggle() {
				const isDns = String($('#type').val()) === '<?=intval(\Monitors::TYPE_DNS);?>';
				const transport = ($('#dns_transport').val() || '').toString();
				const isDoh = transport === 'doh';
				$('.dns-doh-dependence').toggle(isDns && isDoh);
				$('.dns-resolver-dependence').toggle(isDns && !isDoh);
				// Re-apply port disable after nested DNS visibility changes.
				$('input[name="port"]').each(function(){
					const $wrap = $(this).closest('.type-dependence');
					$(this).prop('disabled', !$wrap.is(':visible'));
				});
			}

			function monitor_ssl_alert_days_toggle() {
				const type = String($('#type').val());
				const isHttp = monitor_http_type_vals().indexOf(type) >= 0;
				const enabled = $('#ssl_cert_expire_alert').is(':checked');
				$('.ssl-alert-days-dependence').toggle(isHttp && enabled);
			}

			function monitor_http_body_fields_toggle() {
				const type = String($('#type').val());
				const isHttp = monitor_http_type_vals().indexOf(type) >= 0;
				const isWs = type === '<?=intval(\Monitors::TYPE_WEBSOCKET);?>';
				const method = ($('#method').val() || 'GET').toString().toUpperCase();
				const methodsWithBody = ['POST', 'PUT', 'PATCH', 'DELETE'];
				$('.http-body-dependence').toggle(isHttp && (isWs || methodsWithBody.indexOf(method) >= 0));
			}

			function monitor_docker_select() {
				const $container = $('#container');
				if (!$container.length) return;
				const selected_docker = $('#docker').val();
				const selected_container = <?=json_encode(strval($this->monitor['container'] ?? ''), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);?>;
				if (monitorDockerXhr && monitorDockerXhr.readyState !== 4) {
					monitorDockerXhr.abort();
				}
				monitorDockerXhr = $.post(
					window.location.pathname,
					{
						selectedDocker: selected_docker,
						selectedContainer: selected_container,
						ajax: '1',
						method: 'ajaxDockerContainers',
						<?=json_encode(\Csrf::FIELD);?>: <?=json_encode(\Csrf::token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);?>
					}
				).done(function(html) {
					monitor_apply_select_options($container, html);
				});
			}

			function monitor_server_disks_select() {
				const $mount = $('#disk_mount');
				if (!$mount.length) return;
				const selected_server = $('#server').val();
				const selected_mount = <?=json_encode(
					(intval($this->monitor['type'] ?? 0) === \Monitors::TYPE_SERVER_DISK) ? strval($this->monitor['container'] ?? '') : '',
					JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
				);?>;
				const reqSeq = ++monitorDisksReqSeq;
				if (monitorDisksXhr && monitorDisksXhr.readyState !== 4) {
					monitorDisksXhr.abort();
				}
				monitorDisksXhr = $.post(
					window.location.pathname,
					{
						selectedServer: selected_server,
						selectedMount: selected_mount,
						ajax: '1',
						method: 'ajaxServerDisks',
						<?=json_encode(\Csrf::FIELD);?>: <?=json_encode(\Csrf::token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);?>
					}
				).done(function(html) {
					if (reqSeq !== monitorDisksReqSeq) return;
					monitor_apply_select_options($mount, html);
				});
			}

			function monitor_server_containers_select() {
				const $el = $('#agent_container');
				if (!$el.length) return;
				const selected_server = $('#server').val();
				const curType = <?=intval($this->monitor['type'] ?? 0);?>;
				const containerTypes = [
					<?=intval(\Monitors::TYPE_SERVER_CONTAINER);?>,
					<?=intval(\Monitors::TYPE_SERVER_CONTAINER_CPU);?>,
					<?=intval(\Monitors::TYPE_SERVER_CONTAINER_MEMORY);?>
				];
				const selected_container = <?=json_encode(
					strval($this->monitor['container'] ?? ''),
					JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
				);?>;
				const reqSeq = ++monitorContainersReqSeq;
				if (monitorContainersXhr && monitorContainersXhr.readyState !== 4) {
					monitorContainersXhr.abort();
				}
				monitorContainersXhr = $.post(
					window.location.pathname,
					{
						selectedServer: selected_server,
						selectedContainer: containerTypes.indexOf(curType) >= 0 ? selected_container : '',
						ajax: '1',
						method: 'ajaxServerContainers',
						<?=json_encode(\Csrf::FIELD);?>: <?=json_encode(\Csrf::token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);?>
					}
				).done(function(html) {
					if (reqSeq !== monitorContainersReqSeq) return;
					monitor_apply_select_options($el, html);
				});
			}

			function monitor_server_sensors_select() {
				const $el = $('#temp_sensor');
				if (!$el.length) return;
				const selected_server = $('#server').val();
				const selected_sensor = <?=json_encode(
					(intval($this->monitor['type'] ?? 0) === \Monitors::TYPE_SERVER_TEMP) ? strval($this->monitor['container'] ?? '') : '',
					JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
				);?>;
				$.post(
					window.location.pathname,
					{
						selectedServer: selected_server,
						selectedSensor: selected_sensor,
						ajax: '1',
						method: 'ajaxServerSensors',
						<?=json_encode(\Csrf::FIELD);?>: <?=json_encode(\Csrf::token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);?>
					}
				).done(function(html) {
					monitor_apply_select_options($el, html);
				});
			}

			function monitor_server_systemd_select() {
				const $el = $('#systemd_unit');
				if (!$el.length) return;
				const selected_server = $('#server').val();
				const curType = <?=intval($this->monitor['type'] ?? 0);?>;
				const unitTypes = [
					<?=intval(\Monitors::TYPE_SERVER_SYSTEMD);?>,
					<?=intval(\Monitors::TYPE_SERVER_SYSTEMD_CPU);?>,
					<?=intval(\Monitors::TYPE_SERVER_SYSTEMD_MEMORY);?>
				];
				const selected_unit = <?=json_encode(
					strval($this->monitor['container'] ?? ''),
					JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
				);?>;
				$.post(
					window.location.pathname,
					{
						selectedServer: selected_server,
						selectedUnit: unitTypes.indexOf(curType) >= 0 ? selected_unit : '',
						ajax: '1',
						method: 'ajaxServerSystemd',
						<?=json_encode(\Csrf::FIELD);?>: <?=json_encode(\Csrf::token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);?>
					}
				).done(function(html) {
					monitor_apply_select_options($el, html);
				});
			}

			function monitor_signature_project_value() {
				const raw = ($('#signature_project').val() || '').toString();
				if (raw === '__empty__') return '';
				return raw;
			}

			function monitor_signature_refresh(keepSignatureId) {
				const $dataEl = $('#signatures-data');
				if (!$dataEl.length) return;
				let signatures = [];
				try {
					signatures = JSON.parse($dataEl.text() || '[]');
				} catch (e) {
					signatures = [];
				}
				const projectKey = ($('#signature_project').val() || '').toString();
				const project = monitor_signature_project_value();
				const $title = $('#signature_id');
				const currentId = keepSignatureId ? String(keepSignatureId) : String($title.val() || '0');
				const noneLabel = <?=json_encode(\T::Monitor_Edit_SignatureNone(), JSON_UNESCAPED_UNICODE);?>;
				$title.empty();
				$title.append($('<option>', {value: '0', text: noneLabel}));
				let matched = null;
				if (projectKey !== '') {
					signatures.forEach(function(sig) {
						const sigProject = (sig.project || '').toString();
						if (sigProject !== project) return;
						const option = $('<option>', {value: String(sig.id), text: sig.title || ('#' + sig.id)});
						if (String(sig.id) === currentId) {
							option.prop('selected', true);
							matched = sig;
						}
						$title.append(option);
					});
				}
				if (!matched) {
					$title.val('0');
				}
				$title.selectpicker('destroy').selectpicker();
				monitor_signature_preview();
			}

			function monitor_signature_preview() {
				const $dataEl = $('#signatures-data');
				if (!$dataEl.length) return;
				let signatures = [];
				try {
					signatures = JSON.parse($dataEl.text() || '[]');
				} catch (e) {
					signatures = [];
				}
				const id = parseInt($('#signature_id').val() || '0', 10) || 0;
				let text = '';
				signatures.forEach(function(sig) {
					if (parseInt(sig.id, 10) === id) {
						text = sig.text || '';
					}
				});
				$('#signature_text').val(text);
				if (id > 0) {
					$('#signature-edit-link').attr('href', '/admin/signatures/edit/' + id + '/');
					$('#signature-edit-link-row').show();
				} else {
					$('#signature-edit-link-row').hide();
				}
			}

			$(document).ready(function(){
				monitor_type_select();
				$('#type').on('changed.bs.select change', function(){
					monitor_type_select();
				});
				$('#api_enabled').on('change', function(){
					monitor_api_fields_toggle();
				});
				$('#auth_method').on('changed.bs.select change', function(){
					monitor_auth_fields_toggle();
				});
				$('#dns_transport').on('changed.bs.select change', function(){
					monitor_dns_transport_fields_toggle();
					const transport = ($(this).val() || '').toString();
					const $port = $('#port_dns');
					if ($port.length && !$port.prop('disabled')) {
						const cur = parseInt($port.val() || '0', 10) || 0;
						if (transport === 'dot' && (cur === 0 || cur === 53)) {
							$port.val(853);
						} else if (transport !== 'dot' && transport !== 'doh' && (cur === 0 || cur === 853)) {
							$port.val(53);
						}
					}
				});
				$('#ssl_cert_expire_alert').on('change', function(){
					monitor_ssl_alert_days_toggle();
				});
				$('#method').on('changed.bs.select change', function(){
					monitor_http_body_fields_toggle();
				});
				$('#dns_resolver_preset').on('changed.bs.select change', function(){
					const ip = ($(this).val() || '').toString();
					if (ip) {
						$('#dns_resolver').val(ip);
					}
				});
				$('#dns_doh_preset').on('changed.bs.select change', function(){
					const url = ($(this).val() || '').toString();
					if (url) {
						$('#dns_doh_url').val(url);
					}
				});

				monitor_docker_select();
				$('#docker').on('changed.bs.select change', function(){
					monitor_docker_select();
				});

				// Disks/containers load only via monitor_type_select / #server change —
				// an eager request here races and can overwrite a later server-specific response.
				$('#server').on('changed.bs.select change', function(){
					const t = $('#type').val();
					if (t == '<?=intval(\Monitors::TYPE_SERVER_DISK);?>') {
						monitor_server_disks_select();
					}
					if (t == '<?=intval(\Monitors::TYPE_SERVER_CONTAINER);?>'
						|| t == '<?=intval(\Monitors::TYPE_SERVER_CONTAINER_CPU);?>'
						|| t == '<?=intval(\Monitors::TYPE_SERVER_CONTAINER_MEMORY);?>') {
						monitor_server_containers_select();
					}
					if (t == '<?=intval(\Monitors::TYPE_SERVER_TEMP);?>') {
						monitor_server_sensors_select();
					}
					if (t == '<?=intval(\Monitors::TYPE_SERVER_SYSTEMD);?>'
						|| t == '<?=intval(\Monitors::TYPE_SERVER_SYSTEMD_CPU);?>'
						|| t == '<?=intval(\Monitors::TYPE_SERVER_SYSTEMD_MEMORY);?>') {
						monitor_server_systemd_select();
					}
				});

				$('#signature_project').on('changed.bs.select change', function(){
					monitor_signature_refresh(0);
				});
				$('#signature_id').on('changed.bs.select change', function(){
					monitor_signature_preview();
				});

				$('form').on('submit', function(event) {
					$('form').addClass("was-validated");
				});

				$('body').on('click', '.copy-external-url', function() {
					const $field = $(this).closest('.input-group').find('textarea, input');
					const text = ($field.val() || '').toString();
					if (!text) return;
					const done = function() {
						const $icon = $(this).find('i');
						$icon.removeClass('bi-clipboard').addClass('bi-clipboard-check');
						setTimeout(() => {
							$icon.removeClass('bi-clipboard-check').addClass('bi-clipboard');
						}, 1500);
					}.bind(this);
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(text).then(done).catch(function() {
							$field.trigger('select');
							document.execCommand('copy');
							done();
						});
					} else {
						$field.trigger('select');
						document.execCommand('copy');
						done();
					}
				});
			});
		</script>
		<?php
	}
}