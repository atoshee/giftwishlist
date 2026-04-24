<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$product_data = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['extract'])) {
        // Extract product info from URL
        $url = $_POST['product_url'];
        
        // Try to fetch using file_get_contents
        $html = @file_get_contents($url);
        
        if ($html) {
            // Extract Product Name
            if (preg_match('/<title>(.*?)<\/title>/i', $html, $matches)) {
                $title = trim($matches[1]);
                // Clean up common site names
                $title = preg_replace('/\s*[|–-]\s*(Amazon|Daraz|Shopee|eBay|Walmart|Best Buy).*$/i', '', $title);
                $product_data['product_name'] = $title;
            }
            
            // Extract Price - look for various patterns
            $price_patterns = [
                '/"price"[^"]*"[^"]*"([\d.,]+)"/i',
                '/price_inside[^>]*>[\$]?([\d.,]+)/i',
                '/<span[^>]*class="[^"]*price[^"]*"[^>]*>[\$]?([\d.,]+)</i',
                '/[\$€£]([\d.,]+)/',
                '/([\d]+\.?[\d]*)/'
            ];
            
            foreach ($price_patterns as $pattern) {
                if (preg_match($pattern, $html, $matches)) {
                    $price = str_replace(',', '', $matches[1]);
                    if (is_numeric($price) && $price > 0) {
                        $product_data['price'] = $price;
                        break;
                    }
                }
            }
            
            // Extract Image URL
            $image_patterns = [
                '/<meta[^>]*property="og:image"[^>]*content="([^"]+)"/i',
                '/<img[^>]*class="[^"]*product-image[^"]*"[^>]*src="([^"]+)"/i',
                '/<img[^>]*id="[^"]*main-image[^"]*"[^>]*src="([^"]+)"/i',
                '/"image":"([^"]+)"/i'
            ];
            
            foreach ($image_patterns as $pattern) {
                if (preg_match($pattern, $html, $matches)) {
                    $product_data['image_url'] = $matches[1];
                    break;
                }
            }
            
            // Extract Description
            $desc_patterns = [
                '/<meta[^>]*name="description"[^>]*content="([^"]+)"/i',
                '/<div[^>]*class="[^"]*description[^"]*"[^>]*>(.*?)<\/div>/is',
                '/<p[^>]*class="[^"]*desc[^"]*"[^>]*>(.*?)<\/p>/is'
            ];
            
            foreach ($desc_patterns as $pattern) {
                if (preg_match($pattern, $html, $matches)) {
                    $desc = trim(strip_tags($matches[1]));
                    $product_data['description'] = substr($desc, 0, 500);
                    break;
                }
            }
            
            $product_data['product_link'] = $url;
            
            if (!empty($product_data['product_name'])) {
                $message = "✅ Product info extracted! Review and click 'Save Gift Item'.";
            } else {
                $message = "⚠️ Could not extract all details. Please fill in manually.";
            }
        } else {
            $message = "❌ Could not fetch product page. Please enter manually.";
        }
    } else {
        // Save manually entered product
        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
        $product_link = mysqli_real_escape_string($conn, $_POST['product_link']);
        
        $sql = "INSERT INTO GiftItem (product_name, description, price, image_url, product_link) 
                VALUES ('$product_name', '$description', '$price', '$image_url', '$product_link')";
        
        if (mysqli_query($conn, $sql)) {
            $message = "✅ Gift item added successfully!";
            $product_data = []; // Clear form
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    }
}

