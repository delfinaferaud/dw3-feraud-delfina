<?php

namespace App\Modelos;

use App\BaseDeDatos\DBConexion;
use PDO;

class Carrito
{
    private int $carrito_id = 0;
    private int $usuario_fk = 0;
    private int $total = 0;

    private int $carrito_final_id = 0;
    private int $libro_fk = 0;
    private int $carrito_fk = 0;
    private int $cantidad = 0;


    public function agregarLibroAlCarrito(array $data): void
    {
        $db = DBConexion::getConexion();
        $consulta = "INSERT INTO carritos_tienen_libros (libro_fk, carrito_fk, cantidad)
                    VALUES (?, ?, ?)";

        $stmt = $db->prepare($consulta);
        $stmt->execute($data);
    }

    private function calcularPrecioTotal(array $carrito): int
    {
        $db = DBConexion::getConexion();
        $total = 0;
        $stmtLibro = $db->prepare("SELECT precio FROM libros WHERE libro_id = ?");

        foreach ($carrito as $libro_id => $cantidad) {
            $stmtLibro->execute([$libro_id]);
            $libro = $stmtLibro->fetch(PDO::FETCH_ASSOC);
            $total += $libro['precio'] * $cantidad;
        }

        return $total;
    }

    public function guardarCarrito(int $usuario_id, array $carrito): void
    {
        $db = DBConexion::getConexion();
        $db->beginTransaction();

        try {
            $total = $this->calcularPrecioTotal($carrito);
            $stmtCarrito = $db->prepare("INSERT INTO carritos (usuario_fk, total) 
                                        VALUES (?, ?)");
            $stmtCarrito->execute([$usuario_id, $total]);
            $carrito_id = $db->lastInsertId();

            $stmtDetalle = $db->prepare("INSERT INTO carritos_tienen_libros (libro_fk, cantidad, carrito_fk) 
                                        VALUES (?, ?, ?)");
            foreach ($carrito as $libro_id => $cantidad) {
                $stmtDetalle->execute([$libro_id, $cantidad, $carrito_id]);
            }

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function obtenerHistorialPorUsuario(int $usuario_id): array
    {
        $db = DBConexion::getConexion();
        $stmtCarritos = $db->prepare("SELECT * FROM carritos 
                                    WHERE usuario_fk = ? 
                                    ORDER BY carrito_id DESC");
        $stmtCarritos->execute([$usuario_id]);
        $carritos = $stmtCarritos->fetchAll(PDO::FETCH_ASSOC);

        $libroModel = new Libro();

        foreach ($carritos as &$carrito) {
            $stmtLibros = $db->prepare("
            SELECT ctl.libro_fk, ctl.cantidad
            FROM carritos_tienen_libros ctl
            WHERE ctl.carrito_fk = ?
        ");
            $stmtLibros->execute([$carrito['carrito_id']]);
            $librosData = $stmtLibros->fetchAll(PDO::FETCH_ASSOC);

            $carrito['libros'] = [];

            foreach ($librosData as $libroData) {
                $libro = $libroModel->obtenerPorId($libroData['libro_fk']);
                if ($libro) {
                    $carrito['libros'][] = [
                        'libro' => $libro,
                        'cantidad' => $libroData['cantidad'],
                    ];
                }
            }
        }

        return $carritos;
    }

    public function setCarritoId(int $carrito_id): void
    {
        $this->carrito_id = $carrito_id;
    }

    public function getCarritoId(): int
    {
        return $this->carrito_id;
    }
    public function setUsuarioFk(int $usuario_fk): void
    {
        $this->usuario_fk = $usuario_fk;
    }

    public function getUsuarioFk(): int
    {
        return $this->usuario_fk;
    }

    public function setTotal(int $total): void
    {
        $this->total = $total;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function setCarritoFinalId(int $carrito_final_id): void
    {
        $this->carrito_final_id = $carrito_final_id;
    }

    public function getCarritoFinalId(): int
    {
        return $this->carrito_final_id;
    }
    public function setCarritok(int $carrito_fk): void
    {
        $this->carrito_fk = $carrito_fk;
    }

    public function getCarritoFk(): int
    {
        return $this->carrito_fk;
    }
    public function setLibroFk(int $libro_fk): void
    {
        $this->libro_fk = $libro_fk;
    }

    public function getLibroFk(): int
    {
        return $this->libro_fk;
    }
    public function setCantidad(int $cantidad): void
    {
        $this->cantidad = $cantidad;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }
}
