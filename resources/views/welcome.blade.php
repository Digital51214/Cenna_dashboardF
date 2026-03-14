<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splash Screen</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            overflow: hidden; 
        }

        .splash-container {
            width: 100%;
            height: 100vh;
            background: #1b4332; 
            
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo {
            position: relative;
            text-align: center;
        }     
           .brand-name {
            color: white;
            font-size: 100px; 
            font-weight: 900;
            letter-spacing: -3px;
            margin: 0;
            line-height: 0.8;
        }
        .curve {
            width: 110%; 
            height: 30px;
            border: solid 7px #e76f51; 
            border-color: transparent transparent #e76f51 transparent;
            border-radius: 0 0 100% 100% / 0 0 50px 50px;
            margin-left: -5%;
            margin-top: 5px;
        }
        @media (max-width: 768px) {
            .brand-name { font-size: 70px; }
            .curve { height: 20px; border-width: 5px; }
        }
    </style>
</head>
<body>
    <div class="splash-container">
        <div class="logo">
         <h1 class="brand-name">Cinna</h1>
         <div class="curve">

         </div>
        </div>


    </div>
    <script>
        setTimeout(function() {
            window.location.href = "{{ route('login') }}";
        }, 2000); 
    </script>

</body>
</html>