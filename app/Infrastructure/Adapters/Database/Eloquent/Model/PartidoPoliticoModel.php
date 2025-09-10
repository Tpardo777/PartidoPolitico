<?php
namespace App\Infrastructure\Adapters\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;

class PartidoPoliticoModel extends Model
{
    protected $table = 'partido_politico';
    protected $fillable = [
        'nombre','eslogan','presidente','secretario','tesorero','pais',
        'num_presidentes','num_gobernadores','num_alcaldes','num_concejales','num_congresistas'
    ];
    public $timestamps = true;
}
