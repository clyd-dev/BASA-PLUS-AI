<?php
/**
 * Dashboard View
 * Main landing page after login showing stats, recent assessments, and quick actions.
 */
$user = auth();
$stats = $stats ?? ['total_learners' => 0, 'total_assessments' => 0, 'pending_interventions' => 0, 'this_month_assessments' => 0];
$recentAssessments = $recentAssessments ?? [];
$learners = $learners ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h3>
        <p class="text-muted">Welcome back, <?= e($user->name ?? 'User') ?>! Here's an overview of your reading assessments.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-2">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>
                <h2 class="fw-bold mb-0"><?= $stats['total_learners'] ?></h2>
                <small class="text-muted">Total Learners</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-2">
                    <i class="bi bi-clipboard-check-fill text-success fs-3"></i>
                </div>
                <h2 class="fw-bold mb-0"><?= $stats['total_assessments'] ?></h2>
                <small class="text-muted">Total Assessments</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-2">
                    <i class="bi bi-lightbulb-fill text-warning fs-3"></i>
                </div>
                <h2 class="fw-bold mb-0"><?= $stats['pending_interventions'] ?></h2>
                <small class="text-muted">Pending Interventions</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-2">
                    <i class="bi bi-calendar-check-fill text-info fs-3"></i>
                </div>
                <h2 class="fw-bold mb-0"><?= $stats['this_month_assessments'] ?></h2>
                <small class="text-muted">This Month</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions + Recent Activity -->
<div class="row g-4 mb-4">

    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/assessments/new" class="btn btn-primary">
                        <i class="bi bi-mic-fill me-2"></i>New Assessment
                    </a>
                    <a href="/learners/create" class="btn btn-outline-primary">
                        <i class="bi bi-person-plus me-2"></i>Add Learner
                    </a>
                    <a href="/materials" class="btn btn-outline-secondary">
                        <i class="bi bi-journal-text me-2"></i>Reading Materials
                    </a>
                    <a href="/reports" class="btn btn-outline-info">
                        <i class="bi bi-bar-chart-line me-2"></i>View Reports
                    </a>
                    <a href="/practice" class="btn btn-outline-success">
                        <i class="bi bi-controller me-2"></i>Practice Center
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Assessments -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Recent Assessments</h5>
                <a href="/assessments" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentAssessments)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">No assessments yet. Start by conducting a new assessment.</p>
                        <a href="/assessments/new" class="btn btn-primary btn-sm">
                            <i class="bi bi-mic-fill me-1"></i>Start Assessment
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Learner</th>
                                    <th>Material</th>
                                    <th>Accuracy</th>
                                    <th>WPM</th>
                                    <th>Level</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAssessments as $assessment): ?>
                                <tr>
                                    <td class="fw-semibold">
                                        <?= e($assessment['first_name'] . ' ' . $assessment['last_name']) ?>
                                    </td>
                                    <td class="text-muted small"><?= e($assessment['material_title'] ?? '-') ?></td>
                                    <td>
                                        <?php if (isset($assessment['accuracy_rate'])): ?>
                                            <span class="fw-bold"><?= $assessment['accuracy_rate'] ?>%</span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $assessment['words_per_minute'] ?? '-' ?></td>
                                    <td>
                                        <?php
                                        $level = $assessment['reading_level'] ?? $assessment['status'];
                                        $levelColors = [
                                            'independent' => 'success',
                                            'instructional' => 'warning',
                                            'frustration' => 'danger',
                                            'completed' => 'primary',
                                            'pending' => 'secondary',
                                            'processing' => 'info',
                                            'failed' => 'dark'
                                        ];
                                        $color = $levelColors[$level] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $color ?>"><?= ucfirst(e($level)) ?></span>
                                    </td>
                                    <td class="text-muted small">
                                        <?= format_date($assessment['created_at'] ?? '', 'M d') ?>
                                    </td>
                                    <td>
                                        <a href="/assessments/<?= $assessment['id'] ?>/results"
                                           class="btn btn-sm btn-outline-primary" title="View Results">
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
    </div>
</div>

<!-- Learner Reading Levels Overview -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Learners by Reading Level</h5>
            </div>
            <div class="card-body">
                <canvas id="levelChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Learners Needing Attention</h5>
            </div>
            <div class="card-body p-0">
                <?php
                $needAttention = array_filter($learners, function($l) {
                    return ($l->reading_level ?? '') === 'frustration';
                });
                ?>
                <?php if (empty($needAttention)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">All learners are on track!</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($needAttention, 0, 5) as $learner): ?>
                        <a href="/learners/<?= $learner->id ?>/progress" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= e($learner->getFullName()) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= e($learner->getGradeLevelName()) ?></small>
                                </div>
                                <span class="badge bg-danger">Frustration</span>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('levelChart');
    if (ctx) {
        <?php
        $independent = count(array_filter($learners, fn($l) => ($l->reading_level ?? '') === 'independent'));
        $instructional = count(array_filter($learners, fn($l) => ($l->reading_level ?? '') === 'instructional'));
        $frustration = count(array_filter($learners, fn($l) => ($l->reading_level ?? '') === 'frustration'));
        $notAssessed = count(array_filter($learners, fn($l) => empty($l->reading_level)));
        ?>
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Independent', 'Instructional', 'Frustration', 'Not Assessed'],
                datasets: [{
                    data: [<?= $independent ?>, <?= $instructional ?>, <?= $frustration ?>, <?= $notAssessed ?>],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#6c757d'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
