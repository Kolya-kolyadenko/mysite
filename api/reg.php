<?php


$user="root";
$pass="";
$db="steam";

$db= new mysqli('localhost',$user,$pass,$db);
$login = $_POST["login"];
$password = $_POST["password"];
$email = $_POST["email"];


// echo " ",$login," ",$password," ",$email," Занесен";

$result = $db->query("SELECT*FROM`users`");
$reg_true=true;
$max_id=10;
// echo print_r($result)

foreach ($result as $row){
    if ($row['id']>$max_id) {
        $max_id=$row['id'];
    }
    if ($row['login']==$login) {
        $reg_true=false;
        echo "Такой логин уже зарегестрирован!";
    break;
    }
    if ($row['email']==$email) {
        $reg_true=false;
        echo "Такой email уже зарегестрирован!";
    break;
    }
}
if ($reg_true) {
    $id=$max_id+1;
    $db->query("INSERT INTO `users` VALUES ('$id','$login','$password','$email','111,112')");
    // echo $id," ",$login," ",$password," ",$email," Занесен";
    echo "Регистрация успешна";
}

?>