<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_creates_edits_replies_resolves_and_deletes_a_ticket(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create();
        $response = $this->actingAs($customer)->post('/api/v1/tickets', [
            'title' => 'Monitor sem sinal', 'description' => 'O monitor apagou.', 'category' => 'hardware',
            'priority' => 'alta', 'department' => 'Tecnologia', 'sla_hours' => 24,
            'user_id' => 999, 'attachments' => [UploadedFile::fake()->createWithContent('erro.log', 'Monitor desconectado')],
        ], ['Accept' => 'application/json'])->assertCreated()->assertJsonPath('data.status', 'aberto');

        $ticket = Ticket::findOrFail($response->json('data.id'));
        $this->assertSame($customer->id, $ticket->user_id);
        $this->assertEqualsWithDelta(24, $ticket->created_at->diffInHours($ticket->due_at), 0.01);
        $url = '/api/v1/tickets/'.$ticket->id;
        $download = $response->json('data.attachments.0.url');
        $this->get($download)->assertDownload('erro.log');
        $this->postJson($url.'/comments', ['body' => 'Troquei o cabo.'])->assertNoContent();
        $this->patchJson($url, ['title' => 'Monitor principal'])->assertOk();
        $this->patchJson($url, ['status' => 'resolvido'])->assertOk();
        $this->getJson($url)->assertOk()->assertJsonPath('data.title', 'Monitor principal')
            ->assertJsonPath('data.comments.0.body', 'Troquei o cabo.');
        $this->getJson('/api/v1/dashboard')->assertJsonPath('within_sla', 1)->assertJsonPath('resolved_today', 1);
        $this->patchJson($url, ['status' => 'aberto'])->assertOk()->assertJsonPath('data.resolved_at', null);
        $this->deleteJson($url)->assertNoContent();
        $this->assertDatabaseEmpty('comments');
        $this->assertDatabaseEmpty('tickets');
        Storage::disk('local')->assertMissing('ticket-attachments/'.$ticket->id.'/'.$ticket->attachments[0]['id']);
    }

    public function test_customer_cannot_access_another_customers_tickets_or_totals(): void
    {
        $other = Ticket::factory()->create();
        $this->actingAs(User::factory()->create());
        $url = '/api/v1/tickets/'.$other->id;

        $this->getJson('/api/v1/tickets')->assertJsonCount(0, 'data');
        $this->getJson('/api/v1/dashboard')->assertJsonPath('total', 0)->assertJsonCount(0, 'recent');
        $this->getJson($url)->assertNotFound();
        $this->patchJson($url, ['title' => 'Alheio'])->assertNotFound();
        $this->postJson($url.'/comments', ['body' => 'Teste'])->assertNotFound();
        $this->getJson($url.'/attachments/arquivo')->assertNotFound();
        $this->deleteJson($url)->assertNotFound();
        $this->assertModelExists($other);
    }

    public function test_admin_routes_ticket_to_an_agent_and_visibility_follows_the_assignment(): void
    {
        $owner = User::factory()->create();
        $ticket = Ticket::factory()->for($owner)->create();
        Ticket::factory()->create();
        $agent = User::factory()->create(['role' => UserRole::Agente]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $url = '/api/v1/tickets/'.$ticket->id;

        $this->actingAs($admin)->getJson('/api/v1/dashboard')->assertJsonPath('total', 2);
        $this->patchJson($url, ['assigned_to' => $agent->id])->assertOk();
        $this->actingAs($owner)->patchJson($url, ['assigned_to' => null])->assertJsonValidationErrors('assigned_to');
        $this->actingAs($agent)->getJson('/api/v1/dashboard')->assertJsonPath('assigned', 1)->assertJsonPath('total', 1);
        $this->getJson($url)->assertOk()->assertJsonPath('data.assignee.name', $agent->name);
        $this->deleteJson($url)->assertForbidden();
        $this->actingAs($admin)->patchJson($url, ['assigned_to' => null])->assertOk();
        $this->actingAs($agent)->getJson($url)->assertNotFound();
    }

    public function test_invalid_fields_and_files_are_rejected_before_a_ticket_is_saved(): void
    {
        $this->actingAs(User::factory()->create())->post('/api/v1/tickets', [
            'priority' => 'extrema', 'category' => 'inexistente', 'sla_hours' => -1,
            'attachments' => [UploadedFile::fake()->createWithContent('script.html', '<html></html>')],
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors([
            'title', 'description', 'priority', 'category', 'sla_hours', 'attachments.0',
        ]);
        $this->assertDatabaseEmpty('tickets');
    }

    public function test_search_status_department_and_priority_filter_the_paginated_list(): void
    {
        $owner = User::factory()->create();
        $ticket = Ticket::factory()->for($owner)->create([
            'title' => 'Monitor desligado', 'department' => 'Tecnologia', 'status' => 'aguardando', 'priority' => 'alta',
        ]);
        Ticket::factory()->for($owner)->count(12)->create();
        $this->actingAs($owner)->getJson('/api/v1/tickets?page=2')->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/tickets?search=monitor&status=aguardando&department=Tecnologia&priority=alta')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $ticket->id);
        $this->getJson('/api/v1/dashboard')->assertJsonPath('total', 13)->assertJsonCount(5, 'recent');
    }
}
