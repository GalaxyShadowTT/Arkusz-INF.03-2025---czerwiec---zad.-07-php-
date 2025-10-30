<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biuro turystyczne</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="wczasy.html">Wczasy</a></li>
            <li><a href="wycieczki.html">Wycieczki</a></li>
            <li><a href="allinclusive.html">All inclusive</a></li>
        </ul>
    </nav>
    <main>

        <aside>
            <h3>Twój cel wyprawy</h3>
            <form action="index.php" method="post">
                <label for="miejsce-wycieczki" id="miejsce-wycieczki"></label>
                <select name="miejsce-wycieczki" id="miejsce-wycieczki">
                    <?php
                    $localhost = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "wyprawy";

                    $polaczenie = new mysqlii($localhost, $username, $password, $dbname);
                    
                    $zapytanie = "SELECT nazwa FROM miejsca ORDER BY nazwa ASC";
                    $wynik = $polaczenie->query($zapytanie);

                    while () 


                    $polaczenie->close()

                    ?>
                </select>

                <label for="dorosli">ile doroslych?</label>
                <input type="number" name="ile-doroslych" id="dorosli">

                <label for="dorosli">ile dzieci?</label>
                <input type="number" name="ile-dzieci" id="dzieci">

                <label for="termin">Termin</label>
                <input type="date" name="data" id="termin">

                <input type="submit" value="symulacja ceny">
            </form>
            <h4>Koszt Wycieczki</h4>
            <!-- efekt skrypt 2 -->
        </aside>

        <section>
            <h3>Wycieczki</h3>
            <!-- efekt skrypt 3 -->
        </section>
    </main>

    <footer>Autor: pesel</footer>
</body>
</html>