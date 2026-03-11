<?php
/**
 * Reports Index View
 * Overview of reports with learner selection and reading level distribution.
 */
$learners = $learners ?? [];
$stats = $stats ?? [];
$distribution = $distribution ?? ['independent' => 0, 'instructional' => 0, 'frustration' => 0, 'not_assessed' => 0];
$total = count($learners);
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-bar-chart-line me-2"></i>Reports</h3>
        <p class="page-subtitle mb-0">View and generate reports on learner reading progress.</p>
    </div>
</div>

<!-- Reading Level Distribution -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-6 fw-bold text-primary"><?= $total ?></div>
                <small class="text-muted">Total Learners</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 border-start border-success border-3">
            <div class="card-body text-center">
                <div class="display-6 fw-bold text-success"><?= $distribution['independent'] ?></div>
                <small class="text-muted">Independent (97-100%)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 border-start border-warning border-3">
            <div class="card-body text-center">
                <div class="display-6 fw-bold text-warning"><?= $distribution['instructional'] ?></div>
                <small class="text-muted">Instructional (90-96%)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 border-start border-danger border-3">
            <div class="card-body text-center">
                <div class="display-6 fw-bold text-danger"><?= $distribution['frustration'] ?></div>
                <small class="text-muted">Frustration (<90%)</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-pie-chart me-2"></i>Reading Level Distribution
            </div>
            <div class="card-body">
                <canvas id="distributionChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-graph-up me-2"></i>Assessment Summary
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="h4 fw-bold text-primary mb-0"><?= $stats['total_assessments'] ?? 0 ?></div>
                        <small class="text-muted">Assessments</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 fw-bold text-info mb-0"><?= number_format($stats['avg_accuracy'] ?? 0, 1) ?>%</div>
                        <small class="text-muted">Avg Accuracy</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 fw-bold text-secondary mb-0"><?= number_format($stats['avg_wpm'] ?? 0, 0) ?></div>
                        <small class="text-muted">Avg WPM</small>
                    </div>
                </div>
                <?php if ($total > 0): ?>
                <div class="progress-stacked mb-2" style="height: 24px;">
                    <?php
                        $pctInd = $total > 0 ? round(($distribution['independent'] / $total) * 100) : 0;
                        $pctIns = $total > 0 ? round(($distribution['instructional'] / $total) * 100) : 0;
                        $pctFr = $total > 0 ? round(($distribution['frustration'] / $total) * 100) : 0;
                        $pctNa = 100 - $pctInd - $pctIns - $pctFr;
                    ?>
                    <div class="progress" style="width: <?= $pctInd ?>%">
                        <div class="progress-bar bg-success"><?= $pctInd ?>%</div>
                    </div>
                    <div class="progress" style="width: <?= $pctIns ?>%">
                        <div class="progress-bar bg-warning"><?= $pctIns ?>%</div>
                    </div>
                    <div class="progress" style="width: <?= $pctFr ?>%">
                        <div class="progress-bar bg-danger"><?= $pctFr ?>%</div>
                    </div>
                    <div class="progress" style="width: <?= $pctNa ?>%">
                        <div class="progress-bar bg-secondary"><?= $pctNa ?>%</div>
                    </div>
                </div>
                <div class="d-flex justify-content-between small text-muted">
                    <span><i class="bi bi-circle-fill text-success me-1"></i>Independent</span>
                    <span><i class="bi bi-circle-fill text-warning me-1"></i>Instructional</span>
                    <span><i class="bi bi-circle-fill text-danger me-1"></i>Frustration</span>
                    <span><i class="bi bi-circle-fill text-secondary me-1"></i>Not Assessed</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Learner Reports Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-people me-2"></i>Individual Learner Reports</span>
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="searchFilter" data-target="reportTable" class="form-control" placeholder="Search learners...">
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($learners)): ?>
        <div class="text-center py-5">
            <div class="empty-icon"><i class="bi bi-bar-chart-line"></i></div>
            <h5>No Learners Yet</h5>
            <p class="text-muted">Add learners and complete assessments to generate reports.</p>
            <a href="/learners/create" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>Add Learner
            </a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Learner</th>
                        <th>Grade</th>
                        <th>Reading Level</th>
                        <th>Last Assessment</th>
                        <th>Accuracy</th>
                        <th>WPM</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="reportTable">
                    <?php foreach ($learners as $learner): ?>
                    <?php
                        $levelColors = [
                            'independent' => 'success',
                            'instructional' => 'warning',
                            'frustration' => 'danger'
                        ];
                        $levelColor = $levelColors[$learner->reading_level ?? ''] ?? 'secondary';
                        $levelLabel = $learner->reading_level ? ucfirst($learner->reading_level) : 'Not Assessed';
                    ?>
                    <tr data-searchable>
                        <td>
                            <div class="fw-semibold"><?= e($learner->getFullName()) ?></div>
                            <?php if ($learner->lrn): ?>
                            <small class="text-muted">LRN: <?= e($learner->lrn) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($learner->getGradeLevelName()) ?></td>
                        <td><span class="badge bg-<?= $levelColor ?>"><?= $levelLabel ?></span></td>
                        <td>
                            <?php if ($learner->last_assessment_date ?? null): ?>
                                <?= date('M j, Y', strtotime($learner->last_assessment_date)) ?>
                            <?php else: ?>
                                <span class="text-muted">--</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($learner->latest_accuracy ?? null): ?>
                                <span class="fw-semibold"><?= number_format($learner->latest_accuracy, 1) ?>%</span>
                            <?php else: ?>
                                <span class="text-muted">--</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($learner->latest_wpm ?? null): ?>
                                <?= number_format($learner->latest_wpm, 0) ?>
                            <?php else: ?>
                                <span class="text-muted">--</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="/reports/learner/<?= $learner->id ?>" class="btn btn-sm btn-outline-primary" title="View Report">
                                <i class="bi bi-file-earmark-bar-graph me-1"></i>Report
                            </a>
                            <a href="/reports/learner/<?= $learner->id ?>/print" class="btn btn-sm btn-outline-secondary" title="Print" target="_blank">
                                <i class="bi bi-printer"></i>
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
    const dist = <?= json_encode($distribution) ?>;
    const ctx = document.getElementById('distributionChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Independent', 'Instructional', 'Frustration', 'Not Assessed'],
                datasets: [{
                    data: [dist.independent, dist.instructional, dist.frustration, dist.not_assessed],
                    backgroundColor: ['#198754', '#ffc107', '#dc3545', '#6c757d'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
