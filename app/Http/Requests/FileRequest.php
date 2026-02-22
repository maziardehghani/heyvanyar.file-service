<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class FileRequest extends FormRequest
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

    Log::error(json_encode($this->all()));

        return [
            'type' => ['required', 'string'],
            'modelable_type' => ['required', 'string'],
            'modelable_id' => ['required', 'integer',],
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp',
        ];
    }
}
