<?php

$clientPage = $_POST["page"];
// echo $clientgamesId;

$user="root";
$pass="";
$db="steam";

$db= new mysqli('localhost',$user,$pass,$db);
$result = $db->query("SELECT*FROM`games`");

$jsonResult='{';


foreach($result as $row){
            $jsonResult=$jsonResult.'"'.$row['id'].'":'.$row['info'].",";
}
$jsonResult=substr($jsonResult, 0, -1);
$jsonResult=$jsonResult."}";
echo $jsonResult;
?>