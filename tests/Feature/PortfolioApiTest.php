<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_contact_only_persists_valid_messages(): void
    {
        $this->postJson('/api/contact', ['email' => 'incorrecto'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);

        $message = [
            'name' => 'Contacto de prueba',
            'email' => 'contacto@example.test',
            'message' => 'Mensaje de prueba.',
        ];

        $this->postJson('/api/contact', $message)->assertCreated();

        $this->assertDatabaseHas('contact_messages', $message);
    }
}
