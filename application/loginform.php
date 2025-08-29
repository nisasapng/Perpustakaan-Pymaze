<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Form</title>
    <link href="../image/favicon.ico" rel="icon">
    <link rel="stylesheet" href="loginstyle.css" />
  </head>

  <body>
    <header>
      <a href="../index.html"><h2 class="logo">
        <img src="image/1.png" alt="logo" style="width:50px;height:50px;">
      </h2></a>
      <nav class="navigation">
        <button class="btnlogin-popup">Login</button>
      </nav>
    </header>

    <section class="hero" id="home">
      <main class="content">
        <h1>Menu <span>Login</span></h1>
        <div>
          <p>
            SELAMAT DATANG DI PERPUSTAKAAN<span> PyMaze </span> SILAHKAN
            LOGIN!!!
          </p>
        </div>
      </main>
    </section>

    <div class="wrapper">
      <span class="icon-close"><ion-icon name="close"></ion-icon></span>

      <div class="form-box login">
        <h2>Login</h2>
        <form action="proses_login.php" method="POST">
          <div class="input-box">
            <span class="icon"><ion-icon name="mail"></ion-icon></span>
            <input type="text" name="username" id="username"required placeholder="Username"/>
            <label>Username</label>
            <span class="error" id="usernameError"></span>
          </div>
          <div class="input-box">
            <span class="icon"><ion-icon name="lock"></ion-icon></span>
            <input type="password" name="password" id="password" required placeholder="Password"/>
            <label>Password</label>
            <span class="error" id="passwordError"></span>
          </div>
          <div class="remember-forgot">
            <label><input type="checkbox" />Remember me</label>
            <a href="#">Forgot Password?</a>
          </div>
          <button type="submit" class="btn" onclick="validateForm()">Login</button>
          <div class="login-regiter">
            <p>
              Don't have an account?
              <a href="#" class="register-link">Register</a>
            </p>
          </div>
        </form>
      </div>

      <div class="form-box register">
        <h2>Registration</h2>
        <form action="#">
          <div class="input-box">
            <span class="icon"><ion-icon name="person"></ion-icon></span>
            <input type="text" required />
            <label>Username</label>
          </div>
          <div class="input-box">
            <span class="icon"><ion-icon name="mail"></ion-icon></span>
            <input type="email" required />
            <label>Email</label>
          </div>
          <div class="input-box">
            <span class="icon"><ion-icon name="lock"></ion-icon></span>
            <input type="password" required />
            <label>Password</label>
          </div>
          <div class="remember-forgot">
            <label
              ><input type="checkbox" />I agree to the term & conditions</label
            >
          </div>
          <button type="submit" class="btn">Register</button>
          <div class="login-regiter">
            <p>
              Already have an account?
              <a href="#" class="login-link">Login</a>
            </p>
          </div>
        </form>
      </div>
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.querySelector('.wrapper');
      
        wrapper.classList.add('active-popup');
      });
      </script>
<script>
  function validateForm() {
    var username = document.getElementById('username').value;
    var password = document.getElementById('password').value;

    document.getElementById('usernameError').textContent = '';
    document.getElementById('passwordError').textContent = '';

    if (username === '') {
      document.getElementById('username').setCustomValidity('Tolong lengkapi username atau password');
      return false;
    }

    if (password === '') {
      document.getElementById('password').setCustomValidity('Tolong lengkapi username atau password');
      return false;
    }
    
    if ((username === 'user' && password === 'user') || (username === 'admin' && password === 'admin')) {
      return true;
    } else 
      document.getElementById('username').setCustomValidity('Username atau Password salah!');
      document.getElementById('password').setCustomValidity('Username atau Password salah!');
      return false;

  }
</script>

    <script src="loginscript.js"></script>
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
  </body>
</html>
