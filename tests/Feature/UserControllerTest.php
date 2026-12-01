<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Valida que usuarios no autenticados sean redirigidos a la página de login.
     */
    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $user = User::factory()->create();

        $this->get('/users')->assertRedirect('/login');
        $this->get('/users/create')->assertRedirect('/login');
        $this->post('/users', [])->assertRedirect('/login');
        $this->get("/users/{$user->id}/edit")->assertRedirect('/login');
        $this->put("/users/{$user->id}", [])->assertRedirect('/login');
        $this->delete("/users/{$user->id}")->assertRedirect('/login');
    }

    /**
     * Valida que un usuario autenticado pueda visualizar el listado con paginación.
     */
    public function test_authenticated_user_can_view_user_list_with_pagination(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
        ]);

        User::factory(12)->create();

        $response = $this->actingAs($admin)->get('/users');

        $response->assertStatus(200);
        $response->assertViewIs('users.index');
        $response->assertSee('Listado de Usuarios');
        $response->assertSee('Admin User');
        $response->assertSee('Mostrando');
    }

    /**
     * Valida la búsqueda filtrada por nombre y correo electrónico con persistencia de query strings.
     */
    public function test_user_list_can_be_filtered_by_search_term(): void
    {
        $admin = User::factory()->create(['name' => 'Admin', 'email' => 'admin@admin.com']);

        $targetUser = User::factory()->create([
            'name' => 'Alejandro Morales',
            'email' => 'alejandro@empresa.com',
        ]);

        $otherUser = User::factory()->create([
            'name' => 'Beatriz Soliz',
            'email' => 'beatriz@dominio-distinto.com',
        ]);

        // Búsqueda por nombre
        $responseName = $this->actingAs($admin)->get('/users?search=Alejandro');
        $responseName->assertStatus(200);
        $responseName->assertSee('Alejandro Morales');
        $responseName->assertDontSee('Beatriz Soliz');

        // Búsqueda por email
        $responseEmail = $this->actingAs($admin)->get('/users?search=empresa.com');
        $responseEmail->assertStatus(200);
        $responseEmail->assertSee('alejandro@empresa.com');
        $responseEmail->assertDontSee('beatriz@dominio-distinto.com');
    }

    /**
     * Valida la creación exitosa de usuarios.
     */
    public function test_user_can_be_created_successfully(): void
    {
        $admin = User::factory()->create();

        $userData = [
            'name' => 'Nuevo Colaborador',
            'email' => 'colaborador@sistema.com',
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
        ];

        $response = $this->actingAs($admin)->post('/users', $userData);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success', 'Usuario creado exitosamente.');

        $this->assertDatabaseHas('users', [
            'name' => 'Nuevo Colaborador',
            'email' => 'colaborador@sistema.com',
        ]);

        $createdUser = User::where('email', 'colaborador@sistema.com')->first();
        $this->assertTrue(Hash::check('secret12345', $createdUser->password));
    }

    /**
     * Valida las reglas de validación en la creación (requeridos, email único, password confirmado).
     */
    public function test_user_creation_validations(): void
    {
        $admin = User::factory()->create(['email' => 'existente@sistema.com']);

        // Validación de requeridos
        $responseEmpty = $this->actingAs($admin)->post('/users', []);
        $responseEmpty->assertSessionHasErrors(['name', 'email', 'password']);

        // Validación de email duplicado y confirmación incorrecta
        $responseInvalid = $this->actingAs($admin)->post('/users', [
            'name' => 'Test',
            'email' => 'existente@sistema.com',
            'password' => '12345678',
            'password_confirmation' => 'diferente123',
        ]);

        $responseInvalid->assertSessionHasErrors(['email', 'password']);
    }

    /**
     * Valida la edición de usuario conservando la contraseña actual si el campo se deja vacío.
     */
    public function test_user_can_be_updated_without_altering_password(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create([
            'name' => 'Nombre Antiguo',
            'email' => 'antiguo@correo.com',
            'password' => Hash::make('clave_original_123'),
        ]);

        $response = $this->actingAs($admin)->put("/users/{$user->id}", [
            'name' => 'Nombre Modificado',
            'email' => 'modificado@correo.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success', 'Usuario actualizado exitosamente.');

        $user->refresh();
        $this->assertEquals('Nombre Modificado', $user->name);
        $this->assertEquals('modificado@correo.com', $user->email);
        $this->assertTrue(Hash::check('clave_original_123', $user->password));
    }

    /**
     * Valida la edición de usuario actualizando la contraseña cuando se proporciona una nueva.
     */
    public function test_user_can_be_updated_with_new_password(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create([
            'password' => Hash::make('clave_vieja_123'),
        ]);

        $response = $this->actingAs($admin)->put("/users/{$user->id}", [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'nueva_super_clave_888',
            'password_confirmation' => 'nueva_super_clave_888',
        ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success', 'Usuario actualizado exitosamente.');

        $user->refresh();
        $this->assertTrue(Hash::check('nueva_super_clave_888', $user->password));
    }

    /**
     * Valida la eliminación exitosa de otros usuarios.
     */
    public function test_authenticated_user_can_delete_other_user(): void
    {
        $admin = User::factory()->create();
        $otherUser = User::factory()->create([
            'name' => 'Usuario Para Borrar',
        ]);

        $response = $this->actingAs($admin)->delete("/users/{$otherUser->id}");

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success', 'Usuario eliminado exitosamente.');
        $this->assertModelMissing($otherUser);
    }

    /**
     * Valida la protección contra auto-eliminación: el usuario autenticado NO puede eliminarse a sí mismo.
     */
    public function test_authenticated_user_cannot_delete_themselves(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->delete("/users/{$admin->id}");

        $response->assertStatus(403);
        $this->assertModelExists($admin);
    }
}
