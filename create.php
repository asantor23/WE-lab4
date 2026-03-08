<?php
include 'db_connect.php';

if(isset($_POST['submit'])){

$fullname = $_POST['fullname'];
$age = $_POST['age'];
$religion = $_POST['religion'];
$phone = $_POST['phone'];

$query = "INSERT INTO biodata_list(fullname,age,religion,phone)
VALUES('$fullname','$age','$religion','$phone')";

if($conn->query($query)){
echo "<script>alert('Data Saved Successfully');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Matrimonial Form</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Matrimonial Registration</h2>

<a href="view.php">Show All Biodata</a>

<form method="POST" onsubmit="return formCheck()">

<label>Name</label>
<input type="text" id="fullname" name="fullname">

<span id="nameError" class="error">Name required</span>

<label>Age</label>
<input type="number" id="age" name="age">

<span id="ageError" class="error">Age must be 18+</span>

<label>Religion</label>

<select id="religion" name="religion">
<option value="">Choose Religion</option>
<option value="Islam">Islam</option>
<option value="Hindu">Hindu</option>
<option value="Christian">Christian</option>
<option value="Buddhist">Buddhist</option>
</select>

<span id="religionError" class="error">Select religion</span>

<label>Phone</label>
<input type="text" id="phone" name="phone">

<span id="phoneError" class="error">Enter valid number</span>

<button name="submit">Submit</button>

</form>

</div>

<script src="validation.js"></script>

</body>
</html>