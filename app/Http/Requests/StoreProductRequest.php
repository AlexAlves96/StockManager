<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            "name"        => "required|string",
            "description" => "nullable|string",
            "price"       => "required|numeric",
            "quantity"    => "required|numeric",
            "status"      => "required",
            "category_id" => "required",
            "image"       => "nullable|image|mimes:jpg,png",
        ];
    }

    public function messages(): array
    {
       return [
          "name.required"  => "O campo Nome é obrigatório",
            "price.required" => "O campo Preço é obrigatório",
            "price.nume]ric"  => "O campo Preço deve ser numérico",
            "image.image"    => "O arquivo enviado deve ser uma imagem",
            "image.mimes"    => "A imagem deve ser JPG ou PNG",
       ];
    }
}
