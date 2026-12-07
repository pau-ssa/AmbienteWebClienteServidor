<?php
declare(strict_types=1);

final class LoginModel
{
    public function authenticate(string $username, string $password): ?array //lo cambie a un arreglo 
    {
        $pdo = Database::connect();
        $statement = $pdo->prepare(
            'SELECT id, usuario, password_hash FROM Usuarios WHERE usuario = :usuario LIMIT 1'
        );
        $statement->execute(['usuario' => $username]);
        $user = $statement->fetch();

        if ($user === false || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return [
            'id'=>(int) $user['id'],
            'usuario'=>(string) $user['usuario'],
        ];
    }
}