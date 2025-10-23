<?php
// Profile form processing
if ($_POST) {
    $fullname = $_POST['fullname'] ?? '';
    $username = $_POST['username'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Process form data here
    echo "<script>alert('Profile updated successfully!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Princess Touch - Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        
        .header {
            background-color: white;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }
        
        .nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }
        
        .nav-icons {
            display: flex;
            gap: 15px;
        }
        
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .profile-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .profile-header p {
            color: #666;
            font-size: 14px;
        }
        
        .profile-picture {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .profile-pic-container {
            display: inline-block;
            position: relative;
        }
        
        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ddd;
        }
        
        .upload-btn {
            background-color: #4CAF50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 10px 5px;
            font-size: 12px;
        }
        
        .remove-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 10px 5px;
            font-size: 12px;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            flex: 1;
        }
        
        .form-group.full-width {
            flex: 100%;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background-color: #f9f9f9;
        }
        
        textarea {
            height: 80px;
            resize: vertical;
        }
        
        .form-actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }
        
        .btn-primary {
            background-color: #2196F3;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: #1976D2;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
        }
        
        .photo-note {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="logo">PRINCESS TOUCH</div>
            <ul class="nav-links">
                <li><a href="#home">HOME</a></li>
                <li><a href="#shop">SHOP</a></li>
                <li><a href="#training">TRAINING</a></li>
                <li><a href="#contact">CONTACT</a></li>
                <li><a href="#about">ABOUT</a></li>
            </ul>
            <div class="nav-icons">
                <span>🔍</span>
                <span>🛒</span>
                <span>👤</span>
            </div>
        </nav>
    </header>

    <div class="container">
        <div class="profile-header">
            <h1>PROFILE</h1>
            <p>UPDATE YOUR PHOTO AND PERSONAL DETAILS HERE</p>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="profile-picture">
                <div class="profile-pic-container">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik01MCA1MEMzNy44NSA1MCAyOCA0MC4xNSAyOCAyOEMyOCAxNS44NSAzNy44NSA2IDUwIDZDNjIuMTUgNiA3MiAxNS44NSA3MiAyOEM3MiA0MC4xNSA2Mi4xNSA1MCA1MCA1MFoiIGZpbGw9IiM5Q0E0QUYiLz4KPHBhdGggZD0iTTUwIDU0QzMxLjc3IDU0IDE3IDY4Ljc3IDE3IDg3VjEwMEg4M1Y4N0M4MyA2OC43NyA2OC4yMyA1NCA1MCA1NFoiIGZpbGw9IiM5Q0E0QUYiLz4KPC9zdmc+" alt="Profile Picture" class="profile-pic">
                </div>
                <div>
                    <button type="button" class="upload-btn">📤 Upload new</button>
                    <button type="button" class="remove-btn">🗑️ Remove</button>
                </div>
                <p class="photo-note">We support PNG, JPEG and GIF under 10MB</p>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fullname">Fullname</label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save Changes</button>
                <button type="button" class="btn-secondary" onclick="history.back()">Back to cart</button>
            </div>
        </form>
    </div>
</body>
</html>