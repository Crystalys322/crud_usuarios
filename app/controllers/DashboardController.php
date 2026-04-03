<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        require_auth();

        $users = (new User())->countAll();
        $roles = count((new Role())->all());
        $departments = count((new Department())->all());

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'usersCount' => $users,
            'rolesCount' => $roles,
            'departmentsCount' => $departments,
        ]);
    }
}
