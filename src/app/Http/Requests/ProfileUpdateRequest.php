<?php

namespace App\Http\Requests;

use App\Rules\Cpf;
use App\Rules\Cnpj;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest {
    protected function prepareForValidation() {
        if ($this->filled('birthdate')) {
            $birthdate = $this->input('birthdate');

            if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $birthdate, $matches)) {
                [$full, $day, $month, $year] = $matches;

                if (checkdate((int)$month, (int)$day, (int)$year)) {
                    $this->merge([
                        'birthdate' => sprintf('%04d-%02d-%02d', $year, $month, $day),
                    ]);
                }
            }
        }

        if ($this->filled('cpf_cnpj')) {
            $cpfCnpj = preg_replace('/\D/', '', $this->input('cpf_cnpj'));

            if (strlen($cpfCnpj) <= 11) {
                $this->merge(['cpf' => $cpfCnpj, 'cnpj' => null]);
            } else {
                $this->merge(['cnpj' => $cpfCnpj, 'cpf' => null]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'contact_email' => [
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'cpf' => [
                'nullable',
                'string',
                new Cpf(),
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'cnpj' => [
                'nullable',
                'string',
                new Cnpj(),
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'birthdate' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:255'],
            'whatsapp_1' => ['nullable', 'string', 'max:255'],
            'whatsapp_2' => ['nullable', 'string', 'max:255'],
            'whatsapp_3' => ['nullable', 'string', 'max:255'],
            'name_contact_1' => ['nullable', 'string', 'max:255'],
            'name_contact_2' => ['nullable', 'string', 'max:255'],
            'name_contact_3' => ['nullable', 'string', 'max:255'],
            'link_1' => ['nullable', 'url'],
            'link_2' => ['nullable', 'url'],
            'link_3' => ['nullable', 'url'],
            'socials' => ['nullable', 'string', 'max:255'],
            'to_learn' => ['nullable', 'string'],
            'to_teach' => ['nullable', 'string'],
        ];
    }
}
