<?php

namespace App\Http\Requests;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\UserRole;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $required = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];

        return [
            'title' => [...$required, 'string', 'max:255'],
            'description' => [...$required, 'string', 'max:20000'],
            'category' => [...$required, Rule::enum(TicketCategory::class)],
            'priority' => [...$required, Rule::enum(TicketPriority::class)],
            'attachments' => ['sometimes', 'array', 'max:5'],
            'attachments.*' => ['required', 'file', 'max:10240', 'extensions:png,jpg,jpeg,pdf,txt,log', 'mimetypes:image/png,image/jpeg,application/pdf,text/plain'],
            'department' => ['nullable', Rule::in(RegisterRequest::DEPARTMENTS)],
            'environment' => ['nullable', Rule::in(['Produção', 'Homologação', 'Desenvolvimento'])],
            'platform' => ['nullable', 'string', 'max:255'],
            'sla_hours' => [$this->isMethod('post') ? 'sometimes' : 'prohibited', Rule::in([24, 48, 72])],
            'status' => [$this->isMethod('post') ? 'prohibited' : 'sometimes', Rule::in(Ticket::STATUSES)],
            'assigned_to' => $this->user()->isAdmin() && ! $this->isMethod('post')
                ? ['nullable', 'integer', Rule::exists(User::class, 'id')->where('role', UserRole::Agente->value)]
                : ['missing'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => 'Preencha este campo.',
            'string' => 'Informe um texto válido.',
            'max' => 'Use no máximo :max caracteres.',
            'in' => 'Selecione uma das opções disponíveis.',
            'enum' => 'Selecione uma das opções disponíveis.',
            'prohibited' => 'Este campo não pode ser alterado nesta operação.',
            'attachments.max' => 'O limite é de cinco anexos por chamado.',
            'attachments.*.max' => 'Cada anexo deve ter até 10 MB.',
            'attachments.*.mimetypes' => 'Envie um arquivo PNG, JPG, PDF, TXT ou LOG.',
            'attachments.*.extensions' => 'Envie um arquivo PNG, JPG, PDF, TXT ou LOG.',
        ];
    }
}
