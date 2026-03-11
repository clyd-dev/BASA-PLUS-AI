<?php
/**
 * Learner Interventions View
 * Shows interventions assigned to a specific learner.
 */
$learner = $learner ?? null;
$logs = $logs ?? [];
$pendingLogs = $pendingLogs ?? [];
$allInterventions = $allInterventions ?? [];
$weaknessCategories = $weaknessCategories ?? [];
$statusColors = ['pending' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'skipped' => 'warning'];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/learners">Learners</a></li>
            <li class="breadcrumb-item"><a href="/learners/<?= $learner->id ?>"><?= e($learner->getFullName()) ?></a></li>
            <li class="breadcrumb-item active">Interventions</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="fw-bold"><i class="bi bi-lightbulb me-2"></i><?= e($learner->getFullName()) ?> &mdash; Interventions</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal">
            <i class="bi bi-plus-circle me-1"></i>Assign New
        </button>
    </div>
</div>

<!-- Pending Interventions -->
<?php if (!empty($pendingLogs)): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-hourglass-split me-2 text-warning"></i>Pending Interventions (<?= count($pendingLogs) ?>)</h5>
    </div>
    <div class="card-body p-0">
        <?php foreach ($pendingLogs as $log): ?>
        <div class="border-bottom p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <strong><?= e($log['intervention_name']) ?></strong>
                    <span class="badge bg-<?= $statusColors[$log['status']] ?? 'secondary' ?> ms-2"><?= ucfirst(e($log['status'])) ?></span>
                    <br><small class="text-muted"><?= e($log['description'] ?? '') ?></small>
                    <br><small class="text-muted">Assigned: <?= format_date($log['created_at'] ?? '') ?> by <?= e($log['assigned_by_name'] ?? '') ?></small>
                </div>
                <div class="d-flex gap-1">
                    <form action="/intervention-logs/<?= $log['id'] ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <?= method_field('PUT') ?>
                        <input type="hidden" name="action" value="start">
                        <button class="btn btn-sm btn-outline-primary" title="Start"><i class="bi bi-play-fill"></i></button>
                    </form>
                    <form action="/intervention-logs/<?= $log['id'] ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <?= method_field('PUT') ?>
                        <input type="hidden" name="action" value="complete">
                        <button class="btn btn-sm btn-outline-success" title="Complete"><i class="bi bi-check-lg"></i></button>
                    </form>
                    <form action="/intervention-logs/<?= $log['id'] ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <?= method_field('PUT') ?>
                        <input type="hidden" name="action" value="skip">
                        <button class="btn btn-sm btn-outline-warning" title="Skip"><i class="bi bi-skip-forward"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- All Intervention History -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Intervention History</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
        <div class="text-center py-4">
            <i class="bi bi-lightbulb text-muted fs-1"></i>
            <p class="text-muted mt-2">No interventions assigned yet.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr>
                    <th>Intervention</th><th>Category</th><th>Type</th><th>Status</th><th>Assigned</th><th>Rating</th>
                </tr></thead>
                <tbody>
                <?php foreach ($logs as $log):
                    $sColor = $statusColors[$log['status']] ?? 'secondary';
                    $wName = $weaknessCategories[$log['target_weakness'] ?? 0]['name'] ?? '-';
                ?>
                <tr>
                    <td class="fw-semibold"><?= e($log['intervention_name']) ?></td>
                    <td><small><?= e($wName) ?></small></td>
                    <td><small class="text-muted"><?= ucfirst(e($log['activity_type'] ?? '')) ?></small></td>
                    <td><span class="badge bg-<?= $sColor ?>"><?= ucfirst(e($log['status'])) ?></span></td>
                    <td class="text-muted small"><?= format_date($log['created_at'] ?? '') ?></td>
                    <td>
                        <?php if ($log['effectiveness_rating'] ?? null): ?>
                            <span class="fw-bold"><?= $log['effectiveness_rating'] ?>/10</span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/interventions/assign" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="learner_id" value="<?= $learner->id ?>">
                <input type="hidden" name="redirect_url" value="/learners/<?= $learner->id ?>/interventions">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Intervention to <?= e($learner->getFullName()) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Intervention <span class="text-danger">*</span></label>
                        <select name="intervention_id" class="form-select" required>
                            <option value="">Choose intervention...</option>
                            <?php foreach ($allInterventions as $i):
                                $wn = $weaknessCategories[$i->target_weakness ?? 0]['name'] ?? '';
                            ?>
                                <option value="<?= $i->id ?>">[<?= e($wn) ?>] <?= e($i->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check me-1"></i>Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
