<?php
/**
 * Assessment Start View
 * Recording interface where teacher/parent records the learner reading aloud.
 */
$learner = $learner ?? null;
$material = $material ?? null;
$assessment = $assessment ?? null;
?>

<div class="row mb-3">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/assessments">Assessments</a></li>
                <li class="breadcrumb-item active">Recording</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">

    <!-- Left: Learner Info + Material -->
    <div class="col-lg-7">

        <!-- Learner Info Card -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;">
                    <i class="bi bi-person-fill text-primary fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0"><?= e($learner->getFullName()) ?></h5>
                    <small class="text-muted">
                        <?= e($learner->getGradeLevelName()) ?> &bull;
                        LRN: <?= e($learner->lrn ?? 'N/A') ?> &bull;
                        Age: <?= $learner->getAge() ?>
                    </small>
                </div>
                <?php if ($learner->reading_level): ?>
                <div class="ms-auto">
                    <?php
                    $levelInfo = $learner->getReadingLevelInfo();
                    $levelColors = ['frustration'=>'danger','instructional'=>'warning','independent'=>'success'];
                    $lc = $levelColors[$learner->reading_level] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?= $lc ?> fs-6"><?= ucfirst(e($learner->reading_level)) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reading Passage Card -->
        <div class="card border-0 shadow-sm" id="passageCard">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-journal-text me-2"></i>
                    <?= e($material->title ?? 'Reading Passage') ?>
                </h5>
                <div>
                    <span class="badge bg-info me-1"><?= e($material->getLanguageName()) ?></span>
                    <span class="badge bg-secondary"><?= $material->word_count ?> words</span>
                </div>
            </div>
            <div class="card-body">
                <div id="passageText" class="reading-passage p-3 bg-light rounded"
                     style="font-size:1.3rem; line-height:2.2; font-family:'Georgia',serif;">
                    <?= e($material->content) ?>
                </div>
                <div class="mt-2 text-end">
                    <button class="btn btn-sm btn-outline-secondary" id="btnFontIncrease" title="Increase font size">
                        <i class="bi bi-zoom-in"></i> A+
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" id="btnFontDecrease" title="Decrease font size">
                        <i class="bi bi-zoom-out"></i> A-
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Recording Controls + Status -->
    <div class="col-lg-5">

        <!-- Recording Controls Card -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-mic-fill me-2"></i>Audio Recording</h5>
            </div>
            <div class="card-body text-center">

                <!-- Recording Status -->
                <div id="recordingStatus" class="mb-4">
                    <div id="statusIdle">
                        <div class="rounded-circle bg-light d-inline-flex p-4 mb-3" style="width:120px;height:120px;">
                            <i class="bi bi-mic text-muted" style="font-size:3rem;"></i>
                        </div>
                        <p class="text-muted">Click the button below to start recording</p>
                    </div>

                    <div id="statusRecording" class="d-none">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-4 mb-3 recording-pulse"
                             style="width:120px;height:120px;">
                            <i class="bi bi-mic-fill text-danger" style="font-size:3rem;"></i>
                        </div>
                        <p class="text-danger fw-bold">
                            <i class="bi bi-record-circle me-1"></i>Recording...
                            <span id="recordingTimer" class="ms-2 fs-5">00:00</span>
                        </p>
                        <!-- Audio Visualizer -->
                        <canvas id="audioVisualizer" width="300" height="60" class="mx-auto d-block mb-2"></canvas>
                    </div>

                    <div id="statusProcessing" class="d-none">
                        <div class="spinner-border text-primary mb-3" style="width:80px;height:80px;" role="status">
                            <span class="visually-hidden">Processing...</span>
                        </div>
                        <p class="text-primary fw-bold">
                            <i class="bi bi-cpu me-1"></i>Analyzing with AI...
                        </p>
                        <div class="progress mb-2" style="height:8px;">
                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                                 style="width:0%"></div>
                        </div>
                        <small id="progressText" class="text-muted">Uploading audio...</small>
                    </div>

                    <div id="statusComplete" class="d-none">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-4 mb-3"
                             style="width:120px;height:120px;">
                            <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
                        </div>
                        <p class="text-success fw-bold">Analysis Complete!</p>
                    </div>
                </div>

                <!-- Control Buttons -->
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button id="btnStartRecording" class="btn btn-danger btn-lg px-4"
                            onclick="startRecording()">
                        <i class="bi bi-mic-fill me-2"></i>Start Recording
                    </button>

                    <button id="btnStopRecording" class="btn btn-dark btn-lg px-4 d-none"
                            onclick="stopRecording()">
                        <i class="bi bi-stop-fill me-2"></i>Stop
                    </button>

                    <button id="btnPlayback" class="btn btn-outline-primary btn-lg d-none"
                            onclick="playRecording()">
                        <i class="bi bi-play-fill me-2"></i>Play
                    </button>

                    <button id="btnRetry" class="btn btn-outline-secondary btn-lg d-none"
                            onclick="retryRecording()">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Re-record
                    </button>

                    <button id="btnAnalyze" class="btn btn-success btn-lg px-4 d-none"
                            onclick="analyzeRecording()">
                        <i class="bi bi-cpu me-2"></i>Analyze with AI
                    </button>
                </div>

                <!-- Audio Playback -->
                <audio id="audioPlayback" class="mt-3 d-none w-100" controls></audio>
            </div>
        </div>

        <!-- Instructions Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-info-circle me-2"></i>Instructions</h6>
            </div>
            <div class="card-body">
                <ol class="small mb-0">
                    <li class="mb-2">Ask the learner to read the passage aloud clearly.</li>
                    <li class="mb-2">Click <strong>"Start Recording"</strong> when the learner begins.</li>
                    <li class="mb-2">Click <strong>"Stop"</strong> when the learner finishes.</li>
                    <li class="mb-2">Review the recording by clicking <strong>"Play"</strong>.</li>
                    <li class="mb-2">Click <strong>"Analyze with AI"</strong> to get assessment results.</li>
                    <li>The AI will transcribe, compare, score, and recommend interventions.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form data -->
<input type="hidden" id="assessmentId" value="<?= e($assessment->id ?? '') ?>">
<input type="hidden" id="materialId" value="<?= e($material->id ?? '') ?>">
<input type="hidden" id="learnerId" value="<?= e($learner->id ?? '') ?>">
<input type="hidden" id="csrfToken" value="<?= csrf_token() ?>">

<style>
.recording-pulse {
    animation: pulse 1.5s ease-in-out infinite;
}
@keyframes pulse {
    0%   { box-shadow: 0 0 0 0 rgba(220,53,69,0.4); }
    70%  { box-shadow: 0 0 0 20px rgba(220,53,69,0); }
    100% { box-shadow: 0 0 0 0 rgba(220,53,69,0); }
}
.reading-passage {
    max-height: 500px;
    overflow-y: auto;
}
</style>

<!-- Audio Recording Script -->
<script src="/js/audio-recorder.js"></script>
