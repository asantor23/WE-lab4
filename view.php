<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>All Biodata</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>All Matrimonial Biodata</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Religion</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php

$data = $conn->query("SELECT * FROM biodata_list");

while($row = $data->fetch_assoc()){

echo "<tr>

<td>{$row['id']}</td>
<td>{$row['fullname']}</td>
<td>{$row['age']}</td>
<td>{$row['religion']}</td>
<td>{$row['phone']}</td>

<td>

<a href='edit.php?id={$row['id']}'>Edit</a>
<a href='remove.php?id={$row['id']}'>Delete</a>

</td>

</tr>";

}

?>

</table>

<br>

<a href="create.php">Add New Biodata</a>

</body>
</html>