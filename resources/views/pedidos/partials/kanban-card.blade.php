<article
    class="kanban-card"
    data-order-card
    data-status="{{ $status }}"
    data-status-url="{{ route('pedidos.status', $pedido) }}">
    <div class="kanban-card-body">
        <div class="kanban-card-heading">
            <div>
                <h3 class="kanban-order-number">Pedido #{{ $pedido->id }}</h3>
                <div class="kanban-client">{{ $pedido->cliente }}</div>
            </div>
            <button
                type="button"
                class="kanban-drag-handle"
                data-drag-handle
                aria-label="Arrastar pedido #{{ $pedido->id }}"
                title="Arraste para mudar a etapa">
                <i class="bi bi-grip-vertical" aria-hidden="true"></i>
            </button>
        </div>

        <div class="kanban-meta">
            <span>
                <i class="bi bi-clock" aria-hidden="true"></i>
                {{ $pedido->created_at?->format('H:i') ?? '—' }}
            </span>
            <span>
                <i class="bi bi-bag" aria-hidden="true"></i>
                {{ $pedido->itens->sum('quantidade') }} itens
            </span>
        </div>

        <ul class="kanban-items" aria-label="Itens do pedido">
            @foreach($pedido->itens as $item)
                <li>
                    <span class="kanban-item-quantity">{{ $item->quantidade }}×</span>
                    <span>{{ $item->item_nome }}</span>
                </li>
            @endforeach
        </ul>

        <div class="kanban-card-footer">
            <span class="kanban-total">
                R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}
            </span>
            <a href="{{ route('pedidos.edit', $pedido) }}" class="kanban-edit-link">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>
                Editar
            </a>
        </div>
    </div>
</article>
