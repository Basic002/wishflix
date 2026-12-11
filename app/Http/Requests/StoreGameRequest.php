<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGameRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Game::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'synopsis' => ['required', 'string'],
            'release_year' => ['required', 'integer', 'between:1970,2100'],
            'rating' => ['required', 'numeric', 'between:0,5'],
            'playtime_hours' => ['required', 'integer', 'min:0'],
            'cover' => ['nullable', 'image', 'max:2048'],
            'cover_url' => [
                'required_without:cover',
                'nullable',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $value) {
                        return;
                    }

                    // Jaquette uploadée : chemin local /storage/covers/<fichier>, sans remontée de dossier
                    if (str_starts_with($value, '/storage/covers/') && ! str_contains($value, '..')) {
                        return;
                    }

                    // Sinon : URL http(s) uniquement, sans caractères qui casseraient un url('…') CSS
                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                    if (! filter_var($value, FILTER_VALIDATE_URL)
                        || ! in_array($scheme, ['http', 'https'], true)
                        || preg_match('/[\'"()\\\\\s]/', $value)) {
                        $fail('Le champ URL de la jaquette doit être une URL http(s) valide.');
                    }
                },
            ],
            'status' => ['required', Rule::in(['released', 'upcoming', 'early_access'])],
            'category_id' => ['required', 'exists:categories,id'],
            'platform_ids' => ['nullable', 'array'],
            'platform_ids.*' => ['exists:platforms,id'],
            'featured' => ['boolean'],
        ];
    }
}
