<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$wishlist_id = $_GET['id'];
$message = "";

if(isset($_GET['removed'])) {
    $message = "✅ Item removed from wishlist!";
}
if(isset($_GET['error'])) {
    $message = "❌ Error removing item!";
}

// Get wishlist details
$wishlist_query = "SELECT * FROM Wishlist WHERE wishlist_id='$wishlist_id'";
$wishlist = mysqli_fetch_assoc(mysqli_query($conn, $wishlist_query));

// =============================================
// THIS IS THE NEW CODE FOR IMAGE DISPLAY
// =============================================
$cover_image_src = 'https://via.placeholder.com/800x200?text=No+Cover+Image';

if (!empty($wishlist['cover_image'])) {
    // Check if it's a URL (starts with http)
    if (strpos($wishlist['cover_image'], 'http') === 0) {
        $cover_image_src = $wishlist['cover_image'];
    } else {
        // It's binary image data from upload
        $cover_image_src = 'data:image/jpeg;base64,' . base64_encode($wishlist['cover_image']);
    }
}
// =============================================

// Get all gift items in this wishlist
$items_query = "
    SELECT gi.*, wi.wishlist_id FROM GiftItem gi
    JOIN WishlistItem wi ON gi.item_id = wi.item_id
    WHERE wi.wishlist_id = '$wishlist_id'
";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $wishlist['list_name']; ?> - Wish A DREAM</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .items-container { 
            max-width: 1200px; 
            margin: 100px auto; 
            padding: 20px; 
        }
        .cover-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .item-card { 
            background: rgba(0,0,0,0.7); 
            border-radius: 10px; 
            padding: 20px; 
            margin: 20px 0; 
            display: flex; 
            gap: 20px; 
            align-items: center; 
        }
        .item-card img { 
            width: 120px; 
            height: 120px; 
            object-fit: cover; 
            border-radius: 8px; 
        }
        .item-info { 
            flex: 1; 
        }
        .item-info h3 { 
            color: #E1D4C1; 
            margin: 0; 
        }
        .price { 
            color: #4CAF50; 
            font-size: 20px; 
            font-weight: bold; 
        }
        .product-link { 
            background: #E1D4C1; 
            color: #1a1a1a; 
            padding: 8px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block; 
            margin-top: 10px; 
        }
        .remove-btn { 
            background: #dc3545; 
            color: white; 
            padding: 8px 20px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            margin-left: 10px; 
        }
        .back-btn { 
            background: #555; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block; 
            margin-bottom: 20px; 
        }
        .action-buttons { 
            display: flex; 
            gap: 10px; 
            margin-top: 10px; 
        }
        .message { 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
            text-align: center; 
        }
        .success { 
            background: #4CAF50; 
            color: white; 
        }
        .error { 
            background: #f44336; 
            color: white; 
        }
        .add-btn { 
            background: #4CAF50; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block; 
            margin-left: 10px; 
        }
        h1 {
            color: #E1D4C1;
        }
    </style>
</head>
<body>
    <div class="items-container">
        <div>
            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
            <a href="add_to_wishlist.php" class="add-btn">➕ Add Item to This Wishlist</a>
        </div>
        
        <!-- THIS IS WHERE THE COVER IMAGE IS DISPLAYED -->
        <img src="<?php echo $cover_image_src; ?>" class="cover-image" alt="Wishlist Cover">
        
        <h1>🎁 <?php echo $wishlist['list_name']; ?></h1>
        
        <?php if($message): ?>
            <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if(mysqli_num_rows($items_result) == 0): ?>
            <p style="color:white; text-align:center; padding: 50px;">No items in this wishlist yet. Click "Add Item" above to add gifts!</p>
        <?php endif; ?>
        
        <?php while($item = mysqli_fetch_assoc($items_result)): ?>
            <div class="item-card">
                <img src="<?php echo $item['image_url'] ?: 'https://via.placeholder.com/120'; ?>" alt="Product">
                <div class="item-info">
                    <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <span class="price">$<?php echo $item['price']; ?></span>
                    <div class="action-buttons">
                        <?php if($item['product_link']): ?>
                            <a href="<?php echo $item['product_link']; ?>" target="_blank" class="product-link">Buy Now →</a>
                        <?php endif; ?>
                        <button class="remove-btn" onclick="removeItem(<?php echo $wishlist_id; ?>, <?php echo $item['item_id']; ?>)">🗑️ Remove</button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    
    <script>
        function removeItem(wishlistId, itemId) {
            if(confirm('Remove this item from your wishlist?')) {
                window.location.href = 'remove_from_wishlist.php?wishlist_id=' + wishlistId + '&item_id=' + itemId;
            }
        }
    </script>
</body>
</html>