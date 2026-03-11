<?php
/**
 * Class Report View
 * Class-level reading progress report.
 */
$classInfo = $classInfo ?? null;
$learnerRows = $learnerRows ?? [];

$levelColors = ['independent' => 'success', 'instructional' => 'warning', 'frustration' => 'danger'];

// Calculate class-level stats
$totalLearners = count($learnerRows);
$assessed = 0;
$dist = ['independent' => 0, 'instructional' => 0, 'frustration' => 0];
$totalAccuracy = 0;
$totalWpm = 0;
$assessedCount = 0;

foreach ($learnerRows as $row) {
    $level = $row->latest_level ?? null;
    if ($level && isset($dist[$level])) {
        $dist[$level]++;
        $assessed++;
    }
    if ($row->accuracy_rate ?? null) {
        $totalAccuracy += $row->accuracy_rate;
        $totalWpm += ($row->words_per_minute ?? 0);
        $assessedCount++;
    }
}
$avgAccuracy = $assessedCount > 0 ? $totalAccuracy / $assessedCount : 0;
$avgWpm = $assessedCount > 0 ? $totalWpm / $assessedCount : 0;
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/reports">Reports</a></li>
        <li class="breadcrumb-item active">Class Report</li>
    </ol>
</nav>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            <i class="bi bi-building me-2"></i>
            <?= e($classInfo->name ?? 'Class Report') ?>
        </h3>
        <p class="page-subtitle mb-0">
            <?php if ($classInfo->grade_level ?? null): ?>
                Grade <?= e($classInfo->grade_level) ?>
            <?php endif; ?>
            <?php if ($classInfo->section ?? null): ?>
                &bull; Section <?= e($classInfo->section) ?>
            <?php endif; ?>
            &bull; <?= $totalLearners ?> learner(s)
        </p>
    </div>
    <div class="btn-group">
        <button class="btn btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Print
        </button>
    </div>
</div>

<!-- Class Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-primary mb-0"><?= $totalLearners ?></div>
                <small class="text-muted">Total Learners</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-info mb-0"><?= number_format($avgAccuracy, 1) ?>%</div>
                <small class="text-muted">Avg Accuracy</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-secondary mb-0"><?= number_format($avgWpm, 0) ?></div>
                <small class="text-muted">Avg WPM</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-warning mb-0"><?= $assessed ?> / <?= $totalLearners ?></div>
                <small class="text-muted">Assessed</small>
            </div>
        </div>
    </div>
</div>

<!-- Distribution Chart + Breakdown -->
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-pie-chart me-2"></i>Reading Level Distribution
            </div>
            <div class="card-body">
                <canvas id="classDistChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-bar-chart me-2"></i>Level Breakdown
            </div>
            <div class="card-body">
                <?php foreach (['independent' => 'Independent (97-100%)', 'instructional' => 'Instructional (90-96%)', 'frustration' => 'Frustration (<90%)'] as $key => $label): ?>
                <?php $pct = $totalLearners > 0 ? round(($dist[$key] / $totalLearners) * 100) : 0; ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold"><?= $label ?></span>
                        <span class="text-muted"><?= $dist[$key] ?> learner(s) (<?= $pct ?>%)</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar bg-<?= $levelColors[$key] ?>" style="width: <?= $pct ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php $notAssessed = $totalLearners - $assessed; ?>
                <?php if ($notAssessed > 0): ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">Not Yet Assessed</span>
                        <span class="text-muted"><?= $notAssessed ?> learner(s)</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar bg-secondary" style="width: <?= round(($notAssessed / $totalLearners) * 100) ?>%"></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Learner Details Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-people me-2"></i>Learner Details</span>
        <div class="input-group" style="max-width: 280px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="searchFilter" data-target="classTable" class="form-control" placeholder="Search...">
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($learnerRows)): ?>
        <div class="text-center py-4">
            <p class="text-muted mb-0">No learners in this class.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Accuracy</th>
                        <th>WPM</th>
                        <th>Reading Level</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="classTable">
                    <?php $i = 1; foreach ($learnerRows as $row): ?>
                    <?php
                        $rLevel = $row->latest_level ?? null;
                        $rColor = $levelColors[$rLevel ?? ''] ?? 'secondary';
                        $rLabel = $rLevel ? ucfirst($rLevel) : 'Not Assessed';
                    ?>
                    <tr data-searchable>
                        <td><?= $i++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= e(($row->last_name ?? '') . ', ' . ($row->first_name ?? '')) ?></div>
                        </td>
                        <td>
                            <?php if ($row->accuracy_rate ?? null): ?>
                                <span class="fw-semibold"><?= number_format($row->accuracy_rate, 1) ?>%</span>
                            <?php else: ?>
                                <span class="text-muted">--</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row->words_per_minute ?? null): ?>
                                <?= number_format($row->words_per_minute, 0) ?>
                            <?php else: ?>
                                <span class="text-muted">--</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-<?= $rColor ?>"><?= $rLabel ?></span></td>
                        <td class="text-end">
                            <a href="/reports/learner/<?= $row->id ?>" class="btn btn-sm btn-outline-primary" title="View Report">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dist = <?= json_encode($dist) ?>;
    const notAssessed = <?= $totalLearners - $assessed ?>;
    const ctx = document.getElementById('classDistChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Independent', 'Instructional', 'Frustration', 'Not Assessed'],
                datasets: [{
                    data: [dist.independent, dist.instructional, dist.frustration, notAssessed],
                    backgroundColor: ['#198754', '#ffc107', '#dc3545', '#6c757d'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
});
</script>
