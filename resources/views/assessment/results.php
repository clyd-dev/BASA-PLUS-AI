<?php
/**
 * Assessment Results View
 * Displays AI analysis results: scores, weakness classification, word comparison, and intervention recommendations.
 */
$result = $result ?? null;
$learner = $learner ?? null;
$material = $material ?? null;
$assessment = $assessment ?? null;
$readingLevelInfo = $readingLevelInfo ?? [];
$errorBreakdown = $errorBreakdown ?? [];
$skillScores = $skillScores ?? [];
$comparison = $comparison ?? null;
$recommendations = $recommendations ?? [];
$mlAnalysis = $result ? $result->getMLAnalysis() : [];
$overallScore = $result ? $result->calculateOverallScore() : 0;
?>

<div class="row mb-3">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/assessments">Assessments</a></li>
                <li class="breadcrumb-item active">Results</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold"><i class="bi bi-graph-up me-2"></i>Assessment Results</h3>
        <p class="text-muted mb-0">
            <strong><?= e($learner->getFullName()) ?></strong> &bull;
            <?= e($material->title ?? '') ?> &bull;
            <?= format_date($assessment->assessed_at ?? $assessment->created_at) ?>
        </p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="/reports/learner/<?= $learner->id ?>/print" class="btn btn-outline-secondary me-1" target="_blank">
            <i class="bi bi-printer me-1"></i>Print
        </a>
        <a href="/reports/learner/<?= $learner->id ?>/pdf" class="btn btn-outline-primary">
            <i class="bi bi-file-pdf me-1"></i>Download PDF
        </a>
    </div>
</div>

