<?php
/**
 * Intervention Show View
 * Detailed view of a single intervention.
 */
$intervention = $intervention ?? null;
$stats = $stats ?? ['times_assigned' => 0, 'completion_rate' => 0, 'average_effectiveness' => 0];
$weaknessInfo = $intervention->getWeaknessInfo();
$weaknessColors = [1 => 'info', 2 => 'primary', 3 => 'warning', 4 => 'success'];
$wColor = $weaknessColors[$intervention->target_weakness] ?? 'secondary';
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/interventions">Interventions</a></li>
            <li class="breadcrumb-item active"><?= e($intervention->name) ?></li>
        </ol>
    </nav>
</div>

<div class="row g-4">
    <!-- Main Info -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 class="fw-bold mb-0"><?= e($intervention->name) ?></h4>
                    <span class="badge bg-<?= $wColor ?> fs-6 px-3"><?= e($weaknessInfo['name'] ?? '') ?></span>
                </div>
                <p class="text-muted"><?= e($intervention->description) ?></p>

                <hr>

                <h6 class="fw-bold"><i class="bi bi-list-check me-2"></i>Instructions</h6>
                <div class="mb-4"><?= nl2br(e($intervention->instructions)) ?></div>

                <?php if ($intervention->materials_needed): ?>
                <h6 class="fw-bold"><i class="bi bi-box me-2"></i>Materials Needed</h6>
                <p class="text-muted"><?= nl2br(e($intervention->materials_needed)) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">Details</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-tag text-muted me-2"></i><strong>Type:</strong> <?= e($intervention->getActivityTypeName()) ?></li>
                    <li class="mb-2"><i class="bi bi-clock text-muted me-2"></i><strong>Duration:</strong> <?= e($intervention->getDurationDisplay()) ?></li>
                    <li class="mb-2"><i class="bi bi-mortarboard text-muted me-2"></i><strong>Grades:</strong> <?= e($intervention->getGradeLevelRange()) ?></li>
                    <li class="mb-2"><i class="bi bi-star text-muted me-2"></i><strong>Effectiveness:</strong> <?= $intervention->effectiveness_score ?>/10</li>
                    <li class="mb-2">
                        <i class="bi bi-people text-muted me-2"></i><strong>For:</strong>
                        <?php if ($intervention->isForTeacher()): ?>Teacher<?php endif; ?>
                        <?php if ($intervention->isForTeacher() && $intervention->isForParent()): ?>, <?php endif; ?>
                        <?php if ($intervention->isForParent()): ?>Parent<?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Usage Stats -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">Usage Statistics</h6>
            </div>
            <div class="card-body">
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <h5 class="fw-bold text-primary mb-0"><?= $stats['times_assigned'] ?></h5>
                        <small class="text-muted">Assigned</small>
                    </div>
                    <div class="col-4">
                        <h5 class="fw-bold text-success mb-0"><?= $stats['completion_rate'] ?>%</h5>
                        <small class="text-muted">Completed</small>
                    </div>
                    <div class="col-4">
                        <h5 class="fw-bold text-warning mb-0"><?= $stats['average_effectiveness'] ?></h5>
                        <small class="text-muted">Avg Rating</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assign Button -->
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#assignModal">
                    <i class="bi bi-plus-circle me-1"></i>Assign to Learner
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/interventions/assign" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="intervention_id" value="<?= $intervention->id ?>">
                <input type="hidden" name="redirect_url" value="/interventions/<?= $intervention->id ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Intervention</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Assign "<strong><?= e($intervention->name) ?></strong>" to a learner.</p>
                    <div class="mb-3">
                        <label class="form-label">Select Learner <span class="text-danger">*</span></label>
                        <select name="learner_id" class="form-select" required>
                            <option value="">Choose learner...</option>
                            <?php
                            $user = auth();
                            if ($user) {
                                $learners = $user->getLearners();
                                foreach ($learners as $l) {
                                    echo '<option value="' . $l->id . '">' . e($l->getFullName()) . ' - ' . e($l->getGradeLevelName()) . '</option>';
                                }
                            }
                            ?>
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
