<?php
namespace Application\PartidoPolitico\Port\In;

use Application\PartidoPolitico\Dto\Command\DeletePartidoPoliticoCommand;

class DeletePartidoPoliticoUseCase
{
    public function execute(DeletePartidoPoliticoCommand $command): void
    {
        // Aquí iría la lógica de eliminar en la BD
        echo "❌ Partido eliminado con ID: {$command->id}";
    }
}
