<?php
/**
 * Admin Materials View
 * Reading materials library management.
 */
$materials = $materials ?? [];
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Admin</a></li>
        <li class="breadcrumb-item active">Materials</li>
    </ol>
</nav>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-journal-text me-2"></i>Materials Management</h3>
        <p class="page-subtitle mb-0">Manage the reading materials library.</p>
    </div>
    <a href="/materials/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Material
    </a>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="materialsTable" class="form-control"
                           placeholder="Search materials...">
                </div>
            </div>
            <div class="col-md-2">
                <select id="filterLang" class="form-select" onchange="filterMaterials()">
                    <option value="">All Languages</option>
                    <option value="english">English</option>
                    <option value="filipino">Filipino</option>
                    <option value="hiligaynon">Hiligaynon</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="filterGrade" class="form-select" onchange="filterMaterials()">
                    <option value="">All Grades</option>
                    <?php for ($g = 1; $g <= 12; $g++): ?>
                    <option value="<?= $g ?>">Grade <?= $g ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3 text-end">
                <span class="text-muted small"><?= count($materials) ?> material(s)</span>
            </div>
        </div>
    </div>
</div>

<!-- Materials Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($materials)): ?>
        <div class="text-center py-5">
            <div class="empty-icon"><i class="bi bi-journal-text"></i></div>
            <h5>No Reading Materials</h5>
            <p class="text-muted">Add reading materials to the library.</p>
            <a href="/materials/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add Material
            </a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Language</th>
                        <th>Grade</th>
                        <th>Difficulty</th>
                        <th>Category</th>
                        <th>Words</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="materialsTable">
                    <?php foreach ($materials as $material): ?>
                    <?php
                        $langColors = ['english' => 'primary', 'filipino' => 'success', 'hiligaynon' => 'info'];
                        $lColor = $langColors[$material->language ?? ''] ?? 'secondary';
                        $diffColors = ['easy' => 'success', 'medium' => 'warning', 'hard' => 'danger'];
                        $dColor = $diffColors[$material->difficulty ?? ''] ?? 'secondary';
                    ?>
                    <tr data-searchable
                        data-language="<?= e($material->language ?? '') ?>"
                        data-grade="<?= $material->grade_level ?? '' ?>">
                        <td>
                            <a href="/materials/<?= $material->id ?>" class="fw-semibold text-decoration-none">
                                <?= e($material->title ?? '') ?>
                            </a>
                            <?php if ($material->source ?? null): ?>
                            <br><small class="text-muted">Source: <?= e($material->source) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-<?= $lColor ?>"><?= ucfirst(e($material->language ?? '')) ?></span></td>
                        <td>Grade <?= $material->grade_level ?? '--' ?></td>
                        <td><span class="badge bg-<?= $dColor ?>"><?= ucfirst(e($material->difficulty ?? 'medium')) ?></span></td>
                        <td><span class="badge bg-light text-dark"><?= ucfirst(e($material->category ?? 'narrative')) ?></span></td>
                        <td><small><?= number_format($material->word_count ?? 0) ?></small></td>
                        <td class="text-end">
                            <a href="/materials/<?= $material->id ?>" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/materials/<?= $material->id ?>/edit" class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/materials/<?= $material->id ?>/delete" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Deactivate"
                                        onclick="return confirm('Deactivate this material?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function filterMaterials() {
    const lang = document.getElementById('filterLang').value;
    const grade = document.getElementById('filterGrade').value;
    document.querySelectorAll('#materialsTable [data-searchable]').forEach(el => {
        const matchLang = !lang || el.getAttribute('data-language') === lang;
        const matchGrade = !grade || el.getAttribute('data-grade') === grade;
        el.style.display = (matchLang && matchGrade) ? '' : 'none';
    });
}
</script>
