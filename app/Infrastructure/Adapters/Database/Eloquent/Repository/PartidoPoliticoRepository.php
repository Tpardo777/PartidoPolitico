<?php
namespace App\Infrastructure\Adapters\Database\Eloquent\Repository;

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoNombre;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoPais;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoEslogan;

use mysqli;

class PartidoPoliticoRepository implements PartidoPoliticoRepositoryPort
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "partidoPolitico");

        if ($this->conn->connect_error) {
            die("❌ Error de conexión: " . $this->conn->connect_error);
        }
    }

    // CREATE
    public function create(array $data): void
    {
        $stmt = $this->conn->prepare("
            INSERT INTO partido_politico 
            (nombre, eslogan, presidente, secretario, tesorero, pais, num_presidentes, num_gobernadores, num_alcaldes, num_concejales, num_congresistas) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssssiiiii",
            $data['nombre'],
            $data['eslogan'],
            $data['presidente'],
            $data['secretario'],
            $data['tesorero'],
            $data['pais'],
            $data['num_presidentes'],
            $data['num_gobernadores'],
            $data['num_alcaldes'],
            $data['num_concejales'],
            $data['num_congresistas']
        );
        $stmt->execute();
        $stmt->close();
    }

    // READ ALL
   public function findAll(): array
{
    $res = $this->conn->query("SELECT * FROM partido_politico ORDER BY id DESC");
    $out = [];
    while ($m = $res->fetch_assoc()) {
        $out[] = new PartidoPolitico(
            new PartidoPoliticoNombre($m['nombre']),
            new PartidoPoliticoEslogan($m['eslogan']), // 👈 corregido
            $m['presidente'],
            $m['secretario'],
            $m['tesorero'],
            new PartidoPoliticoPais($m['pais']),
            (int)$m['num_presidentes'],
            (int)$m['num_gobernadores'],
            (int)$m['num_alcaldes'],
            (int)$m['num_concejales'],
            (int)$m['num_congresistas'],
            (int)$m['id']
        );
    }
    return $out;
}

    // READ BY ID
   public function findById(int $id): ?PartidoPolitico
{
    $stmt = $this->conn->prepare("SELECT * FROM partido_politico WHERE id = ?");
    if (!$stmt) {
        die("Error en prepare: " . $this->conn->error);
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $m = $result->fetch_assoc();
    $stmt->close();

    if (!$m) {
        return null;
    }

    return new PartidoPolitico(
        new PartidoPoliticoNombre($m['nombre']),
        new PartidoPoliticoEslogan($m['eslogan']), // 👈 corregido
        $m['presidente'],
        $m['secretario'],
        $m['tesorero'],
        new PartidoPoliticoPais($m['pais']),
        (int)$m['num_presidentes'],
        (int)$m['num_gobernadores'],
        (int)$m['num_alcaldes'],
        (int)$m['num_concejales'],
        (int)$m['num_congresistas'],
        (int)$m['id']
    );
}



     public function update(int $id, array $data): void
    {
        $sql = "UPDATE partido_politico SET 
            nombre = ?, eslogan = ?, presidente = ?, secretario = ?, tesorero = ?, pais = ?, 
            num_presidentes = ?, num_gobernadores = ?, num_alcaldes = ?, num_concejales = ?, num_congresistas = ?
            WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssiiiiii",
            $data['nombre'],
            $data['eslogan'],
            $data['presidente'],
            $data['secretario'],
            $data['tesorero'],
            $data['pais'],
            $data['num_presidentes'],
            $data['num_gobernadores'],
            $data['num_alcaldes'],
            $data['num_concejales'],
            $data['num_congresistas'],
            $id
        );
        $stmt->execute();
    }

    public function delete(int $id): void
    {
        $stmt = $this->conn->prepare("DELETE FROM partido_politico WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
