<?php
/**
 * Intervention Index View
 * Browse all available interventions.
 */
$interventions = $interventions ?? [];
$weaknessCategories = $weaknessCategories ?? [];
$selectedWeakness = $selectedWeakness ?? '';
$selectedType = $selectedType ?? '';

$weaknessColors = [1 => 'info', 2 => 'primary', 3 => 'warning', 4 => 'success'];
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-lightbulb me-2"></i>Interventions</h3>
        <p class="page-subtitle mb-0">Browse and assign intervention activities to learners.</p>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="/interventions" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="weakness" class="form-select" onchange="this.form.submit()">
                    <option value="">All Weakness Categories</option>
                    <?php foreach ($weaknessCategories as $key => $cat): ?>
                        <option value="<?= $key ?>" <?= $selectedWeakness == $key ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">All Activity Types</option>
                    <option value="game" <?= $selectedType === 'game' ? 'selected' : '' ?>>Interactive Game</option>
                    <option value="drill" <?= $selectedType === 'drill' ? 'selected' : '' ?>>Practice Drill</option>
                    <option value="reading" <?= $selectedType === 'reading' ? 'selected' : '' ?>>Reading Activity</option>
                    <option value="writing" <?= $selectedType === 'writing' ? 'selected' : '' ?>>Writing Activity</option>
                    <option value="audio" <?= $selectedType === 'audio' ? 'selected' : '' ?>>Audio-Based</option>
                    <option value="visual" <?= $selectedType === 'visual' ? 'selected' : '' ?>>Visual Activity</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="interventionList" class="form-control"
                           placeholder="Search interventions...">
                </div>
            </div>
            <div class="col-md-2 text-end">
                <span class="text-muted small"><?= count($interventions) ?> intervention(s)</span>
            </div>
        </form>
    </div>
</div>

<?php if (empty($interventions)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-lightbulb"></i></div>
        <h5>No Interventions Found</h5>
        <p>Try adjusting your filters or check back later.</p>
    </div>
</div>
<?php else: ?>
<div id="interventionList" class="row g-3">
    <?php foreach ($interventions as $intervention):
        $weaknessInfo = $intervention->getWeaknessInfo();
        $wColor = $weaknessColors[$intervention->target_weakness] ?? 'secondary';
    ?>
    <div class="col-md-6" data-searchable>
        <div class="card intervention-card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0"><?= e($intervention->name) ?></h6>
                    <span class="badge bg-<?= $wColor ?> weakness-badge"><?= e($weaknessInfo['name'] ?? '') ?></span>
                </div>
                <p class="text-muted small mb-2"><?= e($intervention->description) ?></p>
                <div class="d-flex gap-3 small text-muted">
                    <span><i class="bi bi-tag me-1"></i><?= e($intervention->getActivityTypeName()) ?></span>
                    <span><i class="bi bi-clock me-1"></i><?= e($intervention->getDurationDisplay()) ?></span>
                    <span><i class="bi bi-mortarboard me-1"></i><?= e($intervention->getGradeLevelRange()) ?></span>
                </div>
                <div class="mt-2">
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-muted">Effectiveness:</small>
                        <div class="progress flex-grow-1" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: <?= ($intervention->effectiveness_score ?? 5) * 10 ?>%"></div>
                        </div>
                        <small class="fw-semibold"><?= $intervention->effectiveness_score ?? 5 ?>/10</small>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <?php if ($intervention->isForTeacher()): ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary me-1"><i class="bi bi-person-workspace me-1"></i>Teacher</span>
                        <?php endif; ?>
                        <?php if ($intervention->isForParent()): ?>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-house me-1"></i>Parent</span>
                        <?php endif; ?>
                    </div>
                    <a href="/interventions/<?= $intervention->id ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>Details
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
