<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cenna Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('/images/bg.jpg') no-repeat center center/cover;
; 
        }
        .login-box {
            width: 380px;
            height:400px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            padding-bottom: 30px;
        }
        
        .logo-header {
            background-color: #246b45; 
            padding: 20px 20px;
            color: white;
        }
        .logo-text {
            font-size: 42px;
            font-weight: 700;
            margin: 0;
            line-height: 1;
        }
        .smile-curve {
            width: 100px;
            height: 8px;
            background-color: #f06c4e; 
            margin: 5px auto 0;
            border-radius: 50%;
            display: block;
        }
        .form-content p{
              margin: 15px 0;
            color: #aaa;
            font-size: 14px;
        }
        .otp {
    display: flex;      
    gap: 10px;      
    justify-content: center;
}
        .otp-box {
    width: 45px;        
    height: 45px;       
    background: #f1f1f1; 
    border: none;      
    border-radius: 10px;
    text-align: center;  
    font-size: 18px;
    font-weight: bold;
}
      .signup-text {
            font-size: 14px;
            color: #555;
        }
        .signup-text a {
            color: #f06c4e;
            text-decoration: none;
            font-weight: 600;
        }
          .btn-signin {
            width: 80%;
            padding: 12px;
            background-color: #f06c4e; 
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-signin:hover {
            background-color: #d85a3d;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="logo-header">
            <h1 class="logo-text">Cenna</h1>
            <span class="smile-curve"></span>
        </div>
</br>
        <div class="form-content">
            <h2>Verify with Code</h2>
            <p class="subtitle">Please Enter the code sent to email</p>
    </div>
    <div class="otp">
    <input type="text" class="otp-box" maxlength="1">
    <input type="text" class="otp-box" maxlength="1">
    <input type="text" class="otp-box" maxlength="1">
    <input type="text" class="otp-box" maxlength="1">
    <input type="text" class="otp-box" maxlength="1">
    <input type="text" class="otp-box" maxlength="1">
</div>
</br>
  <div class="signup-text">
         Don't receive code? <a href="{{ route('signup') }}">Resend</a>
 </div>
 <form action="{{ route('dashboard') }}" method="GET">
  <button type="submit" class="btn-signin">Verify</button>
</form>

</body>
</html>