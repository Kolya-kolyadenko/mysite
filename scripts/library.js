function testLibr() {
    console.log("Страница прогрузилась");
    console.log(localStorage.getItem("login"));
    if(localStorage.getItem("login")=='true'){
        console.log("Вы авторизованы")
        sendGamesId()
       
    }else{
        console.log("NOT авторизованы")
    }
}
function sendGamesId() {
   
   let params = new URLSearchParams(); 
   params.set('gamesId', localStorage.getItem('storageUserGames'));
   // params.set('gamesId', '112,111,114,113,115');

   fetch('http://localhost/mysite/api/gamesearch.php', {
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
   let gamesBlock=document.querySelector("main")
   for(elem of allGames.gamesinfo){
      gamesBlock.innerHTML+=`
         <div class="game">
            <div id="img"><img src='${elem.img}'></div>
          <a href="gamesite.html" id="igra"><span>${elem.name}</span></a>
          <div id="buttons">
            <a href="gamesite.html"><button id="shop">На страницу в магазине</button></a>
            <button>Центр сообщества</button>
            <button id="blue_button">Удалить</button>
          </div>
         </div> 
         `
   }
}


