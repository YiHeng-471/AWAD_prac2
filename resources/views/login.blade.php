<x-header data="Login"/>
<h3>Login</h3>


<form action="/login" method="POST">
    @csrf
    <div>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Username"> <br>
        <span style="color: red">{{$errors->first('username')}}</span>
    </div>
    <br>
    <div>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Password"> <br>
        <span style="color: red">{{ $errors->first('password') }}</span>
    </div>
    <br>
    <button type="submit">Login</button>
</form>