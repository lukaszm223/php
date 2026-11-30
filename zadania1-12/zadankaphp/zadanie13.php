<?php
$conn = mysqli_connect('localhost', 'root', '', 'phppracticev2');

$id = $_POST['idwychowawca'];
$wychowawca = $_POST['wychowawca'];

$sql = "UPDATE wychowawca SELECT wychowawca = '$wychowawca' WHERE id = '$id' ";