<?php
namespace App\Hash;

class Hash
{
    public function crearHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function verificarHash(string $password, string $hashedPassword): bool
    {
        return password_verify($password, $hashedPassword);
    }
}