<?php
/**
 * Phonemic Awareness Practice View
 */
$learners = $learners ?? [];
$activities = $activities ?? [];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/practice">Practice Center</a></li>
            <li class="breadcrumb-item active">Phonemic Awareness</li>
        </ol>
    </nav>
    <h3 class="fw-bold"><i class="bi bi-volume-up-fill me-2"></i>Phonemic Awareness Practice</h3>
    <p class="page-subtitle">Activities to strengthen sound-letter relationships.</p>
</div>

<div class="row g-4">
    <?php foreach ($activities as $activity):
        $diffColors = ['easy' => 'success', 'medium' => 'warning', 'hard' => 'danger'];
        $dColor = $diffColors[$activity['difficulty']] ?? 'secondary';
    ?>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100 text-center">
            <div class="card-body p-4">
                <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-3">
                    <i class="bi <?= $activity['icon'] ?> text-info fs-3"></i>
                </div>
                <h6 class="fw-bold"><?= e($activity['name']) ?></h6>
                <p class="text-muted small"><?= e($activity['description']) ?></p>
                <span class="badge bg-<?= $dColor ?>"><?= ucfirst($activity['difficulty']) ?></span>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <button class="btn btn-sm btn-outline-info" disabled>
                    <i class="bi bi-play-fill me-1"></i>Start Activity
                </button>
                <div class="mt-1"><small class="text-muted">Interactive mode coming soon</small></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Instructions Card -->
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-info-circle me-2"></i>Teacher/Parent Instructions</h5>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="fw-bold">Sound Matching Activity</h6>
                <ol class="small text-muted">
                    <li>Choose 5-10 picture cards of common objects</li>
                    <li>Say the name of each object clearly</li>
                    <li>Ask the learner to group objects starting with the same sound</li>
                    <li>Encourage the learner to say the beginning sound out loud</li>
                </ol>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold">Syllable Counting Activity</h6>
                <ol class="small text-muted">
                    <li>Say a word clearly (e.g., "butterfly")</li>
                    <li>Have the learner clap for each syllable: "but-ter-fly" (3 claps)</li>
                    <li>Start with 1-2 syllable words, then progress to 3-4</li>
                    <li>Use familiar Filipino/Hiligaynon words for variety</li>
                </ol>
            </div>
        </div>
    </div>
</div>
