<?php
if(!isset($_POST["email"]) || !isset($_POST["password"]) || empty($_POST["email"]) || empty($_POST["password"])){
header('Location: ../view/login.php');
exit;
}

$email=$_POST["email"];
$password=$_POST["password"];
require '../model/dbConnection.php';
$sql="select * from utilisateurs where email=:email and password=:password";
$stmt=$con->prepare($sql);
$stmt->execute(["email"=>$email,"password"=>$password]);
$stmt->setFetchMode(PDO::FETCH_ASSOC);
if(!($row=$stmt->fetch())){
header('Location: ../view/login.php');
exit;
}
session_start();
$_SESSION['id_user']=$row['id_user'];
if($row['role']=='admin'){
header('Location: ../view/admin.php');
exit;
}else if($row['role']=='user'){
header('Location: ../view/user.php');
exit;
}
?>

