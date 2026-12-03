<?php

declare(strict_types=1);

final class Titulo
{
    private string $idTitulo;
    private string $titulo;
    private string $tipo;
    private string $idPub;
    private int|float|string|null $precio;
    private int|float|string|null $avance;
    private int|string|null $totalVentas;
    private string $notas;
    private string $fechaPub;
    private string $contrato;

    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $statement = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
             FROM titulos AS t
             LEFT JOIN publicadores AS p ON p.id_pub = t.id_pub
             ORDER BY t.titulo, t.id_titulo'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id_titulo');
        $statement->execute(['id_titulo' => $id]);
        $result = $statement->fetch();

        return $result === false ? null : $result;
    }

    public function create(array $datos): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO titulos (
                id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
             ) VALUES (
                :id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato
             )'
        );

        return $statement->execute($this->collectParameters($datos['id_titulo'], $datos));
    }

    public function update(string $id, array $datos): bool
    {
        $statement = $this->db->prepare(
            'UPDATE titulos
             SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio,
                 avance = :avance, total_ventas = :total_ventas, notas = :notas,
                 fecha_pub = :fecha_pub, contrato = :contrato
             WHERE id_titulo = :id_titulo'
        );
        $statement->execute($this->collectParameters($id, $datos));

        return $statement->rowCount() > 0 || $this->getById($id) !== null;
    }

    public function delete(string $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id_titulo');
        $statement->execute(['id_titulo' => $id]);

        return $statement->rowCount() > 0;
    }

    public function getPublicadores(): array
    {
        $statement = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub, id_pub');
        $statement->execute();

        return $statement->fetchAll();
    }

    public function publicadorExiste(string $id): bool
    {
        $statement = $this->db->prepare('SELECT id_pub FROM publicadores WHERE id_pub = :id_pub');
        $statement->execute(['id_pub' => $id]);

        return $statement->fetchColumn() === $id;
    }

    private function collectParameters(string $id, array $datos): array
    {
        $this->idTitulo = $id;
        $this->titulo = $datos['titulo'];
        $this->tipo = $datos['tipo'];
        $this->idPub = $datos['id_pub'];
        $this->precio = $datos['precio'];
        $this->avance = $datos['avance'];
        $this->totalVentas = $datos['total_ventas'];
        $this->notas = $datos['notas'];
        $this->fechaPub = $datos['fecha_pub'];
        $this->contrato = $datos['contrato'];

        return [
            'id_titulo' => $this->idTitulo,
            'titulo' => $this->titulo,
            'tipo' => $this->tipo,
            'id_pub' => $this->idPub,
            'precio' => $this->precio,
            'avance' => $this->avance,
            'total_ventas' => $this->totalVentas,
            'notas' => $this->notas,
            'fecha_pub' => $this->fechaPub,
            'contrato' => $this->contrato,
        ];
    }
}
