<div class="card card-modern shadow-sm">
    <div class="card-body">
        <h4 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Editar usuario</h4>
        <form method="POST" action="<?= APP_URL ?>/users/update/<?= (int) $user['id'] ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="col-md-6">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nueva contraseña (opcional)</label>
                <input type="password" name="password" class="form-control" minlength="8">
            </div>
            <div class="col-md-3">
                <label class="form-label">Rol</label>
                <select name="role_id" class="form-select" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= (int) $role['id'] ?>" <?= (int) $role['id'] === (int) $user['role_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Departamento</label>
                <select name="department_id" class="form-select" required>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?= (int) $department['id'] ?>" <?= (int) $department['id'] === (int) $user['department_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($department['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select">
                    <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div class="col-12 d-flex justify-content-between">
                <a href="<?= APP_URL ?>/users" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-save2 me-1"></i>Actualizar</button>
            </div>
        </form>
    </div>
</div>
