<?php


$user="root";
$pass="";
$db="web";

$db= new mysqli('localhost',$users,$pass,$db);

$id = (int)$_POST["id"];
$login = $_POST["login"];
$password = $_POST["password"];
$email = (int)$_POST["email"];

$db->query("INSERT INTO `users` VALUES ('$id','$login','$password','$email')");

echo $id," ",$login," ",$password," ",$email," Занесен";

?>