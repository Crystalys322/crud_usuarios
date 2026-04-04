<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Nuevo rol</h5>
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
                        <button class="btn btn-primary">Guardar rol</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Listado de roles</h5>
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
