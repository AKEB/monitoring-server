<?php

namespace App;

class Sharing extends \Routing_Parent {
	private const RESOURCES = [
		'monitor' => \Monitors::class,
		'worker' => \Workers::class,
		'server' => \Servers::class,
	];

	public static function canShare(string $subject, int $id, array $user): bool {
		return isset(self::RESOURCES[$subject]) && $id > 0 && !empty($user['id'])
			&& \Sessions::checkPermission($subject, $id, READ, $user)
			&& \Sessions::checkPermission($subject, $id, ACCESS_READ, $user)
			&& \Sessions::checkPermission($subject, $id, ACCESS_WRITE, $user);
	}

	public static function link(string $subject, int $id): void {
		if (!self::canShare($subject, $id, \Sessions::currentUser())) return;
		$label = htmlspecialchars(\T::Sharing_Title(), ENT_QUOTES, 'UTF-8');
		?>
		<a class="bi bi-share me-2 fs-4 text-info text-decoration-none" href="/admin/share/<?=$subject;?>/<?=$id;?>/"
			title="<?=$label;?>" aria-label="<?=$label;?>"></a>
		<?php
	}

	public function Run($subject='', $subject_id=0) {
		$this->check_auth();
		$id = intval($subject_id);
		$user = \Sessions::currentUser();
		if (!self::canShare($subject, $id, $user)) return e403();
		$resource = self::RESOURCES[$subject]::get(['id' => $id]);
		if (!$resource) return e403();

		$key = ['subject' => $subject, 'subject_id' => $id];
		$canEdit = \Sessions::checkPermission($subject, $id, WRITE, $user);
		$this->error = '';
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			\Csrf::requirePost();
			$this->error = $this->change($key, $_POST, intval($user['id']), $canEdit);
			if (!$this->error) {
				common_redirect("/admin/share/$subject/$id/?saved=1");
				return;
			}
		}

