<?php

class Titulo
{
    private PDO $db;

    private $id_titulo;
    private $titulo;
    private $tipo;
    private $id_pub;
    private $precio;
    private $avance;
    private $total_ventas;
    private $notas;
    private $fecha_pub;
    private $contrato;

    // Constructor
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todos los títulos
    public function getAll()
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar un título por su ID
    public function getById($id)
    {
        $sql = "SELECT * FROM titulos
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar un nuevo título
    public function create($datos)
    {
        $sql = "INSERT INTO titulos (
                    id_titulo,
                    titulo,
                    tipo,
                    id_pub,
                    precio,
                    avance,
                    total_ventas,
                    notas,
                    fecha_pub,
                    contrato
                ) VALUES (
                    :id_titulo,
                    :titulo,
                    :tipo,
                    :id_pub,
                    :precio,
                    :avance,
                    :total_ventas,
                    :notas,
                    :fecha_pub,
                    :contrato
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id_titulo' => $datos['id_titulo'],
            'titulo' => $datos['titulo'],
            'tipo' => $datos['tipo'],
            'id_pub' => $datos['id_pub'],
            'precio' => $datos['precio'],
            'avance' => $datos['avance'],
            'total_ventas' => $datos['total_ventas'],
            'notas' => $datos['notas'],
            'fecha_pub' => $datos['fecha_pub'],
            'contrato' => $datos['contrato']
        ]);
    }

    // Actualizar un título existente
    public function update($id, $datos)
    {
        $sql = "UPDATE titulos SET
                    titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'titulo' => $datos['titulo'],
            'tipo' => $datos['tipo'],
            'id_pub' => $datos['id_pub'],
            'precio' => $datos['precio'],
            'avance' => $datos['avance'],
            'total_ventas' => $datos['total_ventas'],
            'notas' => $datos['notas'],
            'fecha_pub' => $datos['fecha_pub'],
            'contrato' => $datos['contrato']
        ]);
    }

    // Eliminar un título
    public function delete($id)
    {
        $sql = "DELETE FROM titulos
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    // Obtener todas las editoriales
    public function getPublicadores()
    {
        $sql = "SELECT id_pub, nombre_pub
                FROM publicadores
                ORDER BY nombre_pub ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contar los títulos registrados
    public function count()
    {
        $sql = "SELECT COUNT(*) FROM titulos";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
    // Verificar si el titulo tiene registros relacionados
    public function tieneRegistrosRelacionados($id): bool
    {
        $consultas = [
            "SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :id",
            "SELECT COUNT(*) FROM titulo_autor WHERE id_titulo = :id",
            "SELECT COUNT(*) FROM derechos WHERE id_titulo = :id"
        ];

        foreach ($consultas as $sql) {

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);

            if ($stmt->fetchColumn() > 0) {
                return true;
            }
        }

        return false;
    }
    // Contar las editoriales registradas
    public function countPublicadores(): int
    {
        $sql = "SELECT COUNT(*) FROM publicadores";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}