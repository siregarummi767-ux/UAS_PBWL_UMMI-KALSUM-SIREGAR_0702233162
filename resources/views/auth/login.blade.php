<h2>Login Admin</h2>
@if(session('error')) {{ session('error') }} @endif
<form method="POST" action="/login">
@csrf
<input type="email" name="email" placeholder="email">
<input type="password" name="password" placeholder="password">
<button>Login</button>
</form>
