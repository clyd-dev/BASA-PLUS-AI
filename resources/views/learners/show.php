<?php
/**
 * Learner Profile View
 */
$learner = $learner ?? null;
$assessments = $assessments ?? [];
$stats = $stats ?? ['total_assessments' => 0, 'average_accuracy' => 0, 'completed_interventions' => 0, 'practice_sessions' => 0];
$pendingInterventions = $pendingInterventions ?? [];
$skillBreakdown = $skillBreakdown ?? [];

$levelColors = ['independent' => 'success', 'instructional' => 'warning', 'frustration' => 'danger'];
$levelColor = $levelColors[$learner->reading_level ?? ''] ?? 'secondary';
$levelLabel = $learner->reading_level ? ucfirst($learner->reading_level) : 'Not Assessed';
$initials = strtoupper(substr($learner->first_name, 0, 1) . substr($learner->last_name, 0, 1));
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/learners">Learners</a></li>
            <li class="breadcrumb-item active"><?= e($learner->getFullName()) ?></li>
        </ol>
    </nav>
</div>

<!-- Learner Header -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="learner-avatar" style="width:72px;height:72px;font-size:1.8rem;"><?= $initials ?></div>
            </div>
            <div class="col">
                <h4 class="fw-bold mb-1"><?= e($learner->getFullName()) ?></h4>
                <div class="text-muted">
                    <?= e($learner->getGradeLevelName()) ?>
                    <?php if ($learner->gender): ?> &bull; <?= ucfirst(e($learner->gender)) ?><?php endif; ?>
                    <?php if ($learner->getAge()): ?> &bull; <?= $learner->getAge() ?> years old<?php endif; ?>
                    <?php if ($learner->lrn): ?> &bull; LRN: <?= e($learner->lrn) ?><?php endif; ?>
                </div>
            </div>
            <div class="col-auto">
                <span class="badge bg-<?= $levelColor ?> badge-reading-level fs-6 px-3 py-2"><?= $levelLabel ?></span>
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Actions</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/assessments/start/<?= $learner->id ?>"><i class="bi bi-mic me-2"></i>New Assessment</a></li>
                        <li><a class="dropdown-item" href="/learners/<?= $learner->id ?>/progress"><i class="bi bi-graph-up me-2"></i>View Progress</a></li>
                        <li><a class="dropdown-item" href="/learners/<?= $learner->id ?>/edit"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><button class="dropdown-item text-danger btn-delete" data-url="/learners/<?= $learner->id ?>" data-name="<?= e($learner->getFullName()) ?>"><i class="bi bi-trash me-2"></i>Delete</button></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body text-center">
            <h3 class="fw-bold text-primary mb-0"><?= $stats['total_assessments'] ?></h3>
            <small class="text-muted">Assessments</small>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body text-center">
            <h3 class="fw-bold text-success mb-0"><?= $stats['average_accuracy'] ?>%</h3>
            <small class="text-muted">Avg. Accuracy</small>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body text-center">
            <h3 class="fw-bold text-warning mb-0"><?= $stats['completed_interventions'] ?></h3>
            <small class="text-muted">Interventions Done</small>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body text-center">
            <h3 class="fw-bold text-info mb-0"><?= $stats['practice_sessions'] ?></h3>
            <small class="text-muted">Practice Sessions</small>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Assessments -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-clipboard-check me-2"></i>Recent Assessments</h5>
                <a href="/assessments/start/<?= $learner->id ?>" class="btn btn-sm btn-primary"><i class="bi bi-mic me-1"></i>New</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($assessments)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-clipboard-x text-muted fs-1"></i>
                    <p class="text-muted mt-2">No assessments yet.</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr>
                            <th>Material</th><th>Accuracy</th><th>WPM</th><th>Level</th><th>Date</th><th></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($assessments as $a):
                            $aLevel = $a->reading_level ?? $a->status ?? 'pending';
                            $aColor = $levelColors[$aLevel] ?? 'secondary';
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($a->material_title ?? 'N/A') ?></td>
                            <td><?= isset($a->accuracy_rate) ? $a->accuracy_rate . '%' : '-' ?></td>
                            <td><?= $a->words_per_minute ?? '-' ?></td>
                            <td><span class="badge bg-<?= $aColor ?>"><?= ucfirst(e($aLevel)) ?></span></td>
                            <td class="text-muted small"><?= format_date($a->created_at ?? '') ?></td>
                            <td><a href="/assessments/<?= $a->id ?>/results" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar: Skills & Interventions -->
    <div class="col-lg-4">
        <!-- Skill Breakdown -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-radar me-2"></i>Skill Breakdown</h5>
            </div>
            <div class="card-body">
                <canvas id="skillRadar" height="220"></canvas>
            </div>
        </div>

        <!-- Pending Interventions -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-lightbulb me-2"></i>Pending Interventions</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pendingInterventions)): ?>
                <div class="text-center py-3">
                    <p class="text-muted mb-0 small">No pending interventions.</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach (array_slice($pendingInterventions, 0, 5) as $pi): ?>
                    <div class="list-group-item">
                        <strong class="small"><?= e($pi['intervention_name']) ?></strong><br>
                        <small class="text-muted"><?= e($pi['description'] ?? '') ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Notes -->
<?php if ($learner->notes): ?>
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-sticky me-2"></i>Notes</h5>
    </div>
    <div class="card-body">
        <p class="mb-0"><?= nl2br(e($learner->notes)) ?></p>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('skillRadar');
    if (ctx) {
        <?php
        $pa = $skillBreakdown['phonemic_awareness'] ?? null;
        $de = $skillBreakdown['decoding'] ?? null;
        $fl = $skillBreakdown['fluency'] ?? null;
        $co = $skillBreakdown['comprehension'] ?? null;
        ?>
        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Phonemic', 'Decoding', 'Fluency', 'Comprehension'],
                datasets: [{
                    label: 'Score',
                    data: [<?= $pa ?? 0 ?>, <?= $de ?? 0 ?>, <?= ($fl ?? 0) * 10 ?>, <?= $co ?? 0 ?>],
                    backgroundColor: 'rgba(26,115,232,0.15)',
                    borderColor: '#1a73e8',
                    pointBackgroundColor: '#1a73e8',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100,
                        ticks: { stepSize: 20 }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
