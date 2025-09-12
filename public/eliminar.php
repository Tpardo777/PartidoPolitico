<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;

$repo = new PartidoPoliticoRepository();

// Validamos que venga el ID
if (!isset($_GET['id'])) {
    die("❌ ID no proporcionado.");
}

$id = (int) $_GET['id'];

// Eliminamos el partido
$repo->delete($id);

// Redirigimos de nuevo al listado
header("Location: index.php");
exit;
