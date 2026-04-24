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
    
    // Check if image was uploaded via file input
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
    
    // Check if image was pasted (base64 from clipboard)
    if (isset($_POST['pasted_image']) && !empty($_POST['pasted_image'])) {
        $pasted_image = $_POST['pasted_image'];
        // Remove base64 header if present
        if (strpos($pasted_image, 'base64,') !== false) {
            $pasted_image = explode('base64,', $pasted_image)[1];
        }
        $image_data = addslashes(base64_decode($pasted_image));
    }
    
    if (empty($error)) {
        if ($image_data) {
            $sql = "INSERT INTO Wishlist (user_id, list_name, cover_image) VALUES ('$user_id', '$list_name', '$image_data')";
        } else {
            $sql = "INSERT INTO Wishlist (user_id, list_name) VALUES ('$user_id', '$list_name')";
        }
        
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php?created=1");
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
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #0a0a0a;
            font-family: 'Raleway', sans-serif;
            min-height: 100vh;
        }
        .container {
            max-width: 600px;
            margin: 80px auto;
            padding: 20px;
        }
        .form-card {
            background: rgba(0,0,0,0.85);
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-card h1 {
            color: #E1D4C1;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .input-group {
            margin-bottom: 25px;
        }
        .input-group label {
            display: block;
            color: #E1D4C1;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .input-group input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            transition: all 0.3s;
        }
        .input-group input[type="text"]:focus {
            border-color: #E1D4C1;
            outline: none;
        }
        
        /* Image Upload Area */
        .upload-area {
            border: 2px dashed #E1D4C1;
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #1a1a1a;
        }
        .upload-area:hover {
            border-color: #c9a87b;
            background: #252525;
        }
        .upload-area.drag-over {
            border-color: #4CAF50;
            background: rgba(76, 175, 80, 0.1);
        }
        .upload-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .upload-text {
            color: #aaa;
            margin: 10px 0;
        }
        .upload-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 15px 0;
            flex-wrap: wrap;
        }
        .upload-btn {
            background: #333;
            color: #E1D4C1;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        .upload-btn:hover {
            background: #444;
        }
        .image-preview {
            margin-top: 15px;
            position: relative;
            display: inline-block;
        }
        .image-preview img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #E1D4C1;
        }
        .remove-image {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .remove-image:hover {
            background: #c82333;
        }
        .btn-submit {
            background: #E1D4C1;
            color: #1a1a1a;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background: #c9a87b;
            transform: translateY(-2px);
        }
        .back-btn {
            background: #555;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: #666;
        }
        .error-message {
            background: #dc3545;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .info-text {
            color: #888;
            font-size: 12px;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        
        <div class="form-card">
            <h1>✨ Create New Wishlist</h1>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="wishlistForm">
                <div class="input-group">
                    <label>🎯 Wishlist Name</label>
                    <input type="text" name="list_name" placeholder="e.g., Birthday Wishes, Holiday Gifts, Tech Wishlist" required>
                </div>
                
                <div class="input-group">
                    <label>🖼️ Cover Image (Optional)</label>
                    <div class="upload-area" id="dropArea">
                        <div class="upload-icon">📸</div>
                        <div class="upload-text">Drag & drop an image here</div>
                        <div class="upload-text">OR</div>
                        <div class="upload-buttons">
                            <button type="button" class="upload-btn" onclick="document.getElementById('fileInput').click()">📁 Browse Files</button>
                            <button type="button" class="upload-btn" id="pasteBtn">📋 Paste from Clipboard</button>
                        </div>
                        <div class="info-text">
                            💡 Tip: Copy any image (Ctrl+C) then press Ctrl+V here<br>
                            Supports: JPG, PNG, GIF, WEBP
                        </div>
                    </div>
                    <input type="file" id="fileInput" name="cover_image" accept="image/*" style="display:none" onchange="handleFileSelect(this)">
                    <input type="hidden" name="pasted_image" id="pastedImage">
                    
                    <div id="imagePreview" style="display:none; text-align:center; margin-top:15px;">
                        <div class="image-preview">
                            <img id="previewImg" src="">
                            <button type="button" class="remove-image" onclick="removeImage()">✕</button>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">🚀 Create Wishlist</button>
            </form>
        </div>
    </div>

    <script>
        const dropArea = document.getElementById('dropArea');
        const fileInput = document.getElementById('fileInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const pastedImageInput = document.getElementById('pastedImage');
        
        let currentImageData = null;
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Highlight drop area when dragging over
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('drag-over'), false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('drag-over'), false);
        });
        
        // Handle dropped files
        dropArea.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        }
        
        // Handle file selection from browse
        function handleFileSelect(input) {
            if (input.files.length > 0) {
                handleFile(input.files[0]);
            }
        }
        
        // Process the image file
        function handleFile(file) {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentImageData = e.target.result;
                    previewImg.src = currentImageData;
                    imagePreview.style.display = 'block';
                    dropArea.style.display = 'none';
                    
                    // Clear pasted image input since we're using file
                    pastedImageInput.value = '';
                };
                reader.readAsDataURL(file);
            } else {
                alert('Please select an image file (JPG, PNG, GIF, WEBP)');
            }
        }
        
        // Handle paste from clipboard
        document.addEventListener('paste', function(e) {
            // Check if we're focused on the drop area or page
            const items = e.clipboardData.items;
            for (let i = 0; i < items.length; i++) {
                if (items[i].type.indexOf('image') !== -1) {
                    const blob = items[i].getAsFile();
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        currentImageData = event.target.result;
                        previewImg.src = currentImageData;
                        imagePreview.style.display = 'block';
                        dropArea.style.display = 'none';
                        
                        // Store base64 for form submission
                        pastedImageInput.value = currentImageData;
                    };
                    reader.readAsDataURL(blob);
                    e.preventDefault();
                    break;
                }
            }
        });
        
        // Paste button click - show instruction
        document.getElementById('pasteBtn').addEventListener('click', function() {
            alert('📋 INSTRUCTIONS:\n\n1. Copy an image (right-click → Copy Image, or Ctrl+C)\n2. Press Ctrl+V (Cmd+V on Mac) anywhere on this page\n3. The image will appear automatically!');
        });
        
        // Remove image
        function removeImage() {
            currentImageData = null;
            imagePreview.style.display = 'none';
            dropArea.style.display = 'block';
            pastedImageInput.value = '';
            fileInput.value = '';
            previewImg.src = '';
        }
        
        // Optional: Show that paste is supported
        console.log('✅ Image upload ready! Try Ctrl+V to paste an image.');
    </script>
</body>
</html>