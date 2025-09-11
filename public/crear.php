<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repo = new PartidoPoliticoRepository();
    $repo->insert([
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
    <title>Crear Partido Político</title>
</head>
<body>
    <h1>Crear Partido Político</h1>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Eslogan:</label>
        <input type="text" name="eslogan"><br><br>

        <label>Presidente:</label>
        <input type="text" name="presidente" required><br><br>

        <label>Secretario:</label>
        <input type="text" name="secretario" required><br><br>

        <label>Tesorero:</label>
        <input type="text" name="tesorero" required><br><br>

        <label>País:</label>
        <input type="text" name="pais" required><br><br>

        <label>Número de Presidentes:</label>
        <input type="number" name="num_presidentes" value="0"><br><br>

        <label>Número de Gobernadores:</label>
        <input type="number" name="num_gobernadores" value="0"><br><br>

        <label>Número de Alcaldes:</label>
        <input type="number" name="num_alcaldes" value="0"><br><br>

        <label>Número de Concejales:</label>
        <input type="number" name="num_concejales" value="0"><br><br>

        <label>Número de Congresistas:</label>
        <input type="number" name="num_congresistas" value="0"><br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
