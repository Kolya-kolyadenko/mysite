function Onegame() {
    console.log("Страница прогрузилась");

    test='{"gamesinfo":[{"name":"Dota 2","info":"Ежедневно миллионы игроков по всему миру сражаются от лица одного из более сотни героев Dota 2, и даже после тысячи часов в ней есть чему научиться. Благодаря регулярным обновлениям игра живёт своей жизнью: геймплей, возможности и герои постоянно преображаются.","img":"http://localhost/mysite/img/game/dota_2.jpg","img_1":"http://localhost/mysite/img/game/dota_2_1.jpg","img_2":"http://localhost/mysite/img/game/dota_2_2.jpg","img_3":"http://localhost/mysite/img/game/dota_2_3.jpg","img_4":"http://localhost/mysite/img/game/dota_2_4.jpg","img_5":"http://localhost/mysite/img/game/dota_2_5.jpg","price":"Бесплатно","feedback":"В основном положительные","devel":"Valve","date":"9 июл. 2013 г."}]}'
generateGames(test)
}





function generateGames(allGames) {
    allGames=JSON.parse(allGames);
    console.log(allGames);
    let gamesBlock=document.querySelector("main")
    for(let elem of allGames.gamesinfo){
        gamesBlock.innerHTML+=`
        <div class="flex space-btw" id="name">
            
            
            <h1>${elem.name}</h1>

           
            <button>Центр сообщества</button>
        </div>

        <section id="opisanie" class="flex">
            <div>
                <div id="main_img">
                   
                    <img class="glav_img" src="${elem.img_1}" alt="">
                   
                </div>

                <div id="img" class="space-btw">
                    <img src="${elem.img_1}" alt="">
                    <img src="${elem.img_2}" alt="">
                    <img src="${elem.img_3}" alt="">
                    <img src="${elem.img_4}" alt="">
                    <img src="${elem.img_5}" alt="">

                </div>
            </div>

            <div id="info">
                <img src="${elem.img}" alt="">
                <p>${elem.info}</p>
               
                <p class="obz" id="ned"> Недавние обзоры: <span>${elem.feedback}</span>  (26 345)</p>
                <p class="obz">Обзоры (русский) <span>${elem.feedback}</span>  (85 431)</p>

                <p class="obz" id="date">  Дата выхода: <span>16 фев. 2017 г.</span></p>
    
                <p class="obz"> Разработчик: <span>${elem.devel}</span></p>
                <p class="obz"> Издатель: <span> ${elem.devel}</span></p>
            
                <p id="pop">Поулярные метки</p>
                <div>
                    <a href="#">Охота</a>
                    <a  href="#">Открытый мир</a>
                    <a  href="#">Для нескольких игроков</a>
                    <a  href="#">+</a>
                </div>
            </div>
        </section>
        
        <section class="flex" id="buy">
            <div id="dengi">

                <div id="collection">Посмотреть все игры из коллекции ${elem.name} в Steam</div>
                <div id="izdanie" class="flex">
                    <h3>Издания</h3>
                    <button class="simplebut">Сравнить Издания</button>
                </div>

                <div id="kupit" class="flex">
                    <div class="flex">
                        <h2>${elem.name}</h2>
                        <img src="../img/icons/win_icon.png" alt=""> 
                    </div>
                     <button>${elem.price}</button>
                </div>

                
            </div>

            <div>

            </div>
        </section>
        `
    
    } 
}