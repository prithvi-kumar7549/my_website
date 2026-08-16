<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Restaurant POS Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/login.css">

</head>

<body>

<div class="login-box">

<div class="login-card">

<h2 class="text-center mb-2">Restaurant POS</h2>

<p class="text-center text-muted mb-4">
Welcome Back 👋
</p>

<form action="login_process.php" method="POST">

<div class="mb-3">

<label>Username</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-person-fill"></i>
</span>

<input
type="text"
name="username"
class="form-control"
placeholder="Enter Username"
required>

</div>

</div>

<div class="mb-3">

<label>Password</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-lock-fill"></i>
</span>

<input
type="password"
id="password"
name="password"
class="form-control"
placeholder="Enter Password"
required>

<button
type="button"
class="btn btn-light"
onclick="togglePassword()">

<i class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="d-flex justify-content-between mb-3">

<div>

<input type="checkbox">

Remember Me

</div>

<a href="#">Forgot Password?</a>

</div>

<button
type="submit"
name="login"
class="btn btn-warning w-100">

Login

</button>

</button>

</form>

</div>

</div>

<script>

function togglePassword(){

var x=document.getElementById("password");

if(x.type==="password")
{
x.type="text";
}
else
{
x.type="password";
}

}

</script>

</body>

</html>