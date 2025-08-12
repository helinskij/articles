<?php
    $host="localhost";
    $user="root";
    $pass="";
    $database="projekt";

    $connection=@mysqli_connect($host,$user,$pass,$database);

    if(!$connection){
        echo "Bład łączenia";

    }
?>