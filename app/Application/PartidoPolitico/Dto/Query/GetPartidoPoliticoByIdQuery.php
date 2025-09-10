<?php
namespace Application\PartidoPolitico\Dto\Query;

class GetPartidoPoliticoByIdQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
