<?php
/**
 * Modelo simple para representar un partido político.
 *
 * Esta clase almacena los datos de la entidad PartidoPolítico y permite
 * inicializar sus propiedades a partir de un array asociativo.
 *
 * Propiedades públicas:
 * - id: Identificador único del partido político.
 * - nombre: Nombre del partido político.
 * - eslogan: Eslogan del partido político.
 * - presidente: Nombre del presidente del partido.
 * - secretario: Nombre del secretario del partido.
 * - tesorero: Nombre del tesorero del partido.
 * - pais: País de origen del partido político.
 * - num_presidentes: Número de presidentes asociados.
 * - num_gobernadores: Número de gobernadores asociados.
 * - num_alcaldes: Número de alcaldes asociados.
 * - num_concejales: Número de concejales asociados.
 * - num_congresistas: Número de congresistas asociados.
 *
 * Ejemplo de uso:
 *   $partido = new PartidoPoliticoModel([
 *       'nombre' => 'Partido Ejemplo',
 *       'presidente' => 'Juan Pérez',
 *       // ...otros campos
 *   ]);
 */
class PartidoPoliticoModel
{
    public $id;
    public $nombre;
    public $eslogan;
    public $presidente;
    public $secretario;
    public $tesorero;
    public $pais;
    public $num_presidentes;
    public $num_gobernadores;
    public $num_alcaldes;
    public $num_concejales;
    public $num_congresistas;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
}