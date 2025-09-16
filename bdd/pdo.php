<?php

try{
    $user = 'root';
    $passw = '';
    $bdd = new PDO("mysql:host=localhost;dbname=ATC_services", $user, $passw);

}catch(PDOException $e){

    print "erreur! :" .$e->getMessage()."<br>";
    die();
}
?>