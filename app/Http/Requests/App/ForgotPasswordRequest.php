<?php

namespace App\Http\Requests\App;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'verify.reset.code') {
            $rules = [
                'code' => 'required|string|digits:6',
            ];
        }

        $rules['email'] = 'required|email|exists:users,email';

        return $rules;
    }
}
