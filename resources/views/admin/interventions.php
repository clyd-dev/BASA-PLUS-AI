<?php
/**
 * Admin Interventions View
 * Manage the intervention library.
 */
$interventions = $interventions ?? [];
$weaknessCategories = $weaknessCategories ?? [
    1 => 'Phonemic Awareness',
    2 => 'Decoding Accuracy',
    3 => 'Oral Reading Fluency',
    4 => 'Reading Comprehension'
];
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Admin</a></li>
        <li class="breadcrumb-item active">Interventions</li>
    </ol>
</nav>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-lightbulb me-2"></i>Intervention Management</h3>
        <p class="page-subtitle mb-0">Manage the library of intervention strategies.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInterventionModal">
        <i class="bi bi-plus-lg me-1"></i>Add Intervention
    </button>
</div>

<!-- Filter by Weakness Category -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchFilter" data-target="interventionsList" class="form-control"
                           placeholder="Search interventions...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="filterWeakness" class="form-select" onchange="filterByWeakness(this.value)">
                    <option value="">All Categories</option>
                    <?php foreach ($weaknessCategories as $id => $name): ?>
                    <option value="<?= $id ?>"><?= e($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 text-end">
                <span class="text-muted small"><?= count($interventions) ?> intervention(s)</span>
            </div>
        </div>
    </div>
</div>

<!-- Interventions Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($interventions)): ?>
        <div class="text-center py-5">
            <div class="empty-icon"><i class="bi bi-lightbulb"></i></div>
            <h5>No Interventions Yet</h5>
            <p class="text-muted">Add intervention strategies to the library.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Target Weakness</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th>Difficulty</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="interventionsList">
                    <?php foreach ($interventions as $intervention): ?>
                    <?php
                        $weaknessColor = ['1' => 'info', '2' => 'primary', '3' => 'warning', '4' => 'success'];
                        $wColor = $weaknessColor[$intervention->target_weakness ?? ''] ?? 'secondary';
                        $wLabel = $weaknessCategories[$intervention->target_weakness ?? 0] ?? 'Unknown';
                        $diffColors = ['easy' => 'success', 'medium' => 'warning', 'hard' => 'danger'];
                        $dColor = $diffColors[$intervention->difficulty ?? ''] ?? 'secondary';
                    ?>
                    <tr data-searchable data-weakness="<?= $intervention->target_weakness ?? '' ?>">
                        <td>
                            <div class="fw-semibold"><?= e($intervention->name ?? '') ?></div>
                            <?php if ($intervention->description ?? null): ?>
                            <small class="text-muted"><?= e(mb_strimwidth($intervention->description, 0, 80, '...')) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-<?= $wColor ?>"><?= e($wLabel) ?></span></td>
                        <td><span class="badge bg-light text-dark"><?= ucfirst(e($intervention->type ?? 'activity')) ?></span></td>
                        <td><small><?= $intervention->duration_minutes ?? '--' ?> min</small></td>
                        <td><span class="badge bg-<?= $dColor ?>"><?= ucfirst(e($intervention->difficulty ?? 'medium')) ?></span></td>
                        <td class="text-end">
                            <a href="/interventions/<?= $intervention->id ?>" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-secondary" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#editInterventionModal"
                                    data-id="<?= $intervention->id ?>"
                                    data-name="<?= e($intervention->name ?? '') ?>"
                                    data-description="<?= e($intervention->description ?? '') ?>"
                                    data-weakness="<?= $intervention->target_weakness ?? '' ?>"
                                    data-type="<?= e($intervention->type ?? '') ?>"
                                    data-duration="<?= $intervention->duration_minutes ?? '' ?>"
                                    data-difficulty="<?= e($intervention->difficulty ?? '') ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="/admin/interventions/<?= $intervention->id ?>/delete" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Deactivate"
                                        onclick="return confirm('Deactivate this intervention?')">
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

<!-- Add Intervention Modal -->
<div class="modal fade" id="addInterventionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="/admin/interventions" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-lightbulb me-2"></i>Add Intervention</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g., Phoneme Blending Activity">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required
                                  placeholder="Describe the intervention activity..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Instructions</label>
                        <textarea name="instructions" class="form-control" rows="4"
                                  placeholder="Step-by-step instructions for the teacher..."></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Target Weakness <span class="text-danger">*</span></label>
                            <select name="target_weakness" class="form-select" required>
                                <?php foreach ($weaknessCategories as $id => $name): ?>
                                <option value="<?= $id ?>"><?= e($name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="activity">Activity</option>
                                <option value="exercise">Exercise</option>
                                <option value="game">Game</option>
                                <option value="worksheet">Worksheet</option>
                                <option value="tutorial">Tutorial</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Duration (min)</label>
                            <input type="number" name="duration_minutes" class="form-control" value="15" min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Difficulty</label>
                            <select name="difficulty" class="form-select">
                                <option value="easy">Easy</option>
                                <option value="medium" selected>Medium</option>
                                <option value="hard">Hard</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Intervention</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Intervention Modal -->
<div class="modal fade" id="editInterventionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editInterventionForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Intervention</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editIntName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="editIntDesc" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Target Weakness</label>
                            <select name="target_weakness" id="editIntWeakness" class="form-select" required>
                                <?php foreach ($weaknessCategories as $id => $name): ?>
                                <option value="<?= $id ?>"><?= e($name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="type" id="editIntType" class="form-select">
                                <option value="activity">Activity</option>
                                <option value="exercise">Exercise</option>
                                <option value="game">Game</option>
                                <option value="worksheet">Worksheet</option>
                                <option value="tutorial">Tutorial</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Duration</label>
                            <input type="number" name="duration_minutes" id="editIntDuration" class="form-control" min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Difficulty</label>
                            <select name="difficulty" id="editIntDifficulty" class="form-select">
                                <option value="easy">Easy</option>
                                <option value="medium">Medium</option>
                                <option value="hard">Hard</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterByWeakness(value) {
    document.querySelectorAll('#interventionsList [data-searchable]').forEach(el => {
        if (!value || el.getAttribute('data-weakness') === value) {
            el.style.display = '';
        } else {
            el.style.display = 'none';
        }
    });
}

document.getElementById('editInterventionModal')?.addEventListener('show.bs.modal', function(event) {
    const btn = event.relatedTarget;
    document.getElementById('editIntName').value = btn.getAttribute('data-name');
    document.getElementById('editIntDesc').value = btn.getAttribute('data-description');
    document.getElementById('editIntWeakness').value = btn.getAttribute('data-weakness');
    document.getElementById('editIntType').value = btn.getAttribute('data-type') || 'activity';
    document.getElementById('editIntDuration').value = btn.getAttribute('data-duration');
    document.getElementById('editIntDifficulty').value = btn.getAttribute('data-difficulty') || 'medium';
    document.getElementById('editInterventionForm').action = '/admin/interventions/' + btn.getAttribute('data-id') + '/update';
});
</script>
