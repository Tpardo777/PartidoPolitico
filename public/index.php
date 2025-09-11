<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;

$repo = new PartidoPoliticoRepository();
$partidos = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Partidos Políticos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1 {
            color: #333;
        }
        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<h1>Lista de Partidos Políticos</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Eslogan</th>
            <th>Presidente</th>
            <th>Secretario</th>
            <th>Tesorero</th>
            <th>País</th>
            <th># Presidentes</th>
            <th># Gobernadores</th>
            <th># Alcaldes</th>
            <th># Concejales</th>
            <th># Congresistas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($partidos)): ?>
            <tr>
                <td colspan="13">No hay partidos registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($partidos as $p): ?>
                <tr>
                    <td><?= $p->getId() ?? '-' ?></td>
                    <td><?= $p->getNombre() ?></td>
                    <td><?= $p->getEslogan() ?></td>
                    <td><?= $p->getPresidente() ?></td>
                    <td><?= $p->getSecretario() ?></td>
                    <td><?= $p->getTesorero() ?></td>
                    <td><?= $p->getPais() ?></td>
                    <td><?= $p->getNumPresidentes() ?></td>
                    <td><?= $p->getNumGobernadores() ?></td>
                    <td><?= $p->getNumAlcaldes() ?></td>
                    <td><?= $p->getNumConcejales() ?></td>
                    <td><?= $p->getNumCongresistas() ?></td>
                    <td class="actions">
                        <a href="editar.php?id=<?= $p->getId() ?>">✏️ Editar</a>
                        <a href="eliminar.php?id=<?= $p->getId() ?>">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<p><a href="crear.php">➕ Crear nuevo partido</a></p>

</body>
</html>
