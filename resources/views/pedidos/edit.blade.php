@extends('layouts.app')

@section('title', 'Editar Pedido')

@section('breadcrumb')
	Pedidos / Editar Pedido #{{ $pedido->id }}
@endsection

@section('content')
<div class="page-header">
	<div>
		<h1 class="page-title">Editar Pedido #{{ $pedido->id }}</h1>
		<p class="page-subtitle">Atualize os dados e os itens do pedido.</p>
	</div>
	<a href="{{ route('pedidos.index') }}" class="btn btn-light">
		<i class="bi bi-arrow-left me-1"></i>Voltar
	</a>
</div>

<form action="{{ route('pedidos.update', $pedido) }}" method="POST" id="formPedido">
	@csrf
	@method('PUT')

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
					value="{{ old('cliente', $pedido->cliente) }}"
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
					<option value="PIX" @selected(old('forma_pagamento', $pedido->forma_pagamento) === 'PIX')>PIX</option>
					<option value="Dinheiro" @selected(old('forma_pagamento', $pedido->forma_pagamento) === 'Dinheiro')>Dinheiro</option>
					<option value="Cartão" @selected(old('forma_pagamento', $pedido->forma_pagamento) === 'Cartão')>Cartão</option>
				</select>
				@error('forma_pagamento')
					<div class="invalid-feedback">{{ $message }}</div>
				@enderror
			</div>

			<div>
				<label for="observacao" class="form-label">Observação</label>
				<textarea id="observacao" name="observacao" class="form-control" rows="3">{{ old('observacao', $pedido->observacao) }}</textarea>
			</div>
		</div>
	</div>

	<div class="card mb-4">
		<div class="card-header">
			<h2 class="card-title-sm">Itens do Pedido</h2>
		</div>
		<div class="card-body">
			<div class="row g-4 mb-4">
				<div class="col-md-6">
					<h3 class="h6 fw-semibold mb-3">Lanches</h3>
					<div class="list-group list-group-flush">
						@forelse ($lanches as $lanche)
							<label class="list-group-item d-flex align-items-center justify-content-between gap-3 px-0">
								<span class="form-check d-flex align-items-center gap-2 mb-0 flex-grow-1">
									<input
										type="checkbox"
										class="form-check-input mt-0 produto-checkbox"
										id="produto-lanche-{{ $lanche->id }}"
										value="lanche-{{ $lanche->id }}"
										data-nome="{{ $lanche->nome }}"
										data-preco="{{ $lanche->preco }}">
									<span>{{ $lanche->nome }}</span>
								</span>
								<span class="text-nowrap">R$ {{ number_format($lanche->preco, 2, ',', '.') }}</span>
							</label>
						@empty
							<p class="text-muted small mb-0">Nenhum lanche cadastrado.</p>
						@endforelse
					</div>
				</div>

				<div class="col-md-6">
					<h3 class="h6 fw-semibold mb-3">Bebidas</h3>
					<div class="list-group list-group-flush">
						@forelse ($refrigerantes as $refrigerante)
							<label class="list-group-item d-flex align-items-center justify-content-between gap-3 px-0">
								<span class="form-check d-flex align-items-center gap-2 mb-0 flex-grow-1">
									<input
										type="checkbox"
										class="form-check-input mt-0 produto-checkbox"
										id="produto-refrigerante-{{ $refrigerante->id }}"
										value="refrigerante-{{ $refrigerante->id }}"
										data-nome="{{ $refrigerante->nome }}"
										data-preco="{{ $refrigerante->preco }}">
									<span>{{ $refrigerante->nome }}</span>
								</span>
								<span class="text-nowrap">R$ {{ number_format($refrigerante->preco, 2, ',', '.') }}</span>
							</label>
						@empty
							<p class="text-muted small mb-0">Nenhuma bebida cadastrada.</p>
						@endforelse
					</div>
				</div>
			</div>

			<h3 class="h6 fw-semibold mb-3">Itens selecionados</h3>
			<div class="table-responsive">
				<table class="table align-middle">
					<thead>
						<tr>
							<th>Produto</th>
							<th style="min-width: 120px;">Quantidade</th>
							<th class="text-nowrap">Preço unitário</th>
							<th class="text-nowrap">Subtotal</th>
						</tr>
					</thead>
					<tbody id="itensPedido">
						<tr id="itensVazios">
							<td colspan="4" class="text-center text-muted py-4">Selecione os produtos para adicioná-los ao pedido.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<div id="erroItens" class="text-danger small mb-3" role="alert" hidden>
				Selecione pelo menos um produto para salvar o pedido.
			</div>
			@error('itens')
				<div class="text-danger small mb-3">{{ $message }}</div>
			@enderror

			<div class="d-flex justify-content-end">
				<div class="fs-5 fw-bold">Total: R$ <span id="valorTotal">0,00</span></div>
			</div>
		</div>
	</div>

	<div class="d-flex justify-content-end gap-2">
		<a href="{{ route('pedidos.index') }}" class="btn btn-light">Cancelar</a>
		<button type="submit" class="btn btn-primary">Salvar alterações</button>
	</div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const formulario = document.getElementById('formPedido');
	const tabelaItens = document.getElementById('itensPedido');
	const valorTotal = document.getElementById('valorTotal');
	const erroItens = document.getElementById('erroItens');
	const linhasPorProduto = new Map();
	const itensSelecionados = @json(old('itens', $itensSelecionados));

	function formatarMoeda(valor) {
		return Number(valor).toLocaleString('pt-BR', {
			minimumFractionDigits: 2,
			maximumFractionDigits: 2
		});
	}

	function atualizarLinha(linha) {
		const preco = Number(linha.dataset.preco || 0);
		const quantidade = Number(linha.querySelector('.quantidade').value || 0);
		linha.querySelector('.preco').textContent = formatarMoeda(preco);
		linha.querySelector('.subtotal').textContent = formatarMoeda(preco * quantidade);
		atualizarTotal();
	}

	function atualizarTotal() {
		let total = 0;

		linhasPorProduto.forEach(function (linha) {
			total += Number(linha.dataset.preco || 0)
				* Number(linha.querySelector('.quantidade').value || 0);
		});

		valorTotal.textContent = formatarMoeda(total);
		document.getElementById('itensVazios').hidden = linhasPorProduto.size > 0;
	}

	function reindexarLinhas() {
		linhasPorProduto.forEach(function (linha, indice) {
			linha.querySelector('.item-value').name = `itens[${indice}][item]`;
			linha.querySelector('.quantidade').name = `itens[${indice}][quantidade]`;
		});
	}

	function adicionarProduto(checkbox, quantidade) {
		if (linhasPorProduto.has(checkbox.value)) {
			return;
		}

		const linha = document.createElement('tr');
		linha.className = 'linha-item';
		linha.dataset.preco = checkbox.dataset.preco;

		const celulaProduto = document.createElement('td');
		const campoItem = document.createElement('input');
		campoItem.type = 'hidden';
		campoItem.className = 'item-value';
		campoItem.value = checkbox.value;
		const nomeProduto = document.createElement('span');
		nomeProduto.textContent = checkbox.dataset.nome;
		celulaProduto.append(campoItem, nomeProduto);

		const celulaQuantidade = document.createElement('td');
		const campoQuantidade = document.createElement('input');
		campoQuantidade.type = 'number';
		campoQuantidade.className = 'form-control quantidade';
		campoQuantidade.value = Math.max(1, Number(quantidade) || 1);
		campoQuantidade.min = '1';
		campoQuantidade.step = '1';
		campoQuantidade.required = true;
		celulaQuantidade.appendChild(campoQuantidade);

		const celulaPreco = document.createElement('td');
		celulaPreco.className = 'text-nowrap';
		celulaPreco.append('R$ ');
		const preco = document.createElement('span');
		preco.className = 'preco';
		celulaPreco.appendChild(preco);

		const celulaSubtotal = document.createElement('td');
		celulaSubtotal.className = 'text-nowrap';
		celulaSubtotal.append('R$ ');
		const subtotal = document.createElement('span');
		subtotal.className = 'subtotal';
		celulaSubtotal.appendChild(subtotal);

		linha.append(celulaProduto, celulaQuantidade, celulaPreco, celulaSubtotal);
		tabelaItens.appendChild(linha);
		linhasPorProduto.set(checkbox.value, linha);
		reindexarLinhas();
		atualizarLinha(linha);
	}

	function removerProduto(checkbox) {
		const linha = linhasPorProduto.get(checkbox.value);
		if (linha) {
			linha.remove();
			linhasPorProduto.delete(checkbox.value);
			reindexarLinhas();
			atualizarTotal();
		}
	}

	const checkboxes = Array.from(document.querySelectorAll('.produto-checkbox'));
	checkboxes.forEach(function (checkbox) {
		checkbox.addEventListener('change', function () {
			if (checkbox.checked) {
				adicionarProduto(checkbox, 1);
			} else {
				removerProduto(checkbox);
			}
		});
	});

	tabelaItens.addEventListener('input', function (event) {
		if (event.target.classList.contains('quantidade')) {
			atualizarLinha(event.target.closest('.linha-item'));
		}
	});

	formulario.addEventListener('submit', function (event) {
		if (linhasPorProduto.size === 0) {
			event.preventDefault();
			erroItens.hidden = false;
			checkboxes[0]?.focus();
		}
	});

	itensSelecionados.forEach(function (item) {
		const checkbox = checkboxes.find(function (produto) {
			return produto.value === item.item;
		});

		if (checkbox) {
			checkbox.checked = true;
			adicionarProduto(checkbox, item.quantidade);
		}
	});
});
</script>
@endsection
