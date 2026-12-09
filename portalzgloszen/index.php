<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>
    <main>
        <section class="lewy">
            <h2>Personel</h2>
            <form method="post">
                <input type="radio" name="status" id="policjant" value="policjant" checked>
                <label for="policjant">Policjant</label>
                <input type="radio" name="status" id="ratownik" value="ratownik">
                <label for="ratownik">Ratownik</label>
                <button type="submit">Pokaż</button>
            </form>
            <?php
            $conn = mysqli_connect('localhost', 'root', '', 'portalzgloszen');
            $status = 'policjant';
                if (isset($_POST['status']) && $_POST['status'] === 'ratownik') {
                    $status = 'ratownik';
            }
            echo "<h3>Wybrano opcję: $status</h3>";
                $wynik = mysqli_query($conn, "SELECT id, imie, nazwisko FROM personel WHERE status = '$status'");
            echo "<table>";
            echo "<tr><th>Id</th><th>Imię</th><th>Nazwisko</th></tr>";
                while ($wiersz = mysqli_fetch_array($wynik)) {
                    echo"<tr>
                            <td>$wiersz[0]</td>
                            <td>$wiersz[1]</td>
                            <td>$wiersz[2]</td>
                        </tr>";
            }
            echo "</table>";
                mysqli_close($conn);
            ?>
        </section> 
        <section class="prawy">
            <h2>Nowe zgłoszenie</h2>
            <ol>
            <?php
            $conn = mysqli_connect('localhost', 'root', '', 'portalzgloszen');
            $wynik = mysqli_query($conn, "SELECT id, nazwisko FROM personel WHERE id NOT IN (SELECT id_personel FROM rejestr)");
            while ($wiersz = mysqli_fetch_array($wynik)) {
                echo "<li>$wiersz[0] $wiersz[1]</li>";
            }
            mysqli_close($conn);
            ?>
            </ol>
            <form action="" method="POST">
                <label for="">
                    <input type="number" placeholder="Wybierz id osoby z listy">
                </label>
                <button>Dodaj zgłoszenie</button>
            </form>
        </section> 
    </main>
    <footer>
        <p>Stronę wykonał: 00000000</p>
    </footer>

</body>
</html>