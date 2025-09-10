<?php
namespace Application\PartidoPolitico\Dto\Command;

class DeletePartidoPoliticoCommand
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
