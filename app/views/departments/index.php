<div class="row g-3">
    <div class="col-lg-5">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h5><i class="bi bi-diagram-3-fill me-2"></i>Nuevo departamento</h5>
                <form method="POST" action="<?= APP_URL ?>/departments/store" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="col-12">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Responsable</label>
                        <input type="text" name="manager" class="form-control">
                    </div>
                    <div class="col-12 text-end">
                        <button class="btn btn-primary"><i class="bi bi-floppy me-1"></i>Guardar departamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h5><i class="bi bi-card-list me-2"></i>Listado de departamentos</h5>
                <table class="table table-striped">
                    <thead><tr><th>#</th><th>Nombre</th><th>Responsable</th></tr></thead>
                    <tbody>
                    <?php foreach ($departments as $department): ?>
                        <tr>
                            <td><?= (int) $department['id'] ?></td>
                            <td><?= htmlspecialchars($department['name']) ?></td>
                            <td><?= htmlspecialchars($department['manager']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
