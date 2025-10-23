<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCuponRequest extends FormRequest
{
   public function authorize(): bool { return auth()->check(); }
public function rules(): array {
    return [
        'titulo' => ['required','string','max:160'],
        'descripcion' => ['nullable','string','max:2000'],
        'precio_original' => ['required','numeric','min:0.01'],
        'precio_descuento' => ['required','numeric','lt:precio_original','min:0.01'],
        'stock' => ['required','integer','min:1'],
        'fecha_inicio' => ['required','date','before_or_equal:fecha_fin'],
        'fecha_fin' => ['required','date','after:now'],
        'activo' => ['boolean'],
        'terms' => ['nullable','string','max:2000'],
        'categorias' => ['array'],
        'categorias.*' => ['integer','exists:categorias,id'],
    ];
}

}
