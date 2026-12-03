<?php

declare(strict_types=1);

final class Tienda
{
    private string $idTienda;
    private string $nombreTienda;
    private string $direccionTienda;
    private string $ciudad;
    private string $estado;
    private string $pais;
    private string $codigoPostal;
    private string $terminos;

    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $statement = $this->db->prepare('SELECT * FROM tiendas ORDER BY id_tienda');
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id_tienda');
        $statement->execute(['id_tienda' => $id]);
        $tienda = $statement->fetch();

        return $tienda === false ? null : $tienda;
    }

    public function create(array $datos): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)'
        );

        return $statement->execute($this->fieldParameters($datos['id_tienda'], $datos));
    }

    public function update(string $id, array $datos): bool
    {
        $statement = $this->db->prepare(
            'UPDATE tiendas
             SET nombre_tienda = :nombre_tienda, direcc_tienda = :direcc_tienda, ciudad = :ciudad,
                 estado = :estado, pais = :pais, cod_postal = :cod_postal, terminos = :terminos
             WHERE id_tienda = :id_tienda'
        );

        $statement->execute($this->fieldParameters($id, $datos));

        return $statement->rowCount() > 0 || $this->getById($id) !== null;
    }

    public function delete(string $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id_tienda');
        $statement->execute(['id_tienda' => $id]);

        return $statement->rowCount() === 1;
    }

    private function fieldParameters(string $id, array $datos): array
    {
        $this->idTienda = $id;
        $this->nombreTienda = $datos['nombre_tienda'];
        $this->direccionTienda = $datos['direcc_tienda'];
        $this->ciudad = $datos['ciudad'];
        $this->estado = $datos['estado'];
        $this->pais = $datos['pais'];
        $this->codigoPostal = $datos['cod_postal'];
        $this->terminos = $datos['terminos'];

        return [
            'id_tienda' => $this->idTienda,
            'nombre_tienda' => $this->nombreTienda,
            'direcc_tienda' => $this->direccionTienda,
            'ciudad' => $this->ciudad,
            'estado' => $this->estado,
            'pais' => $this->pais,
            'cod_postal' => $this->codigoPostal,
            'terminos' => $this->terminos,
        ];
    }
}
