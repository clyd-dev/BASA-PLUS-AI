<?php
/**
 * Learner Progress View
 * Detailed progress tracking with charts and timelines.
 */
$learner = $learner ?? null;
$progressData = $progressData ?? [];
$assessmentResults = $assessmentResults ?? [];
$interventionLogs = $interventionLogs ?? [];
$stats = $stats ?? [];
$skillBreakdown = $skillBreakdown ?? [];

$levelColors = ['independent' => 'success', 'instructional' => 'warning', 'frustration' => 'danger'];
$levelColor = $levelColors[$learner->reading_level ?? ''] ?? 'secondary';
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/learners">Learners</a></li>
            <li class="breadcrumb-item"><a href="/learners/<?= $learner->id ?>"><?= e($learner->getFullName()) ?></a></li>
            <li class="breadcrumb-item active">Progress</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="fw-bold"><i class="bi bi-graph-up me-2"></i><?= e($learner->getFullName()) ?> &mdash; Progress</h3>
        <div>
            <a href="/reports/learner/<?= $learner->id ?>/print" class="btn btn-outline-secondary btn-sm me-1" target="_blank">
                <i class="bi bi-printer me-1"></i>Print
            </a>
            <a href="/assessments/start/<?= $learner->id ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-mic me-1"></i>New Assessment
            </a>
        </div>
    </div>
</div>

<!-- Current Level Banner -->
<div class="card border-0 shadow-sm mb-4 bg-<?= $levelColor ?> bg-opacity-10">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col">
                <strong>Current Reading Level:</strong>
                <span class="badge bg-<?= $levelColor ?> ms-2 fs-6"><?= ucfirst($learner->reading_level ?? 'Not Assessed') ?></span>
            </div>
            <div class="col-auto">
                <span class="text-muted"><?= e($learner->getGradeLevelName()) ?> &bull; <?= $stats['total_assessments'] ?? 0 ?> assessments</span>
            </div>
        </div>
    </div>
</div>

<!-- Progress Charts -->
<div class="row g-4 mb-4">
    <!-- Accuracy Over Time -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Accuracy Over Time</h5>
            </div>
            <div class="card-body">
                <div class="progress-chart-container">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Skill Radar -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-radar me-2"></i>Current Skills</h5>
            </div>
            <div class="card-body">
                <canvas id="skillRadarChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Assessment History -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Assessment History</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($assessmentResults)): ?>
        <div class="text-center py-4">
            <p class="text-muted">No assessment results yet.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr>
                    <th>Date</th><th>Material</th><th>Accuracy</th><th>WPM</th><th>Fluency</th><th>Level</th><th>Weakness</th>
                </tr></thead>
                <tbody>
                <?php foreach ($assessmentResults as $r):
                    $rColor = $levelColors[$r['reading_level'] ?? ''] ?? 'secondary';
                    $weaknessNames = [1 => 'Phonemic', 2 => 'Decoding', 3 => 'Fluency', 4 => 'Comprehension'];
                ?>
                <tr>
                    <td class="small text-muted"><?= format_date($r['assessment_date'] ?? '') ?></td>
                    <td class="fw-semibold"><?= e($r['material_title'] ?? '') ?></td>
                    <td><strong><?= $r['accuracy_rate'] ?>%</strong></td>
                    <td><?= $r['words_per_minute'] ?></td>
                    <td><?= $r['fluency_score'] ?? '-' ?>/10</td>
                    <td><span class="badge bg-<?= $rColor ?>"><?= ucfirst(e($r['reading_level'])) ?></span></td>
                    <td class="small"><?= $weaknessNames[$r['primary_weakness'] ?? 0] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Intervention Timeline -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-lightbulb me-2"></i>Intervention History</h5>
    </div>
    <div class="card-body">
        <?php if (empty($interventionLogs)): ?>
        <p class="text-muted text-center">No interventions assigned yet.</p>
        <?php else: ?>
        <div class="progress-timeline">
            <?php foreach (array_slice($interventionLogs, 0, 10) as $log):
                $statusColors = ['pending' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'skipped' => 'warning'];
                $sColor = $statusColors[$log['status'] ?? ''] ?? 'secondary';
            ?>
            <div class="timeline-item">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong><?= e($log['intervention_name']) ?></strong>
                        <span class="badge bg-<?= $sColor ?> ms-2"><?= ucfirst(e($log['status'])) ?></span>
                        <br><small class="text-muted"><?= e($log['description'] ?? '') ?></small>
                    </div>
                    <small class="text-muted"><?= format_date($log['created_at'] ?? '') ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php
    $dates = array_column($progressData, 'date');
    $accuracies = array_column($progressData, 'accuracy_rate');
    $wpms = array_column($progressData, 'words_per_minute');
    ?>

    // Progress Line Chart
    const progressCtx = document.getElementById('progressChart');
    if (progressCtx && <?= count($dates) ?> > 0) {
        new Chart(progressCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($dates) ?>,
                datasets: [{
                    label: 'Accuracy (%)',
                    data: <?= json_encode($accuracies) ?>,
                    borderColor: '#1a73e8',
                    backgroundColor: 'rgba(26,115,232,0.1)',
                    fill: true,
                    tension: 0.3
                }, {
                    label: 'WPM',
                    data: <?= json_encode($wpms) ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40,167,69,0.1)',
                    fill: false,
                    tension: 0.3,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100, title: { display: true, text: 'Accuracy (%)' } },
                    y1: { beginAtZero: true, position: 'right', title: { display: true, text: 'WPM' }, grid: { drawOnChartArea: false } }
                },
                plugins: {
                    annotation: {
                        annotations: {
                            line90: { type: 'line', yMin: 90, yMax: 90, borderColor: '#ffc107', borderDash: [5,5], borderWidth: 1 },
                            line97: { type: 'line', yMin: 97, yMax: 97, borderColor: '#28a745', borderDash: [5,5], borderWidth: 1 }
                        }
                    }
                }
            }
        });
    }

    // Skill Radar
    const radarCtx = document.getElementById('skillRadarChart');
    if (radarCtx) {
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: ['Phonemic', 'Decoding', 'Fluency', 'Comprehension'],
                datasets: [{
                    label: 'Score',
                    data: [<?= $skillBreakdown['phonemic_awareness'] ?? 0 ?>, <?= $skillBreakdown['decoding'] ?? 0 ?>, <?= ($skillBreakdown['fluency'] ?? 0) * 10 ?>, <?= $skillBreakdown['comprehension'] ?? 0 ?>],
                    backgroundColor: 'rgba(26,115,232,0.15)',
                    borderColor: '#1a73e8',
                    pointBackgroundColor: '#1a73e8',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: { r: { beginAtZero: true, max: 100, ticks: { stepSize: 20 } } },
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
