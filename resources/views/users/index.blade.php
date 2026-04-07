<a href="/users/create">Nuevo Usuario</a>

@foreach($users as $user)
    <p>{{ $user->name }}</p>
@endforeach