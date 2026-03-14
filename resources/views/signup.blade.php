<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cenna Sign Up Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: flex-start; 
            min-height: 100vh;
            padding-top: 50px; 
            padding-bottom: 50px; 
            overflow-y: auto;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('/images/bg.jpg') no-repeat center center/cover;
        }
        .signup-box {
            background: white;
            border-radius: 20px;
            width: 100%;
            text-align: center;
            max-width: 450px; 
            margin: 0 auto; 
            overflow: hidden; 
            height: auto; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
        .conditions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            font-size: 14px;
            font-weight: bold;
        }
        .conditions input[type="checkbox"] {
            accent-color: #f67251; 
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .conditions span {
            color: #f67251;
            text-decoration: underline;
            cursor: pointer;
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
        .signup-text {
            font-size: 14px;
            color: #555;
            margin-top: 15px;
        }
        .signup-text a {
            color: #f06c4e;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="signup-box">
        <div class="logo-header">
            <h1 class="logo-text">Cenna</h1>
            <span class="smile-curve"></span>
        </div>
        <div class="form-content">
            <h2>Sign Up</h2>
            <p class="subtitle">Hello! Enter your Details Here!</p>
            <form action="{{ route('verification') }}" method="GET">
                @csrf
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="Enter your name" required>
                </div>
                <div class="input-group">
                    <label>Restaurant Name</label>
                    <input type="text" placeholder="Enter your Restaurant Name" required>
                </div>
                <div class="input-group">
                    <label>Business Email</label>
                    <input type="email" placeholder="Enter Your Email" required>
                </div>
               <div class="input-group">
              <label>Phone Number</label>
            <input type="text" placeholder="Enter your Phone Number" required onkeypress="return /[0-9]/.test(event.key)">
</div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" placeholder="Enter your Password" required>
                </div>
                <div class="conditions">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">Agree with <span>Terms & Condition</span></label>
                </div>
                <button type="submit" class="btn-signin">Sign Up</button>

                <div class="signup-text">
                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>