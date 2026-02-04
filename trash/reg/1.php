<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

        if(isset($_GET['status'])){
            if($_GET['status'] == "error"){
                echo "<p style='color:red'>Уже зарегистрированы</p>";
            }
        }
    ?>

    
    <form method="POST" action="main.php">
        <input type="text" name="name" id="">
        <input type="password" name="password">
        <input type="submit">
    </form>

        
</body>
</html>