<?php
namespace App\Autenticacion;

use App\Hash\Hash;
use App\Modelos\Usuario;

class Autenticacion
{
    private ?Usuario $usuario = null;

    public function intentar(string $email, string $password): bool
    {
        $usuario = $this->buscarUsuario($email);

        if (!$usuario) {
            return false;
        }

        $hash = new Hash();
        if (!$hash->verificarHash($password, $usuario->getPassword())) {
            return false;
        }

        $this->autenticar($usuario);
        return true;
    }

    public function autenticar(Usuario $usuario): void
    {
        $_SESSION['usuario_id'] = $usuario->getUsuarioId();
        $this->usuario = $usuario;
    }

    public function cerrarSesion(): void
    {
        unset($_SESSION['usuario_id']);
        $this->usuario = null;
    }

    public function estaAutenticado(): bool
    {
        return isset($_SESSION['usuario_id']);
    }

    public function getId(): ?string
    {
        return $_SESSION['usuario_id'] ?? null;
    }

    public function getUsuario(): ?Usuario
    {
        if (!$this->estaAutenticado())
            return null;

        if (!$this->usuario) {
            $this->usuario = (new Usuario)->porId($this->getId());
        }

        return $this->usuario;
    }

    public function buscarUsuario(string $email): ?Usuario
    {
        return (new Usuario)->porEmail($email);
    }
}