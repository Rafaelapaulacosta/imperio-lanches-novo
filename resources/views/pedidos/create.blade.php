@extends('layouts.app')

@section('title', 'Novo Pedido')

@section('breadcrumb')
Pedidos / Novo Pedido
@endsection

@push('styles')
<style>
    .produto-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        padding: 14px;
        transition: border-color .15s, box-shadow .15s, background .15s;
        height: 100%;
    }

    .produto-card.selecionado {
        border-color: #f97316;
        background: #fff7ed;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, .10);
    }

    .produto-card .produto-nome {
        color: #1e293b;
        font-size: .875rem;
        font-weight: 650;
    }

    .produto-card .produto-preco {
        color: #16a34a;
        font-size: .82rem;
        font-weight: 700;
    }

    .controle-quantidade {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .controle-quantidade .btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .controle-quantidade .quantidade-valor {
        min-width: 24px;
        text-align: center;
        font-weight: 700;
        color: #334155;
    }

    .resumo-card {
        position: sticky;
        top: 84px;
    }

    .resumo-linha {
        border-bottom: 1px solid #f1f5f9;
        padding: 12px 0;
    }

    .resumo-linha:first-child {
        padding-top: 0;
    }

    .resumo-linha:last-child {
        border-bottom: 0;
    }

    .resumo-linha .quantidade-direta {
        width: 64px;
        text-align: center;
    }

    .botao-resumo-mobile {
        display: none;
    }

    @media (max-width: 991.98px) {
        .resumo-card-desktop {
            display: none;
        }

        .botao-resumo-mobile {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: 12px;
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 56px;
            border: 0;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .22);
            padding: 10px 16px;
        }

        #main {
            padding-bottom: 82px;
        }
    }

    @media (max-width: 575.98px) {
        .produtos-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">📦 Novo Pedido</h1>
        <p class="page-subtitle">Preencha os dados e adicione os itens do pedido.</p>
    </div>

    <a href="{{ route('pedidos.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1"></i>
        Voltar
    </a>
</div>

<form action="{{ route('pedidos.store') }}" method="POST" id="formPedido">
    @csrf
    <div id="camposItens"></div>

    <div class="card mb-4">
        <div class="card-header">
            <h2 class="card-title-sm">Informações do Pedido</h2>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <label for="cliente" class="form-label">Cliente</label>
                <input
                    type="text"
                    id="cliente"
                    name="cliente"
                    class="form-control @error('cliente') is-invalid @enderror"
                    value="{{ old('cliente') }}"
                    required>
                @error('cliente')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="forma_pagamento" class="form-label">Forma de pagamento</label>
                <select
                    id="forma_pagamento"
                    name="forma_pagamento"
                    class="form-select @error('forma_pagamento') is-invalid @enderror"
                    required>
                    <option value="">Selecione</option>
                    <option value="PIX" @selected(old('forma_pagamento') === 'PIX')>PIX</option>
                    <option value="Dinheiro" @selected(old('forma_pagamento') === 'Dinheiro')>Dinheiro</option>
                    <option value="Cartão" @selected(old('forma_pagamento') === 'Cartão')>Cartão</option>
                </select>
                @error('forma_pagamento')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="Bairro" class="form-label">Bairro</label>
                <select
                    id="bairro_id"
                    name="bairro_id"
                    class="form-select @error('bairro_id') is-invalid @enderror"                     
                    required>
                        <option value="">Selecione</option>
                        @foreach ($bairros as $bairro)
                            <option
                                value="{{ $bairro->id }}"
                                data-frete="{{ $bairro->valor_frete }}"
                                @selected(old('bairro_id') == $bairro->id)>
                                {{ $bairro->nome }}
                            </option>
                         @endforeach
                </select>
                        @error('bairro_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror  
            </div>

            <div>
                <label for="observacao" class="form-label">Observação</label>
                <textarea
                    id="observacao"
                    name="observacao"
                    class="form-control"
                    rows="3">{{ old('observacao') }}</textarea>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h2 class="card-title-sm">Itens do Pedido</h2>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <h3 class="h6 fw-semibold mb-3">Lanches</h3>
                        <div class="row row-cols-1 row-cols-sm-2 g-3 produtos-grid">
                            @forelse ($lanches as $lanche)
                                <div class="col">
                                    <div class="produto-card" data-item="lanche-{{ $lanche->id }}">
                                        <div class="d-flex align-items-start justify-content-between gap-3">
                                            <div>
                                                <div class="produto-nome">{{ $lanche->nome }}</div>
                                                <div class="produto-preco">
                                                    R$ {{ number_format($lanche->preco, 2, ',', '.') }}
                                                </div>
                                            </div>
                                            <div class="controle-quantidade">
                                                <button type="button" class="btn btn-light btn-diminuir" title="Diminuir quantidade">
                                                    <i class="bi bi-dash-lg"></i>
                                                </button>
                                                <span class="quantidade-valor">0</span>
                                                <button type="button" class="btn btn-primary btn-aumentar" title="Adicionar quantidade">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col">
                                    <p class="text-muted small mb-0">Nenhum lanche cadastrado.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h3 class="h6 fw-semibold mb-3">Bebidas</h3>
                        <div class="row row-cols-1 row-cols-sm-2 g-3 produtos-grid">
                            @forelse ($refrigerantes as $refrigerante)
                                <div class="col">
                                    <div class="produto-card" data-item="refrigerante-{{ $refrigerante->id }}">
                                        <div class="d-flex align-items-start justify-content-between gap-3">
                                            <div>
                                                <div class="produto-nome">{{ $refrigerante->nome }}</div>
                                                <div class="produto-preco">
                                                    R$ {{ number_format($refrigerante->preco, 2, ',', '.') }}
                                                </div>
                                            </div>
                                            <div class="controle-quantidade">
                                                <button type="button" class="btn btn-light btn-diminuir" title="Diminuir quantidade">
                                                    <i class="bi bi-dash-lg"></i>
                                                </button>
                                                <span class="quantidade-valor">0</span>
                                                <button type="button" class="btn btn-primary btn-aumentar" title="Adicionar quantidade">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col">
                                    <p class="text-muted small mb-0">Nenhuma bebida cadastrada.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 resumo-card-desktop">
                    <div class="card resumo-card">
                        <div class="card-header">
                            <h3 class="card-title-sm">Resumo do pedido</h3>
                        </div>
                        <div class="card-body">
                            <div class="resumo-conteudo" data-resumo="desktop"></div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                                <span class="fw-semibold">Total</span>
                                <span class="fs-4 fw-bold text-danger resumo-total">R$ 0,00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="erroItens" class="text-danger small mt-3" role="alert" hidden>
                Selecione pelo menos um produto para salvar o pedido.
            </div>
            @error('itens')
                <div class="text-danger small mt-3">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('pedidos.index') }}" class="btn btn-light">Cancelar</a>
        <button type="submit" class="btn btn-primary d-none d-lg-inline-flex">
            Salvar Pedido
        </button>
    </div>
