<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCanjeRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
public function rules(): array {
    return ['codigo' => ['required','string','exists:compras,codigo']];
}

}
