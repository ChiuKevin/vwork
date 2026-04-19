<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ];
    }

    public function messages()
    {
        return [
            'email.required'    => __('auth.email_required'),
            'email.email'       => __('auth.email_invalid'),
            'password.required' => __('auth.password_required'),
            'password.min'      => __('auth.password_min'),
        ];
    }
}
