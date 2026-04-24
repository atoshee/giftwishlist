<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's wishlists
$wishlists_result = mysqli_query($conn, "SELECT * FROM Wishlist WHERE user_id='$user_id'");

// Get all gift items
$items_result = mysqli_query($conn, "SELECT * FROM GiftItem");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add to Wishlist</title>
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
        }
        .container {
            max-width: 600px;
            margin: 100px auto;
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
        select {
            width: 100%;
            padding: 12px 15px;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        select:focus {
            border-color: #E1D4C1;
            outline: none;
        }
        button {
            background: #E1D4C1;
            color: #1a1a1a;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s;
        }
        button:hover {
            background: #c9a87b;
            transform: translateY(-2px);
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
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
        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
        .message.show {
            display: block;
        }
        .message.success {
            background: #4CAF50;
            color: white;
        }
        .message.error {
            background: #dc3545;
            color: white;
        }
        .message.warning {
            background: #ff9800;
            color: white;
        }
        .loading {
            display: none;
            text-align: center;
            margin-top: 15px;
            color: #E1D4C1;
        }
        .loading.show {
            display: block;
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #E1D4C1;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-right: 8px;
            vertical-align: middle;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        
        <div class="form-card">
            <h1>📝 Add Item to Wishlist</h1>
            
            <div id="messageBox" class="message"></div>
            
            <form id="addToWishlistForm">
                <div class="input-group">
                    <label>Select Wishlist</label>
                    <select id="wishlist_id" required>
                        <option value="">-- Select a wishlist --</option>
                        <?php while($wishlist = mysqli_fetch_assoc($wishlists_result)): ?>
                            <option value="<?php echo $wishlist['wishlist_id']; ?>">
                                <?php echo htmlspecialchars($wishlist['list_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="input-group">
                    <label>Select Gift Item</label>
                    <select id="item_id" required>
                        <option value="">-- Select a gift item --</option>
                        <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                            <option value="<?php echo $item['item_id']; ?>">
                                <?php echo htmlspecialchars($item['product_name']) . " - $" . $item['price']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <button type="submit" id="submitBtn">➕ Add to Wishlist</button>
            </form>
            
            <div id="loading" class="loading">
                <div class="spinner"></div>
                Adding to wishlist...
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('addToWishlistForm');
        const submitBtn = document.getElementById('submitBtn');
        const loadingDiv = document.getElementById('loading');
        const messageBox = document.getElementById('messageBox');
        
        form.addEventListener('submit', async function(e) {
            e.preventDefault(); // Prevent page refresh
            
            const wishlist_id = document.getElementById('wishlist_id').value;
            const item_id = document.getElementById('item_id').value;
            
            // Validate
            if (!wishlist_id || !item_id) {
                showMessage('Please select both wishlist and gift item!', 'warning');
                return;
            }
            
            // Show loading
            submitBtn.disabled = true;
            loadingDiv.classList.add('show');
            messageBox.classList.remove('show');
            
            // Send AJAX request
            try {
                const response = await fetch('add_to_wishlist_ajax.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'wishlist_id=' + encodeURIComponent(wishlist_id) + '&item_id=' + encodeURIComponent(item_id)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('✅ ' + result.message, 'success');
                    // Reset form
                    document.getElementById('wishlist_id').value = '';
                    document.getElementById('item_id').value = '';
                } else {
                    showMessage('❌ ' + result.message, 'error');
                }
            } catch (error) {
                showMessage('❌ Error connecting to server', 'error');
            } finally {
                // Hide loading
                submitBtn.disabled = false;
                loadingDiv.classList.remove('show');
            }
        });
        
        function showMessage(message, type) {
            messageBox.textContent = message;
            messageBox.className = 'message ' + type + ' show';
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                messageBox.classList.remove('show');
            }, 3000);
        }
    </script>
</body>
</html>