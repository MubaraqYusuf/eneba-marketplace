<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'offer_ids' => ['required', 'array', 'min:1'],
            'offer_ids.*' => ['integer'],
            'card_number' => ['required', 'string'],
        ];
    }

    /** Card number with spaces and dashes removed, digits only. */
    public function cardDigits(): string
    {
        return preg_replace('/\D/', '', (string) $this->input('card_number'));
    }
}
