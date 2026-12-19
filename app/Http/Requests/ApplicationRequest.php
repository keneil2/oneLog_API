<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Organization;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Organization::where('owner_id', auth()->user()->id)->exists();
    }

    protected function failedAuthorization(): void
    {
        throw new AuthorizationException('You must create an organization first.');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'max:255', 'file', 'mimes:jpeg,png'],
            'env_name' => ['required', 'string', 'max:255'],
            'env_color' => ['required', 'string', 'max:255'],
            'env_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $response = response()->json([
            'success' => false,
            'message' => 'Validation errors occurred.',
            'errors' => $validator->errors(),
        ], 422);
        throw new HttpResponseException($response);
    }
}
