<?php

$conn = mysqli_connect('localhost', 'root', '', '1mysqli_examplev2');

$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$email = $_POST['email'];
$wiek = $_POST['wiek'];
$id_klasy = $_POST['id_klasy'];

$sql = "INSERT INTO uczniowie (imie, nazwisko, email, wiek, id_klasy) VALUES ('$imie', '$nazwisko', '$email', '$wiek', '$id_klasy')";

$result = mysqli_query($conn, $sql);
header('Location: index.php')
?>