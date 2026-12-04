
document.getElementById('loginForm').addEventListener('submit', function(event) {



    let email = document.getElementById('email').value;
    let password = document.getElementById('password').value;

    let message = document.getElementById('resetSuccess');


    message.style.display = 'block';
    message.style.color = '#8a1212';
    message.style.fontFamily = 'Times New Roman';
    message.style.fontSize = '20px';
    message.style.fontWeight = 'bold';
    message.style.textAlign = 'center';
    message.style.marginTop = '10px';
    message.style.padding = '10px';


  if (!email.includes('@') || !email.includes('.')) {
      event.preventDefault();
      message.innerHTML = "Please enter a valid email address.";

        return;
    }


  if (password.length < 8) {
      event.preventDefault();
        message.innerHTML = "Password must be at least 8 characters long.";
        return;
    }

    message.style.color = 'green';
    message.innerHTML = "Login validation successful!";

    setTimeout(function() {
        message.style.display = 'none';
    }, 3000);

});



document.getElementById('resetBtn').addEventListener('click', function() {

    let message = document.getElementById('resetSuccess');

    message.style.display = 'block';
    message.style.color = '#8a1212';
    message.style.fontFamily = 'Times New Roman';
    message.style.fontSize = '20px';
    message.style.fontWeight = 'bold';
    message.style.textAlign = 'center';
    message.style.marginTop = '10px';
    message.style.padding = '10px';

    message.innerHTML = "Form has been reset successfully!";

    setTimeout(function() {
        message.style.display = 'none';
    }, 3000);

});
