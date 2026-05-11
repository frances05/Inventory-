<?php
include "../config/db.php";
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // CHECK IF USER EXISTS (IMPORTANT FIX)
    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $user);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "Username already exists!";
    } else {

        $role = "admin";
        $status = "active";

        $stmt = $conn->prepare("
            INSERT INTO users(full_name, username, password, role, status)
            VALUES(?,?,?,?,?)
        ");

        $stmt->bind_param("sssss", $name, $user, $pass, $role, $status);
        $stmt->execute();

        // SUCCESS → REDIRECT TO DASHBOARD
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Admin</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#1e1e2f,#3b3b5c);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:white;
    padding:30px;
    width:400px;
    border-radius:15px;
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#3b82f6;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#2563eb;
}

.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
</style>

</head>
<body>

<div class="card">

<h2>➕ Create Admin</h2>

<?php if(isset($error)){ ?>
    <div class="error"><?= $error ?></div>
<?php } ?>

<form method="POST">
    <input name="name" placeholder="Full Name" required>
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>

    <button type="submit">Create Admin</button>
</form>

</div>

</body>
</html>