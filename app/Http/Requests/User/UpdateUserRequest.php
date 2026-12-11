<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');
        return $this->user()->can('update', $targetUser);
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [
            'name' => 'required|string|max:191',
            'email' => [
                'required',
                'email',
                'max:191',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'sometimes|exists:roles,id',
            'active' => 'sometimes|boolean',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->has('active')) {
                return;
            }

            $target = $this->route('user');
            $auth = $this->user();

            if ((int) $auth->id === (int) $target->id) {
                $validator->errors()->add(
                    'active',
                    'Você não pode alterar o próprio status ativo por aqui.',
                );

                return;
            }

            if ($target->isRoot() && ! $this->boolean('active') && ! $auth->isRoot()) {
                $validator->errors()->add(
                    'active',
                    'Apenas um usuário root pode desativar outra conta root.',
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está em uso.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'As senhas não conferem.',
            'role_id.exists' => 'Nível de acesso inválido.',
            'active.boolean' => 'O status ativo é inválido.',
        ];
    }
}
