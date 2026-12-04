<?php

class Tienda
{
    private PDO $db;

    private string $id_tienda;
    private string $nombre_tienda;
    private string $direcc_tienda;
    private string $ciudad;
    private string $estado;
    private string $pais;
    private string $cod_postal;
    private string $terminos;

    // Constructor
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todas las tiendas
    public function getAll(): array
    {
        $sql = "SELECT * FROM tiendas ORDER BY nombre_tienda";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Buscar una tienda por su ID
    public function getById($id)
    {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Crear una nueva tienda
    public function create(array $datos): bool
    {
        $sql = "INSERT INTO tiendas (
                    id_tienda,
                    nombre_tienda,
                    direcc_tienda,
                    ciudad,
                    estado,
                    pais,
                    cod_postal,
                    terminos
                ) VALUES (
                    :id_tienda,
                    :nombre_tienda,
                    :direcc_tienda,
                    :ciudad,
                    :estado,
                    :pais,
                    :cod_postal,
                    :terminos
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_tienda' => $datos['id_tienda'],
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':cod_postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    // Actualizar una tienda existente
    public function update($id, array $datos): bool
    {
        $sql = "UPDATE tiendas SET
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':cod_postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
            ':id' => $id
        ]);
    }

    // Eliminar una tienda
    public function delete($id): bool
    {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
    // Contar las tiendas registradas
    public function count(): int
    {
        $sql = "SELECT COUNT(*) FROM tiendas";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}