<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="page-title mb-0"><i class="bi bi-stars me-2"></i>Dashboard ejecutivo</h4>
    <span class="badge text-bg-primary px-3 py-2"><i class="bi bi-lightning-charge-fill me-1"></i>Modo moderno</span>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h6 class="text-secondary">Usuarios</h6>
                <h2 class="fw-bold"><i class="bi bi-people me-2"></i><?= (int) $usersCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h6 class="text-secondary">Roles</h6>
                <h2 class="fw-bold"><i class="bi bi-person-badge me-2"></i><?= (int) $rolesCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modern shadow-sm">
            <div class="card-body">
                <h6 class="text-secondary">Departamentos</h6>
                <h2 class="fw-bold"><i class="bi bi-diagram-3 me-2"></i><?= (int) $departmentsCount ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card card-modern shadow-sm mt-4">
    <div class="card-body">
        <h5 class="mb-3">Resumen del sistema</h5>
        <p class="text-secondary mb-0">Panel MVC profesional con control de acceso, relaciones entre tablas y formularios protegidos con token CSRF.</p>
    </div>
</div>
