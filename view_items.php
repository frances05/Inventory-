<?php
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventory System</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background:#f4f6f9;
}

.main{
    padding:20px;
}

/* SEARCH */
.search-box{
    margin-bottom:15px;
}

input{
    padding:10px;
    width:300px;
    border:1px solid #ccc;
    border-radius:5px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

th{
    background:#007bff;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

/* STATUS */
.approved{
    color:green;
    font-weight:bold;
}

.pending{
    color:orange;
    font-weight:bold;
}

.archived{
    color:red;
    font-weight:bold;
}

/* BUTTONS */
a{
    padding:5px 8px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    font-size:13px;
}

.edit{background:#17a2b8;}
.archive{background:#dc3545;}
</style>

</head>
<body>

<div class="main">

<h1>📦 ACTIVE INVENTORY</h1>

<!-- SEARCH -->
<div class="search-box">
<input type="text" placeholder="Search item..." id="search">
</div>

<table id="table">
<tr>
<th>Name</th>
<th>Category</th>
<th>Quantity</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
// 🔥 IMPORTANT FIX: HINDI NA LALABAS ARCHIVED ITEMS
$res = $conn->query("SELECT * FROM items WHERE status!='archived' ORDER BY id DESC");

while($r=$res->fetch_assoc()){
?>
<tr>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['category']; ?></td>
<td><?php echo $r['quantity']; ?></td>

<td>
<?php
if($r['status']=="approved"){
    echo "<span class='approved'>APPROVED</span>";
}elseif($r['status']=="pending"){
    echo "<span class='pending'>PENDING</span>";
}else{
    echo "<span class='archived'>ARCHIVED</span>";
}
?>
</td>

<td>

<a class="edit" href="update_item.php?id=<?php echo $r['id']; ?>">Edit</a>

<a class="archive" href="archive_item.php?id=<?php echo $r['id']; ?>">Archive</a>

</td>

</tr>
<?php } ?>

</table>

</div>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function(){
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#table tr");

    rows.forEach((row, index) => {
        if(index === 0) return;

        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>