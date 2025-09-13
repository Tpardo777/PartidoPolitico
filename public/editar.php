<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoNombre;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoEslogan;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoPais;

$repo = new PartidoPoliticoRepository();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$partido = $repo->findById($id);

if (!$partido) {
    die("❌ Partido no encontrado.");
}

// Validación de rango (1 a 6)
function validarRango($valor) {
    return isset($valor) && is_numeric($valor) && $valor >= 1 && $valor <= 6;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $camposNumericos = [
        'num_presidentes',
        'num_gobernadores',
        'num_alcaldes',
        'num_concejales',
        'num_congresistas'
    ];

   
    try {
        // Usamos Value Objects para validar
        $nombre = new PartidoPoliticoNombre($_POST['nombre']);
        $eslogan = new PartidoPoliticoEslogan($_POST['eslogan']);
        $pais = new PartidoPoliticoPais($_POST['pais']);

        $repo->update($id, [
            'nombre' => (string)$nombre,
            'eslogan' => (string)$eslogan,
            'presidente' => $_POST['presidente'],
            'secretario' => $_POST['secretario'],
            'tesorero' => $_POST['tesorero'],
            'pais' => (string)$pais,
            'num_presidentes' => $_POST['num_presidentes'],
            'num_gobernadores' => $_POST['num_gobernadores'],
            'num_alcaldes' => $_POST['num_alcaldes'],
            'num_concejales' => $_POST['num_concejales'],
            'num_congresistas' => $_POST['num_congresistas'],
        ]);
 $success = "El partido político fue actualizado correctamente 🎉";
        header("refresh:2; url=index.php"); // redirige después de 2 segundos

    } catch (\Throwable $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Partido Político</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-100 to-purple-200 min-h-screen px-4 py-6 font-sans">
    <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-lg p-6 sm:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-purple-700 mb-6 text-center">🌸 Editar Partido Político</h1>
          <?php include __DIR__ . '/partials/alert.php'; ?>
        <form method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre:</label>
                <input type="text" name="nombre" value="<?= $partido->getNombre() ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Eslogan:</label>
                <input type="text" name="eslogan" value="<?= $partido->getEslogan() ?>"  maxlength="50"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Presidente:</label>
                <input type="text" name="presidente" value="<?= $partido->getPresidente() ?>" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Secretario:</label>
                <input type="text" name="secretario" value="<?= $partido->getSecretario() ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tesorero:</label>
                <input type="text" name="tesorero" value="<?= $partido->getTesorero() ?>" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">País:</label>
                <input type="text" name="pais" value="<?= $partido->getPais() ?>"  title="Solo letras y espacios"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <!-- Campos numéricos con min/max -->
            <div>
                <label class="block text-sm font-medium text-gray-700"># Presidentes:</label>
                <input type="number" name="num_presidentes" value="<?= $partido->getNumPresidentes() ?>" min="1" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700"># Gobernadores:</label>
                <input type="number" name="num_gobernadores" value="<?= $partido->getNumGobernadores() ?>" min="1" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700"># Alcaldes:</label>
                <input type="number" name="num_alcaldes" value="<?= $partido->getNumAlcaldes() ?>" min="1"  
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700"># Concejales:</label>
                <input type="number" name="num_concejales" value="<?= $partido->getNumConcejales() ?>" min="1"  
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700"># Congresistas:</label>
                <input type="number" name="num_congresistas" value="<?= $partido->getNumCongresistas() ?>" min="1"  
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div class="col-span-1 sm:col-span-2 text-center mt-6">
                <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-full shadow hover:bg-pink-600 transition">
                    💾 Actualizar
                </button>
            </div>
        </form>
    </div>
</body>
</html>
