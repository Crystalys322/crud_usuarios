<?php

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (is_authenticated()) {
            $this->redirect('dashboard');
        }

        $this->view('auth/login', ['title' => 'Iniciar sesión']);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Solicitud inválida.');
            $this->redirect('auth/login');
        }

        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || $password === '') {
            set_flash('error', 'Debes ingresar correo y contraseña válidos.');
            $this->redirect('auth/login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || $user['status'] !== 'active') {
            set_flash('error', 'Credenciales inválidas o usuario inactivo.');
            $this->redirect('auth/login');
        }

        $passwordIsValid = password_verify($password, $user['password']);

        // Compatibilidad temporal para registros creados manualmente con contraseña en texto plano.
        // Si coincide en texto plano, se migra inmediatamente a hash seguro.
        if (!$passwordIsValid && hash_equals((string) $user['password'], (string) $password)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $this->userModel->updatePassword((int) $user['id'], $newHash);
            $passwordIsValid = true;
        }

        if (!$passwordIsValid) {
            set_flash('error', 'Credenciales inválidas o usuario inactivo.');
            $this->redirect('auth/login');
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['full_name'],
            'email' => $user['email'],
            'role_id' => $user['role_id'],
        ];

        set_flash('success', 'Bienvenido, ' . $user['full_name'] . '.');
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        set_flash('success', 'Sesión cerrada correctamente.');
        $this->redirect('auth/login');
    }
}
