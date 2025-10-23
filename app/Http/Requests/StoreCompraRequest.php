<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompraRequest extends FormRequest
{public function authorize(): bool { return auth()->check(); }
public function rules(): array {
    return [
        'cupon_id' => ['required','exists:cupones,id'],
    ];
}

}
