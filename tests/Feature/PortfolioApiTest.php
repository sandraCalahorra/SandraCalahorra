<?php

namespace Tests\Feature;

use App\Mail\ContactReceived;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_are_listed_in_order_and_the_last_links_back_to_the_first(): void
    {
        $this->seed(PortfolioSeeder::class);
        $this->seed(PortfolioSeeder::class);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonPath('0.slug', 'residencia-educativa')
            ->assertJsonPath('0.url', 'https://residencias.cpifpmontearagon.es/login')
            ->assertJsonPath('1.url', 'https://sysecomputer.es/')
            ->assertJsonPath('2.url', null);

        $this->getJson('/api/projects/plataforma-kit-digital')
            ->assertOk()
            ->assertJsonPath('project.slug', 'plataforma-kit-digital')
            ->assertJsonPath('next.slug', 'residencia-educativa');

        $this->getJson('/api/projects/no-existe')->assertNotFound();
    }

    public function test_contact_only_persists_and_notifies_valid_messages(): void
    {
        Mail::fake();
        config(['mail.contact_to' => 'destino@example.test']);

        $this->postJson('/api/contact', ['email' => 'incorrecto'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->postJson('/api/contact', [
            'name' => "Ana\r\nBcc: otro@example.test",
            'email' => 'ana@example.test',
            'message' => 'Hola',
        ])->assertJsonValidationErrors(['name']);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();

        $message = [
            'name' => 'Contacto de prueba',
            'email' => 'contacto@example.test',
            'message' => 'Mensaje de prueba.',
        ];

        $this->postJson('/api/contact', $message)->assertCreated();

        $this->assertDatabaseHas('contact_messages', $message);
        Mail::assertSent(ContactReceived::class, fn (ContactReceived $mail) => $mail->hasTo('destino@example.test')
            && $mail->hasReplyTo('contacto@example.test')
            && str_contains($mail->render(), 'Mensaje de prueba.'));
    }

    public function test_contact_is_saved_even_if_the_email_fails(): void
    {
        config(['mail.contact_to' => 'destino@example.test']);
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('Sin conexión'));

        $this->postJson('/api/contact', [
            'name' => 'Contacto de prueba',
            'email' => 'contacto@example.test',
            'message' => 'Mensaje de prueba.',
        ])->assertCreated();

        $this->assertDatabaseCount('contact_messages', 1);
    }
}
