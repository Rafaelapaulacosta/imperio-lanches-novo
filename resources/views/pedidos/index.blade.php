@extends('layouts.app')

@section('title', 'Pedidos')

@section('breadcrumb')
    <li class="breadcrumb-item active">Pedidos</li>
@endsection

@push('styles')
<style>
    .kanban-board {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 650px));
        align-items: start;
        gap: 20px;
    }

    .kanban-column {
        --stage-color: #f59e0b;
        --stage-soft: #fffbeb;
        --stage-ring: rgba(245, 158, 11, .16);
        min-width: 0;
        min-height: 360px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-top: 3px solid var(--stage-color);
        border-radius: 14px;
        background: #f8fafc;
        transition: border-color .2s, background .2s, box-shadow .2s;
    }

    .kanban-column--finished {
        --stage-color: #22c55e;
        --stage-soft: #f0fdf4;
        --stage-ring: rgba(34, 197, 94, .16);
    }

    .kanban-column.is-drop-target {
        border-color: var(--stage-color);
        background: var(--stage-soft);
        box-shadow: 0 0 0 3px var(--stage-ring);
    }

    .kanban-column-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .kanban-column-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #1e293b;
        font-size: 1rem;
        font-weight: 700;
    }

    .kanban-stage-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--stage-color);
    }

    .kanban-count {
        min-width: 28px;
        padding: 4px 9px;
        border-radius: 999px;
        background: var(--stage-soft);
        color: #334155;
        font-size: .75rem;
        font-weight: 700;
        text-align: center;
    }

    .kanban-list {
        display: flex;
        min-height: 280px;
        flex-direction: column;
        gap: 12px;
    }

    .kanban-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-left: 3px solid var(--stage-color);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
        cursor: grab;
        transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease;
    }

    .kanban-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .1);
    }

    .kanban-card.is-saving {
        cursor: wait;
        opacity: .7;
        pointer-events: none;
    }

    .kanban-card.is-landing {
        animation: kanban-land .24s ease-out;
    }

    .kanban-card-body {
        padding: 16px;
    }

    .kanban-card-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .kanban-order-number {
        margin: 0;
        color: #1e293b;
        font-size: .95rem;
        font-weight: 700;
    }

    .kanban-client {
        margin-top: 4px;
        color: #475569;
        font-size: .9rem;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .kanban-drag-handle {
        display: inline-flex;
        width: 34px;
        height: 34px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        color: #94a3b8;
        cursor: grab;
        touch-action: none;
    }

    .kanban-drag-handle:active {
        cursor: grabbing;
    }

    .kanban-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 12px 0;
        color: #64748b;
        font-size: .78rem;
    }

    .kanban-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .kanban-items {
        margin: 0;
        padding: 12px 0 0;
        border-top: 1px solid #f1f5f9;
        list-style: none;
    }

    .kanban-items li {
        display: flex;
        gap: 8px;
        padding: 4px 0;
        color: #334155;
        font-size: .82rem;
        overflow-wrap: anywhere;
    }

    .kanban-item-quantity {
        flex: 0 0 auto;
        color: #64748b;
        font-weight: 700;
    }

    .kanban-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .kanban-total {
        color: #1e293b;
        font-size: .9rem;
        font-weight: 700;
    }

    .kanban-edit-link {
        font-size: .8rem;
        text-decoration: none;
    }

    .kanban-empty {
        display: grid;
        min-height: 180px;
        place-items: center;
        padding: 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        color: #94a3b8;
        font-size: .85rem;
        text-align: center;
    }

    .kanban-source-placeholder {
        flex: 0 0 auto;
        border-radius: 12px;
        background: rgba(148, 163, 184, .12);
    }

    .kanban-drop-indicator {
        flex: 0 0 auto;
        min-height: 6px;
        border: 2px dashed var(--stage-color);
        border-radius: 8px;
        background: var(--stage-soft);
        transition: min-height .15s ease;
    }

    .kanban-drag-preview {
        position: fixed !important;
        z-index: 2000;
        pointer-events: none;
        opacity: .96;
        cursor: grabbing;
        transform: rotate(1deg) scale(1.02);
        box-shadow: 0 18px 36px rgba(15, 23, 42, .24);
    }

    @keyframes kanban-land {
        from { transform: scale(.98); }
        to { transform: scale(1); }
    }

    @media (max-width: 991.98px) {
        .kanban-board {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .kanban-column {
            min-height: 300px;
            padding: 12px;
        }

        .kanban-list {
            min-height: 200px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .kanban-column,
        .kanban-card,
        .kanban-drop-indicator {
            transition: none;
        }

        .kanban-card.is-landing {
            animation: none;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-kanban me-2" aria-hidden="true"></i>Pedidos</h1>
        <p class="page-subtitle">Acompanhe e mova os pedidos entre as etapas de preparo.</p>
    </div>
    <a href="{{ route('pedidos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
        Novo Pedido
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div id="kanban-error" class="alert alert-danger" role="alert" hidden></div>

@php
    $pedidosEmPreparacao = $pedidos->where('status', 'Pendente');
    $pedidosFinalizados = $pedidos->where('status', 'Pronto');
@endphp

<div class="kanban-board" id="pedidos-kanban">
    <section class="kanban-column" data-kanban-column data-status="Pendente" aria-labelledby="preparacao-heading">
        <header class="kanban-column-header">
            <h2 class="kanban-column-title" id="preparacao-heading">
                <span class="kanban-stage-dot" aria-hidden="true"></span>
                Em preparação
            </h2>
            <span class="kanban-count" data-kanban-count data-count="{{ $pedidosEmPreparacao->count() }}" aria-label="{{ $pedidosEmPreparacao->count() }} {{ $pedidosEmPreparacao->count() === 1 ? 'pedido' : 'pedidos' }}">
                {{ $pedidosEmPreparacao->count() }}
            </span>
        </header>
        <div class="kanban-list" data-kanban-list>
            @foreach($pedidosEmPreparacao as $pedido)
                @include('pedidos.partials.kanban-card', ['pedido' => $pedido, 'status' => 'Pendente'])
            @endforeach
            <div class="kanban-empty" data-kanban-empty @if($pedidosEmPreparacao->isNotEmpty()) hidden @endif>
                Nenhum pedido em preparação.
            </div>
        </div>
    </section>

    <section class="kanban-column kanban-column--finished" data-kanban-column data-status="Pronto" aria-labelledby="finalizados-heading">
        <header class="kanban-column-header">
            <h2 class="kanban-column-title" id="finalizados-heading">
                <span class="kanban-stage-dot" aria-hidden="true"></span>
                Finalizados
            </h2>
            <span class="kanban-count" data-kanban-count data-count="{{ $pedidosFinalizados->count() }}" aria-label="{{ $pedidosFinalizados->count() }} {{ $pedidosFinalizados->count() === 1 ? 'pedido' : 'pedidos' }}">
                {{ $pedidosFinalizados->count() }}
            </span>
        </header>
        <div class="kanban-list" data-kanban-list>
            @foreach($pedidosFinalizados as $pedido)
                @include('pedidos.partials.kanban-card', ['pedido' => $pedido, 'status' => 'Pronto'])
            @endforeach
            <div class="kanban-empty" data-kanban-empty @if($pedidosFinalizados->isNotEmpty()) hidden @endif>
                Nenhum pedido finalizado.
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const board = document.getElementById('pedidos-kanban');
    const errorBox = document.getElementById('kanban-error');
    let dragState = null;

    function updateCounts() {
        board.querySelectorAll('[data-kanban-column]').forEach(function (column) {
            const count = column.querySelectorAll('[data-order-card]').length;
            column.querySelector('[data-kanban-count]').textContent = count;
            column.querySelector('[data-kanban-count]').dataset.count = count;
            column.querySelector('[data-kanban-count]').setAttribute('aria-label', `${count} ${count === 1 ? 'pedido' : 'pedidos'}`);
            const emptyState = column.querySelector('[data-kanban-empty]');
            if (emptyState) {
                emptyState.hidden = count > 0;
            }
        });
    }

    function clearDropTargets() {
        board.querySelectorAll('.is-drop-target').forEach(function (column) {
            column.classList.remove('is-drop-target');
        });
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function hideError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function beginDrag(state) {
        const card = state.card;
        const rect = card.getBoundingClientRect();
        const sourcePlaceholder = document.createElement('div');
        sourcePlaceholder.className = 'kanban-source-placeholder';
        sourcePlaceholder.style.height = `${rect.height}px`;
        sourcePlaceholder.setAttribute('aria-hidden', 'true');

        const preview = card.cloneNode(true);
        preview.removeAttribute('data-order-card');
        preview.classList.add('kanban-drag-preview');
        preview.setAttribute('aria-hidden', 'true');
        preview.style.width = `${rect.width}px`;
        preview.style.left = `${state.clientX - state.offsetX}px`;
        preview.style.top = `${state.clientY - state.offsetY}px`;

        const indicator = document.createElement('div');
        indicator.className = 'kanban-drop-indicator';
        indicator.style.height = '8px';
        indicator.setAttribute('aria-hidden', 'true');

        state.sourceList.insertBefore(sourcePlaceholder, card);
        card.remove();
        document.body.appendChild(preview);

        state.sourcePlaceholder = sourcePlaceholder;
        state.preview = preview;
        state.indicator = indicator;
        state.active = true;
    }

    function updateDropPosition(state, clientX, clientY) {
        const element = document.elementFromPoint(clientX, clientY);
        const column = element instanceof Element ? element.closest('[data-kanban-column]') : null;

        clearDropTargets();
        if (!column) {
            state.targetColumn = null;
            return;
        }

        column.classList.add('is-drop-target');
        state.targetColumn = column;

        const list = column.querySelector('[data-kanban-list]');
        const cards = Array.from(list.querySelectorAll('[data-order-card]'));
        const nextCard = cards.find(function (card) {
            const rect = card.getBoundingClientRect();
            return clientY < rect.top + rect.height / 2;
        });
        list.insertBefore(state.indicator, nextCard || null);
    }

    async function saveStatus(card, targetStatus, state) {
        card.classList.add('is-saving');

        try {
            const response = await fetch(card.dataset.statusUrl, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: targetStatus })
            });

            let result;
            try {
                result = await response.json();
            } catch {
                throw new Error('O servidor retornou uma resposta inválida ao salvar o pedido.');
            }

            if (!response.ok) {
                throw new Error(result.message || 'Não foi possível salvar o status do pedido.');
            }

            if (result.status !== targetStatus) {
                throw new Error('O status retornado pelo servidor não corresponde à etapa selecionada.');
            }

            card.dataset.status = result.status;
            state.sourcePlaceholder.remove();
            hideError();
        } catch (error) {
            state.sourcePlaceholder.replaceWith(card);
            card.dataset.status = state.sourceStatus;
            updateCounts();
            showError(error instanceof Error ? error.message : 'Não foi possível salvar o status do pedido.');
        } finally {
            card.classList.remove('is-saving');
            window.setTimeout(function () {
                card.classList.remove('is-landing');
            }, 250);
        }
    }

    document.addEventListener('pointerdown', function (event) {
        if (!(event.target instanceof Element) || dragState) {
            return;
        }

        const card = event.target.closest('[data-order-card]');
        if (!card || card.classList.contains('is-saving')) {
            return;
        }

        const dragHandle = event.target.closest('[data-drag-handle]');
        if (event.pointerType === 'touch' && !dragHandle) {
            return;
        }

        if (event.target.closest('a, button, input, textarea, select, [contenteditable="true"]') && !dragHandle) {
            return;
        }

        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }

        const rect = card.getBoundingClientRect();
        dragState = {
            card: card,
            sourceList: card.closest('[data-kanban-list]'),
            sourceStatus: card.dataset.status,
            clientX: event.clientX,
            clientY: event.clientY,
            offsetX: event.clientX - rect.left,
            offsetY: event.clientY - rect.top,
            startX: event.clientX,
            startY: event.clientY,
            pointerId: event.pointerId,
            active: false,
            targetColumn: null
        };
    });

    window.addEventListener('pointermove', function (event) {
        if (!dragState || event.pointerId !== dragState.pointerId) {
            return;
        }

        dragState.clientX = event.clientX;
        dragState.clientY = event.clientY;

        if (!dragState.active) {
            const distance = Math.hypot(
                event.clientX - dragState.startX,
                event.clientY - dragState.startY
            );
            if (distance < 7) {
                return;
            }
            beginDrag(dragState);
        }

        event.preventDefault();
        dragState.preview.style.left = `${event.clientX - dragState.offsetX}px`;
        dragState.preview.style.top = `${event.clientY - dragState.offsetY}px`;
        updateDropPosition(dragState, event.clientX, event.clientY);
    }, { passive: false });

    function finishDrag(event) {
        if (!dragState || event.pointerId !== dragState.pointerId) {
            return;
        }

        const state = dragState;
        dragState = null;
        clearDropTargets();

        if (state.preview) {
            state.preview.remove();
        }

        if (!state.active) {
            return;
        }

        const targetColumn = state.targetColumn;
        const targetStatus = targetColumn?.dataset.status;
        const targetList = targetColumn?.querySelector('[data-kanban-list]');
        const canMove = targetList
            && targetStatus !== state.sourceStatus
            && state.indicator.parentElement === targetList;

        if (!canMove) {
            state.sourcePlaceholder.replaceWith(state.card);
            state.indicator.remove();
            return;
        }

        targetList.insertBefore(state.card, state.indicator);
        state.indicator.remove();
        state.card.dataset.status = targetStatus;
        state.card.classList.add('is-landing');
        updateCounts();
        hideError();
        saveStatus(state.card, targetStatus, state);
    }

    window.addEventListener('pointerup', finishDrag);
    window.addEventListener('pointercancel', finishDrag);
});
</script>
@endpush
