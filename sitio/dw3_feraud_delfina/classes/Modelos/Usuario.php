<?php

namespace App\Modelos;

use App\BaseDeDatos\DBConexion;
use PDO;

class Usuario
{
    private int $usuario_id = 0;
    private int $rol_fk = 0;
    private string $email = '';
    private string $password = '';

    public const ROL_ADMIN = 1;
    public const ROL_USUARIO = 2;

    public function obtenerUsuarios(): array
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM usuarios 
                    WHERE rol_fk = 2 
                    ORDER BY email ASC";
        $stmt = $db->prepare($consulta);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        
        return $stmt->fetchAll();
    }

    public function porId(int $id): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM usuarios
                    WHERE usuario_id = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            return null;
        }

        return $usuario;
    }

    public function porEmail(string $email): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM usuarios
                    WHERE email = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$email]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            return null;
        }

        return $usuario;
    }

    public function registrar(array $data): void
    {
        $db = DBConexion::getConexion();
        $consulta = "INSERT INTO usuarios (rol_fk, email, password)
                    VALUES (:rol_fk, :email, :password)
        ";
        $stmt = $db->prepare($consulta);
        $stmt->execute([
            'rol_fk' => $data['rol_fk'],
            'email' => $data['email'],
            'password' => $data['password']
        ]);
    }

    public function esAdmin(): bool
    {
        return $this->getRolFk() === self::ROL_ADMIN;
    }

    public function setUsuarioId(int $usuario_id): void
    {
        $this->usuario_id = $usuario_id;
    }

    public function getUsuarioId(): int
    {
        return $this->usuario_id;
    }

    public function setRolFk(int $rol_fk): void
    {
        $this->rol_fk = $rol_fk;
    }

    public function getRolFk(): int
    {
        return $this->rol_fk;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getPassword(): string
    {
        return $this->password;
    }
}
