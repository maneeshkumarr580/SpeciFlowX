<?php

include 'nexusdb.php';

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        $error = "Passwords do not match";
    }
    else
    {
        $check = mysqli_query(
            $conn,
            "SELECT * FROM users_registry WHERE username='$username'"
        );

        if(mysqli_num_rows($check) > 0)
        {
            $error = "Username already exists";
        }
        else
        {
            $sql = "INSERT INTO users_registry
            (username,email,password)
            VALUES
            ('$username','$email','$password')";

            mysqli_query($conn,$sql);

            $success = "Account created successfully";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Create Account</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Create Account</h3>

</div>

<div class="card-body">

<?php
if(isset($error))
{
    echo "<div class='alert alert-danger'>$error</div>";
}

if(isset($success))
{
    echo "<div class='alert alert-success'>$success</div>";
}
?>

<form method="POST">

<label>Username</label>
<input
type="text"
name="username"
class="form-control mb-3"
required>

<label>Email</label>
<input
type="email"
name="email"
class="form-control mb-3"
required>

<label>Password</label>
<input
type="password"
name="password"
class="form-control mb-3"
required>

<label>Confirm Password</label>
<input
type="password"
name="confirm_password"
class="form-control mb-3"
required>

<button
type="submit"
name="register"
class="btn btn-success">

Create Account

</button>

<a
href="gateway.php"
class="btn btn-secondary">

Back to Login

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>