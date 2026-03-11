<?php
/**
 * Learner Report View
 * Detailed individual learner reading progress report.
 */
$learner = $learner ?? null;
$assessmentResults = $assessmentResults ?? [];
$progressData = $progressData ?? [];
$interventionLogs = $interventionLogs ?? [];
$stats = $stats ?? [];
$skillBreakdown = $skillBreakdown ?? [];

$levelColors = ['independent' => 'success', 'instructional' => 'warning', 'frustration' => 'danger'];
$levelColor = $levelColors[$learner->reading_level ?? ''] ?? 'secondary';
$levelLabel = $learner->reading_level ? ucfirst($learner->reading_level) : 'Not Assessed';

$weaknessLabels = [
    1 => 'Phonemic Awareness',
    2 => 'Decoding Accuracy',
    3 => 'Oral Reading Fluency',
    4 => 'Reading Comprehension'
];
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/reports">Reports</a></li>
        <li class="breadcrumb-item active"><?= e($learner->getFullName()) ?></li>
    </ol>
</nav>

<!-- Learner Header -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                <?php $initials = strtoupper(substr($learner->first_name, 0, 1) . substr($learner->last_name, 0, 1)); ?>
                <div class="learner-avatar" style="width:64px;height:64px;font-size:1.5rem;"><?= $initials ?></div>
            </div>
            <div class="col">
                <h4 class="fw-bold mb-1"><?= e($learner->getFullName()) ?></h4>
                <div class="text-muted">
                    <?= e($learner->getGradeLevelName()) ?>
                    <?php if ($learner->lrn): ?>
                        &bull; LRN: <?= e($learner->lrn) ?>
                    <?php endif; ?>
                    <?php if ($learner->gender): ?>
                        &bull; <?= ucfirst(e($learner->gender)) ?>
                    <?php endif; ?>
                    <?php if ($learner->getAge()): ?>
                        &bull; <?= $learner->getAge() ?> years old
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-auto">
                <span class="badge bg-<?= $levelColor ?> fs-6 px-3 py-2"><?= $levelLabel ?></span>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <a href="/reports/learner/<?= $learner->id ?>/print" class="btn btn-outline-secondary" target="_blank">
                        <i class="bi bi-printer me-1"></i>Print
                    </a>
                    <a href="/reports/learner/<?= $learner->id ?>/pdf" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-primary mb-0"><?= $stats['total_assessments'] ?? 0 ?></div>
                <small class="text-muted">Total Assessments</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-info mb-0"><?= number_format($stats['avg_accuracy'] ?? 0, 1) ?>%</div>
                <small class="text-muted">Avg Accuracy</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-secondary mb-0"><?= number_format($stats['avg_wpm'] ?? 0, 0) ?></div>
                <small class="text-muted">Avg WPM</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <div class="h3 fw-bold text-success mb-0"><?= $stats['completed_interventions'] ?? 0 ?></div>
                <small class="text-muted">Interventions Done</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-graph-up me-2"></i>Progress Over Time
            </div>
            <div class="card-body">
                <canvas id="progressChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-diagram-3 me-2"></i>Skill Breakdown
            </div>
            <div class="card-body">
                <canvas id="skillChart" height="280"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Skill Detail Cards -->
<?php if (!empty($skillBreakdown)): ?>
<div class="row g-3 mb-4">
    <?php foreach ($weaknessLabels as $catId => $catName): ?>
    <?php
        $score = $skillBreakdown[$catId] ?? 0;
        $scoreColor = $score >= 80 ? 'success' : ($score >= 60 ? 'warning' : 'danger');
        $icons = [1 => 'ear', 2 => 'spellcheck', 3 => 'mic', 4 => 'book'];
        $icon = $icons[$catId] ?? 'star';
    ?>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-<?= $icon ?> display-6 text-<?= $scoreColor ?> mb-2"></i>
                <h6 class="fw-semibold"><?= $catName ?></h6>
                <div class="progress mb-2" style="height: 8px;">
                    <div class="progress-bar bg-<?= $scoreColor ?>" style="width: <?= $score ?>%"></div>
                </div>
                <span class="fw-bold text-<?= $scoreColor ?>"><?= number_format($score, 0) ?>%</span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Assessment History -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-clock-history me-2"></i>Assessment History
    </div>
    <div class="card-body p-0">
        <?php if (empty($assessmentResults)): ?>
        <div class="text-center py-4">
            <p class="text-muted mb-0">No assessments recorded yet.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Material</th>
                        <th>Language</th>
                        <th>Accuracy</th>
                        <th>WPM</th>
                        <th>Level</th>
                        <th>Weakness</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assessmentResults as $result): ?>
                    <?php
                        $rLevel = $result->reading_level ?? '';
                        $rColor = $levelColors[$rLevel] ?? 'secondary';
                        $rLabel = $rLevel ? ucfirst($rLevel) : '--';
                        $weakness = $weaknessLabels[$result->primary_weakness ?? 0] ?? '--';
                    ?>
                    <tr>
                        <td><?= date('M j, Y', strtotime($result->created_at)) ?></td>
                        <td><?= e($result->material_title ?? 'N/A') ?></td>
                        <td>
                            <span class="badge bg-light text-dark"><?= ucfirst(e($result->language ?? '--')) ?></span>
                        </td>
                        <td>
                            <span class="fw-semibold"><?= number_format($result->accuracy_rate ?? 0, 1) ?>%</span>
                        </td>
                        <td><?= number_format($result->words_per_minute ?? 0, 0) ?></td>
                        <td><span class="badge bg-<?= $rColor ?>"><?= $rLabel ?></span></td>
                        <td><span class="badge bg-light text-dark"><?= $weakness ?></span></td>
                        <td class="text-end">
                            <a href="/assessments/<?= $result->assessment_id ?? $result->id ?>/results" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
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

