<?php
namespace App\Infrastructure\Entrypoint\Rest\PartidoPolitico\Request;

use Illuminate\Foundation\Http\FormRequest;

class DeletePartidoPoliticoHttpRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'id' => 'required|integer|exists:partido_politico,id'
        ];
    }
}
