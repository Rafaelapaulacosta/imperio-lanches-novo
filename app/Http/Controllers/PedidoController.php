<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Lanche;
use App\Models\Refrigerante;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Bairro;



class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pedidos = Pedido::with('itens')
            ->whereIn('status', ['Pendente', 'Pronto'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function prontos()
    {
        return redirect()->route('pedidos.index');
    }

    public function updateStatus(Request $request, Pedido $pedido)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Pendente,Pronto',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $dados = $validator->validated();

        if (! $pedido->update(['status' => $dados['status']])) {
            return response()->json([
                'message' => 'Não foi possível salvar o status do pedido.',
            ], 500);
        }

        return response()->json([
            'id' => $pedido->id,
            'status' => $pedido->status,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lanches = Lanche::orderBy('nome')->get();
        $refrigerantes = Refrigerante::orderBy('nome')->get();
        $bairros = Bairro::orderBy('nome')->get();

         return view('pedidos.create', compact('lanches', 'refrigerantes', 'bairros'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    $request->validate([
        'cliente' => 'required|string|max:255',
        'forma_pagamento' => 'required|in:PIX,Dinheiro,Cartão',
        'observacao' => 'nullable|string',
        'bairro_id' => 'required|exists:bairros,id',
        'itens' => 'required|array|min:1',
        'itens.*.item' => ['required', 'string', 'regex:/^(lanche|refrigerante)-[1-9][0-9]*$/'],
        'itens.*.quantidade' => 'required|integer|min:1',
        
    ]);

    DB::transaction(function () use ($request) {

      
        $bairro = Bairro::findOrFail($request->bairro_id);
        $valorFrete = $bairro->valor_frete;
        $valorTotal = $valorFrete;
        $itensParaSalvar = [];

        foreach ($request->itens as $item) {

            // "lanche-1" => tipo = lanche, id = 1
            [$tipo, $id] = explode('-', $item['item']);
            $quantidade = (int) $item['quantidade'];

            // Busca o item de verdade no banco (nunca confia no preço do front)
            $model = $tipo === 'lanche'
                ? Lanche::findOrFail($id)
                : Refrigerante::findOrFail($id);

            $subtotal = $model->preco * $quantidade;
            $valorTotal += $subtotal;

            $itensParaSalvar[] = [
                'item_tipo' => $tipo,
                'item_id' => $model->id,
                'item_nome' => $model->nome,
                'preco_unitario' => $model->preco,
                'quantidade' => $quantidade,
                'subtotal' => $subtotal,
            ];
        }

        $pedido = Pedido::create([
            'cliente' => $request->cliente,
            'forma_pagamento' => $request->forma_pagamento,
            'observacao' => $request->observacao,
            'bairro_id' => $bairro->id,
            'valor_frete' => $valorFrete,
            'valor_total' => $valorTotal,
        ]);

        $pedido->itens()->createMany($itensParaSalvar);
    });

    return redirect()
        ->route('pedidos.index')
        ->with('success', 'Pedido criado com sucesso!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pedido $pedido)
    {
        $pedido->load('itens');
        $lanches = Lanche::orderBy('nome')->get();
        $refrigerantes = Refrigerante::orderBy('nome')->get();
        $itensSelecionados = $pedido->itens->map(fn ($item) => [
            'item' => $item->item_tipo . '-' . $item->item_id,
            'quantidade' => $item->quantidade,
        ])->values();

        return view('pedidos.edit', compact(
            'pedido',
            'lanches',
            'refrigerantes',
            'itensSelecionados'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pedido $pedido)
    {
        $dados = $request->validate([
            'cliente' => 'required|string|max:255',
            'forma_pagamento' => 'required|in:PIX,Dinheiro,Cartão',
            'observacao' => 'nullable|string',
            'itens' => 'required|array|min:1',
            'itens.*.item' => ['required', 'string', 'regex:/^(lanche|refrigerante)-[1-9][0-9]*$/'],
            'itens.*.quantidade' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($dados, $pedido) {
            $valorTotal = 0;
            $itensParaSalvar = [];

            foreach ($dados['itens'] as $item) {
                [$tipo, $id] = explode('-', $item['item'], 2);
                $produto = $tipo === 'lanche'
                    ? Lanche::findOrFail($id)
                    : Refrigerante::findOrFail($id);
                $quantidade = (int) $item['quantidade'];
                $subtotal = $produto->preco * $quantidade;
                $valorTotal += $subtotal;

                $itensParaSalvar[] = [
                    'item_tipo' => $tipo,
                    'item_id' => $produto->id,
                    'item_nome' => $produto->nome,
                    'preco_unitario' => $produto->preco,
                    'quantidade' => $quantidade,
                    'subtotal' => $subtotal,
                ];
            }

            $pedido->update([
                'cliente' => $dados['cliente'],
                'forma_pagamento' => $dados['forma_pagamento'],
                'observacao' => $dados['observacao'] ?? null,
                'valor_total' => $valorTotal,
            ]);

            $pedido->itens()->delete();
            $pedido->itens()->createMany($itensParaSalvar);
        });

        return redirect()
            ->route('pedidos.index')
            ->with('success', 'Pedido atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pedido $pedido)
    {
        //
    }
}
