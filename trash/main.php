<?php

    $db = new mysqli('localhost', 'root', '', 'kolya');

    $name = "name_error";
    $password = "pass_error";
    if(isset($_POST['login']))
        $name = $_POST["login"];
    if(isset($_POST['password']))
        $password = $_POST["password"];

    $prov = $db->prepare("SELECT * FROM users WHERE name = ? ");
    $prov->bind_param("s",$name);
    $prov->execute();
    $res =  $prov->get_result();
    $result=mysqli_fetch_array($res);
    
    if( $result["password"] != $password) {
        echo '<meta http-equiv="refresh" content="0; url=http://localhost/kolya/vhod.php?status=error">';
    } 
    else{
        //////////////////////////////////////ПЕРЕКИДЫВАТЬ НА ОСНОВНУЮ СТРАНИЦУ
        echo '<meta http-equiv="refresh" content="0; url=http://localhost/kolya/vhod.php?status=ok">';
    }

 

   

?>