<!-- Intervention History -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-lightbulb me-2"></i>Intervention History
    </div>
    <div class="card-body p-0">
        <?php if (empty($interventionLogs)): ?>
        <div class="text-center py-4">
            <p class="text-muted mb-0">No interventions assigned yet.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Intervention</th>
                        <th>Target Area</th>
                        <th>Status</th>
                        <th>Assigned</th>
                        <th>Completed</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($interventionLogs as $log): ?>
                    <?php
                        $statusColors = ['pending' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'skipped' => 'warning'];
                        $sColor = $statusColors[$log->status ?? ''] ?? 'secondary';
                    ?>
                    <tr>
                        <td class="fw-semibold"><?= e($log->intervention_name ?? 'N/A') ?></td>
                        <td>
                            <span class="badge bg-light text-dark">
                                <?= $weaknessLabels[$log->target_weakness ?? 0] ?? '--' ?>
                            </span>
                        </td>
                        <td><span class="badge bg-<?= $sColor ?>"><?= ucfirst(e($log->status ?? 'pending')) ?></span></td>
                        <td><?= $log->assigned_at ? date('M j, Y', strtotime($log->assigned_at)) : '--' ?></td>
                        <td><?= $log->completed_at ? date('M j, Y', strtotime($log->completed_at)) : '--' ?></td>
                        <td>
                            <small class="text-muted"><?= e(mb_strimwidth($log->notes ?? '', 0, 50, '...')) ?></small>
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
    // Progress Over Time Chart
    const progressData = <?= json_encode($progressData) ?>;
    const progressCtx = document.getElementById('progressChart');
    if (progressCtx && progressData.length > 0) {
        const labels = progressData.map(d => d.date);
        new Chart(progressCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Accuracy (%)',
                        data: progressData.map(d => d.accuracy),
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.1)',
                        fill: true,
                        tension: 0.3,
                        yAxisID: 'y'
                    },
                    {
                        label: 'WPM',
                        data: progressData.map(d => d.wpm),
                        borderColor: '#6c757d',
                        backgroundColor: 'rgba(108,117,125,0.1)',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: { type: 'linear', position: 'left', min: 0, max: 100, title: { display: true, text: 'Accuracy (%)' } },
                    y1: { type: 'linear', position: 'right', min: 0, title: { display: true, text: 'WPM' }, grid: { drawOnChartArea: false } }
                },
                plugins: { legend: { position: 'top' } }
            }
        });
    } else if (progressCtx) {
        progressCtx.parentElement.innerHTML = '<div class="text-center py-5 text-muted">Not enough data to display progress chart.</div>';
    }

    // Skill Radar Chart
    const skills = <?= json_encode($skillBreakdown) ?>;
    const skillCtx = document.getElementById('skillChart');
    if (skillCtx && Object.keys(skills).length > 0) {
        const skillLabels = ['Phonemic\nAwareness', 'Decoding\nAccuracy', 'Oral Reading\nFluency', 'Reading\nComprehension'];
        const skillValues = [skills[1] || 0, skills[2] || 0, skills[3] || 0, skills[4] || 0];
        new Chart(skillCtx, {
            type: 'radar',
            data: {
                labels: skillLabels,
                datasets: [{
                    label: 'Skill Level',
                    data: skillValues,
                    backgroundColor: 'rgba(13,110,253,0.15)',
                    borderColor: '#0d6efd',
                    pointBackgroundColor: '#0d6efd',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { r: { min: 0, max: 100, ticks: { stepSize: 20 } } },
                plugins: { legend: { display: false } }
            }
        });
    } else if (skillCtx) {
        skillCtx.parentElement.innerHTML = '<div class="text-center py-5 text-muted">No skill data available yet.</div>';
    }
});
</script>
