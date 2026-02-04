function testGame() {
    console.log("Страница прогрузилась");
    console.log(localStorage.getItem("login"));
    
    if(localStorage.getItem("login")=='true'){
        console.log("Вы авторизованы")
        document.querySelector("body").style.backgroundColor="royalblue";
        document.querySelector(".allGame").innerHTML="Все игры";
    }else{
        console.log("NOT авторизованы")
        document.querySelector("body").style.backgroundColor="bisque";
        document.querySelector(".allGame").innerHTML="Вы не авторизованы";
    }
    sendGamesId()
}
function sendGamesId() {
   
   let params = new URLSearchParams();
   let page=1;
   params.set('page', page);

   fetch('http://localhost/Mainpage2/api/allgame.php', {
      method: 'POST',
      body: params
   }).then(
      response => {
         return response.text();
      }
   ).then(
      text => {
         console.log(text);
         generateGames(text)
      }
    );
}

function generateGames(allGames) {
   allGames=JSON.parse(allGames);
   console.log(allGames);
   let gamesBlock=document.querySelector(".allGame")
   if(localStorage.getItem("login")=='true'){
       for(key in allGames){
        gamesBlock.innerHTML+=`
            <div class="game">
            <span>Game ID:${key}</span>
            <h1>${allGames[key].name}</h1>
            <p>${allGames[key].info}</p>
            <input type="button" value="Купить" onclick="buyGame(${key})">
            </div>
            `
        }
   }else{
        for(key in allGames){
        gamesBlock.innerHTML+=`
            <div class="game">
            <span>Game ID:${key}</span>
            <h1>${allGames[key].name}</h1>
            <p>${allGames[key].info}</p>
            <a href="aut.html">
            <input type="button" value="Авторизоваться">
            </a>
            </div>
            `
        }
   }

}