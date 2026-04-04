<div class="row g-3">
    <div class="col-lg-5">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h5><i class="bi bi-person-badge-fill me-2"></i>Nuevo rol</h5>
                <form method="POST" action="<?= APP_URL ?>/roles/store" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="col-12">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button class="btn btn-primary"><i class="bi bi-floppy me-1"></i>Guardar rol</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h5><i class="bi bi-card-checklist me-2"></i>Listado de roles</h5>
                <table class="table table-striped">
                    <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th></tr></thead>
                    <tbody>
                    <?php foreach ($roles as $role): ?>
                        <tr>
                            <td><?= (int) $role['id'] ?></td>
                            <td><?= htmlspecialchars($role['name']) ?></td>
                            <td><?= htmlspecialchars($role['description']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
