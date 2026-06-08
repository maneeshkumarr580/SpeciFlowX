<?php
session_start();
include 'nexusdb.php';

$error = "";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users_registry
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        header("Location: controlhub.php");
        exit();
    }
    else
    {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SpeciFlowX Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body{
        background: linear-gradient(135deg,#0d6efd,#4f46e5);
        height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        font-family:Segoe UI,sans-serif;
    }

    .login-container{
        width:950px;
        background:white;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0px 15px 40px rgba(0,0,0,0.25);
    }

    .left-panel{
        background:#0d6efd;
        color:white;
        padding:60px;
    }

    .right-panel{
        padding:60px;
    }

    .logo{
        font-size:42px;
        font-weight:bold;
    }

    .form-control{
        height:50px;
    }

    .btn-login{
        width:100%;
        height:50px;
    }
    </style>
</head>

<body>

<div class="login-container">

<div class="row g-0">

<div class="col-md-6 left-panel">

<div class="logo">🧪 SpeciFlowX</div>

<h3 class="mt-5">Laboratory Analytics Platform</h3>

<p class="mt-4">
Track samples, monitor workflow, manage laboratory records and generate insights.
</p>

</div>

<div class="col-md-6 right-panel">

<h2>Welcome Back</h2>

<?php if(!empty($error)){ ?>
<div class="alert alert-danger mt-3">
    <?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
type="submit"
name="login"
class="btn btn-primary btn-login">
Sign In
</button>

</form>

<div class="mt-3">
<a href="registergate.php">Create Account</a>
</div>

</div>

</div>

</div>

</body>
</html>