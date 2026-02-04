function buyGame(gameId) {    
    // console.log(gameId);
    // console.log(localStorage.getItem("storageUserGames"));
    let arrayGames=localStorage.getItem("storageUserGames").split(',')
    // console.log(arrayGames);
    let gameNotArray=true;
    for (element of arrayGames) {
        if (Number(element)==gameId) {
            gameNotArray=false;
        }
    }
    if(gameNotArray){
        if(confirm("Вы готовы отдать Сто Тысяч Милиёнов?")){ gameAdd(gameId);}
        else{alert("Вы очень жадный.\nЭта игра не для вас.")}
    }
    else{
        alert("Такая Игра уже есть")
    }
}

function gameAdd(gameId) {
    
   let params = new URLSearchParams(); 
   params.set('gameId', gameId);
   params.set('userId', localStorage.getItem("storageUserID"));

   fetch('http://localhost/Mainpage2/api/bygame.php', {
      method: 'POST',
      body: params
   }).then(
      response => {
         return response.text();
      }
   ).then(
      text => {
        console.log(text);
        localStorage.setItem("storageUserGames",text)
        window.location.href = 'http://localhost/Mainpage2/pages/library.html';
      }
    );
}