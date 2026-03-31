<?php
try{
$con=new PDO("mysql:host=localhost;dbname=biblio;port=3308","root","");
// echo "connection réussite";
}catch(PDOException $e){
    echo "erreur de connxetion".$e->getMessage();
}    


?> 