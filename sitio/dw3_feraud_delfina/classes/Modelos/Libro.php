<?php
namespace App\Modelos;

use App\BaseDeDatos\DBConexion;
use PDO;

class Libro
{
    private int $libro_id = 0;
    private string $isbn = "";
    private string $titulo = "";
    private int $autor_fk = 0;
    private ?string $imagen = "";
    private string $sinopsis = "";
    private int $precio = 0;
    private string $anio_publicacion = "";
    private string $editorial = "";
    private string $formato = "";

    private ?string $autor_nombre = '';
    private ?string $autor_apellido = '';
    private ?Autor $autor = null;
    private array $generos = [];

    /**
     * Retorna un array con todos los libros.
     * 
     * @return self[]
     */
    public function obtenerLibrosConGeneros(): array
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT l.*,  a.nombre AS autor_nombre, a.apellido AS autor_apellido
                    FROM libros l
                    JOIN autores a
                    ON l.autor_fk = a.autor_id
                    ORDER BY l.libro_id DESC";
        $stmt = $db->prepare($consulta);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);

        $libros = [];

        foreach ($stmt->fetchAll() as $libro) {
            $autor = new Autor;
            $autor->setAutorId($libro->getAutorFk());
            $autor->setNombre($libro->getAutorNombre());
            $autor->setApellido($libro->getAutorApellido());

            $libro->setAutor($autor);

            $libros[$libro->getLibroId()] = $libro;
        }

        $librosIds = array_keys($libros);

        $arrayHolders = array_fill(0, count($librosIds), '?');

        $consulta = "SELECT g.*, lg.libro_fk FROM generos g
                    JOIN libros_tienen_generos lg
                    ON g.genero_id = lg.genero_fk
                    WHERE lg.libro_fk IN (" . implode(', ', $arrayHolders) . ")";

        $stmtGeneros = $db->prepare($consulta);
        $stmtGeneros->execute($librosIds);

        while($registro = $stmtGeneros->fetch()){
            $genero = new Genero;
            $genero->setGeneroId($registro['genero_id']);
            $genero->setGenero($registro['genero']);

            $libros[$registro['libro_fk']]->addGenero($genero);
        }
        return $libros;
    }

    public function obtenerPorId(int $id): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM libros
                    WHERE libro_id = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $libro = $stmt->fetch();

        if (!$libro) {
            return null;
        }

        return $libro;
    }

    public function obtenerPorIsbn(string $isbn): ?self
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT * FROM libros
                    WHERE isbn = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$isbn]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $libro = $stmt->fetch();

        if (!$libro) {
            return null;
        }

        return $libro;
    }

    public function crear(array $data): int
    {
        $db = DBConexion::getConexion();
        $consulta = "INSERT INTO libros (isbn, autor_fk, titulo, imagen, sinopsis, precio, anio_publicacion, editorial, formato)
                    VALUES (:isbn, :autor_fk, :titulo, :imagen, :sinopsis, :precio, :anio_publicacion, :editorial, :formato)
        ";
        $stmt = $db->prepare($consulta);
        $stmt->execute([
            'isbn' => $data['isbn'],
            'autor_fk' => $data['autor_fk'],
            'titulo' => $data['titulo'],
            'imagen' => $data['imagen'],
            'sinopsis' => $data['sinopsis'],
            'precio' => $data['precio'],
            'anio_publicacion' => $data['anio_publicacion'],
            'editorial' => $data['editorial'],
            'formato' => $data['formato']
        ]);
        return (int) $db->lastInsertId();
    }

    public function editar(int $id, array $data): void
    {
        $db = DBConexion::getConexion();
        $consulta = "UPDATE libros 
                    SET
                    isbn = :isbn,
                    autor_fk = :autor_fk,
                    titulo = :titulo,
                    imagen = :imagen,
                    sinopsis = :sinopsis,
                    precio = :precio,
                    anio_publicacion = :anio_publicacion,
                    editorial = :editorial,
                    formato = :formato
                    WHERE libro_id = :libro_id";
        $stmt = $db->prepare($consulta);
        $stmt->execute([
            'isbn' => $data['isbn'],
            'autor_fk' => $data['autor_fk'],
            'titulo' => $data['titulo'],
            'imagen' => $data['imagen'],
            'sinopsis' => $data['sinopsis'],
            'precio' => $data['precio'],
            'anio_publicacion' => $data['anio_publicacion'],
            'editorial' => $data['editorial'],
            'formato' => $data['formato'],
            'libro_id' => $id
        ]);
    }

    public function eliminar(int $id)
    {
        $db = DBConexion::getConexion();
        $consultaGeneros = "DELETE FROM libros_tienen_generos WHERE libro_fk = ?";
        $stmtGeneros = $db->prepare($consultaGeneros);
        $stmtGeneros->execute([$id]);

        $consulta = "DELETE FROM libros
                    WHERE libro_id = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$id]);
    }

    public function asignarGenero(int $libroId, array $generoIds): void
    {
        $db = DBConexion::getConexion();
        $consulta = "INSERT INTO libros_tienen_generos (libro_fk, genero_fk) VALUES (?, ?)";
        $stmtInsert = $db->prepare($consulta);

        foreach ($generoIds as $generoId) {
            $stmtInsert->execute([$libroId, $generoId]);
        }
    }

    public function actualizarGeneros(int $libroId, array $generoIds): void
    {
        $db = DBConexion::getConexion();
        $stmtDelete = $db->prepare("DELETE FROM libros_tienen_generos WHERE libro_fk = ?");
        $stmtDelete->execute([$libroId]);

        $this->asignarGenero($libroId, $generoIds);
    }

    public function obtenerGeneros(int $libroId): array
    {
        $db = DBConexion::getConexion();
        $consulta = "SELECT g.genero_id, g.genero
                    FROM generos g
                    JOIN libros_tienen_generos lg ON g.genero_id = lg.genero_fk
                    WHERE lg.libro_fk = ?";
        $stmt = $db->prepare($consulta);
        $stmt->execute([$libroId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLibroId(): int
    {
        return $this->libro_id;
    }

    public function setLibroId(int $libro_id): void
    {
        $this->libro_id = $libro_id;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function setIsbn(string $isbn): void
    {
        $this->isbn = $isbn;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getAnio(): string
    {
        return $this->anio_publicacion;
    }

    public function setAnio(string $anio_publicacion): void
    {
        $this->anio_publicacion = $anio_publicacion;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): void
    {
        $this->imagen = $imagen;
    }

    public function getSinopsis(): string
    {
        return $this->sinopsis;
    }

    public function setSinopsis(string $sinopsis): void
    {
        $this->sinopsis = $sinopsis;
    }

    public function getEditorial(): string
    {
        return $this->editorial;
    }

    public function setEditorial(string $editorial): void
    {
        $this->editorial = $editorial;
    }

    public function getFormato(): string
    {
        return $this->formato;
    }

    public function setFormato(string $formato): void
    {
        $this->formato = $formato;
    }

    public function getPrecio(): int
    {
        return $this->precio;
    }

    public function setPrecio(int $precio): void
    {
        $this->precio = $precio;
    }

    public function getAutor(): ?Autor
    {
        return (new Autor)->porId($this->autor_fk);
    }

    public function setAutor(?Autor $autor): void
    {
        $this->autor = $autor;
    }

    public function getAutorFk(): int
    {
        return $this->autor_fk;
    }

    public function setAutorFk(int $autor_fk): void
    {
        $this->autor_fk = $autor_fk;
    }

    public function getAutorNombre(): string
    {
        return $this->autor_nombre;
    }

    public function setAutorNombre(string $autor_nombre): void
    {
        $this->autor_nombre = $autor_nombre;
    }

    public function getAutorApellido(): string
    {
        return $this->autor_apellido;
    }

    public function setAutorApellido(string $autor_apellido): void
    {
        $this->autor_apellido = $autor_apellido;
    }

    public function getGeneros(): array
    {
        return $this->generos;
    }

    public function setGeneros(array $generos)
    {
        $this->generos = $generos;
    }

    public function addGenero(Genero $genero)
    {
        $this->generos[] = $genero;
    }
}
