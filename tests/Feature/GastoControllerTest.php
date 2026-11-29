<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Gasto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GastoControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Caso 1: Siendo usuario X, al consultar ruta Y, asegurar código 200 y texto determinado.
     */
    public function test_usuario_puede_consultar_listado_de_gastos(): void
    {
        $user = User::factory()->create();
        $gasto = Gasto::factory()->create([
            'user_id' => $user->id,
            'descripcion' => 'Compra de prueba en supermercado',
        ]);

        $this->withoutExceptionHandling();
        $response = $this->actingAs($user)->get(route('gastos.index'));

        $response = $this->actingAs($user)->get(route('gastos.index'));

        $response->assertStatus(200);
        $response->assertSee('Mis Gastos');
        $response->assertSee('Compra de prueba en supermercado');
    }

    /**
     * Caso 2: Siendo usuario X, al enviar petición POST, asegurar creación en DB y redireccionamiento.
     */
    public function test_usuario_puede_crear_un_gasto(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Alimentación']);

        $response = $this->actingAs($user)->post(route('gastos.store'), [
            'fecha' => '2026-11-28',
            'descripcion' => 'Comida en restaurante',
            'forma_pago' => 'debito',
            'monto' => 350.50,
            'categorias' => [$categoria->id],
        ]);

        $response->assertRedirect(route('gastos.index'));
        $this->assertDatabaseHas('gastos', [
            'user_id' => $user->id,
            'descripcion' => 'Comida en restaurante',
            'forma_pago' => 'debito',
            'monto' => 350.50,
        ]);
    }

    /**
     * Caso 3: Siendo usuario X, al enviar petición POST con datos incorrectos/faltantes, asegurar error en validación.
     */
    public function test_creacion_de_gasto_falla_con_datos_invalidos(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('gastos.store'), [
            'fecha' => '',
            'descripcion' => '',
            'forma_pago' => 'bitcoin', // No permitido
            'monto' => -100,           // Negativo (debe ser positivo)
            'categorias' => [],        // Sin categorías
        ]);

        $response->assertSessionHasErrors([
            'fecha',
            'descripcion',
            'forma_pago',
            'monto',
            'categorias',
        ]);
    }

    /**
     * Caso 4: Siendo usuario X, al enviar petición DELETE, asegurar eliminación en DB (Soft Delete) y redireccionamiento.
     */
    public function test_usuario_puede_eliminar_su_gasto(): void
    {
        $user = User::factory()->create();
        $gasto = Gasto::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(route('gastos.destroy', $gasto));

        $response->assertRedirect(route('gastos.index'));
        $this->assertSoftDeleted('gastos', [
            'id' => $gasto->id,
        ]);
    }
}