<?php

namespace Tests\Feature;

use App\Models\ejemplar;
use App\Models\libro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_api_accepts_the_erd_name_and_frontend_name_fields(): void
    {
        $response = $this->postJson('/v1/usuarios', [
            'nombre' => 'Ana Pérez',
            'cedula' => '123456',
            'correo' => 'ana@example.test',
            'celular' => '3001234567',
        ]);

        $response->assertCreated()
            ->assertJsonPath('name', 'Ana Pérez')
            ->assertJsonPath('nombre', 'Ana Pérez');

        $this->assertDatabaseHas('usuarios', ['name' => 'Ana Pérez']);
    }

    public function test_frontend_can_create_an_exemplar_using_the_erd_fields(): void
    {
        $book = libro::create([
            'codigo' => 'LIB-001',
            'editorial' => 'Editorial',
            'autor' => 'Autor',
            'titulo' => 'Libro de prueba',
            'imagen_url' => 'https://example.test/libro.jpg',
            'imagen_public_id' => 'libros/prueba',
        ]);

        $response = $this->postJson('/v1/ejemplares', [
            'codigo' => 'EJ-001',
            'localizacion' => 'Estante A',
            'libro_id' => $book->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('codigo', 'EJ-001')
            ->assertJsonPath('libro_id', $book->id);

        $this->assertDatabaseHas('ejemplars', [
            'codigo' => 'EJ-001',
            'localizacion' => 'Estante A',
            'libro_id' => $book->id,
        ]);
    }

    public function test_record_list_endpoints_return_top_level_json_arrays(): void
    {
        ejemplar::create([
            'codigo' => 'EJ-001',
            'localizacion' => 'Estante A',
        ]);

        $this->getJson('/v1/ejemplares')
            ->assertOk()
            ->assertJsonIsArray()
            ->assertJsonPath('0.codigo', 'EJ-001');
    }
}