<!-- Score Summary Cards -->
<div class="row g-3 mb-4">
    <!-- Overall Score -->
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Overall Score</h6>
                <div class="position-relative d-inline-block mb-2">
                    <canvas id="overallScoreGauge" width="120" height="120"></canvas>
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <span class="fw-bold fs-3"><?= round($overallScore) ?></span>
                    </div>
                </div>
                <p class="mb-0 small text-muted">/100</p>
            </div>
        </div>
    </div>

    <!-- Accuracy -->
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Accuracy Rate</h6>
                <h2 class="fw-bold mb-1" style="color:<?= $readingLevelInfo['color'] ?? '#6c757d' ?>">
                    <?= $result->accuracy_rate ?>%
                </h2>
                <span class="badge" style="background-color:<?= $readingLevelInfo['color'] ?? '#6c757d' ?>">
                    <?= e($readingLevelInfo['name'] ?? 'N/A') ?>
                </span>
                <?php if ($comparison): ?>
                    <div class="mt-2 small">
                        <?php $change = $comparison['accuracy_change']; ?>
                        <span class="text-<?= $change >= 0 ? 'success' : 'danger' ?>">
                            <i class="bi bi-arrow-<?= $change >= 0 ? 'up' : 'down' ?>"></i>
                            <?= abs(round($change, 1)) ?>% from last
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Words Per Minute -->
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Words Per Minute</h6>
                <h2 class="fw-bold mb-1 text-primary"><?= round($result->words_per_minute) ?></h2>
                <small class="text-muted">WPM</small>
                <?php if ($comparison): ?>
                    <div class="mt-2 small">
                        <?php $wpmChange = $comparison['wpm_change']; ?>
                        <span class="text-<?= $wpmChange >= 0 ? 'success' : 'danger' ?>">
                            <i class="bi bi-arrow-<?= $wpmChange >= 0 ? 'up' : 'down' ?>"></i>
                            <?= abs(round($wpmChange, 1)) ?> WPM from last
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Fluency Score -->
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Fluency Score</h6>
                <h2 class="fw-bold mb-1 text-info"><?= $result->fluency_score ?? 0 ?></h2>
                <small class="text-muted">/10</small>
                <div class="progress mt-2" style="height:6px;">
                    <div class="progress-bar bg-info" style="width:<?= ($result->fluency_score ?? 0) * 10 ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row g-4 mb-4">

    <!-- Primary Weakness + Skill Radar Chart -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold"><i class="bi bi-bullseye me-2"></i>AI Weakness Analysis</h5>
            </div>
            <div class="card-body">
                <?php $weaknessInfo = $result->getPrimaryWeaknessInfo(); ?>
                <?php if ($weaknessInfo): ?>
                <div class="alert alert-warning border-0 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Primary Weakness: <?= e($weaknessInfo['name']) ?></strong>
                            <p class="mb-0 small"><?= e($weaknessInfo['description']) ?></p>
                            <small class="text-muted">
                                Confidence: <?= round(($result->confidence_score ?? 0) * 100) ?>%
                            </small>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Skill Radar Chart -->
                <canvas id="skillRadarChart" height="280"></canvas>
            </div>
        </div>
    </div>

    <!-- Error Breakdown -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold"><i class="bi bi-bug me-2"></i>Error Breakdown</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                            <span class="small">Substitutions</span>
                            <span class="badge bg-danger"><?= $errorBreakdown['substitutions'] ?? 0 ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                            <span class="small">Omissions</span>
                            <span class="badge bg-warning text-dark"><?= $errorBreakdown['omissions'] ?? 0 ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                            <span class="small">Insertions</span>
                            <span class="badge bg-info"><?= $errorBreakdown['insertions'] ?? 0 ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                            <span class="small">Repetitions</span>
                            <span class="badge bg-secondary"><?= $errorBreakdown['repetitions'] ?? 0 ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                            <span class="small">Self-Corrections</span>
                            <span class="badge bg-success"><?= $errorBreakdown['self_corrections'] ?? 0 ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                            <span class="small fw-bold">Total Errors</span>
                            <span class="badge bg-dark"><?= $errorBreakdown['total'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>

                <!-- Error Distribution Chart -->
                <canvas id="errorChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Word-by-Word Comparison -->
<?php $wordComparison = $mlAnalysis['word_comparison'] ?? []; ?>
<?php if (!empty($wordComparison)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold"><i class="bi bi-text-left me-2"></i>Word-by-Word Comparison</h5>
                <small class="text-muted">Reference text vs. what the learner read</small>
            </div>
            <div class="card-body">
                <div class="word-comparison p-3 bg-light rounded" style="line-height:2.5; font-size:1.1rem;">
                    <?php foreach ($wordComparison as $word): ?>
                        <?php
                        $status = $word['status'] ?? 'correct';
                        $classes = [
                            'correct' => 'text-success',
                            'substitution' => 'text-danger fw-bold text-decoration-underline',
                            'omission' => 'text-warning text-decoration-line-through',
                            'insertion' => 'text-info fst-italic'
                        ];
                        $cls = $classes[$status] ?? '';
                        $ref = $word['reference'] ?? '';
                        $spk = $word['spoken'] ?? '';
                        ?>
                        <?php if ($status === 'correct'): ?>
                            <span class="<?= $cls ?>"><?= e($ref) ?></span>
                        <?php elseif ($status === 'substitution'): ?>
                            <span class="<?= $cls ?>" title="Read as: <?= e($spk) ?>"
                                  data-bs-toggle="tooltip">
                                <?= e($ref) ?><sup class="text-danger">[<?= e($spk) ?>]</sup>
                            </span>
                        <?php elseif ($status === 'omission'): ?>
                            <span class="<?= $cls ?>" title="Word was skipped"
                                  data-bs-toggle="tooltip"><?= e($ref) ?></span>
                        <?php elseif ($status === 'insertion'): ?>
                            <span class="<?= $cls ?>" title="Extra word added"
                                  data-bs-toggle="tooltip">+<?= e($spk) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <div class="mt-2 d-flex gap-3 flex-wrap">
                    <small><span class="text-success">&#9632;</span> Correct</small>
                    <small><span class="text-danger">&#9632;</span> Substitution</small>
                    <small><span class="text-warning">&#9632;</span> Omission</small>
                    <small><span class="text-info">&#9632;</span> Insertion</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- AI Interpretation -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <h5 class="fw-bold"><i class="bi bi-robot me-2"></i>AI Interpretation</h5>
                <p class="mb-1"><?= e($result->getScoreInterpretation()) ?></p>
                <p class="mb-0 text-muted small">
                    <?= e($result->getWPMInterpretation($learner->grade_level)) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Intervention Recommendations -->
<?php if (!empty($recommendations)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-lightbulb-fill text-warning me-2"></i>Recommended Interventions
                </h5>
                <a href="/interventions" class="btn btn-sm btn-outline-primary">Browse All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($recommendations as $rec): ?>
                    <?php
                        $intervention = is_array($rec) ? $rec : $rec->toArray();
                        $name = $intervention['name'] ?? $intervention->name ?? 'Intervention';
                        $desc = $intervention['description'] ?? $intervention->description ?? '';
                        $duration = $intervention['estimated_duration'] ?? 15;
                        $type = $intervention['activity_type'] ?? 'drill';
                        $iid = $intervention['id'] ?? 0;

                        $typeIcons = [
                            'game' => 'controller',
                            'drill' => 'arrow-repeat',
                            'reading' => 'book',
                            'writing' => 'pencil',
                            'audio' => 'volume-up',
                            'visual' => 'image'
                        ];
                        $icon = $typeIcons[$type] ?? 'star';
                    ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex gap-3">
                                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:48px;height:48px;">
                                    <i class="bi bi-<?= $icon ?> text-warning fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1"><?= e($name) ?></h6>
                                    <p class="mb-1 small text-muted"><?= e(substr($desc, 0, 150)) ?>...</p>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-light text-dark">
                                            <i class="bi bi-clock me-1"></i><?= $duration ?> min
                                        </span>
                                        <span class="badge bg-light text-dark">
                                            <i class="bi bi-<?= $icon ?> me-1"></i><?= ucfirst($type) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="/interventions/<?= $iid ?>" class="btn btn-sm btn-outline-secondary" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="/interventions/assign" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="intervention_id" value="<?= $iid ?>">
                                    <input type="hidden" name="learner_id" value="<?= $learner->id ?>">
                                    <input type="hidden" name="assessment_result_id" value="<?= $result->id ?>">
                                    <button type="submit" class="btn btn-sm btn-primary" title="Assign to learner">
                                        <i class="bi bi-plus-lg"></i> Assign
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Action Buttons -->
<div class="row">
    <div class="col-12 d-flex gap-2 flex-wrap">
        <a href="/assessments/new" class="btn btn-primary">
            <i class="bi bi-mic-fill me-1"></i>New Assessment
        </a>
        <a href="/learners/<?= $learner->id ?>/progress" class="btn btn-outline-info">
            <i class="bi bi-graph-up me-1"></i>View Progress History
        </a>
        <a href="/assessments" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Assessments
        </a>
    </div>
</div>

<!-- Charts Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));

    // Overall Score Gauge
    const gaugeCtx = document.getElementById('overallScoreGauge');
    if (gaugeCtx) {
        const score = <?= round($overallScore) ?>;
        const color = score >= 80 ? '#28a745' : score >= 60 ? '#ffc107' : '#dc3545';
        new Chart(gaugeCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [score, 100 - score],
                    backgroundColor: [color, '#e9ecef'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '75%',
                responsive: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });
    }

    // Skill Radar Chart
    const radarCtx = document.getElementById('skillRadarChart');
    if (radarCtx) {
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: ['Accuracy', 'Fluency', 'Phonemic\nAwareness', 'Comprehension', 'Prosody'],
                datasets: [{
                    label: 'Current Assessment',
                    data: [
                        <?= $skillScores['accuracy'] ?? 0 ?>,
                        <?= $skillScores['fluency'] ?? 0 ?>,
                        <?= $skillScores['phonemic'] ?? 0 ?>,
                        <?= $skillScores['comprehension'] ?? 0 ?>,
                        <?= $skillScores['prosody'] ?? 0 ?>
                    ],
                    backgroundColor: 'rgba(26, 115, 232, 0.15)',
                    borderColor: '#1a73e8',
                    borderWidth: 2,
                    pointBackgroundColor: '#1a73e8',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    r: {
                        min: 0, max: 100,
                        ticks: { stepSize: 20, display: false },
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        angleLines: { color: 'rgba(0,0,0,0.1)' },
                        pointLabels: { font: { size: 11 } }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    }

    // Error Breakdown Chart
    const errorCtx = document.getElementById('errorChart');
    if (errorCtx) {
        new Chart(errorCtx, {
            type: 'bar',
            data: {
                labels: ['Substitutions', 'Omissions', 'Insertions', 'Repetitions', 'Self-Corrections'],
                datasets: [{
                    data: [
                        <?= $errorBreakdown['substitutions'] ?? 0 ?>,
                        <?= $errorBreakdown['omissions'] ?? 0 ?>,
                        <?= $errorBreakdown['insertions'] ?? 0 ?>,
                        <?= $errorBreakdown['repetitions'] ?? 0 ?>,
                        <?= $errorBreakdown['self_corrections'] ?? 0 ?>
                    ],
                    backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#6c757d', '#28a745']
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }
});
</script>
