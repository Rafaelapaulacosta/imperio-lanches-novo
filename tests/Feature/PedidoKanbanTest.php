<?php

namespace Tests\Feature;

use App\Models\Pedido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoKanbanTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_are_rendered_in_their_kanban_stages_with_counts(): void
    {
        $preparando = $this->createPedido('Pendente', 'Cliente em preparo');
        $preparando->itens()->create([
            'item_tipo' => 'lanche',
            'item_id' => 1,
            'item_nome' => 'X-Salada',
            'preco_unitario' => 10,
            'quantidade' => 2,
            'subtotal' => 20,
        ]);
        $this->createPedido('Pronto', 'Cliente finalizado');

        $this->get(route('pedidos.index'))
            ->assertOk()
            ->assertSee('Em preparação')
            ->assertSee('Finalizados')
            ->assertSee('Cliente em preparo')
            ->assertSee('Cliente finalizado')
            ->assertSee('X-Salada')
            ->assertSee('data-count="1"', false);
    }

    public function test_status_can_be_changed_and_is_persisted(): void
    {
        $pedido = $this->createPedido('Pendente', 'Cliente teste');

        $this->patchJson(route('pedidos.status', $pedido), ['status' => 'Pronto'])
            ->assertOk()
            ->assertJsonPath('id', $pedido->id)
            ->assertJsonPath('status', 'Pronto');

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'status' => 'Pronto',
        ]);
    }

    public function test_status_update_rejects_values_outside_the_kanban_stages(): void
    {
        $pedido = $this->createPedido('Pendente', 'Cliente teste');

        $this->patchJson(route('pedidos.status', $pedido), ['status' => 'Cancelado'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('pedidos', [
            'id' => $pedido->id,
            'status' => 'Pendente',
        ]);
    }

    private function createPedido(string $status, string $cliente): Pedido
    {
        return Pedido::create([
            'cliente' => $cliente,
            'forma_pagamento' => 'PIX',
            'status' => $status,
            'valor_total' => 20,
        ]);
    }
}
