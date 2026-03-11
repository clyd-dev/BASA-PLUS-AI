<?php
/**
 * Practice Center Index View
 */
$learners = $learners ?? [];
?>

<div class="page-header">
    <h3 class="fw-bold mb-1"><i class="bi bi-controller me-2"></i>Practice Center</h3>
    <p class="page-subtitle mb-0">Fun interactive activities to improve reading skills.</p>
</div>

<!-- Practice Categories -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <a href="/practice/phonemic" class="text-decoration-none">
            <div class="card practice-card shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <div class="practice-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-volume-up-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Phonemic Awareness</h5>
                    <p class="text-muted small mb-0">Sound matching, syllable counting, rhyming, and sound blending exercises.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="/practice/sight-words" class="text-decoration-none">
            <div class="card practice-card shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <div class="practice-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Sight Words</h5>
                    <p class="text-muted small mb-0">Practice recognizing common sight words quickly and accurately.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="/practice/reading" class="text-decoration-none">
            <div class="card practice-card shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <div class="practice-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Guided Reading</h5>
                    <p class="text-muted small mb-0">Read along with grade-level passages to build fluency and confidence.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card practice-card shadow-sm h-100 text-center opacity-50">
            <div class="card-body p-4">
                <div class="practice-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-chat-square-text-fill"></i>
                </div>
                <h5 class="fw-bold text-dark">Comprehension</h5>
                <p class="text-muted small mb-0">Answer questions about reading passages to improve understanding.</p>
                <span class="badge bg-secondary mt-2">Coming Soon</span>
            </div>
        </div>
    </div>
</div>

<!-- Quick Start -->
<?php if (!empty($learners)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-lightning me-2"></i>Quick Start</h5>
    </div>
    <div class="card-body">
        <p class="text-muted small">Select a learner and activity type to start practicing right away.</p>
        <form action="/practice/reading" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Learner</label>
                <select name="learner_id" class="form-select">
                    <?php foreach ($learners as $l): ?>
                        <option value="<?= $l->id ?>"><?= e($l->getFullName()) ?> (<?= e($l->getGradeLevelName()) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Grade Level</label>
                <select name="grade" class="form-select">
                    <?php for ($g = 1; $g <= 6; $g++): ?>
                        <option value="<?= $g ?>">Grade <?= $g ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Language</label>
                <select name="language" class="form-select">
                    <option value="en">English</option>
                    <option value="fil">Filipino</option>
                    <option value="hil">Hiligaynon</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-play-fill me-1"></i>Start
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
