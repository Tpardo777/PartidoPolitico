<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;

$repo = new PartidoPoliticoRepository();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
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

    // Después de actualizar, redirige a index
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Partido Político</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-6">Editar Partido Político</h1>
        <form method="POST" class="grid grid-cols-2 gap-4">

            <div>
                <label class="block">Nombre:</label>
                <input type="text" name="nombre" value="<?= $partido->getNombre() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block">Eslogan:</label>
                <input type="text" name="eslogan" value="<?= $partido->getEslogan() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block">Presidente:</label>
                <input type="text" name="presidente" value="<?= $partido->getPresidente() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block">Secretario:</label>
                <input type="text" name="secretario" value="<?= $partido->getSecretario() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block">Tesorero:</label>
                <input type="text" name="tesorero" value="<?= $partido->getTesorero() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block">País:</label>
                <input type="text" name="pais" value="<?= $partido->getPais() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block"># Presidentes:</label>
                <input type="number" name="num_presidentes" value="<?= $partido->getNumPresidentes() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block"># Gobernadores:</label>
                <input type="number" name="num_gobernadores" value="<?= $partido->getNumGobernadores() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block"># Alcaldes:</label>
                <input type="number" name="num_alcaldes" value="<?= $partido->getNumAlcaldes() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block"># Concejales:</label>
                <input type="number" name="num_concejales" value="<?= $partido->getNumConcejales() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block"># Congresistas:</label>
                <input type="number" name="num_congresistas" value="<?= $partido->getNumCongresistas() ?>" class="w-full border rounded px-3 py-2">
            </div>

            <div class="col-span-2 flex justify-end mt-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">Actualizar</button>
            </div>
        </form>
    </div>
</body>
</html>
