<?php

class UserController extends Controller
{
    private User $userModel;
    private Role $roleModel;
    private Department $departmentModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->roleModel = new Role();
        $this->departmentModel = new Department();
    }

    public function index(): void
    {
        require_auth();
        $this->view('users/index', [
            'title' => 'Usuarios',
            'users' => $this->userModel->all(),
        ]);
    }

    public function create(): void
    {
        require_auth();
        $this->view('users/create', [
            'title' => 'Crear usuario',
            'roles' => $this->roleModel->all(),
            'departments' => $this->departmentModel->all(),
        ]);
    }

    public function store(): void
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Solicitud inválida.');
            $this->redirect('users');
        }

        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
            'role_id' => (int) ($_POST['role_id'] ?? 0),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'status' => $_POST['status'] ?? 'inactive',
        ];

        if ($data['full_name'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($_POST['password'] ?? '') < 8) {
            set_flash('error', 'Completa datos válidos. La contraseña debe tener al menos 8 caracteres.');
            $this->redirect('users/create');
        }

        $this->userModel->create($data);
        set_flash('success', 'Usuario creado correctamente.');
        $this->redirect('users');
    }

    public function edit(int $id): void
    {
        require_auth();
        $user = $this->userModel->findById($id);
        if (!$user) {
            set_flash('error', 'Usuario no encontrado.');
            $this->redirect('users');
        }

        $this->view('users/edit', [
            'title' => 'Editar usuario',
            'user' => $user,
            'roles' => $this->roleModel->all(),
            'departments' => $this->departmentModel->all(),
        ]);
    }

    public function update(int $id): void
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Solicitud inválida.');
            $this->redirect('users');
        }

        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role_id' => (int) ($_POST['role_id'] ?? 0),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'status' => $_POST['status'] ?? 'inactive',
        ];

        if ($data['full_name'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Datos inválidos.');
            $this->redirect('users/edit/' . $id);
        }

        $this->userModel->update($id, $data);

        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 8) {
                set_flash('error', 'La nueva contraseña debe tener al menos 8 caracteres.');
                $this->redirect('users/edit/' . $id);
            }
            $this->userModel->updatePassword($id, password_hash($_POST['password'], PASSWORD_DEFAULT));
        }

        set_flash('success', 'Usuario actualizado correctamente.');
        $this->redirect('users');
    }

    public function destroy(int $id): void
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Solicitud inválida.');
            $this->redirect('users');
        }

        $this->userModel->delete($id);
        set_flash('success', 'Usuario eliminado.');
        $this->redirect('users');
    }
}
