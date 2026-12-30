<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="icon" href="media/logos/7xtrade-logo-1.png" type="image/x-icon">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;0,1000;1,300;1,400;1,500;1,600;1,700;1,800;1,900;1,1000&amp;display=swap" rel="stylesheet">

  <!-- Stylesheets -->
  <link href="assets/css/font-awesome-all.css" rel="stylesheet">
  <link href="assets/css/flaticon.css" rel="stylesheet">
  <link href="assets/css/owl.css" rel="stylesheet">
  <link href="assets/css/bootstrap.css" rel="stylesheet">
  <link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
  <link href="assets/css/animate.css" rel="stylesheet">
  <link href="assets/css/nice-select.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/responsive.css" rel="stylesheet">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"><!-- Choices.js CSS -->



  <style>
    body {
      margin-top: 0px !important;
      overflow-x: hidden;
    }
    a {
      color: #e35728;
    }
    a:hover {
      color: #147875;
    }


    @media (min-width:992px) {
      .fixed-left-column {
        position: fixed;
        top: 0;
        left: 0;
        width: 58.333333%;
        height: 100vh;
        background: #fff2ed;
        overflow-x: hidden;
        z-index: 1;
      }

      .right-form-section {
        margin-left: 58.333333%;
      }
    }

    @media (min-width:765px) and (max-width:990px) {
      .fixed-left-column {
        position: fixed;
        top: 0;
        left: 0;
        width: 50%;
        height: 100vh;
        background: #fff2ed;
        overflow-x: hidden;
        z-index: 1;
      }

      .right-form-section {
        margin-left: 50%;
      }

    }



    .form-logo-container {
      width: 80px;
      height: 80px;
      background-color: var(--v-white);
      box-shadow: 0px 3px 6px #00000029;
      border-radius: 40px;
      display: flex;
      justify-content: space-around;
      align-items: center;
      margin-bottom: 16px;
    }



    .form-floating-custom {
      position: relative;
      margin-top: 1rem;
    }

    .form-floating-custom input {
      width: 100%;
      border: none;
      padding: 1.7rem 1rem 0.6rem 1rem;
      background-color: #f5f5f5;
      font-size: 14px;
      font-weight: 300;
      border-radius: 10px;
      outline: none;
      box-shadow: none !important;
    }


    .form-floating-custom label {
      position: absolute;
      top: 1.15rem;
      left: 1rem;
      right: 1rem;
      color: #aaa;
      font-size: 14px;
      font-weight: 300;
      pointer-events: none;
      transition: 0.3s ease all;
    }

    .form-floating-custom label span {
      color: #e35728;
    }
    
    .form-floating-custom input:focus {
      border-bottom-left-radius: 0px;
      border-bottom-right-radius: 0px;
      background-color: #f5f5f5;
    }
    .form-floating-custom input:focus + label,
    .form-floating-custom input:not(:placeholder-shown) + label {
      top: 0.5rem;
      left: 1rem;
      font-size: 0.75rem;
      color: #e35728;
    }
    .form-floating-custom .select-label {
      top: 0.5rem;
      left: 1rem;
      font-size: 0.75rem;
      color: #e35728;
    }

    .form-floating-custom .underline {
      position: absolute;
      bottom: 0;
      left: 0;
      height: 2px;
      width: 0;
      background-color: #e35728;
      transition: width 0.4s ease;
    }
    .form-floating-custom input:focus ~ .underline {
      width: 100%;
    }

    .eye-icon {
      font-size: 16px;
      z-index: 2;
    }

    .btn-create-account {
      background-color: #e35728;
      color: #fff;
      font-size: 16px;
      font-weight: 400;
      padding: 15px 0;
      border-radius: 100px;
    }







  </style>
</head>
<body>
  <div class="row">
    <div class="col-lg-7 col-md-6 fixed-left-column d-none d-lg-block d-md-block">
      <div class="d-flex align-items-center justify-content-center" style="height: 100vh;">
        <img src="media/images/register/reister-bg-7x.png" class="my-auto">
      </div>
    </div>
    <div class="col-lg-5 col-md-6 px-5 right-form-section">
      <div class="container mt-4">
        <div class="d-flex justify-content-center">
          <div class="form-logo-container">
            <img src="media/logos/7xtrade-logo-1.png" width="50%">
          </div>
        </div>
        <center>
          <h3 class="mb-4" style="color: #000;">Login To Your <span style="color: #e35728;">Account</span></h3>
        </center>
        <form>

         
          <div class="form-floating-custom">
            <input type="email" id="email" name="email" class="form-control" placeholder=" " autocomplete="off"/>
            <label for="email">Email <span>*</span></label>
            <div class="underline"></div>
          </div>
          <p class="error-msg" id="error-email" style="color: red; font-size: 13px;padding-left: 3px;"></p>


          <div class="form-floating-custom position-relative">
            <input type="password" id="password" name="password" class="form-control pe-5" placeholder=" " autocomplete="off"/>
            <label for="password">Password <span>*</span></label>
            <i id="togglePassword" class="fa fa-eye-slash eye-icon" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999;"></i>
            <div class="underline"></div>
          </div>
          <p class="error-msg" id="error-password" style="color: red; font-size: 13px;padding-left: 3px;"></p>


          <div class="buttons-container mt-4 mb-5">
            <div>
              <center>
                <button class="btn-create-account w-100 text-uppercase">Login</button>
              </center>
            </div>
            <div style="font-size: 15px;" class="mt-3">
              <center>
                <span><a href="register.php"><u>Create Account</u></a></span>
              </center>
            </div>
          </div>




        </form>
      </div>
    </div>

  

  <script>



    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    togglePassword.addEventListener("click", function () {
      const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
      passwordInput.setAttribute("type", type);
      this.classList.toggle("fa-eye");
      this.classList.toggle("fa-eye-slash");
    });






    const form = document.querySelector("form");
    const errorMsgs = document.querySelectorAll(".error-msg");

    function clearErrors() {
      errorMsgs.forEach(msg => msg.textContent = "");
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      clearErrors();

      let isValid = true;

      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();

      if (!email) {
        document.getElementById("error-email").textContent = "Email is required.";
        isValid = false;
      } else if (!/\S+@\S+\.\S+/.test(email)) {
        document.getElementById("error-email").textContent = "Enter a valid email.";
        isValid = false;
      }

      if (!password) {
        document.getElementById("error-password").textContent = "Password is required.";
        isValid = false;
      }
    });


</script>




</body>
</html>
