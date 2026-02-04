<?php
$gameIdAdd = $_POST["gameId"];
$userIdAdd = $_POST["userId"];

// echo $gameIdAdd." Добавленна игроку ".$userIdAdd;
$user="root";
$pass="";
$db="steam";

$db= new mysqli('localhost',$user,$pass,$db);


$result = $db->query("SELECT*FROM`users`");

$log_true=false;
$result_text="Error";

foreach($result as $row){
       if ($row['id']==$userIdAdd) {
        $log_true=true;
        $tempArray=$row['games'];
        $tempArray=explode(",", $tempArray);
        array_push($tempArray, $gameIdAdd);
        $tempArray=implode(",", $tempArray);
        $result_text=$tempArray;
        break;
       }
}
$result = $db->query("UPDATE users SET games = '$tempArray' WHERE id = '$userIdAdd'") ;

if ($log_true) {
    // echo "Такой логин есть его ID ", $user_id;
    echo $result_text;
}else{
    echo "Пользователь не найден!";
}



?>