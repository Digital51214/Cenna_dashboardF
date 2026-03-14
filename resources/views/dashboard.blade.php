<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <title> Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Fredoka', sans-serif;
        }

        body {
            background-color: #f4f7f6;
            display: flex;
        }
        .sidebar {
            width: 240px;
            background-color: #246b45; 
            min-height: 100vh;
            padding: 20px 15px;
            color: white;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-text {
            font-size: 32px;
            font-weight: 700;
        }

        .smile-curve {
            width: 80px;
            height: 4px;
            background-color: #f06c4e; 
            margin: 5px auto 0;
            border-radius: 10px;
            display: block;
        }
        .nav-item {
    text-decoration: none; /* Link ki underline khatam karne ke liye */
    color: white;         /* Text color white rakhne ke liye */
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 15px;
    border-radius: 12px;
    cursor: pointer;
}
        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .nav-item:hover {
            background-color: #f06c4e;
        }

        .nav-item.active {
            background-color: #f06c4e; 
        }

        .nav-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }
        .main-content {
            flex: 1;
            padding: 30px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-top h2 {
            font-size: 24px;
            color: #333;
        }
        .welcome-box {
            background-color: #e9f0ec;
            border-radius: 20px;
            padding: 40px;
            min-height: 200px;
            border: 1px solid #ddd;
        }
        .welcome-box p{
              margin: 15px 0;
               color: #aaa;
                font-size: 14px;
        }
          .btn-signin {
            width: 20%;
            padding: 12px;
            background-color: #f06c4e; 
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-signin:hover {
            background-color: #d85a3d;
        }
        .btn{
             color: #d85a3d;
            border: none;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 400;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        .onboarding-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-top: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.onboarding-header h3 {
    font-size: 20px;
    font-weight: 700;
}

.steps-count {
    font-size: 13px;
    color: #888;
    margin-bottom: 25px;
}

.journey-container {
    position: relative;
    padding-left: 10px;
}
.vertical-line {
    position: absolute;
    left: 21px;
    top: 10px;
    bottom: 30px;
    width: 2px;
    background-color: #e0e0e0;
    z-index: 1;
}

.journey-step {
    display: flex;
    gap: 20px;
    margin-bottom: 35px;
    position: relative;
    z-index: 2;
}

.step-indicator {
    background: white;
    font-size: 24px;
}

.step-indicator i {
    color: #246b45; 
}

.empty-circle {
    width: 20px;
    height: 20px;
    border: 2px solid #e0e0e0;
    border-radius: 50%;
    background: white;
    margin-left: 2px;
}

.step-content {
    flex: 1;
}

.text-and-btn {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.step-content h4 {
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.step-content p {
    font-size: 13px;
    color: #666;
    max-width: 500px;
}

.btn-step {
    padding: 10px 25px;
    border-radius: 25px;
    border: none;
    color: white;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-step.orange { background-color: #f06c4e; }
.btn-step.grey { background-color: #b5a8a4; }
.btn-step i { font-size: 12px; }
.onboarding-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-top: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.steps-info {
    font-size: 13px;
    color: #888;
    margin-bottom: 25px;
}

.journey-wrapper {
    position: relative;
    padding-left: 10px;
}

.vertical-connector {
    position: absolute;
    left: 21px;
    top: 10px;
    bottom: 40px;
    width: 2px;
    background-color: #e8e8e8;
    z-index: 1;
}

.journey-step {
    display: flex;
    gap: 20px;
    margin-bottom: 35px;
    position: relative;
    z-index: 2;
}

.step-icon i {
    font-size: 24px;
    color: #246b45;
    background: white;
}

.dot-outline {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 50%;
    background: white;
    margin-left: 2px;
}

.content-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.step-details h4 {
    font-size: 16px;
    color: #333;
}

.step-details p {
    font-size: 13px;
    color: #666;
    max-width: 500px;
}
.btn-action {
    padding: 10px 25px;
    border-radius: 25px;
    border: none;
    color: white;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-action.orange { background-color: #f06c4e; }
.btn-action.disabled { background-color: #b8acac; }

.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 20px;
    margin-top: 25px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 20px;
    border: 1px solid #f0f0f0;
}

.stat-card h4 {
    font-size: 18px;
    color: #111;
    margin-bottom: 15px;
}

.stat-card .value {
    font-size: 28px;
    font-weight: bold;
    color: #333;
    display: block;
    margin-bottom: 10px;
}

.unlock-msg {
    font-size: 12px;
    color: #aaa;
    font-weight: 500;
}

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-section">
            <h1 class="logo-text">Cenna</h1>
            <span class="smile-curve"></span>
        </div>
<div class="nav-menu">
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-gauge"></i> <span>Dashboard</span>
    </a>
    <a href="{{ route('restaurant') }}" class="nav-item {{ request()->routeIs('restaurant') ? 'active' : '' }}">
        <i class="fa-solid fa-utensils"></i> <span>Restaurant</span>
    </a>
    <a href="{{ route('tables') }}" class="nav-item {{ request()->routeIs('tables') ? 'active' : '' }}">
        <i class="fa-solid fa-table-cells"></i> <span>Tables</span>
    </a>
    <a href="{{ route('menu') }}" class="nav-item {{ request()->routeIs('menu') ? 'active' : '' }}">
        <i class="fa-solid fa-book-open"></i> <span>Menu</span>
    </a>
    <a href="{{ route('settings') }}" class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}">
        <i class="fa-solid fa-gear"></i> <span>Settings</span>
    </a>
</div>
</div>
        </div>
    </div>

    <div class="main-content">
        <div class="header-top">
            <h2>Dashboard</h2>
            <div class="user-profile">
                <i class="fa-regular fa-bell"></i>
            </div>
        </div>

        <div class="welcome-box">
            <h3>Welcome To Our Dashboard!</h3>
            <p>
                We are Excited to help you stream line your restaurants</br> operations and grow your business. Let’s get your details Set Up
</p>

                <button type="submit" class="btn-signin">Add Restaurant Details</button>
                  <button type="submit" class="btn">Skip for now</button>

            </div>
        <div class="onboarding-card">
    <div class="onboarding-header">
        <h3>Your Onboarding Journey!</h3>
        <p class="steps-count">1 of 4 Steps completed</p>
    </div>

    <div class="journey-container">
        <div class="vertical-line"></div>

        <div class="journey-step completed">
            <div class="step-indicator">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="step-content">
                <h4>Create your Restaurant Profile</h4>
                <p>This step is successfully completed!</p>
            </div>
        </div>

        <div class="journey-step">
            <div class="step-indicator">
                <div class="empty-circle"></div>
            </div>
            <div class="step-content">
                <div class="text-and-btn">
                    <div>
                        <h4>Define Your Table Layout</h4>
                        <p>Start by defining your Restaurant's physical layout, including tables, sections, capacities</p>
                    </div>
                    <button class="btn-step orange">Start <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
        </div>

        <div class="journey-step">
            <div class="step-indicator">
                <div class="empty-circle"></div>
            </div>
            <div class="step-content">
                <div class="text-and-btn">
                    <div>
                        <h4>Build Your Menu</h4>
                        <p>Add your Menu Items</p>
                    </div>
                    <button class="btn-step grey">Add Items <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
        </div>

        <div class="journey-step">
            <div class="step-indicator">
                <div class="empty-circle"></div>
            </div>
            <div class="step-content">
                <div class="text-and-btn">
                    <div>
                        <h4>Add Special Offers</h4>
                        <p>Add Special Offers in your Items</p>
                    </div>
                    <button class="btn-step grey">Offers <i class="fa-solid fa-arrow-right"></i></button>
                </div>
<div class="stats-grid">
    <div class="stat-card">
        <h4>Reservations</h4>
        <span class="value">--</span>
        <p class="unlock-msg">Complete Setup to unlock!</p>
    </div>
    <div class="stat-card">
        <h4>Upcoming Reservations</h4>
        <span class="value">--</span>
        <p class="unlock-msg">Complete Setup to unlock!</p>
    </div>
    <div class="stat-card">
        <h4>Total Tables</h4>
        <span class="value">--</span>
        <p class="unlock-msg">Complete Setup to unlock!</p>
    </div>
    <div class="stat-card">
        <h4>Active Menu Items</h4>
        <span class="value">--</span>
        <p class="unlock-msg">Complete Setup to unlock!</p>
    </div>
    </div>
            </div>
        </div>
    </div>
</div>
    </div>
</body>
</html>