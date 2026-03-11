<?php
/**
 * Admin Dashboard View
 * System overview with key stats and recent activity.
 */
$stats = $stats ?? [];
$recentUsers = $recentUsers ?? [];
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-gear me-2"></i>Admin Dashboard</h3>
        <p class="page-subtitle mb-0">System overview and management.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Total Users</div>
                        <div class="h3 fw-bold mb-0"><?= $stats['users'] ?? 0 ?></div>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-people-fill text-primary fs-4"></i>
                    </div>
                </div>
                <div class="mt-2 small">
                    <span class="text-muted"><?= $stats['teachers'] ?? 0 ?> teachers</span>
                    &bull;
                    <span class="text-muted"><?= $stats['parents'] ?? 0 ?> parents</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Learners</div>
                        <div class="h3 fw-bold mb-0"><?= $stats['learners'] ?? 0 ?></div>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-person-video3 text-success fs-4"></i>
                    </div>
                </div>
                <?php if (($stats['frustration_learners'] ?? 0) > 0): ?>
                <div class="mt-2 small">
                    <span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i><?= $stats['frustration_learners'] ?> at frustration level</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Assessments</div>
                        <div class="h3 fw-bold mb-0"><?= $stats['assessments'] ?? 0 ?></div>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-clipboard-check text-info fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Schools</div>
                        <div class="h3 fw-bold mb-0"><?= $stats['schools'] ?? 0 ?></div>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-building text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resource Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Reading Materials</div>
                        <div class="h3 fw-bold mb-0"><?= $stats['materials'] ?? 0 ?></div>
                    </div>
                    <div class="bg-secondary bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-journal-text text-secondary fs-4"></i>
                    </div>
                </div>
                <a href="/admin/materials" class="btn btn-sm btn-outline-secondary mt-2">Manage Materials</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Interventions</div>
                        <div class="h3 fw-bold mb-0"><?= $stats['interventions'] ?? 0 ?></div>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-lightbulb text-danger fs-4"></i>
                    </div>
                </div>
                <a href="/admin/interventions" class="btn btn-sm btn-outline-danger mt-2">Manage Interventions</a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links + Recent Users -->
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-grid me-2"></i>Quick Actions
            </div>
            <div class="list-group list-group-flush">
                <a href="/admin/users" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="bi bi-people me-3 text-primary"></i>
                    <div>
                        <div class="fw-semibold">User Management</div>
                        <small class="text-muted">Manage accounts and roles</small>
                    </div>
                </a>
                <a href="/admin/schools" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="bi bi-building me-3 text-warning"></i>
                    <div>
                        <div class="fw-semibold">School Management</div>
                        <small class="text-muted">Add and manage schools</small>
                    </div>
                </a>
                <a href="/admin/materials" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="bi bi-journal-text me-3 text-secondary"></i>
                    <div>
                        <div class="fw-semibold">Reading Materials</div>
                        <small class="text-muted">Manage reading library</small>
                    </div>
                </a>
                <a href="/admin/interventions" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="bi bi-lightbulb me-3 text-success"></i>
                    <div>
                        <div class="fw-semibold">Interventions Library</div>
                        <small class="text-muted">Manage intervention strategies</small>
                    </div>
                </a>
                <a href="/admin/settings" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="bi bi-sliders me-3 text-info"></i>
                    <div>
                        <div class="fw-semibold">System Settings</div>
                        <small class="text-muted">Configure system parameters</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Recent Users</span>
                <a href="/admin/users" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentUsers)): ?>
                <div class="text-center py-4">
                    <p class="text-muted mb-0">No users registered yet.</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentUsers as $user): ?>
                            <?php
                                $roleColors = ['admin' => 'danger', 'teacher' => 'primary', 'parent' => 'success'];
                                $rColor = $roleColors[$user->role ?? ''] ?? 'secondary';
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= e($user->name ?? '') ?></td>
                                <td><small class="text-muted"><?= e($user->email ?? '') ?></small></td>
                                <td><span class="badge bg-<?= $rColor ?>"><?= ucfirst(e($user->role ?? '')) ?></span></td>
                                <td><small><?= isset($user->created_at) ? date('M j, Y', strtotime($user->created_at)) : '--' ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
