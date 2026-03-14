<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <title>Restaurant Profile - Cenna</title>
    <style>
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Fredoka', sans-serif; }
        body { background-color: #f4f7f6; display: flex; }
        .sidebar { width: 260px; background-color: #246b45; min-height: 100vh; padding: 20px 15px; color: white; position: sticky; top: 0; }
        .logo-section { text-align: center; margin-bottom: 40px; }
        .logo-text { font-size: 32px; font-weight: 700; color: white; }
        .smile-curve { width: 80px; height: 5px; background-color: #f06c4e; margin: -5px auto 0; border-radius: 0 0 50px 50px; display: block; }
        .nav-menu { display: flex; flex-direction: column; gap: 8px; }
        .nav-item { display: flex; align-items: center; gap: 15px; padding: 12px 15px; border-radius: 12px; cursor: pointer; transition: 0.3s; color: white; text-decoration: none; }
        .nav-item.active { background-color: #f06c4e; font-weight: 600; }
        .main-content { flex: 1; padding: 30px; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .welcome-box { background-color: #e9f0ec; border-radius: 20px; padding: 25px; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #dceae4; }
        .progress-bar { width: 100%; height: 8px; background: #d1ddd7; border-radius: 10px; margin: 15px 0; overflow: hidden; }
        .progress-fill { width: 30%; height: 100%; background: #246b45; }
        .online-img { width: 160px; height: 110px; border-radius: 15px; object-fit: cover; }
        .tabs-nav { display: flex; gap: 10px; margin-bottom: 20px; background: #fff; padding: 8px; border-radius: 15px; overflow-x: auto; }
        .tab-btn { padding: 10px 18px; cursor: pointer; border: none; background: none; font-weight: 600; color: #888; border-radius: 10px; transition: 0.3s; white-space: nowrap; }
        .tab-btn.active { color: #fff; background-color: #f06c4e; }
        .form-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); min-height: 400px; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.4s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group.full { grid-column: span 2; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 10px; background: #fdfdfd; outline: none; }
        .photo-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .upload-placeholder { border: 2px dashed #ccc; border-radius: 15px; height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; color: #888; }
        .upload-placeholder:hover { border-color: #f06c4e; color: #f06c4e; }
        .policy-item { display: flex; align-items: center; justify-content: space-between; padding: 15px; background: #f9f9f9; border-radius: 12px; margin-bottom: 10px; }

        .btn-save { background: #f06c4e; color: white; border: none; padding: 12px 30px; border-radius: 10px; cursor: pointer; font-weight: 600; }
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

    <div class="main-content">
        <div class="header-top">
            <h2>Restaurant Settings</h2>
            <div class="user-profile">
                <i class="fa-regular fa-bell" style="margin-right: 15px; cursor:pointer;"></i>
                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100" style="border-radius: 50%; width: 40px; height: 40px; vertical-align: middle;">
            </div>
        </div>

        <div class="welcome-box">
            <div style="flex: 1;">
                <h3>Complete your Restaurant profile</h3>
                <div class="progress-bar"><div class="progress-fill"></div></div>
                <button class="btn-save" style="padding: 8px 20px;">Save & Continue</button>
            </div>
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=400" class="online-img">
        </div>

        <div class="tabs-nav">
            <button class="tab-btn active" onclick="openTab(event, 'basic')">Basic Info</button>
            <button class="tab-btn" onclick="openTab(event, 'location')">Location</button>
            <button class="tab-btn" onclick="openTab(event, 'hours')">Hours</button>
            <button class="tab-btn" onclick="openTab(event, 'photos')">Photos</button>
            <button class="tab-btn" onclick="openTab(event, 'policies')">Policies</button>
        </div>

        <div class="form-card">
            <div id="basic" class="tab-content active">
                <div class="form-grid">
                    <div class="form-group"><label>Restaurant Name</label><input type="text" placeholder="Enter Your Name"></div>
                    <div class="form-group"><label>Category</label><select><option>Fine Dining</option><option>Casual</option></select></div>
                    <div class="form-group full"><label>Description</label><textarea rows="4"></textarea></div>
                </div>
            </div>

            <div id="location" class="tab-content">
                <div class="form-grid">
                    <div class="form-group full"><label>Street Address</label><input type="text" placeholder="Street 12, Block A"></div>
                    <div class="form-group"><label>City</label><input type="text" value="Multan"></div>
                    <div class="form-group"><label>Zip Code</label><input type="text" placeholder="60000"></div>
                </div>
            </div>

            <div id="hours" class="tab-content">
                <div class="form-grid">
                    <div class="form-group"><label>Monday Open</label><input type="time" value="09:00"></div>
                    <div class="form-group"><label>Monday Close</label><input type="time" value="23:00"></div>
                    <div class="form-group"><label>Weekend Open</label><input type="time" value="10:00"></div>
                    <div class="form-group"><label>Weekend Close</label><input type="time" value="00:00"></div>
                </div>
            </div>

            <div id="photos" class="tab-content">
                <h4 style="margin-bottom: 15px;">Restaurant Images</h4>
                <div class="photo-grid">
                    <div class="upload-placeholder"><i class="fa-solid fa-plus"></i><span>Add Logo</span></div>
                    <div class="upload-placeholder"><i class="fa-solid fa-plus"></i><span>Cover Photo</span></div>
                    <div class="upload-placeholder"><i class="fa-solid fa-plus"></i><span>Interior</span></div>
                    <div class="upload-placeholder"><i class="fa-solid fa-plus"></i><span>Exterior</span></div>
                </div>
            </div>

            <div id="policies" class="tab-content">
                <div class="policy-item">
                    <span>Cancelation Policy (24 Hours)</span>
                    <input type="checkbox" checked style="width: auto;">
                </div>
                <div class="policy-item">
                    <span>Kids Friendly Environment</span>
                    <input type="checkbox" checked style="width: auto;">
                </div>
                <div class="policy-item">
                    <span>Pet Policy (Allowed)</span>
                    <input type="checkbox" style="width: auto;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 30px;">
                <button style="background: none; border: none; color: #888; font-weight: 600; cursor: pointer;">Discard</button>
                <button class="btn-save">Save Changes</button>
            </div>
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) { tabcontent[i].style.display = "none"; }
            tablinks = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tablinks.length; i++) { tablinks[i].classList.remove("active"); }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>