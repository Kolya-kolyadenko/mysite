function logIn() {
    console.log(sessionStorage)
    let login = document.querySelector('input[name="login"]');
    let password = document.querySelector('input[name="password"]');

    let params = new URLSearchParams();
    params.set('login', login.value);
    params.set('password', password.value);

    login.value=""
    password.value="";
    fetch('http://localhost/mainpage2/api/auth.php', {
      method: 'POST',
      body: params
      }).then(
      response => {
      return response.text();
      }
    ).then(
      text =>  {
         alert("Авторизация успешна!");
         console.log(text);
         text=JSON.parse(text);
         if(text.test=="true"){
            localStorage.setItem("login",true)
            localStorage.setItem("storageUserID",text.userID)
            localStorage.setItem("storageUserGames",text.userGames)
            window.location.href = 'http://localhost/mainpage2/index.html';
         }
      }
    );


}