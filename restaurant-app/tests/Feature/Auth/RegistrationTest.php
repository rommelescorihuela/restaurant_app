<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertStatus(200);
    }

    public function test_un_restaurante_nuevo_se_registra_y_autentica(): void
    {
        $response = $this->post('/register', [
            'company_name' => 'Restaurante Demo',
            'subdomain' => 'demo',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/app');

        $this->assertDatabaseHas('tenants', ['id' => 'demo', 'name' => 'Restaurante Demo']);
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'restaurant_id' => 'demo',
        ]);
    }

    public function test_el_registro_exige_datos_del_restaurante(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['company_name', 'subdomain']);
        $this->assertGuest();
    }

    public function test_no_se_pueden_repetir_subdominios(): void
    {
        $this->post('/register', [
            'company_name' => 'Uno',
            'subdomain' => 'demo',
            'name' => 'Uno',
            'email' => 'uno@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        auth()->logout();

        $response = $this->post('/register', [
            'company_name' => 'Dos',
            'subdomain' => 'demo',
            'name' => 'Dos',
            'email' => 'dos@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['subdomain']);
    }
}
