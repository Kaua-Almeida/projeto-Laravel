<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => 'string|required',
            'email' => 'string|required|email',
        ];
    }

    public function messages()
    {
        return [
            'nome.string' => 'O campo nome deve ser uma string.',
            'email.string' => 'O campo email deve ser uma string.',
            'nome.required' => 'usuário requerido',
            'email.required' => 'email requerido',
        ];
    }
}
