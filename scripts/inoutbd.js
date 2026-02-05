function sendData(){
    let id = document.querySelector('input[name="id"]').value;
    let login = document.querySelector('input[name="login"]').value;
    let password = document.querySelector('input[name="password"]').value;
    let email = document.querySelector('input[name="email"]').value;

    let params = new URLSearchParams(); 
    params.set('id', id);
    params.set('name', login);
    params.set('surname', password);
    params.set('age', email);

    fetch('http://localhost/mysite/api/fetchserver.php', {
       method: 'POST',
       body: params
    }).then(
       response => {
          return response.text();
       }
    ).then(
       text => {
          alert( text);
       }
    );
 }


function myAccept() {
    let acceptDiv=document.querySelector("#acceptDiv")
    fetch('http://localhost/mysite/api/getindb.php').then(
               response => {
                  return response.text();
               }
            ).then(
               text => {
                acceptDiv.innerHTML = text;
               }
            );
    }