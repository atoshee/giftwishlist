<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $list_name = $_POST['list_name'];
    
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $image_data = addslashes(file_get_contents($_FILES['cover_image']['tmp_name']));
        mysqli_query($conn, "INSERT INTO Wishlist (user_id, list_name, cover_image_data) VALUES ('$user_id', '$list_name', '$image_data')");
    } else {
        mysqli_query($conn, "INSERT INTO Wishlist (user_id, list_name) VALUES ('$user_id', '$list_name')");
    }
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Wishlist</title>
</head>
<body style="background:#0a0a0a; color:white; font-family:Arial; padding:50px;">
    <div style="max-width:500px; margin:0 auto; background:#1a1a1a; padding:30px; border-radius:10px;">
        <a href="dashboard.php" style="color:#E1D4C1;">← Back</a>
        <h1 style="color:#E1D4C1;">Create Wishlist</h1>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="list_name" placeholder="Wishlist Name" required style="width:100%; padding:10px; margin:10px 0; background:#333; color:white; border:none;">
            
            <div id="dropzone" style="border:2px dashed #E1D4C1; border-radius:10px; padding:40px; text-align:center; margin:10px 0; cursor:pointer;">
                📸 Drag & Drop Image Here<br>
                <small>or click to browse</small>
            </div>
            <input type="file" name="cover_image" id="fileinput" accept="image/*" style="display:none;">
            
            <div id="preview" style="display:none; text-align:center; margin:10px 0;">
                <img id="previewimg" style="max-width:100%; max-height:150px; border-radius:5px;">
                <br>
                <button type="button" onclick="removeImage()" style="background:#dc3545; color:white; border:none; padding:5px 15px; margin-top:10px;">Remove</button>
            </div>
            
            <button type="submit" style="width:100%; padding:12px; background:#E1D4C1; border:none; font-weight:bold; margin-top:10px;">Create Wishlist</button>
        </form>
    </div>
    
    <script>
        let drop = document.getElementById('dropzone');
        let fileinput = document.getElementById('fileinput');
        let preview = document.getElementById('preview');
        let previewimg = document.getElementById('previewimg');
        
        drop.onclick = () => fileinput.click();
        
        drop.ondragover = (e) => {
            e.preventDefault();
            drop.style.background = '#2a2a2a';
        };
        
        drop.ondragleave = () => {
            drop.style.background = 'transparent';
        };
        
        drop.ondrop = (e) => {
            e.preventDefault();
            drop.style.background = 'transparent';
            let file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                let reader = new FileReader();
                reader.onload = (ev) => {
                    previewimg.src = ev.target.result;
                    preview.style.display = 'block';
                    drop.style.display = 'none';
                };
                reader.readAsDataURL(file);
                
                let dt = new DataTransfer();
                dt.items.add(file);
                fileinput.files = dt.files;
            }
        };
        
        fileinput.onchange = (e) => {
            if (e.target.files[0]) {
                let reader = new FileReader();
                reader.onload = (ev) => {
                    previewimg.src = ev.target.result;
                    preview.style.display = 'block';
                    drop.style.display = 'none';
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        };
        
        function removeImage() {
            preview.style.display = 'none';
            drop.style.display = 'block';
            fileinput.value = '';
        }
    </script>
</body>
</html>