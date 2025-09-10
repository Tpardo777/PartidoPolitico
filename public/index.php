<?php
require __DIR__ . '/../vendor/autoload.php';

use Application\PartidoPolitico\Dto\Command\CreatePartidoPoliticoCommand;
use Application\PartidoPolitico\Dto\Command\UpdatePartidoPoliticoCommand;
use Application\PartidoPolitico\Dto\Command\DeletePartidoPoliticoCommand;
use Application\PartidoPolitico\Dto\Query\GetPartidoPoliticoByIdQuery;
use Application\PartidoPolitico\Dto\Query\ListPartidoPoliticoQuery;

use Application\PartidoPolitico\Port\In\CreatePartidoPoliticoUseCase;
use Application\PartidoPolitico\Port\In\UpdatePartidoPoliticoUseCase;
use Application\PartidoPolitico\Port\In\DeletePartidoPoliticoUseCase;
use Application\PartidoPolitico\Port\In\GetPartidoPoliticoByIdUseCase;
use Application\PartidoPolitico\Port\In\ListPartidoPoliticoUseCase;

// --- TITULO ---
echo "<h1>Pruebas de UseCases: PartidoPolitico</h1>";

// --- 1. CREATE ---
echo "<h2>1. Crear Partido</h2>";
$createCommand = new CreatePartidoPoliticoCommand(
    "Partido Ejemplo",
    "Un futuro mejor",
    "Ana Pérez",
    "Luis Gómez",
    "María López",
    "CO",
    1,
    2,
    3,
    4,
    5
);
$createUseCase = new CreatePartidoPoliticoUseCase();
$partido = $createUseCase->execute($createCommand);
echo "✅ Partido creado: " . $partido->getNombre() . "<br>";

// --- 2. UPDATE ---
echo "<h2>2. Actualizar Partido</h2>";
$updateCommand = new UpdatePartidoPoliticoCommand(
    1,
    "Partido Renovado",
    "Eslogan actualizado",
    "Pedro Torres",
    "Clara Ruiz",
    "Sofía Martínez",
    "MX",
    2,
    1,
    5,
    6,
    7
);
$updateUseCase = new UpdatePartidoPoliticoUseCase();
$updateUseCase->execute($updateCommand);

// --- 3. DELETE ---
echo "<h2>3. Eliminar Partido</h2>";
$deleteCommand = new DeletePartidoPoliticoCommand(1);
$deleteUseCase = new DeletePartidoPoliticoUseCase();
$deleteUseCase->execute($deleteCommand);

// --- 4. GET BY ID ---
echo "<h2>4. Obtener Partido por ID</h2>";
$getByIdQuery = new GetPartidoPoliticoByIdQuery(1);
$getByIdUseCase = new GetPartidoPoliticoByIdUseCase();
$response = $getByIdUseCase->execute($getByIdQuery);

echo "🎯 Partido encontrado: {$response->id} - {$response->nombre} ({$response->pais})<br>";

// --- 5. LIST ---
echo "<h2>5. Listar Partidos</h2>";
$listQuery = new ListPartidoPoliticoQuery();
$listUseCase = new ListPartidoPoliticoUseCase();
$listResponse = $listUseCase->execute($listQuery);

foreach ($listResponse->partidos as $p) {
    echo "📌 {$p->id} - {$p->nombre} ({$p->pais})<br>";
}
