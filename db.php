<?php
 $host= "mysql-duvalts.alwaysdata.net";
    $user_name="duvalts_tchana";
    $password= "691843135.Ts";
    $db_name="duvalts_gestion";
    /*Créer la variable de connection appelée"conn"*/
    $conn= mysqli_connect($host,$user_name,$password,$db_name);
    if(!$conn){
        die("erreur de connection:".mysqli_connect_error());
    }

?>