		$this->template = new \Template(\T::Sharing_Title());
		\Ui::print_section_title('bi bi-share', \T::Sharing_Title().' · '.htmlspecialchars($resource['title']));
		?>
		<div class="clearfix"></div>
		<div class="container py-3">
			<?php if ($this->error) { ?>
				<div class="alert alert-danger"><?=htmlspecialchars($this->error);?></div>
			<?php } elseif (isset($_GET['saved'])) { ?>
				<div class="alert alert-success"><?=\T::Sharing_Saved();?></div>
			<?php } ?>
			<?php if ($subject === 'monitor') { ?>
				<p><?=\T::Sharing_Monitor();?></p>
				<?php if (intval($resource['type']) === \Monitors::TYPE_FOLDER) { ?>
					<p class="alert alert-warning"><?=\T::Sharing_Folder();?></p>
				<?php } ?>
			<?php } elseif ($subject === 'server' && $canEdit) { ?>
				<p class="alert alert-warning"><?=\T::Sharing_Server();?></p>
			<?php } ?>
			<form method="post" class="row g-2 mb-4">
				<?=\Csrf::field();?>
				<div class="col-md-3"><select class="form-select" name="object" aria-label="<?=\T::Sharing_Target();?>">
					<option value="user"><?=\T::Sharing_User();?></option>
					<option value="group"><?=\T::Sharing_Group();?></option>
				</select></div>
				<div class="col-md-4"><input class="form-control" name="target" required maxlength="255"
					aria-label="<?=\T::Sharing_Target();?>" placeholder="<?=\T::Sharing_Target();?>"></div>
				<div class="col-md-3"><select class="form-select" name="role" aria-label="<?=\T::Sharing_Title();?>">
					<option value="read"><?=\T::Sharing_Read();?></option>
					<?php if ($canEdit) { ?><option value="edit"><?=\T::Sharing_Edit();?></option><?php } ?>
				</select></div>
				<div class="col-md-2"><button class="btn btn-primary"><?=\T::Sharing_Save();?></button></div>
			</form>
			<p><?=\T::Sharing_Direct();?></p>
			<table class="table align-middle"><tbody>
			<?php foreach (\ObjectPermissions::data($key) ?: [] as $row) {
				if (!self::manageable($row, intval($user['id']), $canEdit) || empty($row[READ])) continue;
				$isUser = $row['object'] === 'user';
				$recipient = $isUser ? \Users::get(intval($row['object_id'])) : \Groups::get(intval($row['object_id']));
				$name = $recipient[$isUser ? 'email' : 'title'] ?? '#'.$row['object_id'];
				?>
				<tr>
					<td><?=$isUser ? \T::Sharing_User() : \T::Sharing_Group();?> · <?=htmlspecialchars($name);?></td>
					<td><?=$row[WRITE] ? \T::Sharing_Edit() : \T::Sharing_Read();?></td>
					<td class="text-end"><form method="post">
						<?=\Csrf::field();?>
						<button class="btn btn-outline-danger btn-sm" name="revoke" value="<?=intval($row['id']);?>"><?=\T::Sharing_Revoke();?></button>
					</form></td>
				</tr>
			<?php } ?>
			</tbody></table>
			<a href="/admin/<?=$subject;?>s/"><?=\T::Sharing_Back();?></a>
		</div>
		<?php
	}

	// Only change simple grants. Keep owner, delegated, deny and deletion rules intact.
	public static function manageable(array $row, int $actor, bool $canEdit): bool {
		return in_array($row['object'], ['user', 'group'], true)
			&& intval($row['object_id']) > 0
			&& !($row['object'] === 'user' && intval($row['object_id']) === $actor)
			&& empty($row[DELETE]) && empty($row[ACCESS_READ]) && empty($row[ACCESS_WRITE]) && empty($row[ACCESS_CHANGE])
			&& in_array(intval($row[READ]), [0, 1], true)
			&& (empty($row[WRITE]) || ($canEdit && intval($row[WRITE]) === 1 && intval($row[READ]) === 1));
	}

	private function change(array $key, array $post, int $actor, bool $canEdit): string {
		$error = \T::Sharing_Error();
		if (isset($post['revoke'])) {
			$id = filter_var($post['revoke'], FILTER_VALIDATE_INT);
			if (!$id || $id < 1) return $error;
			$old = \ObjectPermissions::get($key + ['id' => $id]);
			if (!$old || !self::manageable($old, $actor, $canEdit) || empty($old[READ])) return $error;
			if (!\ObjectPermissions::delete($key + ['id' => $id, DELETE => 0, ACCESS_READ => 0, ACCESS_WRITE => 0, ACCESS_CHANGE => 0, READ => 1, WRITE => $old[WRITE]])) return $error;
			$log = \Logs::delete_log(\ObjectPermissions::LOGS_OBJECT, $id, $old);
			$object = $old['object'];
			$target = intval($old['object_id']);
		} else {
			$object = $post['object'] ?? '';
			$role = $post['role'] ?? '';
			$name = is_string($post['target'] ?? null) ? trim($post['target']) : '';
			if ($name === '' || !in_array($object, ['user', 'group'], true)) return $error;
			if ($role !== 'read' && !($canEdit && $role === 'edit')) return $error;
			$matches = $object === 'user'
				? \Users::data(['email' => $name, 'status' => \Users::STATUS_ACTIVE], ' LIMIT 2', 'id')
				: \Groups::data(['title' => $name], ' LIMIT 2', 'id');
			if (!$matches || count($matches) !== 1) return \T::Sharing_NotFound();
			$target = intval(reset($matches)['id']);
			$key += ['object' => $object, 'object_id' => $target];
			$old = \ObjectPermissions::get($key);
			$row = $key + [READ => 1, WRITE => intval($role === 'edit')];
			if (!self::manageable($old ?: $row, $actor, $canEdit)) return $error;
			if ($old) {
				$row += ['id' => $old['id'], 'update_time' => time(), '_mode' => \DB\Common::CSMODE_UPDATE];
			} else {
				$row += [DELETE => 0, ACCESS_READ => 0, ACCESS_WRITE => 0, ACCESS_CHANGE => 0,
					'create_time' => time(), '_mode' => \DB\Common::CSMODE_INSERT];
			}
			$id = \ObjectPermissions::save($row);
			if (!$id) return $error;
			$new = \ObjectPermissions::get($id);
			$log = $old ? \Logs::update_log(\ObjectPermissions::LOGS_OBJECT, $id, $old, $new)
				: \Logs::create_log(\ObjectPermissions::LOGS_OBJECT, $id, $new);
		}
		if ($log) \Logs::add_tag($log, $object === 'user' ? \Users::LOGS_OBJECT : \Groups::LOGS_OBJECT, $target);
		$ids = $object === 'user' ? [$target] : array_column(\UserGroups::data(['group_id' => $target]) ?: [], 'user_id');
		foreach ($ids as $userId) {
			(new \Cache('getPermissionsForUser_'.intval($userId)))->remove();
			\Users::clear_session_cache($userId);
		}
		return '';
	}
}
