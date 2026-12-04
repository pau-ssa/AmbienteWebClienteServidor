<?php

final class LoginModel
{
    public function authenticate(string $username, string $password): bool
    {
        $pdo = Database::connect();
        $statement = $pdo->prepare(
            'SELECT password_hash FROM Usuarios WHERE usuario = :usuario LIMIT 1'
        );
        $statement->execute(['usuario' => $username]);
        $user = $statement->fetch();

        // La contraseña no se guarda en texto plano ni se compara en SQL.
        return $user !== false && password_verify($password, $user['password_hash']);
    }
}
