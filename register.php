<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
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

    .custom-select-wrapper {
      position: relative;
    }

    .custom-select {
      width: 100%;
      padding: 1.7rem 1rem 0.6rem 1rem;
      background-color: #f5f5f5;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 300;
      cursor: pointer;
      border: none;
      outline: none;
    }

    .custom-options {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      max-height: 250px;
      background-color: #fff;
      border-radius: 0 0 10px 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
      z-index: 99;
      display: none;
      flex-direction: column;
      display: none;
      overflow: hidden;
    }

    .custom-options.active {
      display: flex;
    }
    #customOptions.custom-options {
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      padding: 10px 8px;
      padding-bottom: 0px;
    }

    .custom-select-search {
      width: 100%;
      padding: 10px !important;
      border: none;
      border-bottom: 1px solid #e35728 !important;
      outline: none;
      font-size: 13px;
      position: sticky;
      top: 0;
      background: white;
      z-index: 1;
      border-radius: 0px !important;
    }

    .custom-options-scroll {
      overflow-y: auto;
      height: 100%;
    }

    .custom-option {
      padding: 8px 10px;
      cursor: pointer;
      font-size: 13px;
    }

    .custom-option:hover {
      background-color: #eee;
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
    .btn-send-code {
      position: absolute;
      top: 0;
      right: 0;
      height: 100%;
      padding: 0 20px;
      font-size: 14px;
      border: none;
      border-top-right-radius: 10px;
      border-bottom-right-radius: 10px;
      background-color: #e35728;
      color: white;
      cursor: pointer;
      z-index: 2;
    }
    .btn-send-code:hover {
      background-color: #147875;      
    }
    .form-floating-custom input:focus ~ .btn-send-code {
      border-bottom-right-radius: 0px;
    }


    .eye-icon {
      font-size: 16px;
      z-index: 2;
    }


    .custom-radio-group {
      display: flex;
      flex-direction: row;
      gap: 20px;
      margin-top: 1rem;
      font-size: 14px;
    }

    .custom-checkbox-group {
      display: flex;
      flex-direction: column;
      font-size: 13px;
    }

    .custom-radio,
    .custom-checkbox {
      position: relative;
      padding-left: 30px;
      cursor: pointer;
      user-select: none;
      color: #333;
      line-height: 1.4;
    }

    .custom-checkbox {
      margin-top: 1rem;
    }

    .custom-radio input,
    .custom-checkbox input {
      position: absolute;
      opacity: 0;
      cursor: pointer;
    }

    .radio-mark,
    .checkmark {
      position: absolute;
      top: 0px;
      left: 0;
      height: 18px;
      width: 18px;
      background-color: #f5f5f5;
      border: 1px solid #ccc;
    }

    .radio-mark {
      border-radius: 50%;
    }

    .checkmark {
      border-radius: 4px;
    }

    .custom-radio input:checked ~ .radio-mark,
    .custom-checkbox input:checked ~ .checkmark {
      background-color: #e35728;
      border-color: #e35728;
    }

    .radio-mark::after,
    .checkmark::after {
      content: "";
      position: absolute;
      display: none;
    }

    .custom-radio input:checked ~ .radio-mark::after {
      display: block;
    }

    .custom-radio .radio-mark::after {
      top: 4px;
      left: 4px;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: white;
    }

    .custom-checkbox input:checked ~ .checkmark::after {
      display: block;
    }

    .custom-checkbox .checkmark::after {
      left: 5px;
      top: 1px;
      width: 5px;
      height: 10px;
      border: solid white;
      border-width: 0 2px 2px 0;
      transform: rotate(45deg);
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
          <h3 class="mb-4" style="color: #000;">Open Live <span style="color: #e35728;">Account</span></h3>
        </center>
        <form>

          <div class="form-floating-custom" id="customSelectWrapper">
            <div class="custom-select-wrapper">
              <div class="custom-select" id="customSelect">Select Country</div>
              <div class="custom-options" id="customOptions">
                <input type="text" class="custom-select-search" placeholder="Search..." id="searchInput" />
                <div class="custom-options-scroll" id="optionsContainer">
                  <div class="custom-option">Pakistan</div>
                  <div class="custom-option">India</div>
                  <div class="custom-option">Iran</div>
                  <div class="custom-option">Afghanistan</div>
                  <div class="custom-option">China</div>
                  <div class="custom-option">Iraq</div>
                </div>
              </div>

            </div>
            <label class="select-label">Country <span>*</span></label>
          </div>
          <p class="error-msg" id="error-country" style="color: red; font-size: 13px;padding-left: 3px;"></p>

          <div class="form-floating-custom">
            <input type="email" id="email" name="email" class="form-control" placeholder=" " autocomplete="off"/>
            <label for="email">Email <span>*</span></label>
            <div class="underline"></div>
          </div>
          <p class="error-msg" id="error-email" style="color: red; font-size: 13px;padding-left: 3px;"></p>


          <div class="form-floating-custom position-relative">
            <input type="text" id="emailCode" name="emailCode" class="form-control" placeholder=" " autocomplete="off" style="padding-right: 135px !important;" />
            <label for="emailCode">Email Verification Code <span>*</span></label>
            <div class="underline"></div>
            <button type="button" class="btn-send-code" id="sendCodeBtn">Send Code</button>
          </div>
          <p class="error-msg" id="error-code" style="color: red; font-size: 13px;padding-left: 3px;"></p>



          <div class="form-floating-custom position-relative">
            <input type="password" id="password" name="password" class="form-control pe-5" placeholder=" " autocomplete="off"/>
            <label for="password">Password <span>*</span></label>
            <i id="togglePassword" class="fa fa-eye-slash eye-icon" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999;"></i>
            <div class="underline"></div>
          </div>
          <p class="error-msg" id="error-password" style="color: red; font-size: 13px;padding-left: 3px;"></p>



          <div class="form-floating-custom">
            <input type="referred" id="text" name="referred" class="form-control" placeholder=" " autocomplete="off"/>
            <label for="referred">Referred By</label>
            <div class="underline"></div>
          </div>




          <div class="custom-radio-group">
            <label class="custom-radio">
              <input type="radio" name="i_c" value="individual" />
              <span class="radio-mark"></span>
              Individual
            </label>
            <label class="custom-radio">
              <input type="radio" name="i_c" value="company" />
              <span class="radio-mark"></span>
              Company
            </label>
          </div>
          <p class="error-msg" id="error-radio" style="color: red; font-size: 13px;padding-left: 3px;"></p>





          <div class="custom-checkbox-group">
            <label class="custom-checkbox">
              <input type="checkbox" />
              <span class="checkmark"></span>
              I am not a US resident
            </label>
            <p class="error-msg" id="error-checkbox1" style="color: red; font-size: 13px;padding-left: 3px;"></p>

            <label class="custom-checkbox">
              <input type="checkbox" />
              <span class="checkmark"></span>
              I agree to Vantage using my data for product/service information, offers, events, and application support. You can unsubscribe anytime. For details, see our <a href="privacy-policy.php">Privacy Policy</a>.
            </label>
            <p class="error-msg" id="error-checkbox2" style="color: red; font-size: 13px;padding-left: 3px;"></p>

          </div>


          <div class="buttons-container mt-4 mb-5">
            <div>
              <center>
                <button class="btn-create-account w-100 text-uppercase">Create Account</button>
              </center>
            </div>
            <div style="font-size: 15px;" class="mt-3">
              <center>
                <span><a href="login.php"><u>Login</u></a></span>
              </center>
            </div>
          </div>




        </form>
      </div>
    </div>

  

  <script>
    const customSelect = document.getElementById("customSelect");
    const customOptions = document.getElementById("customOptions");
    const options = customOptions.querySelectorAll(".custom-option");
    const wrapper = document.getElementById("customSelectWrapper");
    const searchInput = document.getElementById("searchInput");

    customSelect.addEventListener("click", () => {
      customOptions.classList.toggle("active");
      searchInput.value = "";
      filterOptions("");
      searchInput.focus();
    });

    options.forEach(option => {
      option.addEventListener("click", () => {
        customSelect.textContent = option.textContent;
        customOptions.classList.remove("active");
        wrapper.classList.add("filled");
      });
    });

    function filterOptions(search) {
      options.forEach(option => {
        const match = option.textContent.toLowerCase().includes(search.toLowerCase());
        option.style.display = match ? "block" : "none";
      });
    }

    searchInput.addEventListener("input", e => {
      filterOptions(e.target.value);
    });

    document.addEventListener("click", e => {
      if (!wrapper.contains(e.target)) {
        customOptions.classList.remove("active");
      }
    });






    document.getElementById("sendCodeBtn").addEventListener("click", function () {
      const email = document.getElementById("email").value;
      if (!email) {
        alert("Please enter your email first.");
      } else {
        // Placeholder for AJAX/validation
        alert("Verification code sent to " + email);
      }
    });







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
      const emailCode = document.getElementById("emailCode").value.trim();
      const password = document.getElementById("password").value.trim();
      const countrySelected = document.getElementById("customSelect").textContent !== "Select Country";
      const radios = document.querySelectorAll("input[name='i_c']");
      const checkbox1 = document.querySelectorAll(".custom-checkbox input")[0];
      const checkbox2 = document.querySelectorAll(".custom-checkbox input")[1];

      if (!countrySelected) {
        document.getElementById("error-country").textContent = "Please select a country.";
        isValid = false;
      }

      if (!email) {
        document.getElementById("error-email").textContent = "Email is required.";
        isValid = false;
      } else if (!/\S+@\S+\.\S+/.test(email)) {
        document.getElementById("error-email").textContent = "Enter a valid email.";
        isValid = false;
      }

      if (!emailCode) {
        document.getElementById("error-code").textContent = "Verification code is required.";
        isValid = false;
      }

      if (!password) {
        document.getElementById("error-password").textContent = "Password is required.";
        isValid = false;
      }

      const radioSelected = Array.from(radios).some(radio => radio.checked);
      if (!radioSelected) {
        document.getElementById("error-radio").textContent = "Please select an account type.";
        isValid = false;
      }

      if (!checkbox1.checked) {
        document.getElementById("error-checkbox1").textContent = "You must confirm you're not a US resident.";
        isValid = false;
      }

      if (!checkbox2.checked) {
        document.getElementById("error-checkbox2").textContent = "You must agree to the data usage policy.";
        isValid = false;
      }

      if (isValid) {
        // Form is valid, do submission logic here if needed
        // Since you don't want success message or alert, nothing goes here
      }
    });


</script>




</body>
</html>
