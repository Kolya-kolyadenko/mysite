<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <link rel="stylesheet" href="../../css/reg.css">
</head>
<body>
     <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary_my">
            <div class="container-fluid">
              <img src="https://community.fastly.steamstatic.com/public/shared/images/header/logo_steam.svg?t=962016" alt="">
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                 
                  <li class="nav-item dropdown current">
                    <a class="nav-link dropdown-toggle current_page_my" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Магазин
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#">Главная</a></li>
                      <li><a class="dropdown-item" href="#">Рекомендации</a></li>
                      <li><a class="dropdown-item" href="#">Список желаемого</a></li>
                      <li><a class="dropdown-item" href="#">...</a></li>
                      <li><a class="dropdown-item" href="#">...</a></li>
                      <li><a class="dropdown-item" href="#">...</a></li>
                    </ul>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Сообщество
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#">Главное</a></li>
                      <li><a class="dropdown-item" href="#">Обсуждения</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item" href="#">Мастерская</a></li>
                      <li><a class="dropdown-item" href="#">Торговая площажка</a></li>
                      <li><a class="dropdown-item" href="#">Трансляции</a></li>
                    </ul>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">Информация</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">Поддержка</a>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
    </header> 
    
    <main>
        <h2>Вход</h2>

        <?php

            if(isset($_GET['status'])){
                echo '
                <form method="post" action="../../api/reg.php" class="reg">
                    <label class="upper">
                        Войдите, используя имя аккаунта
                    </label>
                    <input class="error" type="text" name="login">
                    
                    <label class="upper">Пароль</label>
                    <input class="error" type="password" name="password">
                    <br>
                    <label>
                        <div id="check"></div>
                        Запомнить меня
                    </label>
                    <button>Войти</button>
                    <p class="error_text">Пожалуйста, проверьте свой пароль и имя аккаунта и попробуйте снова.</p>
                </form>
                ';
            }
            else{
                echo '
                <form method="post" action="main.php" class="reg">
                    <label class="upper">
                        Войдите, используя имя аккаунта
                    </label>
                    <input type="text" name="login">
                    
                    <label class="upper">Пароль</label>
                    <input type="password" name="password">
                    <br>
                    <label>
                        <div id="check"></div>
                        Запомнить меня
                    </label>
                    <button>Войти</button>
                </form>
                ';
            }
        ?>
    </main>

    <script>

        let check = document.getElementById("check");

        check.addEventListener('click', on);

        function on(){
            check.style.background = "url('check2.svg')";
            check.removeEventListener('click', on);
            check.addEventListener('click', off);
        }

        function off(){
            check.style.background = "none";
            check.removeEventListener('click', off);
            check.addEventListener('click', on);
        }

    </script>

    <footer>
  
  
  <div class="futer">
    <hr> 
    <div id="footer_img"> 
      <div><img src="https://store.fastly.steamstatic.com/public/images/footerLogo_valve_new.png" alt=""></div>
      <div><img src="https://store.fastly.steamstatic.com/public/images/v6/logo_steam_footer.png" alt=""></div>
    </div>

    <div class="clear"></div>
    <p>
      © 2025 Valve Corporation. Все права сохранены. Все торговые марки являются собственностью соответствующих владельцев в США и других странах.
      НДС включён во все цены, где он применим.   <a href="#" style="text-decoration: none;">Политика конфиденциальности</a>   |   <a href="#" style="text-decoration: none;">Правовая информация</a>   |  <a href="#" style="text-decoration: none;">Соглашение подписчика Steam</a>   |   <a href="#" style="text-decoration: none;">Возвраты</a>   |   <a href="#" style="text-decoration: none;">Файлы cookie</a>
    <hr>
    <p>
    <a href="#" style="text-decoration: none;">О Valve</a>  |  <a href="#" style="text-decoration: none;">Вакансии</a>  |  <a href="#" style="text-decoration: none;">Steamworks</a>  |  <a href="#" style="text-decoration: none;">Дистрибуция Steam</a>  |  <a href="#" style="text-decoration: none;">Служба поддержки</a>  |  <a href="#" style="text-decoration: none;">Подарочные карты</a>  |  <a href="#" style="text-decoration: none;">Facebook: Steam</a>  |  <a href="#" style="text-decoration: none;">X: @Steam</a>  |  <a href="#" style="text-decoration: none;">Bluesky: Steampowered</a>
    </p>
  </div>  
</footer>
</body>
</html>