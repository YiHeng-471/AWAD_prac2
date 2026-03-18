<form action="/updateUser" method="POST">
    @csrf
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" placeholder="Name" value="{{ $user->name }}" required><br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Email" value="{{ $user->email }}" required><br><br>

    <input type="hidden" id="id" name="id" value="{{ $user->id }}">
    <button type="submit">Update User</button>

</form>

