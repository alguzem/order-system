@foreach($orders as $order)
    <p>
        {{ $order->invoice_number }}

        <form method="POST" action="/orders/{{ $order->id }}/restore">
            @csrf
            <button>Restaurar</button>
        </form>
    </p>
@endforeach