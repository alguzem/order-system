<h1>{{ $order->invoice_number }}</h1>

<form method="POST" action="/orders/{{ $order->id }}/status">
    @csrf
    <select name="status">
        <option value="1">In Process</option>
        <option value="2">In Route</option>
        <option value="3">Delivered</option>
    </select>
    <button>Cambiar</button>
</form>

<form method="POST" action="/orders/{{ $order->id }}/evidence" enctype="multipart/form-data">
    @csrf
    <input type="file" name="photo">
    <button>Subir evidencia</button>
</form>