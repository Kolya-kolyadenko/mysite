<?php




$login = $_POST["login"];
$password = $_POST["password"];
// echo $login." ".$password;

$user="root";
$pass="";
$db="steam";

$db= new mysqli('localhost',$user,$pass,$db);

$result = $db->query("SELECT*FROM`users`");

// echo 'good';
$log_true=false;
$user_id=0;
$pass_test="пароль неверный";
foreach($result as $row){
        // echo $row['login'];
       if ($row['login']==$login) {
        $log_true=true;
        $user_id=$row['id'];
            if($row['password']==$password){
                $pass_test='{"test": "true","userID":'.$row['id'].',"userGames":['.$row['games'].']}';
            }
        break;
       }
}
if ($log_true) {
    echo $pass_test;
}else{
    echo "Пользоваьтель не найден!";
}


    // echo "Trulyalaaaaa";



?>