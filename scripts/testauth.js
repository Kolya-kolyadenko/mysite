 function testMain() {
    let mainNav=document.querySelector("#dinamic")
    console.log("Страница прогрузилась");
    console.log(localStorage.getItem("login"));
    if(localStorage.getItem("login")=='true'){
        console.log("Вы авторизованы")
        mainNav.innerHTML=`
        <span><a href="#">Игры</a></span><span><a href="pages/library.html">Библиотека</a></span>
     `
    //  mainNav.innerHTML=`Ути-пути`
    }else{
        console.log("NOT авторизованы")
        mainNav.innerHTML=`
        <span><a href="pages/auth.html">Войти</a></span><span><a href="pages/registration.html">Зарегистрироваться</a></span>
     `
    // mainNav.innerHTML+=`<li class="nav-item">пу-пу-пу</li>`
    }
    
    
}
function logTrue(){
    localStorage.setItem("login",true)
    console.log("Авторизовались");
    window.location.reload();
}
function logFalse(){
    localStorage.setItem("login",false)
    console.log("Вышли");
    window.location.reload();
}
 
 
 
 
 