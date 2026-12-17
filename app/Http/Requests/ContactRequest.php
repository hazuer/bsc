<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public const OTHER = 'Other / General';

    protected $errorBag = 'contact';

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\-.\sext]{7,}$/i'],
            'service' => ['required', Rule::in([...Service::visible()->pluck('title'), self::OTHER])],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }

    /** Los bots suelen llenar el campo oculto "website". */
    public function isSpam(): bool
    {
        return filled($this->input('website'));
    }
}
