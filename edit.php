<?php
include 'db_connect.php';

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM biodata_list WHERE id=$id");

$row = $data->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['fullname'];
$age = $_POST['age'];
$religion = $_POST['religion'];
$phone = $_POST['phone'];

$update = "UPDATE biodata_list SET

fullname='$name',
age='$age',
religion='$religion',
phone='$phone'

WHERE id=$id";

$conn->query($update);

header("Location:view.php");

}
?>

<!DOCTYPE html>

<html>
<head>

<title>Edit Biodata</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Edit Biodata</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="fullname" value="<?php echo $row['fullname']; ?>">

<label>Age</label>
<input type="number" name="age" value="<?php echo $row['age']; ?>">

<label>Religion</label>

<select name="religion">

<option value="Islam">Islam</option>
<option value="Hindu">Hindu</option>
<option value="Christian">Christian</option>
<option value="Buddhist">Buddhist</option>

</select>

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>">

<button name="update">Update</button>

</form>

</div>

</body>
</html>