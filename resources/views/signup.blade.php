<x-header data='User Signup Form'/>

<form action="signup" method="POST">
    @csrf
    <h3 style="color: green">Hi, {{ session('user')}} you are now a registered user of this web app!</h3>
    <div class="mb-3">
        <label for="name" class="form-label">Name:</label><br>
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name"><br>
        <span style="color: red">{{ $errors->first('name') }}</span>
    </div><br>
    <div class="mb-3">
        <label for="email" class="form-label">Email address:</label><br>
        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email"><br>
        <span style="color: red">{{ $errors->first('email') }}</span>
    </div><br>
    <div class="mb-3">
        <label for="password" class="form-label">Password:</label><br>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password"><br>
        <span style="color: red">{{ $errors->first('password') }}</span>
    </div><br>
    <div class="mb-3">
        <input type="hidden" id="is_admin" name="is_admin" value="0">
    </div>
    <div class="mb-3">
        <label for="confirm-password" class="form-label">Confirm Password:</label><br>
        <input type="password" class="form-control" id="confirm-password" name="confirm_password" placeholder="Confirm Password"><br>
        <span style="color: red">{{ $errors->first('confirm_password') }}</span>
    </div><br>
    <button type="submit">Sign Up</button>
</form>