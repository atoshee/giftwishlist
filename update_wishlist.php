<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Get all user's wishlists
$wishlists_result = mysqli_query($conn, "SELECT * FROM Wishlist WHERE user_id='$user_id'");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_wishlist'])) {
    $wishlist_id = $_POST['wishlist_id'];
    $new_name = mysqli_real_escape_string($conn, $_POST['list_name']);
    
    $sql = "UPDATE Wishlist SET list_name='$new_name' WHERE wishlist_id='$wishlist_id' AND user_id='$user_id'";
    
    if(mysqli_query($conn, $sql)) {
        $message = "✅ Wishlist updated successfully!";
        // Refresh the list
        $wishlists_result = mysqli_query($conn, "SELECT * FROM Wishlist WHERE user_id='$user_id'");
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Handle delete wishlist
if (isset($_GET['delete_wishlist'])) {
    $wishlist_id = $_GET['delete_wishlist'];
    $sql = "DELETE FROM Wishlist WHERE wishlist_id='$wishlist_id' AND user_id='$user_id'";
    if(mysqli_query($conn, $sql)) {
        $message = "✅ Wishlist deleted successfully!";
        $wishlists_result = mysqli_query($conn, "SELECT * FROM Wishlist WHERE user_id='$user_id'");
    } else {
        $message = "❌ Error deleting wishlist";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Wishlists</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width: 800px; margin: 100px auto; padding: 20px; }
        .wishlist-card { background: rgba(0,0,0,0.7); border-radius: 10px; padding: 20px; margin: 15px 0; display: flex; justify-content: space-between; align-items: center; }
        .wishlist-info { flex: 1; }
        .wishlist-name { color: #E1D4C1; font-size: 18px; font-weight: bold; }
        .edit-form { display: none; margin-top: 10px; }
        .edit-form input { padding: 8px; margin-right: 10px; background: #2a2a2a; border: 1px solid #E1D4C1; color: white; border-radius: 5px; }
        button { padding: 8px 20px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; }
        .edit-btn { background: #ffc107; color: #1a1a1a; }
        .delete-btn { background: #dc3545; color: white; }
        .save-btn { background: #4CAF50; color: white; }
        .cancel-btn { background: #555; color: white; }
        .back-btn { background: #555; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .message { padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .success { background: #4CAF50; color: white; }
        .error { background: #f44336; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        <h1 style="color:#E1D4C1;">⚙️ Manage Wishlists</h1>
        
        <?php if($message): ?>
            <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <h2 style="color:#E1D4C1;">Your Wishlists</h2>
        
        <?php while($wishlist = mysqli_fetch_assoc($wishlists_result)): ?>
            <div class="wishlist-card">
                <div class="wishlist-info">
                    <div class="wishlist-name">🎯 <?php echo htmlspecialchars($wishlist['list_name']); ?></div>
                    
                    <!-- Edit Form -->
                    <div class="edit-form" id="edit-<?php echo $wishlist['wishlist_id']; ?>">
                        <form method="POST" style="display: flex; gap: 10px;">
                            <input type="hidden" name="wishlist_id" value="<?php echo $wishlist['wishlist_id']; ?>">
                            <input type="text" name="list_name" value="<?php echo htmlspecialchars($wishlist['list_name']); ?>" required style="flex:1;">
                            <button type="submit" name="update_wishlist" class="save-btn">Save</button>
                            <button type="button" class="cancel-btn" onclick="cancelEdit(<?php echo $wishlist['wishlist_id']; ?>)">Cancel</button>
                        </form>
                    </div>
                </div>
                <div>
                    <button class="edit-btn" onclick="showEdit(<?php echo $wishlist['wishlist_id']; ?>)">✏️ Edit</button>
                    <button class="delete-btn" onclick="confirmDelete(<?php echo $wishlist['wishlist_id']; ?>, '<?php echo htmlspecialchars($wishlist['list_name']); ?>')">🗑️ Delete</button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    
    <script>
        function showEdit(id) {
            document.getElementById('edit-' + id).style.display = 'block';
        }
        
        function cancelEdit(id) {
            document.getElementById('edit-' + id).style.display = 'none';
        }
        
        function confirmDelete(id, name) {
            if(confirm('Delete wishlist "' + name + '"? All items inside will also be removed!')) {
                window.location.href = 'update_wishlist.php?delete_wishlist=' + id;
            }
        }
    </script>
</body>
</html>