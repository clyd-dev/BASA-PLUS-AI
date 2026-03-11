<?php
/**
 * Assessment Create View
 * Select a learner to begin a new assessment.
 */
$learners = $learners ?? [];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/assessments">Assessments</a></li>
            <li class="breadcrumb-item active">New Assessment</li>
        </ol>
    </nav>
    <h3 class="fw-bold"><i class="bi bi-mic-fill me-2"></i>New Assessment</h3>
    <p class="page-subtitle">Select a learner to begin reading assessment.</p>
</div>

<?php if (empty($learners)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-people"></i></div>
        <h5>No Learners Found</h5>
        <p>You need to add a learner before you can conduct an assessment.</p>
        <a href="/learners/create" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Add Learner First
        </a>
    </div>
</div>
<?php else: ?>

<!-- Search -->
<div class="mb-4">
    <div class="input-group" style="max-width: 400px;">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="text" id="searchFilter" data-target="learnerGrid" class="form-control"
               placeholder="Search learners...">
    </div>
</div>

<!-- Learner Selection Grid -->
<div id="learnerGrid" class="row g-3">
    <?php foreach ($learners as $learner):
        $levelColors = ['independent' => 'success', 'instructional' => 'warning', 'frustration' => 'danger'];
        $levelColor = $levelColors[$learner->reading_level ?? ''] ?? 'secondary';
        $levelLabel = $learner->reading_level ? ucfirst($learner->reading_level) : 'Not Assessed';
        $initials = strtoupper(substr($learner->first_name, 0, 1) . substr($learner->last_name, 0, 1));
    ?>
    <div class="col-md-6 col-lg-4" data-searchable>
        <a href="/assessments/start/<?= $learner->id ?>" class="text-decoration-none">
            <div class="card learner-card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="learner-avatar me-3"><?= $initials ?></div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-dark"><?= e($learner->getFullName()) ?></h6>
                            <small class="text-muted">
                                <?= e($learner->getGradeLevelName()) ?>
                                <?php if ($learner->gender): ?> &bull; <?= ucfirst(e($learner->gender)) ?><?php endif; ?>
                            </small>
                        </div>
                        <span class="badge bg-<?= $levelColor ?>"><?= $levelLabel ?></span>
                    </div>
                </div>
                <div class="card-footer bg-primary bg-opacity-10 border-0 text-center">
                    <small class="text-primary fw-semibold">
                        <i class="bi bi-mic me-1"></i>Start Assessment
                    </small>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
