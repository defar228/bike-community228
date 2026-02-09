<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            'city' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'about' => ['nullable', 'string', 'max:1000'],
            'bike_types' => ['nullable', 'array'],
            'bike_types.*' => ['string', 'in:road,mountain,gravel,city,touring,bmx,other'],
            'skill_level' => ['nullable', 'string', 'in:beginner,amateur,advanced,professional'],
            'avg_speed' => ['nullable', 'integer', 'min:0', 'max:100'],
            'preferred_distance' => ['nullable', 'integer', 'min:0', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
