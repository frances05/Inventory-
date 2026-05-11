<?php
session_start();
include "../config/db.php";

$error = "";

if($_POST){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND status='active'");
    $row = $q->fetch_assoc();

    if($row && password_verify($p, $row['password'])){
        $_SESSION['user']=$row;

        if($row['role']=="superadmin") header("Location: ../superadmin/dashboard.php");
        elseif($row['role']=="admin") header("Location: ../admin/dashboard.php");
        else header("Location: ../user/dashboard.php");
        exit;

    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventory Login</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* CARD */
.login-box{
    background:white;
    padding:30px;
    width:320px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    text-align:center;
}

/* TITLE */
.login-box h2{
    margin-bottom:20px;
    color:#0f172a;
}

/* INPUT */
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
}

input:focus{
    border-color:#2563eb;
}

/* BUTTON */
button{
    width:100%;
    padding:10px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

/* ERROR */
.error{
    background:#fee2e2;
    color:#b91c1c;
    padding:8px;
    border-radius:6px;
    font-size:13px;
    margin-bottom:10px;
}

/* LABEL */
small{
    color:#64748b;
}
</style>

</head>
<body>

<div class="login-box">

<h2>📦 Inventory System</h2>
<small>Login to continue</small>

<br><br>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input name="username" placeholder="Username" required>

<input name="password" type="password" placeholder="Password" required>

<button>Login</button>

</form>

</div>

</body>
</html>