// Get existing gift items
$items_result = mysqli_query($conn, "SELECT * FROM GiftItem ORDER BY item_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Gift Item</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width: 800px; margin: 100px auto; padding: 20px; }
        .form-card, .items-list { background: white; border-radius: 10px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #1a1a1a; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; background: white; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        input:focus, textarea:focus { border-color: #E1D4C1; outline: none; }
        button { background: #E1D4C1; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin: 5px; }
        button:hover { background: #c9a87b; }
        .extract-btn { background: #2196F3; color: white; }
        .extract-btn:hover { background: #0b7dda; }
        .item-card { border-bottom: 1px solid #eee; padding: 15px; margin: 10px 0; display: flex; gap: 15px; align-items: center; }
        .item-card img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
        .item-info { flex: 1; }
        .item-name { font-weight: bold; color: #1a1a1a; font-size: 16px; }
        .item-price { color: #4CAF50; font-weight: bold; }
        .item-desc { font-size: 12px; color: #666; margin-top: 5px; }
        .back-btn { background: #555; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .message { padding: 12px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .success { background: #4CAF50; color: white; }
        .error { background: #f44336; color: white; }
        .warning { background: #ff9800; color: white; }
        .url-group { display: flex; gap: 10px; margin-bottom: 20px; }
        .url-group input { flex: 1; margin: 0; }
        .divider { text-align: center; margin: 20px 0; position: relative; }
        .divider span { background: white; padding: 0 15px; color: #999; }
        .divider::before { content: ""; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #ddd; z-index: 0; }
        .divider span { position: relative; z-index: 1; }
        .image-preview { max-width: 100px; max-height: 100px; margin-top: 10px; border-radius: 5px; }
        .form-row { display: flex; gap: 15px; }
        .form-row > div { flex: 1; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        <h1>➕ Add New Gift Item</h1>
        
        <?php if($message): ?>
            <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : (strpos($message, '⚠️') !== false ? 'warning' : 'error'); ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-card">
            <!-- URL Extraction Section -->
            <div class="url-group">
                <input type="text" id="product_url" placeholder="Paste product URL (Amazon, Daraz, etc.)">
                <button type="button" class="extract-btn" onclick="extractProduct()">🔍 Extract Product Info</button>
            </div>
            
            <div class="divider">
                <span>OR fill manually</span>
            </div>
            
            <form method="POST">
                <input type="text" name="product_name" id="product_name" placeholder="Product Name *" required value="<?php echo htmlspecialchars($product_data['product_name'] ?? ''); ?>">
                <textarea name="description" id="description" rows="3" placeholder="Description"><?php echo htmlspecialchars($product_data['description'] ?? ''); ?></textarea>
                
                <div class="form-row">
                    <div>
                        <input type="number" name="price" id="price" step="0.01" placeholder="Price ($)" value="<?php echo htmlspecialchars($product_data['price'] ?? ''); ?>">
                    </div>
                    <div>
                        <input type="url" name="image_url" id="image_url" placeholder="Image URL" value="<?php echo htmlspecialchars($product_data['image_url'] ?? ''); ?>">
                    </div>
                </div>
                
                <input type="url" name="product_link" id="product_link" placeholder="Product Link" value="<?php echo htmlspecialchars($product_data['product_link'] ?? ''); ?>">
                
                <div id="livePreview"></div>
                
                <button type="submit" name="save_item">💾 Save Gift Item</button>
            </form>
        </div>
        
        <h2>📦 Your Gift Items</h2>
        <div class="items-list">
            <?php if(mysqli_num_rows($items_result) > 0): ?>
                <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                    <div class="item-card">
                        <?php if($item['image_url']): ?>
                            <img src="<?php echo $item['image_url']; ?>" onerror="this.src='https://via.placeholder.com/60'">
                        <?php else: ?>
                            <div style="width:60px; height:60px; background:#f0f0f0; border-radius:5px; display:flex; align-items:center; justify-content:center;">📦</div>
                        <?php endif; ?>
                        <div class="item-info">
                            <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <div class="item-desc"><?php echo substr(htmlspecialchars($item['description']), 0, 100); ?></div>
                        </div>
                        <div class="item-price">$<?php echo number_format($item['price'], 2); ?></div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:#999; padding:20px;">No gift items yet. Add your first one above!</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function extractProduct() {
            const url = document.getElementById('product_url').value;
            if (!url) {
                alert('Please paste a product URL first!');
                return;
            }
            
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Extracting...';
            btn.disabled = true;
            
            // Submit form to extract
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            
            const urlInput = document.createElement('input');
            urlInput.type = 'hidden';
            urlInput.name = 'product_url';
            urlInput.value = url;
            
            const extractInput = document.createElement('input');
            extractInput.type = 'hidden';
            extractInput.name = 'extract';
            extractInput.value = '1';
            
            form.appendChild(urlInput);
            form.appendChild(extractInput);
            document.body.appendChild(form);
            form.submit();
        }
        
        // Live image preview
        const imageUrlInput = document.getElementById('image_url');
        const livePreview = document.getElementById('livePreview');
        
        imageUrlInput.addEventListener('input', function() {
            const url = this.value;
            if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
                livePreview.innerHTML = `<img src="${url}" class="image-preview" onerror="this.style.display='none'">`;
            } else {
                livePreview.innerHTML = '';
            }
        });
        
        // Trigger preview on page load if there's a value
        if (imageUrlInput.value) {
            livePreview.innerHTML = `<img src="${imageUrlInput.value}" class="image-preview" onerror="this.style.display='none'">`;
        }
    </script>
</body>
</html>