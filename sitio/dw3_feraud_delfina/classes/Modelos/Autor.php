<?php
namespace App\Modelos;

use App\BaseDeDatos\DBConexion;
use PDO;

class Autor
{
    private int $autor_id = 0;
    private string $nombre = '';
    private string $apellido = '';

    public function agregarAutor(array $data): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "INSERT IGNORE INTO autores (nombre, apellido)
                    VALUES (:nombre, :apellido)";
        $stmt = $db->prepare($consulta);
        $stmt->execute([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido']
        ]);
        $autor_id = $db->lastInsertId();

        return $this->porId((int) $autor_id);
    }

    public function obtenerAutores(): array
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM autores";
        $stmt = $db->prepare($consulta);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);

        return $stmt->fetchAll();
    }

    public function porId(int $id): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM autores
                    WHERE autor_id = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $autor = $stmt->fetch();

        if (!$autor) {
            return null;
        }

        return $autor;
    }

    public function porNombreCompleto(string $nombre, string $apellido): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM autores
                    WHERE nombre = ? && apellido = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$nombre, $apellido]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $autor = $stmt->fetch();

        if (!$autor) {
            return null;
        }

        return $autor;
    }

    public function setAutorId(int $autor_id): void
    {
        $this->autor_id = $autor_id;
    }

    public function getAutorId(): int
    {
        return $this->autor_id;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setApellido(string $apellido): void
    {
        $this->apellido = $apellido;
    }

    public function getApellido(): string
    {
        return $this->apellido;
    }
}