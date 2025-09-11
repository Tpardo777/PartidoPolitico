<?php

exit;

require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;

$repo = new PartidoPoliticoRepository();

if (!isset($_GET['id'])) {
    die("⚠️ Falta el ID del partido. Ejemplo: editar.php?id=1");
}

$id = (int) $_GET['id'];
$partido = $repo->findById($id);

if (!$partido) {
    die("❌ Partido no encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repo->update($id, [
        'nombre' => $_POST['nombre'],
        'eslogan' => $_POST['eslogan'],
        'presidente' => $_POST['presidente'],
        'secretario' => $_POST['secretario'],
        'tesorero' => $_POST['tesorero'],
        'pais' => $_POST['pais'],
        'num_presidentes' => $_POST['num_presidentes'],
        'num_gobernadores' => $_POST['num_gobernadores'],
        'num_alcaldes' => $_POST['num_alcaldes'],
        'num_concejales' => $_POST['num_concejales'],
        'num_congresistas' => $_POST['num_congresistas'],
    ]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Partido</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Editar Partido Político</h1>
        <form method="POST" class="space-y-4">
            <input type="text" name="nombre" value="<?= htmlspecialchars($partido['nombre']) ?>" class="w-full p-2 border rounded" required>
            <input type="text" name="eslogan" value="<?= htmlspecialchars($partido['eslogan']) ?>" class="w-full p-2 border rounded">
            <input type="text" name="presidente" value="<?= htmlspecialchars($partido['presidente']) ?>" class="w-full p-2 border rounded" required>
            <input type="text" name="secretario" value="<?= htmlspecialchars($partido['secretario']) ?>" class="w-full p-2 border rounded" required>
            <input type="text" name="tesorero" value="<?= htmlspecialchars($partido['tesorero']) ?>" class="w-full p-2 border rounded" required>
            <input type="text" name="pais" value="<?= htmlspecialchars($partido['pais']) ?>" class="w-full p-2 border rounded" required>

            <div class="grid grid-cols-2 gap-4">
                <input type="number" name="num_presidentes" value="<?= $partido['num_presidentes'] ?>" class="w-full p-2 border rounded">
                <input type="number" name="num_gobernadores" value="<?= $partido['num_gobernadores'] ?>" class="w-full p-2 border rounded">
                <input type="number" name="num_alcaldes" value="<?= $partido['num_alcaldes'] ?>" class="w-full p-2 border rounded">
                <input type="number" name="num_concejales" value="<?= $partido['num_concejales'] ?>" class="w-full p-2 border rounded">
                <input type="number" name="num_congresistas" value="<?= $partido['num_congresistas'] ?>" class="w-full p-2 border rounded">
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Actualizar</button>
            <a href="index.php" class="ml-4 text-gray-600 hover:text-gray-900">Cancelar</a>
        </form>
    </div>
</body>
</html>
