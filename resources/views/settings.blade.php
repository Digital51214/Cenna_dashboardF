<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Settings - Cenna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Fredoka', sans-serif; }
        body { background-color: #f4f7f6; display: flex; }
        .sidebar { width: 260px; background-color: #246b45; min-height: 100vh; padding: 20px; color: white; position: sticky; top: 0; }
        .logo-section { text-align: center; margin-bottom: 30px; }
        .logo-text { font-size: 30px; color: white; margin-bottom: 5px; }
        .smile-line { width: 60px; height: 4px; background: #f06c4e; margin: 0 auto; border-radius: 10px; }
        .nav-menu { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; }
        .nav-item { color: white; text-decoration: none; padding: 12px; border-radius: 10px; display: flex; align-items: center; gap: 10px; }
        .nav-item.active { background-color: #f06c4e; font-weight: bold; }

        .main-content { flex: 1; padding: 30px; background: white; }
        .top-nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .profile-status-card { background: #eef5f1; border-radius: 20px; padding: 25px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .status-info { flex: 1; }
        .status-info h3 { margin-bottom: 10px; color: #333; }
        .status-info p { font-size: 14px; color: #666; margin-bottom: 15px; }
        
        .progress-container { width: 60%; background: #ddd; height: 10px; border-radius: 10px; margin-bottom: 20px; }
        .progress-bar { width: 30%; background: #246b45; height: 100%; border-radius: 10px; }
        
        .btn-save-continue { background: #f06c4e; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 600; }
        .skip-link { color: #f06c4e; text-decoration: none; margin-left: 15px; font-size: 14px; font-weight: 600; }
        .tabs-menu { display: flex; gap: 30px; border-bottom: 1px solid #eee; margin-bottom: 30px; padding-bottom: 5px; }
        .tab-link { text-decoration: none; color: #888; font-weight: 600; padding: 10px 5px; }
        .tab-link.active { color: #f06c4e; border-bottom: 3px solid #f06c4e; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
        .form-group.full { grid-column: span 2; }
        .form-group label { font-weight: 600; font-size: 14px; color: #333; }
        .form-group input, .form-group select, .form-group textarea { 
            padding: 12px; border: 1px solid #eee; border-radius: 10px; background: #f9f9f9; outline: none;
        }
        .input-with-icon { position: relative; }
        .input-with-icon i { position: absolute; left: 12px; top: 14px; color: #666; }
        .input-with-icon input { padding-left: 35px; }

        .form-footer { display: flex; justify-content: flex-end; gap: 20px; align-items: center; margin-top: 20px; }
        .btn-discard { color: #f06c4e; font-weight: 600; text-decoration: none; }
        .btn-save-changes { background: #f06c4e; color: white; border: none; padding: 12px 30px; border-radius: 12px; cursor: pointer; font-weight: 600; }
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
            <a href="{{ route('tables') }}" class="nav-item"> <i class="fa-solid fa-table-cells"></i> Tables </a>
            <a href="{{ route('menu') }}" class="nav-item"> <i class="fa-solid fa-book-open"></i> Menu </a>
            <a href="{{ route('settings') }}" class="nav-item active"> <i class="fa-solid fa-gear"></i> Settings </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h2>Restaurant Settings</h2>
            <div>
                <i class="fa-regular fa-bell" style="color: #f06c4e; margin-right: 15px;"></i>
                <img src="https://i.pravatar.cc/35" style="border-radius: 50%;">
            </div>
        </div>

        <div class="profile-status-card">
            <div class="status-info">
                <h3>Complete your Restaurant profile</h3>
                <p>Your Restaurant profile is 30% complete. Fill the required sections to go live!</p>
                <div class="progress-container">
                    <div class="progress-bar"></div>
                </div>
                <button class="btn-save-continue">Save & Continue</button>
                <a href="#" class="skip-link">Skip for now</a>
            </div>
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=150" style="border-radius: 15px; width: 150px; height: 120px; object-fit: cover;">
        </div>

        <div class="tabs-menu">
            <a href="#" class="tab-link active">Basic Info</a>
            <a href="#" class="tab-link">Location</a>
            <a href="#" class="tab-link">Hours</a>
            <a href="#" class="tab-link">Photos</a>
            <a href="#" class="tab-link">Policies</a>
        </div>

        <form>
            <div class="form-grid">
                <div class="form-group">
                    <label>Restaurant Name</label>
                    <input type="text" value="Example Name">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select>
                        <option>Fine Dining</option>
                        <option>Fast Food</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price Range</label>
                    <select>
                        <option>Expensive</option>
                        <option>Economy</option>
                    </select>
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea rows="3">Description...</textarea>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-phone"></i>
                        <input type="text" value="Enter Your Number">
                    </div>
                </div>
                <div class="form-group">
                    <label>Work Mail</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" value="Enter Work Email">
                    </div>
                </div>
            </div>

            <h3 style="margin: 20px 0;">Social Media Links (Optional)</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label>Instagram</label>
                    <div class="input-with-icon">
                        <i class="fa-brands fa-instagram"></i>
                        <input type="text" placeholder="Instagram link">
                    </div>
                </div>
                <div class="form-group">
                    <label>Facebook</label>
                    <div class="input-with-icon">
                        <i class="fa-brands fa-facebook"></i>
                        <input type="text" placeholder="Facebook link">
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <a href="#" class="btn-discard">Discard</a>
                <button type="submit" class="btn-save-changes">Save Changes</button>
            </div>
        </form>
    </div>

</body>
</html>