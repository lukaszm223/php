<?php

$conn = mysqli_connect('localhost', 'root', '', 'phppracticev2');

$id = $_POST['ID'];

$sql = "DELETE FROM uczniowie WHERE id = $id";

$result = mysqli_query($conn, $sql);
header('Location: index.php');
?>