<?php
/**
 * Assessment Index View
 * Lists all assessments for the current user.
 */
$assessments = $assessments ?? [];
$levelColors = ['independent' => 'success', 'instructional' => 'warning', 'frustration' => 'danger'];
$statusColors = ['pending' => 'secondary', 'recording' => 'orange', 'processing' => 'info', 'completed' => 'success', 'failed' => 'danger'];
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-clipboard-check me-2"></i>Assessments</h3>
        <p class="page-subtitle mb-0">View and manage reading assessments.</p>
    </div>
    <a href="/assessments/new" class="btn btn-primary">
        <i class="bi bi-mic-fill me-1"></i>New Assessment
    </a>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="assessmentTable" class="form-control"
                           placeholder="Search by learner or material...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="filterStatus" class="form-select" onchange="filterAssessments()">
                    <option value="">All Statuses</option>
                    <option value="completed">Completed</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filterLevel" class="form-select" onchange="filterAssessments()">
                    <option value="">All Levels</option>
                    <option value="independent">Independent</option>
                    <option value="instructional">Instructional</option>
                    <option value="frustration">Frustration</option>
                </select>
            </div>
            <div class="col-md-2 text-end">
                <span class="text-muted small"><?= count($assessments) ?> assessment(s)</span>
            </div>
        </div>
    </div>
</div>

<?php if (empty($assessments)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-clipboard-x"></i></div>
        <h5>No Assessments Yet</h5>
        <p>Start by conducting your first reading assessment.</p>
        <a href="/assessments/new" class="btn btn-primary">
            <i class="bi bi-mic-fill me-1"></i>Start First Assessment
        </a>
    </div>
</div>
<?php else: ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="assessmentTable">
                <thead class="table-light">
                    <tr>
                        <th>Learner</th>
                        <th>Material</th>
                        <th>Language</th>
                        <th>Accuracy</th>
                        <th>WPM</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($assessments as $a):
                    $status = $a['status'] ?? 'pending';
                    $level = $a['reading_level'] ?? null;
                    $sColor = $statusColors[$status] ?? 'secondary';
                    $lColor = $level ? ($levelColors[$level] ?? 'secondary') : '';
                    $langNames = ['en' => 'English', 'fil' => 'Filipino', 'hil' => 'Hiligaynon'];
                ?>
                <tr data-searchable data-status="<?= e($status) ?>" data-level="<?= e($level ?? '') ?>">
                    <td class="fw-semibold">
                        <a href="/learners/<?= $a['learner_id'] ?? '' ?>" class="text-dark">
                            <?= e(($a['first_name'] ?? '') . ' ' . ($a['last_name'] ?? '')) ?>
                        </a>
                    </td>
                    <td class="text-muted small"><?= e($a['material_title'] ?? '-') ?></td>
                    <td>
                        <small class="text-muted"><?= $langNames[$a['language'] ?? 'en'] ?? 'English' ?></small>
                    </td>
                    <td>
                        <?php if (isset($a['accuracy_rate']) && $status === 'completed'): ?>
                            <strong><?= $a['accuracy_rate'] ?>%</strong>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= ($status === 'completed' && isset($a['words_per_minute'])) ? $a['words_per_minute'] : '-' ?></td>
                    <td>
                        <?php if ($level): ?>
                            <span class="badge bg-<?= $lColor ?>"><?= ucfirst(e($level)) ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-<?= $sColor ?>"><?= ucfirst(e($status)) ?></span></td>
                    <td class="text-muted small"><?= format_date($a['created_at'] ?? '', 'M d, Y') ?></td>
                    <td>
                        <?php if ($status === 'completed'): ?>
                            <a href="/assessments/<?= $a['id'] ?>/results" class="btn btn-sm btn-outline-primary" title="View Results">
                                <i class="bi bi-eye"></i>
                            </a>
                        <?php elseif ($status === 'pending' || $status === 'recording'): ?>
                            <a href="/assessments/<?= $a['id'] ?>" class="btn btn-sm btn-outline-warning" title="Continue">
                                <i class="bi bi-play-fill"></i>
                            </a>
                        <?php else: ?>
                            <a href="/assessments/<?= $a['id'] ?>" class="btn btn-sm btn-outline-secondary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function filterAssessments() {
    const status = document.getElementById('filterStatus').value;
    const level = document.getElementById('filterLevel').value;

    document.querySelectorAll('#assessmentTable tbody tr').forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const rowLevel = row.getAttribute('data-level');
        let show = true;

        if (status && rowStatus !== status) show = false;
        if (level && rowLevel !== level) show = false;

        row.style.display = show ? '' : 'none';
    });
}
</script>
