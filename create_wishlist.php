<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $list_name = mysqli_real_escape_string($conn, $_POST['list_name']);
    
    // Handle image upload
    $image_data = null;
    
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['cover_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $image_data = addslashes(file_get_contents($_FILES['cover_image']['tmp_name']));
        } else {
            $error = "Only JPG, PNG, GIF, WEBP images are allowed!";
        }
    }
    
    if (empty($error)) {
        if ($image_data) {
            $sql = "INSERT INTO Wishlist (user_id, list_name, cover_image_data) VALUES ('$user_id', '$list_name', '$image_data')";
        } else {
            $sql = "INSERT INTO Wishlist (user_id, list_name) VALUES ('$user_id', '$list_name')";
        }
        
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Wishlist - Wish A DREAM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #0a0a0a;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .back-btn {
            display: inline-block;
            background: #333;
            color: white;
            padding: 10px 24px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .form-card {
            background: #1a1a1a;
            border-radius: 20px;
            padding: 40px;
        }
        
        .form-card h1 {
            color: #E1D4C1;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .input-group {
            margin-bottom: 25px;
        }
        
        .input-group label {
            display: block;
            color: #E1D4C1;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .input-group input[type="text"] {
            width: 100%;
            padding: 14px;
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            border-radius: 12px;
            color: white;
            font-size: 16px;
        }
        
        /* DRAG & DROP AREA */
        .drop-zone {
            border: 2px dashed #4a4a4a;
            border-radius: 16px;
            padding: 50px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #1e1e1e;
        }
        
        .drop-zone:hover {
            border-color: #E1D4C1;
            background: #252525;
        }
        
        .drop-zone.drag-over {
            border-color: #4CAF50;
            background: rgba(76, 175, 80, 0.1);
        }
        
        .drop-icon {
            font-size: 64px;
            margin-bottom: 15px;
        }
        
        .drop-zone h3 {
            color: #E1D4C1;
            margin-bottom: 8px;
        }
        
        .drop-zone p {
            color: #888;
            margin-bottom: 15px;
        }
        
        .browse-button {
            background: #E1D4C1;
            color: #1a1a1a;
            padding: 10px 24px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        
        .preview-area {
            margin-top: 20px;
            text-align: center;
            position: relative;
        }
        
        .preview-area img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 12px;
            border: 2px solid #E1D4C1;
        }
        
        .remove-image {
            position: absolute;
            top: -10px;
            right: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .submit-btn {
            background: #E1D4C1;
            color: #1a1a1a;
            padding: 14px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 16px;
            margin-top: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        .error-message {
            background: #dc3545;
            color: white;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Back</a>
        
        <div class="form-card">
            <h1>✨ Create New Wishlist</h1>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="wishlistForm">
                <div class="input-group">
                    <label>Wishlist Name</label>
                    <input type="text" name="list_name" placeholder="e.g., Birthday Wishes" required>
                </div>
                
                <div class="input-group">
                    <label>Cover Image</label>
                    
                    <div id="dropZone" class="drop-zone">
                        <div class="drop-icon">📸</div>
                        <h3>Drop your image here</h3>
                        <p>or</p>
                        <button type="button" class="browse-button" onclick="document.getElementById('fileInput').click()">Browse Files</button>
                    </div>
                    
                    <input type="file" id="fileInput" name="cover_image" accept="image/*" style="display:none" onchange="handleFileSelect(this)">
                    
                    <div id="previewArea" class="preview-area hidden">
                        <img id="previewImage" src="">
                        <button type="button" class="remove-image" onclick="removeImage()">✕</button>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Create Wishlist</button>
            </form>
        </div>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const previewArea = document.getElementById('previewArea');
        const previewImage = document.getElementById('previewImage');
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Highlight
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('drag-over'), false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('drag-over'), false);
        });
        
        // Handle drop
        dropZone.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        }
        
        function handleFileSelect(input) {
            if (input.files.length > 0) {
                handleFile(input.files[0]);
            }
        }
        
        function handleFile(file) {
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file!');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewArea.classList.remove('hidden');
                dropZone.classList.add('hidden');
            };
            reader.readAsDataURL(file);
            
            // Update file input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInput.files = dataTransfer.files;
        }
        
        function removeImage() {
            previewArea.classList.add('hidden');
            dropZone.classList.remove('hidden');
            fileInput.value = '';
            previewImage.src = '';
        }
        
        // Click drop zone to browse
        dropZone.addEventListener('click', () => fileInput.click());
    </script>
</body>
</html>