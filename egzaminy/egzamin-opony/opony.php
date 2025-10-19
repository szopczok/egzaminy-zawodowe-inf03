<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPONY</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    
    <main id="glowny">

        <aside id="boczny">
            <?php 
            #header("Refresh: 10");
            $conn = mysqli_connect('localhost', 'root', '', 'opony');
            $sql1 = "SELECT * FROM `opony` ORDER BY 'cena' ASC LIMIT 0, 10";
            $wynik = mysqli_query($conn, $sql1);
            while ($row = mysqli_fetch_array($wynik)) {
                if ($row['sezon'] == 'letnia') {
                    $obrazek = 'lato.png';
                } 
                elseif ($row['sezon'] == 'zimowa') {
                    $obrazek = 'zima.png';
                } 
                else {
                    $obrazek = 'uniwer.png';
    }
                echo '<div class="Opona">';
                echo '<img src="' . $obrazek . ' " alt="Opona ' . $row['sezon'] . '">';
                echo '<h4>' . 'Opona: ' . $row['producent'] . ' ' . $row['model'] . '</h4>';
                echo '<h3>' . 'Cena: ' . $row['cena'] . '</h3>';
                echo '</div>';

            }
            mysqli_close($conn);
            ?>
            <a href="https://opona.pl"><p>więcej ofert</p></a>
        </aside>

        <section id="sekcjaPierwsza">

            <img src="opona.png" alt="Opona">
            <h2>Opona dnia</h2>
            <?php 

                $conn = mysqli_connect('localhost', 'root', '', 'opony');
                $sql2='SELECT producent, model, sezon, cena FROM `opony` WHERE nr_kat=9';
                $wynik = mysqli_query($conn, $sql2);
                while ($row1 = mysqli_fetch_array($wynik)) {
                    echo '<h2>' . $row1['producent'] . 'model ' . $row1['model'] . '</h2>';
                    echo '<h2>' . 'Sezon: ' . $row1['sezon'] . '</h2>';
                    echo '<h2>' . 'Tylko ' . $row1['cena'] . 'zł!' . '</h2>';
                }


            ?>

        </section>

        <section id="sekcjaDruga">
            <h2>Najnowsze zamowienie</h2>
            <?php 
            
            $conn = mysqli_connect('localhost', 'root', '', 'opony');
            
            $sql3='SELECT zamowienie.id_zam, zamowienie.ilosc, opony.model, opony.cena FROM `zamowienie` JOIN `opony` ON zamowienie.nr_kat = opony.nr_kat ORDER BY RAND() LIMIT 1';
            
            $wynik = mysqli_query($conn, $sql3);
            while ($row1 = mysqli_fetch_array($wynik)) {
                echo '<h2>' . $row1['id_zam'] . ' ' . $row1['ilosc'] . ' sztuki modelu ' . $row1['model'] . '</h2>';
                $wartosc = $row1['ilosc'] * $row1['cena'];
                echo '<h2>' . 'Wartość zamówienia ' . $wartosc . ' zł' . '</h2>';
            }

            ?>
        </section>

    </main>

    <footer id="stopka">
            <p>Stronę wykonał: Sigma</p>
    </footer>


</body>
</html>