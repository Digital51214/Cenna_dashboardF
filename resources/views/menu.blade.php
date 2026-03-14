<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Cenna</title>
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
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .manage-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .btn-category { background: #f06c4e; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        
        .table-box { width: 100%; border: 1px solid #eee; border-radius: 15px; overflow: hidden; margin-bottom: 35px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f8f8; padding: 15px; text-align: left; font-size: 14px; color: #666; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        .item-img { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; vertical-align: middle; margin-right: 12px; border: 1px solid #eee; }
        .form-card { border: 1px solid #eee; padding: 25px; border-radius: 15px; background: #fff; }
        .input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .input-group { display: flex; flex-direction: column; gap: 8px; }
        .input-group label { font-weight: 600; font-size: 14px; }
        .input-group input, .input-group select, .input-group textarea { 
            padding: 12px; border: 1px solid #eee; border-radius: 10px; background: #f9f9f9; outline: none; width: 100%;
        }
        .full-width { grid-column: span 2; }

        .form-footer { display: flex; justify-content: flex-end; align-items: center; gap: 20px; margin-top: 10px; }
        .btn-discard { color: #f06c4e; text-decoration: none; font-weight: 600; }
        .btn-add { background: #f06c4e; color: white; border: none; padding: 12px 30px; border-radius: 12px; cursor: pointer; font-weight: 600; }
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
            <a href="{{ route('menu') }}" class="nav-item active"> <i class="fa-solid fa-book-open"></i> Menu </a>
            <a href="{{ route('settings') }}" class="nav-item"> <i class="fa-solid fa-gear"></i> Settings </a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <h2>Menu</h2>
            <div style="display: flex; gap: 15px; align-items: center;">
                <i class="fa-regular fa-bell" style="color: #f06c4e;"></i>
                <img src="https://i.pravatar.cc/40" style="border-radius: 50%;">
            </div>
        </div>

        <div class="manage-header">
            <h3>Manage Menu</h3>
            <button class="btn-category">+ Create Category</button>
        </div>
        
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <img src="http://googleusercontent.com/image_collection/image_retrieval/8773329587820508496_0" class="item-img" alt="Food">
                            <b>Menu Item 1</b>
                        </td>
                        <td>Junk Food</td>
                        <td>Delicious food item description...</td>
                        <td><b>25$</b></td>
                        <td>
                            <i class="fa-solid fa-pen-to-square" style="color: #f06c4e; margin-right: 10px; cursor: pointer;"></i>
                            <i class="fa-solid fa-trash" style="color: #d11a2a; cursor: pointer;"></i>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3 style="margin-bottom: 15px;">Add New Menu Item</h3>
        <div class="form-card">
            <form>
                <div class="input-grid">
                    <div class="input-group">
                        <label>Item Name</label>
                        <input type="text" placeholder="Item Name">
                    </div>
                    <div class="input-group">
                        <label>Category</label>
                        <select>
                            <option>Junk Food</option>
                            <option>Desi</option>
                        </select>
                    </div>
                    <div class="input-group full-width">
                        <label>Description</label>
                        <textarea rows="3" placeholder="Description..."></textarea>
                    </div>
                    <div class="input-group">
                        <label>Price</label>
                        <input type="text" placeholder="$$">
                    </div>
                    <div class="input-group">
                        <label>Image URL</label>
                        <input type="text" placeholder="http://...">
                    </div>
                </div>
                <div class="form-footer">
                    <a href="#" class="btn-discard">Discard</a>
                    <button type="submit" class="btn-add">Add Item</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>