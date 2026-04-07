<a href="/orders/create">Nueva Orden</a>

@foreach($orders as $order)
    <p>
        {{ $order->invoice_number }}
        <a href="/orders/{{ $order->id }}">Ver</a>
    </p>
@endforeach