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
            <form action="skrypt1.php" method="POST">
                <label for="Policjant">
                    <input name="policjant" id="policjant" type="radio" placeholder="policjant">
                </label>
                <label for="Ratownik">
                    <input type="radio" name="ratownik" id="ratownik" placeholder="ratownik">
                </label>
                <button>Pokaż</button>

            </form>
            <table>
                <tr>
                    <th>Id</th>
                    <th>Imie</th>
                    <th>Nazwisko</th>
                </tr>
                <tr>
                    <!--skrypt1-->
                </tr>
            </table>
        </section> 
        <section class="prawy">
            <h2>Nowe zgłoszenie</h2>
            <ol>
                <!--skrypt2-->
            </ol>
            <form action="" method="POST">
                <label for="">
                    <input type="" placeholder="Wybierz id osoby z listy:">
                </label>
                <label for="">
                    <input type="number">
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