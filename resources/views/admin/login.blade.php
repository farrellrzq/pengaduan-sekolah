<h2>Login Admin</h2>
<form method="post" action="/admin/dashboard">
@csrf
Email:<input name="username"><br>
Password:<input type="password" name="password"><br>
<button>Login</button>
</form>
