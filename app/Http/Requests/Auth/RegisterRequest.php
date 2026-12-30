<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public const array DEPARTMENTS = ['Atendimento', 'Financeiro', 'Recursos Humanos', 'Tecnologia', 'Outro'];

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower($this->input('email'))]);
        }
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:127'],
            'last_name' => ['required', 'string', 'max:127'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')],
            'department' => ['required', Rule::in(self::DEPARTMENTS)],
            'password' => ['required', 'string', 'regex:/\A[^\x00]{1,72}\z/', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'terms' => ['accepted'],
            'email_updates' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => 'Preencha este campo.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'department.in' => 'Selecione um departamento da lista.',
            'password.regex' => 'Use no máximo 72 bytes na senha e evite caracteres nulos.',
            'password.min' => 'Use pelo menos 8 caracteres na senha.',
            'password.mixed' => 'Inclua uma letra maiúscula e uma minúscula.',
            'password.numbers' => 'Inclua um número na senha.',
            'password.symbols' => 'Inclua um símbolo na senha.',
            'password.confirmed' => 'As senhas devem ser iguais.',
            'terms.accepted' => 'Aceite os termos para criar sua conta.',
        ];
    }
}
