<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tables Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Fredoka', sans-serif; }
        body { background-color: #f4f7f6; display: flex; }
        .sidebar { width: 260px; background-color: #246b45; min-height: 100vh; padding: 20px; color: white; }
        .logo-section { text-align: center; margin-bottom: 30px; }
        .logo-text { font-size: 30px; color: white; margin-bottom: 5px; }
        .smile-line { width: 60px; height: 4px; background: #f06c4e; margin: 0 auto; border-radius: 10px; }
        .nav-menu { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; }
        .nav-item { color: white; text-decoration: none; padding: 12px; border-radius: 10px; display: flex; align-items: center; gap: 10px; }
        .nav-item.active { background-color: #f06c4e; font-weight: bold; }
        .main-content { flex: 1; padding: 30px; background: white; }
        .top-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-box { border: 1px solid #eee; padding: 20px; border-radius: 15px; background: #fff; }
        .stat-box h3 { font-size: 16px; color: #333; }
        .stat-box .big-text { font-size: 24px; font-weight: bold; margin: 10px 0; }
        .stat-box .sub-text { font-size: 12px; color: #888; }
        .table-container { width: 100%; border: 1px solid #eee; border-radius: 15px; overflow: hidden; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f9f9f9; padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .status-pill { background: #fff1ed; color: #f06c4e; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .form-section { border: 1px solid #eee; padding: 25px; border-radius: 15px; }
        .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; }
        .input-group input, .input-group select { width: 100%; padding: 10px; border: 1px solid #eee; border-radius: 8px; background: #f9f9f9; }
        .btn-save { background: #f06c4e; color: white; border: none; padding: 12px 25px; border-radius: 10px; cursor: pointer; float: right; }
        .btn-discard { color: #f06c4e; text-decoration: none; margin-right: 20px; font-weight: 600; float: right; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-section">
            <h1 class="logo-text">Cenna</h1>
            <div class="smile-line"></div>
        </div>
        <div class="nav-menu">
            <a href="{{ route('dashboard') }}" class="nav-item"> <i class="fa-solid fa-gauge"></i> Dashboard </a>
            <a href="{{ route('restaurant') }}" class="nav-item"> <i class="fa-solid fa-utensils"></i> Restaurant </a>
            <a href="{{ route('tables') }}" class="nav-item active"> <i class="fa-solid fa-table-cells"></i> Tables </a>
            <a href="{{ route('menu') }}" class="nav-item"> <i class="fa-solid fa-book-open"></i> Menu </a>
            <a href="{{ route('settings') }}" class="nav-item"> <i class="fa-solid fa-gear"></i> Settings </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h2>Tables</h2>
            <div class="user-info">
                <i class="fa-regular fa-bell" style="color: #f06c4e; margin-right: 15px;"></i>
                <img src="https://via.placeholder.com/35" style="border-radius: 50%;">
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <h3>Reservations</h3>
                <div class="big-text">--</div>
                <p class="sub-text">Complete Setup to unlock!</p>
            </div>
            <div class="stat-box">
                <h3>Upcoming Reservations</h3>
                <div class="big-text">--</div>
                <p class="sub-text">Complete Setup to unlock!</p>
            </div>
            <div class="stat-box">
                <h3>Total Tables</h3>
                <div class="big-text">--</div>
                <p class="sub-text">Complete Setup to unlock!</p>
            </div>
            <div class="stat-box">
                <h3>Active Menu Items</h3>
                <div class="big-text">--</div>
                <p class="sub-text">Complete Setup to unlock!</p>
            </div>
        </div>

        <h3 style="margin-bottom: 15px;">Manage Tables</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Table No.</th>
                        <th>Seating</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><b>Tb1</b></td>
                        <td>4</td>
                        <td>Dining</td>
                        <td><span class="status-pill">Occupied</span></td>
                        <td>
                            <i class="fa-solid fa-pen" style="color: #f06c4e; margin-right: 10px;"></i>
                            <i class="fa-solid fa-trash" style="color: red;"></i>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3 style="margin-bottom: 15px;">Add New Tables</h3>
        <div class="form-section">
            <div class="input-row">
                <div class="input-group">
                    <label>Table Number</label>
                    <input type="text" placeholder="table Name">
                </div>
                <div class="input-group">
                    <label>Seating Capacity</label>
                    <input type="number" placeholder="2">
                </div>
            </div>
            <div class="input-row">
                <div class="input-group">
                    <label>Area</label>
                    <select>
                        <option>Main Dining</option>
                        <option>Window Side</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Status</label>
                    <input type="checkbox" checked style="width: 20px; height: 20px;"> (Active)
                </div>
            </div>
            <button class="btn-save">Save Table</button>
            <a href="#" class="btn-discard">Discard</a>
            <div style="clear: both;"></div>
        </div>
    </div>

</body>
</html>