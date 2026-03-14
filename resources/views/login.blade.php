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
            height:540px;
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
        .form-content {
            padding: 30px;
        }
        .form-content h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 5px;
        }
        .form-content p.subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .input-group {
            text-align: left;
            margin-bottom: 15px;
        }
        .input-group label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #f9f9f9;
            outline: none;
            transition: 0.3s;
        }
        .input-group input:focus {
            border-color: #246b45;
        }
        .btn-signin {
            width: 100%;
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
        .or-divider {
            margin: 15px 0;
            color: #aaa;
            font-size: 14px;
        }
.fa-brands {
    font-size: 20px; 
    vertical-align: middle;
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
    </style>
</head>
<body>

    <div class="login-box">
        <div class="logo-header">
            <h1 class="logo-text">Cenna</h1>
            <span class="smile-curve"></span>
        </div>

        <div class="form-content">
            <h2>Sign in</h2>
            <p class="subtitle">Hi! Welcome Back, you've been missed!</p>
            
            <form>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" placeholder="Enter your email">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn-signin">Sign In</button>
                
                <div class="or-divider">Or</div>
                 <!-- <i class="fa-brands fa-apple"></i>
                 <i class="fa-brands fa-google"></i> -->
                
                <div class="signup-text">
                    Don't have an account? <a href="{{ route('signup') }}">Sign Up</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>