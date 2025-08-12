<?php
require('connect.php');

$query = "select * from artykuly inner join uzytkownicy on artykuly.id_uzyt = uzytkownicy.id_uzyt";
$result = mysqli_query($connection, $query);
        if($result)
        {
            while($row=mysqli_fetch_assoc($result)) 
            {
                $login = $row['login'];
                $tytul = $row['tytul'];
                $tresc = $row['tresc'];
                $data = $row['data'];

                echo "<div class='artykuly'><h4>Autor: $login, $data</h4>";
                echo "<h2>$tytul</h2>";
                echo "$tresc";
                echo "</div>";
            }
        }
?>