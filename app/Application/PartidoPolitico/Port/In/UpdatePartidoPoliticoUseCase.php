<?php
namespace Application\PartidoPolitico\Port\In;

use Application\PartidoPolitico\Dto\Command\UpdatePartidoPoliticoCommand;

class UpdatePartidoPoliticoUseCase
{
    public function execute(UpdatePartidoPoliticoCommand $command): void
    {
        // Aquí iría la lógica de actualizar en la BD
        echo "🔄 Partido actualizado con ID: {$command->id}";
    }
}
