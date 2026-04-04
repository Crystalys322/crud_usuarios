<?php

class DepartmentController extends Controller
{
    public function index(): void
    {
        require_auth();
        $this->view('departments/index', [
            'title' => 'Departamentos',
            'departments' => (new Department())->all(),
        ]);
    }

    public function store(): void
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Solicitud inválida.');
            $this->redirect('departments');
        }

        $name = trim($_POST['name'] ?? '');
        $manager = trim($_POST['manager'] ?? '');

        if ($name === '') {
            set_flash('error', 'El nombre del departamento es obligatorio.');
            $this->redirect('departments');
        }

        (new Department())->create($name, $manager);
        set_flash('success', 'Departamento creado correctamente.');
        $this->redirect('departments');
    }
}
