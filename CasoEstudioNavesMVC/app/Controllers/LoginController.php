<?php
declare(strict_types=1);

final class LoginController
{
    public function index(): void
    {
        View::render('login/login', ['title' => 'Inicio de sesión']);
    }

    public function authenticate(): void
    {
        $username = $_POST['usuario'] ?? '';
        $password = $_POST['contrasena'] ?? '';
        if (!is_string($username) || !is_string($password)) {
            $this->reject('');
            return;
        }
        $username = trim($username);
        if ($username === '' || strlen($username) > 50 || $password === '' || strlen($password) > 72 || strpos($password, "\0") !== false) {
            $this->reject($username);
            return;
        }
        $user = (new LoginModel())->authenticate($username, $password);
        if ($user === null) {
            $this->reject($username);
            return;
        }
        // si auth sale bien se regenera el ID y guarda solo id/usuario
        Auth::login($user);
        header('Location: index.php?route=dashboard', true, 303);
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: index.php?route=login', true, 303);
        exit;
    }

    private function reject(string $username): void
    {
        http_response_code(401);
        View::render('login/login', [
            'title'=>'Inicio de sesión',
            'username'=>$username,
            'error'=>'Credenciales incorrectas o incompletas.'
        ]);
    }
}