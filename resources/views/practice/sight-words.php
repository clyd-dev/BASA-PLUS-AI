<?php
/**
 * Sight Words Practice View
 */
$learners = $learners ?? [];
$sightWords = $sightWords ?? [];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/practice">Practice Center</a></li>
            <li class="breadcrumb-item active">Sight Words</li>
        </ol>
    </nav>
    <h3 class="fw-bold"><i class="bi bi-eye-fill me-2"></i>Sight Words Practice</h3>
    <p class="page-subtitle">Practice recognizing common words by sight.</p>
</div>

<!-- Grade Level Tabs -->
<ul class="nav nav-pills mb-4" role="tablist">
    <?php $first = true; foreach ($sightWords as $grade => $words): ?>
    <li class="nav-item">
        <button class="nav-link <?= $first ? 'active' : '' ?>" data-bs-toggle="pill"
                data-bs-target="#grade<?= $grade ?>" type="button">Grade <?= $grade ?></button>
    </li>
    <?php $first = false; endforeach; ?>
</ul>

<div class="tab-content">
    <?php $first = true; foreach ($sightWords as $grade => $words): ?>
    <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="grade<?= $grade ?>">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0">Grade <?= $grade ?> Sight Words (<?= count($words) ?> words)</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2" id="sightWordsGrid<?= $grade ?>">
                    <?php foreach ($words as $word): ?>
                    <button class="btn btn-outline-primary sight-word-btn px-3 py-2 fs-5"
                            onclick="this.classList.toggle('btn-primary'); this.classList.toggle('btn-outline-primary'); this.classList.toggle('text-white');">
                        <?= e($word) ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Click each word as the learner reads it correctly.</small>
                    <button class="btn btn-sm btn-outline-secondary" onclick="resetWords(<?= $grade ?>)">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php $first = false; endforeach; ?>
</div>

<script>
function resetWords(grade) {
    document.querySelectorAll('#sightWordsGrid' + grade + ' .sight-word-btn').forEach(btn => {
        btn.classList.remove('btn-primary', 'text-white');
        btn.classList.add('btn-outline-primary');
    });
}
</script>
