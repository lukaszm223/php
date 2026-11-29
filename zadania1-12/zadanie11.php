<?php

$conn = mysqli_connect('localhost', 'root', '', '1mysqli_examplev2');

$id= $_POST['ID'];
$email = $_POST['email'];

$sql = "UPDATE uczniowie SET email = '$email' WHERE id = '$id'";

$result = mysqli_query($conn, $sql);
header('Location: index.php');

?>