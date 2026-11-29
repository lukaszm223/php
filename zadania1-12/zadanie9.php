<?php

$conn = mysqli_connect('localhost', 'root', '', '1mysqli_examplev2');

$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$email = $_POST['email'];
$wiek = $_POST['wiek'];
$id_klasy = $_POST['id_klasy'];

$sql "SELECT '$imie', '$nazwisko', '$email', '$wiek', '$id_klasy' FROM uczniowie";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo "<p> imie: " . $row["imie"] . " - nazwisko: " . $row["nazwisko"] . " - email: " . $row["email"] . " - wiek: " . $row["wiek"] . " - id_klasy: " . $row["id_klasy"] . "</p>";
}

?>