</form>

<button
    type="button"
    class="btn btn-primary botao-resumo-mobile"
    data-bs-toggle="offcanvas"
    data-bs-target="#resumoMobile"
    aria-controls="resumoMobile">
    <span>
        <i class="bi bi-bag me-1"></i>
        Ver resumo do pedido
    </span>
    <span class="botao-resumo-texto">0 itens • R$ 0,00</span>
</button>

<div class="offcanvas offcanvas-bottom h-auto" tabindex="-1" id="resumoMobile" aria-labelledby="resumoMobileTitulo">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="resumoMobileTitulo">Resumo do pedido</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
    </div>
    <div class="offcanvas-body">
        <div class="resumo-conteudo" data-resumo="mobile"></div>
        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
            <span class="fw-semibold">Total</span>
            <span class="fs-4 fw-bold text-danger resumo-total">R$ 0,00</span>
        </div>
        <button type="button" class="btn btn-primary w-100 mt-3" id="botaoSalvarMobile">
            Salvar Pedido
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formulario = document.getElementById('formPedido');
    const camposItens = document.getElementById('camposItens');
    const erroItens = document.getElementById('erroItens');
    const itensSelecionados = @json(old('itens', []));
    const selecionados = new Map();

    const catalogo = new Map();
    document.querySelectorAll('.produto-card').forEach(function (card) {
        const precoTexto = card.querySelector('.produto-preco').textContent
            .replace('R$', '')
            .replace(/\./g, '')
            .replace(',', '.')
            .trim();

        catalogo.set(card.dataset.item, {
            nome: card.querySelector('.produto-nome').textContent.trim(),
            preco: Number(precoTexto),
        });
    });

    function formatarMoeda(valor) {
        return Number(valor).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function quantidadeItens() {
        let total = 0;
        selecionados.forEach(function (item) {
            total += item.quantidade;
        });
        return total;
    }

    function valorTotal() {
        let total = 0;
        selecionados.forEach(function (item) {
        total += item.preco * item.quantidade;
         });

        const selectBairro = document.getElementById('bairro_id');
        const opcaoSelecionada = selectBairro.selectedOptions[0];
        const frete = Number(opcaoSelecionada?.dataset.frete || 0);

        return total + frete;
    }

    function atualizarCard(card, quantidade) {
        card.classList.toggle('selecionado', quantidade > 0);
        card.querySelector('.quantidade-valor').textContent = quantidade;
    }

    function criarResumoLinha(item) {
        return `
            <div class="resumo-linha" data-resumo-item="${item.id}">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="fw-semibold small">${item.nome}</div>
                        <div class="text-muted small">R$ ${formatarMoeda(item.preco)} un.</div>
                    </div>
                    <div class="fw-bold small text-nowrap">
                        R$ ${formatarMoeda(item.preco * item.quantidade)}
                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <div class="controle-quantidade">
                        <button type="button" class="btn btn-light btn-resumo-diminuir" data-item="${item.id}" title="Diminuir quantidade">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                        <input
                            type="number"
                            class="form-control quantidade-direta"
                            data-item="${item.id}"
                            value="${item.quantidade}"
                            min="1"
                            step="1"
                            aria-label="Quantidade de ${item.nome}">
                        <button type="button" class="btn btn-primary btn-resumo-aumentar" data-item="${item.id}" title="Aumentar quantidade">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    function atualizarInterface() {
        let total = valorTotal();

        document.querySelectorAll('.produto-card').forEach(function (card) {
            const item = selecionados.get(card.dataset.item);
            atualizarCard(card, item ? item.quantidade : 0);
        });

        const htmlLinhas = Array.from(selecionados.values())
            .map(criarResumoLinha)
            .join('');

        document.querySelectorAll('.resumo-conteudo').forEach(function (conteudo) {
            conteudo.innerHTML = htmlLinhas || `
                <div class="text-center text-muted py-4">
                    Selecione os produtos para adicioná-los ao pedido.
                </div>
            `;
        });

        document.querySelectorAll('.resumo-total').forEach(function (elemento) {
            elemento.textContent = 'R$ ' + formatarMoeda(total);
        });

        const textoItens = `${quantidadeItens()} ${quantidadeItens() === 1 ? 'item' : 'itens'} • R$ ${formatarMoeda(total)}`;
        document.querySelector('.botao-resumo-texto').textContent = textoItens;

        camposItens.innerHTML = '';
        let indice = 0;
        selecionados.forEach(function (item) {
            const campoItem = document.createElement('input');
            campoItem.type = 'hidden';
            campoItem.name = `itens[${indice}][item]`;
            campoItem.value = item.id;

            const campoQuantidade = document.createElement('input');
            campoQuantidade.type = 'hidden';
            campoQuantidade.name = `itens[${indice}][quantidade]`;
            campoQuantidade.value = item.quantidade;

            camposItens.append(campoItem, campoQuantidade);
            indice++;
        });

        erroItens.hidden = selecionados.size > 0;
    }

    function definirQuantidade(id, quantidade) {
        const inteiro = Math.max(0, Math.floor(Number(quantidade) || 0));

        if (inteiro === 0) {
            selecionados.delete(id);
        } else {
            const produto = catalogo.get(id);
            if (produto) {
                selecionados.set(id, {
                    id: id,
                    nome: produto.nome,
                    preco: produto.preco,
                    quantidade: inteiro
                });
            }
        }

        atualizarInterface();
    }

    document.querySelectorAll('.produto-card').forEach(function (card) {
        card.querySelector('.btn-aumentar').addEventListener('click', function () {
            const atual = selecionados.get(card.dataset.item);
            definirQuantidade(card.dataset.item, atual ? atual.quantidade + 1 : 1);
        });

        card.querySelector('.btn-diminuir').addEventListener('click', function () {
            const atual = selecionados.get(card.dataset.item);
            definirQuantidade(card.dataset.item, atual ? atual.quantidade - 1 : 0);
        });
    });

    document.querySelectorAll('.resumo-conteudo').forEach(function (conteudo) {
        conteudo.addEventListener('click', function (event) {
            const botaoAumentar = event.target.closest('.btn-resumo-aumentar');
            const botaoDiminuir = event.target.closest('.btn-resumo-diminuir');

            if (botaoAumentar) {
                const id = botaoAumentar.dataset.item;
                const atual = selecionados.get(id);
                definirQuantidade(id, atual.quantidade + 1);
            }

            if (botaoDiminuir) {
                const id = botaoDiminuir.dataset.item;
                const atual = selecionados.get(id);
                definirQuantidade(id, atual.quantidade - 1);
            }
        });

        conteudo.addEventListener('change', function (event) {
            if (event.target.classList.contains('quantidade-direta')) {
                definirQuantidade(event.target.dataset.item, Math.max(1, Number(event.target.value) || 1));
            }
        });
    });

    formulario.addEventListener('submit', function (event) {
        if (selecionados.size === 0) {
            event.preventDefault();
            erroItens.hidden = false;
            erroItens.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    document.getElementById('bairro_id').addEventListener('change', function () {
            atualizarInterface();
        });

    document.getElementById('botaoSalvarMobile').addEventListener('click', function () {
        formulario.requestSubmit();
    });

    itensSelecionados.forEach(function (item) {
        if (item && item.item) {
            definirQuantidade(item.item, item.quantidade);
        }
    });

    atualizarInterface();
});
</script>

@endsection
