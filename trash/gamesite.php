<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/game.css">
</head>
<body>
    <header>

    </header>
    <main>
        <div class="flex space-btw" id="name">
            <?php
            $bd=new mysqli('localhost', 'root', '','steam');
            $game= "dota 2";
            if(isset($_GET['game'])){
                $game = $_GET['game'];
            }
            echo  '<h1>' .$game. '</h1>';

            $resolve=$bd->prepare('SELECT * FROM `game` WHERE name=?');
            $resolve->bind_param('s',$game);

            $resolve->execute();
            $result=$resolve->get_result();
            $result=mysqli_fetch_array($result);
           
            ?>
            <button>Центр сообщества</button>
        </div>

        <section id="opisanie" class="flex">
            <div id="media">
                <div>
                    <?php
                        echo ' <video  src="video/'.$game.'.mp4" loop controls autoplay muted></video>';
                    ?>   
                   
                </div>

                <div id="img" class="space-btw">
                     <?php
                     for ($i=1; $i <= 5 ; $i++) { 
                         echo '<img src="img/dota 2_'.$i.'.jpg" alt=""> ';
                     }
                       
                    ?>   
                    
                  
                </div>
            </div>

            <div id="info">
                 <?php
                    echo ' <img src="img/'.$game.'.jpg" alt="">';
                    echo '<p>'.$result["opisanie"].'</p>';
                 ?>
               
                <p class="obz" id="ned"> Недавние обзоры: <span>Очень положительные</span>  (26 345)</p>
                <p class="obz">Обзоры (русский) <span>Крайне положительные</span>  (85 431)</p>

                <p class="obz" id="date">  Дата выхода: <span>24 фев. 2017 г.</span></p>
    
                <p class="obz"> Разработчик: <span>Team Cherry</span></p>
                <p class="obz"> Издатель: <span> Team Cherry</span></p>
            
                <p id="pop">Поулярные метки</p>
                <div>
                    <a href="#">Хоррор</a>
                    <a  href="#">Кооператив</a>
                    <a  href="#">Для нескольких игроков</a>
                    <a  href="#">+</a>
                </div>
            </div>
        </section>
        
        <section class="flex" id="buy">
            <div id="dengi">

                <div id="collection">Посмотреть все игры из коллекции klei в Steam</div>
                <div id="izdanie" class="flex">
                    <h3>Издания</h3>
                    <button class="simplebut">Сравнить Издания</button>
                </div>

                <div id="kupit" class="flex">
                    <div class="flex">
                        <h2>Купить Hollow Knight</h2>
                        <img src="../img/icons/win_icon.png" alt=""> 
                    </div>
                     <button>15986</button>
                </div>

                <div class="kupitDelux">
                    <div class="flex">
                        <h2>Купить Hollow Knight</h2>
                        <img src="../img/icons/win_icon.png" alt=""> 
                    </div>
                    <p> <span class="green">Включенные товары (5):</span> Dying Light: The Beast, Dying Light: The Beast - Castor Woods Prepper Bundle, Dying Light: The Beast - Castor Woods Tourist Map, Dying Light</p>
                    
                    <div id="package" class="flex">
                        <img src="../img/game/dota 2_1.jpg" alt="">
                        <img src="../img/game/dota 2_2.jpg" alt="">
                        <img src="../img/game/dota 2_3.jpg" alt="">
                        <img src="../img/game/dota 2_4.jpg" alt="">
                        <img src="../img/game/dota 2_5.jpg" alt="">
                    </div>  
                    <div class="nabor">
                        <button>Информация о наборе</button>
                        <div class="button_3">
                            <div class="b1">-20%</div>
                            <div class="b2"><span>Цена для вас:</span> <br> 874387</div>
                            <div class="b3">В корзину</div>
                        </div>
                    </div>               
                </div>

            </div>

            <div>

            </div>
        </section>
    </main>




</body>
</html>

