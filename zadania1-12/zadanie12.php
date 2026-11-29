<?php

$conn = mysqli_connect('localhost', 'root', '', '1mysqli_examplev2');

$id_ucznia = $_POST['uczen'];
$przdmiot = $_POST['przedmiot'];
$ocena = $_POST['ocena'];
$data_wpisu = $_POST['data'];

$sql = "INSERT INTO oceny (id_ucznia, przedmiot, ocena, data_wpisu)"

?>