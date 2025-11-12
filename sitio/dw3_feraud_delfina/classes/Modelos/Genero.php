<?php
namespace App\Modelos;

use App\BaseDeDatos\DBConexion;
use PDO;

class Genero
{
    private int $genero_id = 0;
    private string $genero = '';

    public function agregarGenero(array $data): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "INSERT IGNORE INTO generos (genero)
                    VALUES (:genero)";
        $stmt = $db->prepare($consulta);
        $stmt->execute([
            'genero' => $data['genero']
        ]);
        $genero_id = $db->lastInsertId();

        return $this->buscarGeneroPorId((int) $genero_id);
    }

    public function obtenerGeneros(): array
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM generos";
        $stmt = $db->prepare($consulta);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);

        return $stmt->fetchAll();
    }

    public function buscarGeneroPorId(int $id): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM generos
                    WHERE genero_id = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $genero = $stmt->fetch();

        if (!$genero) {
            return null;
        }

        return $genero;
    }

    public function buscarGeneroPorNombre(string $nombre): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM generos WHERE genero = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$nombre]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $genero = $stmt->fetch();

        return $genero ?: null;
    }

    public function setGeneroId(int $genero_id): void
    {
        $this->genero_id = $genero_id;
    }

    public function getGeneroId(): int
    {
        return $this->genero_id;
    }

    public function setGenero(string $genero): void
    {
        $this->genero = $genero;
    }

    public function getGenero(): string
    {
        return $this->genero;
    }
}