<?php
/**
 * Materials Index View
 * Browse and filter reading materials.
 */
$materials = $materials ?? [];
$filters = $filters ?? [];
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-journal-text me-2"></i>Reading Materials</h3>
        <p class="page-subtitle mb-0">Browse and manage reading materials for assessments.</p>
    </div>
    <?php if (auth() && in_array(auth()->role, ['admin', 'teacher'])): ?>
    <a href="/materials/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Material
    </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="/materials" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="materialsList" class="form-control"
                           placeholder="Search materials...">
                </div>
            </div>
            <div class="col-md-2">
                <select name="language" class="form-select" onchange="this.form.submit()">
                    <option value="">All Languages</option>
                    <option value="english" <?= ($filters['language'] ?? '') === 'english' ? 'selected' : '' ?>>English</option>
                    <option value="filipino" <?= ($filters['language'] ?? '') === 'filipino' ? 'selected' : '' ?>>Filipino</option>
                    <option value="hiligaynon" <?= ($filters['language'] ?? '') === 'hiligaynon' ? 'selected' : '' ?>>Hiligaynon</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="grade_level" class="form-select" onchange="this.form.submit()">
                    <option value="">All Grades</option>
                    <?php for ($g = 1; $g <= 12; $g++): ?>
                    <option value="<?= $g ?>" <?= ($filters['grade_level'] ?? '') == $g ? 'selected' : '' ?>>Grade <?= $g ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="difficulty" class="form-select" onchange="this.form.submit()">
                    <option value="">All Difficulty</option>
                    <option value="easy" <?= ($filters['difficulty'] ?? '') === 'easy' ? 'selected' : '' ?>>Easy</option>
                    <option value="medium" <?= ($filters['difficulty'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="hard" <?= ($filters['difficulty'] ?? '') === 'hard' ? 'selected' : '' ?>>Hard</option>
                </select>
            </div>
            <div class="col-md-2 text-end">
                <?php if (!empty($filters)): ?>
                <a href="/materials" class="btn btn-sm btn-outline-secondary">Clear Filters</a>
                <?php endif; ?>
                <span class="text-muted small ms-2"><?= count($materials) ?></span>
            </div>
        </form>
    </div>
</div>

<?php if (empty($materials)): ?>
<!-- Empty State -->
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-journal-text"></i></div>
        <h5>No Reading Materials Found</h5>
        <p>
            <?php if (!empty($filters)): ?>
                No materials match your filters. Try adjusting your search.
            <?php else: ?>
                Add reading materials to use in assessments.
            <?php endif; ?>
        </p>
        <?php if (auth() && in_array(auth()->role, ['admin', 'teacher'])): ?>
        <a href="/materials/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add Material
        </a>
        <?php endif; ?>
    </div>
</div>
<?php else: ?>
<!-- Materials Grid -->
<div id="materialsList" class="row g-3">
    <?php foreach ($materials as $material): ?>
    <?php
        $langColors = ['english' => 'primary', 'filipino' => 'success', 'hiligaynon' => 'info'];
        $lColor = $langColors[$material->language ?? ''] ?? 'secondary';
        $diffColors = ['easy' => 'success', 'medium' => 'warning', 'hard' => 'danger'];
        $dColor = $diffColors[$material->difficulty ?? ''] ?? 'secondary';
        $preview = mb_strimwidth($material->content ?? '', 0, 120, '...');
    ?>
    <div class="col-md-6 col-lg-4" data-searchable>
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">
                        <a href="/materials/<?= $material->id ?>" class="text-dark text-decoration-none">
                            <?= e($material->title ?? 'Untitled') ?>
                        </a>
                    </h6>
                    <span class="badge bg-<?= $lColor ?>"><?= ucfirst(e($material->language ?? '')) ?></span>
                </div>

                <p class="text-muted small mb-2"><?= e($preview) ?></p>

                <div class="d-flex flex-wrap gap-1 mb-3">
                    <span class="badge bg-light text-dark">Grade <?= $material->grade_level ?? '--' ?></span>
                    <span class="badge bg-<?= $dColor ?>"><?= ucfirst(e($material->difficulty ?? 'medium')) ?></span>
                    <span class="badge bg-light text-dark"><?= ucfirst(e($material->category ?? 'narrative')) ?></span>
                    <span class="badge bg-light text-dark"><?= number_format($material->word_count ?? 0) ?> words</span>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 pt-0">
                <div class="d-flex justify-content-between">
                    <a href="/materials/<?= $material->id ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <div>
                        <a href="/assessments/create?material_id=<?= $material->id ?>" class="btn btn-sm btn-outline-success" title="Use in Assessment">
                            <i class="bi bi-clipboard-check me-1"></i>Assess
                        </a>
                        <?php if (auth() && in_array(auth()->role, ['admin', 'teacher'])): ?>
                        <a href="/materials/<?= $material->id ?>/edit" class="btn btn-sm btn-outline-secondary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
