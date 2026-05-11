<?php
include "../config/db.php";

/* GET ITEM DATA */
$item = null;

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $res = $conn->query("SELECT * FROM items WHERE id='$id'");

    if($res->num_rows > 0){
        $item = $res->fetch_assoc();
    }
}

/* UPDATE ITEM */
if(isset($_POST['update'])){

    $id = $_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    if(!empty($id)){

        $conn->query("UPDATE items SET 
            name='$name',
            category='$category',
            quantity='$quantity'
            WHERE id='$id'
        ");

        echo "<script>
        alert('Item Updated Successfully!');
        window.location='view_items.php';
        </script>";

    } else {
        echo "Error: Missing ID";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Item</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
}

.main{
    padding:20px;
}

.form-box{
    background:white;
    width:400px;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#1e7e34;
}
</style>

</head>
<body>

<div class="main">

<h2>✏ Update Item</h2>

<div class="form-box">

<form method="POST">

<input type="hidden" name="id" value="<?php echo $item['id'] ?? ''; ?>">

<label>Name</label>
<input type="text" name="name" value="<?php echo $item['name'] ?? ''; ?>" required>

<label>Category</label>
<input type="text" name="category" value="<?php echo $item['category'] ?? ''; ?>" required>

<label>Quantity</label>
<input type="number" name="quantity" value="<?php echo $item['quantity'] ?? ''; ?>" required>

<button type="submit" name="update">Update Item</button>

</form>

</div>

</div>

</body>
</html>