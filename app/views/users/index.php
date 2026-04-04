<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-people-fill me-2"></i>Gestión de usuarios</h4>
    <a href="<?= APP_URL ?>/users/create" class="btn btn-primary"><i class="bi bi-person-plus-fill me-1"></i>Nuevo usuario</a>
</div>

<div class="card card-modern shadow-sm">
    <div class="card-body border-bottom">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input id="userSearch" type="text" class="form-control" placeholder="Buscar por nombre, email, rol o departamento...">
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="usersTable" class="table table-hover align-middle mb-0">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Departamento</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int) $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($user['department_name'] ?? '-') ?></td>
                    <td>
                        <span class="badge <?= $user['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                            <?= htmlspecialchars($user['status']) ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="<?= APP_URL ?>/users/edit/<?= (int) $user['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square me-1"></i>Editar</a>
                        <form action="<?= APP_URL ?>/users/destroy/<?= (int) $user['id'] ?>" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar usuario?');">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash3 me-1"></i>Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
