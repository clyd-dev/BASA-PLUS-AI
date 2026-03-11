<?php
/**
 * Materials Show View
 * Display reading material details with usage stats.
 */
$material = $material ?? null;
$usageStats = $usageStats ?? [];

$langColors = ['english' => 'primary', 'filipino' => 'success', 'hiligaynon' => 'info'];
$lColor = $langColors[$material->language ?? ''] ?? 'secondary';
$diffColors = ['easy' => 'success', 'medium' => 'warning', 'hard' => 'danger'];
$dColor = $diffColors[$material->difficulty ?? ''] ?? 'secondary';
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/materials">Materials</a></li>
        <li class="breadcrumb-item active"><?= e($material->title ?? '') ?></li>
    </ol>
</nav>

<!-- Material Header -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="fw-bold mb-1"><?= e($material->title ?? 'Untitled') ?></h4>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="badge bg-<?= $lColor ?> fs-6"><?= ucfirst(e($material->language ?? '')) ?></span>
                    <span class="badge bg-light text-dark fs-6">Grade <?= $material->grade_level ?? '--' ?></span>
                    <span class="badge bg-<?= $dColor ?> fs-6"><?= ucfirst(e($material->difficulty ?? 'medium')) ?></span>
                    <span class="badge bg-light text-dark fs-6"><?= ucfirst(e($material->category ?? 'narrative')) ?></span>
                    <span class="badge bg-light text-dark fs-6"><?= number_format($material->word_count ?? 0) ?> words</span>
                </div>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <a href="/assessments/create?material_id=<?= $material->id ?>" class="btn btn-success">
                        <i class="bi bi-clipboard-check me-1"></i>Use in Assessment
                    </a>
                    <?php if (auth() && in_array(auth()->role, ['admin', 'teacher'])): ?>
                    <a href="/materials/<?= $material->id ?>/edit" class="btn btn-outline-secondary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Reading Content -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-body-text me-2"></i>Reading Passage</span>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary" onclick="adjustFontSize(-1)" title="Smaller text">
                        <i class="bi bi-type" style="font-size:0.7rem"></i>
                    </button>
                    <button class="btn btn-outline-secondary" onclick="adjustFontSize(1)" title="Larger text">
                        <i class="bi bi-type" style="font-size:1.1rem"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="readingContent" class="reading-passage p-3 bg-light rounded" style="font-size: 1.1rem; line-height: 1.8;">
                    <?= nl2br(e($material->content ?? '')) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Material Info -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-info-circle me-2"></i>Details
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <td class="fw-semibold text-muted">Language</td>
                            <td><?= ucfirst(e($material->language ?? '--')) ?></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold text-muted">Grade Level</td>
                            <td>Grade <?= $material->grade_level ?? '--' ?></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold text-muted">Difficulty</td>
                            <td><span class="badge bg-<?= $dColor ?>"><?= ucfirst(e($material->difficulty ?? 'medium')) ?></span></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold text-muted">Category</td>
                            <td><?= ucfirst(e($material->category ?? 'narrative')) ?></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold text-muted">Word Count</td>
                            <td><?= number_format($material->word_count ?? 0) ?></td>
                        </tr>
                        <?php if ($material->source ?? null): ?>
                        <tr>
                            <td class="fw-semibold text-muted">Source</td>
                            <td><?= e($material->source) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="fw-semibold text-muted">Added</td>
                            <td><?= isset($material->created_at) ? date('M j, Y', strtotime($material->created_at)) : '--' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Usage Stats -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-bar-chart me-2"></i>Usage Statistics
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="h4 fw-bold text-primary mb-0"><?= $usageStats['total_uses'] ?? 0 ?></div>
                        <small class="text-muted">Times Used</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 fw-bold text-info mb-0"><?= number_format($usageStats['avg_accuracy'] ?? 0, 1) ?>%</div>
                        <small class="text-muted">Avg Accuracy</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 fw-bold text-secondary mb-0"><?= number_format($usageStats['avg_wpm'] ?? 0, 0) ?></div>
                        <small class="text-muted">Avg WPM</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 fw-bold text-success mb-0"><?= $usageStats['unique_learners'] ?? 0 ?></div>
                        <small class="text-muted">Learners</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentFontSize = 1.1;
function adjustFontSize(delta) {
    currentFontSize = Math.max(0.8, Math.min(2.0, currentFontSize + (delta * 0.1)));
    document.getElementById('readingContent').style.fontSize = currentFontSize + 'rem';
}
</script>
