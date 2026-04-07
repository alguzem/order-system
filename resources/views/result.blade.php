@if($order)
    @if($order->status->name == 'Delivered')
        <img src="{{ asset('storage/'.$order->evidences->last()->photo) }}">
    @else
        <p>{{ $order->status->name }}</p>
        <p>{{ $order->updated_at }}</p>
    @endif
@endif