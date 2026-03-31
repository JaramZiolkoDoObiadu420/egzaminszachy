<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOŁO SZACHOWE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <h2><i>Koło szachowe gambit piona</i></h2>
    </nav>
    <section id="lewo">
        <h4>Polecane linki</h4>
        <ul>
            <li><a href="kw1.png">kwerenda1</a></li>
            <li><a href="kw1.png">kwerenda2</a></li>
            <li><a href="kw1.png">kwerenda3</a></li>
            <li><a href="kw1.png">kwerenda4</a></li>
        </ul>
        <img src="logo.png" alt="Logo koła">
    </section>
    <section id="prawo">
        <h3>Najlepsi gracze naszego koła</h3>
        <table>
            <tr>
                <th>Pozycja</th>
                <th>Pseudonim</th>
                <th>Tytuł</th>
                <th>Ranking</th>
                <th>Klasa</th>
            </tr>
            <?php
                require_once "dbconnect.php";
                $conn = mysqli_connect($host, $user, $pass, $db) or die("Błąd połączenia!");
                $q = "SELECT pseudonim, tytul, ranking, klasa FROM `zawodnicy` WHERE ranking > 2787 ORDER BY ranking DESC;";
                $result = mysqli_query($conn, $q);
                $i=1;
                while ($row = mysqli_fetch_row($result))
                {
                    echo "<tr>";
                    echo "<td>".$i++."</td>";
                    echo "<td>$row[0]</td>";
                    echo "<td>$row[1]</td>";
                    echo "<td>$row[2]</td>";
                    echo "<td>$row[3]</td>";
                    echo "</tr>";
                }
            ?>
        </table>
        <form action="szachy.php" method="POST">
            <input type="submit" value="Losuj nową parę graczy" name="losuj" id="losuj">
        </form>
        <?php
        if(isset($_POST['losuj']))
        {
            $conn = mysqli_connect($host, $user, $pass, $db) or die("Błąd połączenia!");
            $q = "SELECT pseudonim, klasa FROM `zawodnicy` ORDER BY RAND() LIMIT 2;";
            $result = mysqli_query($conn, $q);
            while ($row = mysqli_fetch_row($result))
            {
                echo "<h4>$row[0] $row[1]</h4> ";
            }
        }
        ?>
        <p>Legenda: AM - Absolutny Mistrz, SM - Szkolny Mistrz, PM - Mistrz Poziomu, KM - Mistrz Klasowy</p>
    </section>
    <footer>
        <p>Stronę wykonał: 0000000000</p>
    </footer>
</body>
</html>