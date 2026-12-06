<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'platform' => ['sometimes', 'array'],
            'platform.*' => ['string'],
            'region' => ['sometimes', 'array'],
            'region.*' => ['string'],
            'genre' => ['sometimes', 'array'],
            'genre.*' => ['string'],
            'min_price' => ['sometimes', 'numeric', 'min:0'],
            'max_price' => ['sometimes', 'numeric', 'min:0'],
            'sort' => ['sometimes', 'string', 'in:popular,price_asc,price_desc,name,newest,discount'],
            'q' => ['sometimes', 'string', 'max:120'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:48'],
        ];
    }

    /** Single values also work, for example ?platform=Steam becomes a one item array. */
    protected function prepareForValidation(): void
    {
        $merge = [];
        foreach (['platform', 'region', 'genre'] as $key) {
            if ($this->has($key) && ! is_array($this->input($key))) {
                $merge[$key] = [$this->input($key)];
            }
        }
        if ($merge) {
            $this->merge($merge);
        }
    }
}
