<?php

final class DashboardController
{
    public function index(): void
    {
        // Ruta protegida:Router exige sesión válida antes de llegar aquí.Pero no hice cambios aca
        View::render('dashboard/dashboard', [
            'title' => 'Panel principal', 'showMenu' => true, 'active' => 'inicio'
        ]);
    }
}
