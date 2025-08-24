<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

final class IssueTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unauthenticated = !$this->user();

        return [
            'token_name' => ['required', 'string', 'min:2', 'max:64'],
            'email' => [$unauthenticated ? 'required' : 'sometimes', 'email'],
            'password' => [$unauthenticated ? 'required' : 'sometimes', 'string'],
        ];
    }

    public function email(): ?string
    {
        return $this->string('email')->toString() ?: null;
    }

    public function password(): ?string
    {
        return $this->string('password')->toString() ?: null;
    }
}
