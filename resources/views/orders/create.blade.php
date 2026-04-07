<form method="POST" action="/orders">
    @csrf
    <input type="text" name="invoice" placeholder="Invoice">
    <button>Guardar</button>
</form>