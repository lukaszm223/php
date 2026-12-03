<?php
$conn = mysqli_connct('localhost','root','','zgloszenia');
if(radio){
    $sql = "SELECT (id, imie, nazwisko) FROM 'personel' WHERE status = 'policjant'";
    echo "Wybrano policjant";
    } else {
    $sql = "SELECT (id, imie, nazwisko) FROM 'personel' WHERE status = 'ratownik'";
    echo "Wybrano ratownik";
    };