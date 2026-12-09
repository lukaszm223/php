<?php
$conn = mysqli_connect('localhost','root','','portalzgloszen');
    $wynik = mysqli_query($conn, "SELECT (id, imie, nazwisko) FROM 'personel' ");
echo "<table border='1' cellpadding='5'>";
echo "<tr>
    <th>ID</th>
    <th>Imie</th>
    <th>Nazwisko</th>
    <th>Status</th>
</tr>";

while($wiersz = mysqli_fetch_assoc($wynik)) {
    echo "<tr>";
    echo "<td>".$wiersz['ID']."</td>";
    echo "<td>".$wiersz['Imie']."</td>";
    echo "<td>".$wiersz['Nazwisko']."</td>";
    echo "<td>".$wiersz['Status']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
