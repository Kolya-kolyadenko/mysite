<?php

$clientgamesId = $_POST["gamesId"];
// echo $clientgamesId;

$user="root";
$pass="";
$db="steam";

$db= new mysqli('localhost',$user,$pass,$db);


$result = $db->query("SELECT*FROM`games`");

// echo print_r($result);
// echo "\n";
$arrayGames = explode(",", $clientgamesId);

// for($i=0;$i<count($arrayGames);$i++){
//     echo $arrayGames[$i];
//     echo "\n";
// }
$jsonResult='{"gamesinfo":[';

foreach($result as $row){
    for($i=0;$i<count($arrayGames);$i++){
        if ($row['id']==$arrayGames[$i]) {
            // echo $arrayGames[$i];
            // echo " - совпал\n";
            // echo $row['info'];
            $jsonResult=$jsonResult.$row['info'].",";
        }
    }
}
$jsonResult=substr($jsonResult, 0, -1);
$jsonResult=$jsonResult."]}";
echo $jsonResult;
?>