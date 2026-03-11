<?php
/**
 * Learners Index View
 * Lists all learners for the current user.
 */
$learners = $learners ?? [];
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-people me-2"></i>Learners</h3>
        <p class="page-subtitle mb-0">Manage your learners and track their reading progress.</p>
    </div>
    <a href="/learners/create" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Add Learner
    </a>
</div>

<!-- Search & Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="learnersList" class="form-control"
                           placeholder="Search learners...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="filterLevel" class="form-select" onchange="filterByLevel(this.value)">
                    <option value="">All Reading Levels</option>
                    <option value="independent">Independent</option>
                    <option value="instructional">Instructional</option>
                    <option value="frustration">Frustration</option>
                    <option value="none">Not Assessed</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="filterGrade" class="form-select" onchange="filterByGrade(this.value)">
                    <option value="">All Grades</option>
                    <?php for ($g = 1; $g <= 12; $g++): ?>
                        <option value="<?= $g ?>">Grade <?= $g ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2 text-end">
                <span class="text-muted small"><span id="searchCount"><?= count($learners) ?></span> learner(s)</span>
            </div>
        </div>
    </div>
</div>

<?php if (empty($learners)): ?>
<!-- Empty State -->
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-people"></i></div>
        <h5>No Learners Yet</h5>
        <p>Start by adding your first learner to begin assessments.</p>
        <a href="/learners/create" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Add Your First Learner
        </a>
    </div>
</div>
<?php else: ?>
<!-- Learners Grid -->
<div id="learnersList" class="row g-3">
    <?php foreach ($learners as $learner): ?>
    <?php
        $levelInfo = $learner->getReadingLevelInfo();
        $levelColors = [
            'independent' => 'success',
            'instructional' => 'warning',
            'frustration' => 'danger'
        ];
        $levelColor = $levelColors[$learner->reading_level ?? ''] ?? 'secondary';
        $levelLabel = $learner->reading_level ? ucfirst($learner->reading_level) : 'Not Assessed';
        $initials = strtoupper(substr($learner->first_name, 0, 1) . substr($learner->last_name, 0, 1));
    ?>
    <div class="col-md-6 col-lg-4" data-searchable
         data-level="<?= e($learner->reading_level ?? 'none') ?>"
         data-grade="<?= $learner->grade_level ?>">
        <div class="card learner-card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <div class="learner-avatar me-3"><?= $initials ?></div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">
                            <a href="/learners/<?= $learner->id ?>" class="text-dark">
                                <?= e($learner->getFullName()) ?>
                            </a>
                        </h6>
                        <div class="learner-meta">
                            <?= e($learner->getGradeLevelName()) ?>
                            <?php if ($learner->gender): ?>
                                &bull; <?= ucfirst(e($learner->gender)) ?>
                            <?php endif; ?>
                            <?php if ($learner->getAge()): ?>
                                &bull; <?= $learner->getAge() ?> yrs
                            <?php endif; ?>
                        </div>
                    </div>
                    <span class="badge bg-<?= $levelColor ?> badge-reading-level"><?= $levelLabel ?></span>
                </div>

                <?php if ($learner->lrn): ?>
                <div class="mt-2">
                    <small class="text-muted"><i class="bi bi-hash"></i> LRN: <?= e($learner->lrn) ?></small>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white border-top-0 pt-0">
                <div class="d-flex justify-content-between">
                    <a href="/assessments/start/<?= $learner->id ?>" class="btn btn-sm btn-outline-primary" title="New Assessment">
                        <i class="bi bi-mic me-1"></i>Assess
                    </a>
                    <a href="/learners/<?= $learner->id ?>/progress" class="btn btn-sm btn-outline-success" title="View Progress">
                        <i class="bi bi-graph-up me-1"></i>Progress
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/learners/<?= $learner->id ?>"><i class="bi bi-eye me-2"></i>View Profile</a></li>
                            <li><a class="dropdown-item" href="/learners/<?= $learner->id ?>/edit"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                            <li><a class="dropdown-item" href="/learners/<?= $learner->id ?>/interventions"><i class="bi bi-lightbulb me-2"></i>Interventions</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <button class="dropdown-item text-danger btn-delete"
                                        data-url="/learners/<?= $learner->id ?>"
                                        data-name="<?= e($learner->getFullName()) ?>">
                                    <i class="bi bi-trash me-2"></i>Delete
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
function filterByLevel(level) {
    document.querySelectorAll('#learnersList [data-searchable]').forEach(el => {
        if (!level || el.getAttribute('data-level') === level) {
            el.style.display = '';
        } else {
            el.style.display = 'none';
        }
    });
    updateCount();
}

function filterByGrade(grade) {
    document.querySelectorAll('#learnersList [data-searchable]').forEach(el => {
        if (!grade || el.getAttribute('data-grade') === grade) {
            el.style.display = '';
        } else {
            el.style.display = 'none';
        }
    });
    updateCount();
}

function updateCount() {
    const visible = document.querySelectorAll('#learnersList [data-searchable]:not([style*="display: none"])').length;
    document.getElementById('searchCount').textContent = visible;
}
</script>
