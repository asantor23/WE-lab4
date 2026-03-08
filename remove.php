<?php

include 'db_connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM biodata_list WHERE id=$id";

if($conn->query($sql)){
header("Location:view.php");
}

?>