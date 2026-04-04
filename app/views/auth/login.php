<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card card-modern shadow-lg">
            <div class="card-body p-4">
                <h4 class="mb-3 fw-bold text-center"><i class="bi bi-shield-lock-fill me-2"></i>Iniciar sesión</h4>
                <p class="text-secondary text-center mb-4">Accede al panel administrativo</p>

                <form method="POST" action="<?= APP_URL ?>/auth/login">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-dark w-100" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i>Entrar</button>
                </form>

                <div class="small text-secondary mt-3 text-center">
                    Usuario demo: <strong>admin@empresa.com</strong><br>
                    Contraseña demo: <strong>Admin123*</strong>
                </div>
            </div>
        </div>
    </div>
</div>
