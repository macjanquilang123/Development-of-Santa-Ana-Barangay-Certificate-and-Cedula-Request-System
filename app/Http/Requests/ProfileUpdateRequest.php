<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'name' => ['string', 'max:255'],
            'address' => ['string', 'max:255'],
            'icr_number' => ['string', 'max:255'],
            'sex' => ['string', 'max:255'],
            'civil_status' => ['string', 'max:255'],
            'citizenship' => ['string', 'max:255'],
            'height' => ['string', 'max:255'],
            'weight' => ['string', 'max:255'],
            'profession' => ['string', 'max:255'],
            'contact_number' => ['string', 'max:255'],
            'birth_place' => ['string', 'max:255'],
            'birth_date' => ['string', 'max:255'],
        ];
    }
}
