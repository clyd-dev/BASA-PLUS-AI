<?php
/**
 * Admin Users View
 * User account management.
 */
$users = $users ?? [];
$selectedRole = $selectedRole ?? '';
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Admin</a></li>
        <li class="breadcrumb-item active">Users</li>
    </ol>
</nav>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-people me-2"></i>User Management</h3>
        <p class="page-subtitle mb-0">Manage user accounts, roles, and permissions.</p>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="usersTable" class="form-control"
                           placeholder="Search users...">
                </div>
            </div>
            <div class="col-md-3">
                <form method="GET" action="/admin/users" id="roleFilterForm">
                    <select name="role" class="form-select" onchange="document.getElementById('roleFilterForm').submit()">
                        <option value="">All Roles</option>
                        <option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="teacher" <?= $selectedRole === 'teacher' ? 'selected' : '' ?>>Teacher</option>
                        <option value="parent" <?= $selectedRole === 'parent' ? 'selected' : '' ?>>Parent</option>
                    </select>
                </form>
            </div>
            <div class="col-md-4 text-end">
                <span class="text-muted small"><?= count($users) ?> user(s)</span>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
        <div class="text-center py-5">
            <div class="empty-icon"><i class="bi bi-people"></i></div>
            <h5>No Users Found</h5>
            <p class="text-muted">No users match the current filter.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>School</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTable">
                    <?php foreach ($users as $user): ?>
                    <?php
                        $roleColors = ['admin' => 'danger', 'teacher' => 'primary', 'parent' => 'success'];
                        $rColor = $roleColors[$user->role ?? ''] ?? 'secondary';
                        $isActive = ($user->is_active ?? 1) == 1;
                    ?>
                    <tr data-searchable>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="learner-avatar me-2" style="width:36px;height:36px;font-size:0.8rem;">
                                    <?= strtoupper(substr($user->name ?? 'U', 0, 2)) ?>
                                </div>
                                <div class="fw-semibold"><?= e($user->name ?? '') ?></div>
                            </div>
                        </td>
                        <td><small><?= e($user->email ?? '') ?></small></td>
                        <td><span class="badge bg-<?= $rColor ?>"><?= ucfirst(e($user->role ?? '')) ?></span></td>
                        <td><small class="text-muted"><?= e($user->phone ?? '--') ?></small></td>
                        <td><small class="text-muted"><?= e($user->school_name ?? '--') ?></small></td>
                        <td>
                            <?php if ($isActive): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><small><?= isset($user->created_at) ? date('M j, Y', strtotime($user->created_at)) : '--' ?></small></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editRoleModal"
                                                data-user-id="<?= $user->id ?>" data-user-name="<?= e($user->name ?? '') ?>"
                                                data-user-role="<?= e($user->role ?? '') ?>">
                                            <i class="bi bi-shield me-2"></i>Change Role
                                        </button>
                                    </li>
                                    <li>
                                        <?php if ($isActive): ?>
                                        <form action="/admin/users/<?= $user->id ?>/deactivate" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="dropdown-item text-warning"
                                                    onclick="return confirm('Deactivate this user?')">
                                                <i class="bi bi-pause-circle me-2"></i>Deactivate
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <form action="/admin/users/<?= $user->id ?>/activate" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="dropdown-item text-success">
                                                <i class="bi bi-play-circle me-2"></i>Activate
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="/admin/users/<?= $user->id ?>/reset-password" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="dropdown-item text-danger"
                                                    onclick="return confirm('Reset password for this user?')">
                                                <i class="bi bi-key me-2"></i>Reset Password
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editRoleForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Change User Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Changing role for: <strong id="editRoleUserName"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">New Role</label>
                        <select name="role" id="editRoleSelect" class="form-select" required>
                            <option value="teacher">Teacher</option>
                            <option value="parent">Parent</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editRoleModal')?.addEventListener('show.bs.modal', function(event) {
    const btn = event.relatedTarget;
    const userId = btn.getAttribute('data-user-id');
    const userName = btn.getAttribute('data-user-name');
    const userRole = btn.getAttribute('data-user-role');

    document.getElementById('editRoleUserName').textContent = userName;
    document.getElementById('editRoleSelect').value = userRole;
    document.getElementById('editRoleForm').action = '/admin/users/' + userId + '/role';
});
</script>
