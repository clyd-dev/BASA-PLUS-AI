<?php
/**
 * Guided Reading Practice View
 */
$learners = $learners ?? [];
$materials = $materials ?? [];
$selectedGrade = $selectedGrade ?? 1;
$selectedLanguage = $selectedLanguage ?? 'en';
$langNames = ['en' => 'English', 'fil' => 'Filipino', 'hil' => 'Hiligaynon'];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/practice">Practice Center</a></li>
            <li class="breadcrumb-item active">Guided Reading</li>
        </ol>
    </nav>
    <h3 class="fw-bold"><i class="bi bi-book-fill me-2"></i>Guided Reading Practice</h3>
    <p class="page-subtitle">Read along with grade-level passages.</p>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="grade" class="form-select" onchange="this.form.submit()">
                    <?php for ($g = 1; $g <= 6; $g++): ?>
                        <option value="<?= $g ?>" <?= $selectedGrade == $g ? 'selected' : '' ?>>Grade <?= $g ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="language" class="form-select" onchange="this.form.submit()">
                    <option value="en" <?= $selectedLanguage === 'en' ? 'selected' : '' ?>>English</option>
                    <option value="fil" <?= $selectedLanguage === 'fil' ? 'selected' : '' ?>>Filipino</option>
                    <option value="hil" <?= $selectedLanguage === 'hil' ? 'selected' : '' ?>>Hiligaynon</option>
                </select>
            </div>
            <div class="col-md-6 text-end">
                <span class="text-muted small"><?= count($materials) ?> passage(s) available</span>
            </div>
        </form>
    </div>
</div>

<?php if (empty($materials)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-book"></i></div>
        <h5>No Materials Found</h5>
        <p>No reading materials available for Grade <?= $selectedGrade ?> in <?= $langNames[$selectedLanguage] ?? 'English' ?>. Try a different grade or language.</p>
    </div>
</div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($materials as $material): ?>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold"><?= e($material->title) ?></h6>
                    <span class="badge bg-secondary"><?= $material->word_count ?> words</span>
                </div>
                <p class="text-muted small mb-2"><?= e($material->getExcerpt(25)) ?></p>
                <div class="d-flex gap-2 small text-muted">
                    <span><i class="bi bi-translate me-1"></i><?= e($material->getLanguageName()) ?></span>
                    <span><i class="bi bi-bar-chart me-1"></i><?= e($material->getDifficultyName()) ?></span>
                    <span><i class="bi bi-tag me-1"></i><?= e($material->getCategoryName()) ?></span>
                </div>
            </div>
            <div class="card-footer bg-white border-0">
                <button class="btn btn-sm btn-primary w-100" onclick="showReadingMaterial(<?= $material->id ?>, <?= htmlspecialchars(json_encode($material->content), ENT_QUOTES) ?>, '<?= e($material->title) ?>')">
                    <i class="bi bi-book-half me-1"></i>Read Now
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Reading Modal -->
<div class="modal fade" id="readingModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="readingTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="assessment-material" id="readingContent" style="max-height: 500px; overflow-y: auto;"></div>
            </div>
            <div class="modal-footer">
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeFontSize(-1)"><i class="bi bi-type"></i> A-</button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeFontSize(1)"><i class="bi bi-type"></i> A+</button>
                </div>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentFontSize = 1.2;

function showReadingMaterial(id, content, title) {
    document.getElementById('readingTitle').textContent = title;
    document.getElementById('readingContent').textContent = content;
    new bootstrap.Modal(document.getElementById('readingModal')).show();
}

function changeFontSize(delta) {
    currentFontSize = Math.max(0.8, Math.min(2.5, currentFontSize + delta * 0.2));
    document.getElementById('readingContent').style.fontSize = currentFontSize + 'rem';
}
</script>
