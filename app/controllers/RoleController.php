<?php

class RoleController extends Controller
{
    public function index(): void
    {
        require_auth();
        $this->view('roles/index', [
            'title' => 'Roles',
            'roles' => (new Role())->all(),
        ]);
    }

    public function store(): void
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Solicitud inválida.');
            $this->redirect('roles');
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            set_flash('error', 'El nombre del rol es obligatorio.');
            $this->redirect('roles');
        }

        (new Role())->create($name, $description);
        set_flash('success', 'Rol creado correctamente.');
        $this->redirect('roles');
    }
}
