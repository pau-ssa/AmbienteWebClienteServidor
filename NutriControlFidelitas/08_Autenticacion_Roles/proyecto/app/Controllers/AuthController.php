<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\HttpError;
use App\Core\Response;
use App\Core\View;

final class AuthController
{
    public function form(): void
    {
        if (Auth::user()) {
            Response::fragment('shared/inicio', [
                'patients' => \App\Core\Access::patients(),
                'count' => count(\App\Core\Access::patients()),
            ]);
            return;
        }
        Response::fragment('auth/login');
    }

    public function login(): void
    {
                $username = post_text('usuario');
        $password = $_POST['clave'] ?? '';
        if (!is_string($password)) {
            throw new HttpError(422, 'Contrasena no valida.');
        }
        if ($username === '' || $password === '' || strlen($username) > 90) {
            throw new HttpError(422, 'Debe introducir usuario y contrasena.');
        }
        if (!Auth::login($username, $password)) {
            throw new HttpError(401, 'Credenciales incorrectas.');
        }
        $list = \App\Core\Access::patients();
        Response::json([
            'ok' => true, 'notice' => 'Sesion iniciada.',
            'csrf' => Csrf::token(),
            'nav_html' => View::html('shared/nav'),
            'view_html' => View::html('shared/inicio', ['patients' => $list, 'count' => count($list)]),
            'next_action' => 'inicio',
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        Response::json([
            'ok' => true, 'notice' => 'Sesion cerrada.',
            'csrf' => Csrf::token(),
            'nav_html' => View::html('shared/nav'),
            'view_html' => View::html('auth/login'),
            'next_action' => 'entrar_form',
        ]);
    }
}
