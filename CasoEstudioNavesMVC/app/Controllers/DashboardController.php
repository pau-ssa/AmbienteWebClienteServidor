<?php

final class DashboardController
{
    public function index(): void
    {
        // Sin comprobación de sesión en la versión base, según el requerimiento.
        View::render('dashboard/dashboard', [
            'title' => 'Panel principal', 'showMenu' => true
        ]);
    }
}
