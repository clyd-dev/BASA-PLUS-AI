<?php
/**
 * Admin Schools View
 * School management for the system.
 */
$schools = $schools ?? [];
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Admin</a></li>
        <li class="breadcrumb-item active">Schools</li>
    </ol>
</nav>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-building me-2"></i>School Management</h3>
        <p class="page-subtitle mb-0">Manage schools in the Sagay City Division.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSchoolModal">
        <i class="bi bi-plus-lg me-1"></i>Add School
    </button>
</div>

<!-- Schools Grid -->
<?php if (empty($schools)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body empty-state">
        <div class="empty-icon"><i class="bi bi-building"></i></div>
        <h5>No Schools Registered</h5>
        <p>Add the first school to get started.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSchoolModal">
            <i class="bi bi-plus-lg me-1"></i>Add School
        </button>
    </div>
</div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($schools as $school): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="fw-bold mb-1"><?= e($school->name ?? '') ?></h6>
                        <small class="text-muted">
                            <i class="bi bi-geo-alt me-1"></i><?= e($school->address ?? 'Sagay City') ?>
                        </small>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editSchoolModal"
                                        data-school-id="<?= $school->id ?>"
                                        data-school-name="<?= e($school->name ?? '') ?>"
                                        data-school-address="<?= e($school->address ?? '') ?>"
                                        data-school-district="<?= e($school->district ?? '') ?>"
                                        data-school-type="<?= e($school->type ?? '') ?>">
                                    <i class="bi bi-pencil me-2"></i>Edit
                                </button>
                            </li>
                            <li>
                                <form action="/admin/schools/<?= $school->id ?>/delete" method="POST">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger"
                                            onclick="return confirm('Deactivate this school?')">
                                        <i class="bi bi-trash me-2"></i>Deactivate
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($school->district ?? null): ?>
                    <div class="mb-1">
                        <small class="text-muted"><i class="bi bi-diagram-3 me-1"></i>District: <?= e($school->district) ?></small>
                    </div>
                    <?php endif; ?>
                    <?php if ($school->type ?? null): ?>
                    <div class="mb-1">
                        <span class="badge bg-light text-dark"><?= ucfirst(e($school->type)) ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mt-3 pt-3 border-top d-flex justify-content-between small text-muted">
                    <span><i class="bi bi-people me-1"></i><?= $school->teacher_count ?? 0 ?> teacher(s)</span>
                    <span><i class="bi bi-person-video3 me-1"></i><?= $school->learner_count ?? 0 ?> learner(s)</span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Add School Modal -->
<div class="modal fade" id="addSchoolModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/admin/schools" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-building me-2"></i>Add School</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">School Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g., Sagay Central Elementary School">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="e.g., Sagay City, Negros Occidental">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">District</label>
                            <input type="text" name="district" class="form-control" placeholder="e.g., District I">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="elementary">Elementary</option>
                                <option value="secondary">Secondary</option>
                                <option value="integrated">Integrated</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add School</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit School Modal -->
<div class="modal fade" id="editSchoolModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editSchoolForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit School</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">School Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editSchoolName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" id="editSchoolAddress" class="form-control">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">District</label>
                            <input type="text" name="district" id="editSchoolDistrict" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" id="editSchoolType" class="form-select">
                                <option value="elementary">Elementary</option>
                                <option value="secondary">Secondary</option>
                                <option value="integrated">Integrated</option>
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
document.getElementById('editSchoolModal')?.addEventListener('show.bs.modal', function(event) {
    const btn = event.relatedTarget;
    document.getElementById('editSchoolName').value = btn.getAttribute('data-school-name');
    document.getElementById('editSchoolAddress').value = btn.getAttribute('data-school-address');
    document.getElementById('editSchoolDistrict').value = btn.getAttribute('data-school-district');
    document.getElementById('editSchoolType').value = btn.getAttribute('data-school-type') || 'elementary';
    document.getElementById('editSchoolForm').action = '/admin/schools/' + btn.getAttribute('data-school-id') + '/update';
});
</script>
