<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's wishlists
$wishlists_query = "SELECT * FROM Wishlist WHERE user_id='$user_id'";
$wishlists_result = mysqli_query($conn, $wishlists_query);

// Get all gift items for dropdown
$gift_items_result = mysqli_query($conn, "SELECT * FROM GiftItem");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Dashboard - Wish A DREAM</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: white;
            font-family: 'Raleway', sans-serif;
        }
        
        .navbar {
            background: #1a1a1a;
            padding: 15px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        
        .nav-content {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .welcome-text {
            color: #E1D4C1;
            font-size: 18px;
        }
        
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        
        .account-link {
            color: #E1D4C1;
            text-decoration: none;
            margin-right: 20px;
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 20px;
        }
        
        h1 {
            color: #1a1a1a;
            text-align: center;
        }
        
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        
        .action-btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 0 10px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        
        .btn-green { background: #4CAF50; color: white; }
        .btn-blue { background: #2196F3; color: white; }
        .btn-yellow { background: #ffc107; color: #1a1a1a; }
        
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .wishlist-card {
            background: #f5f5f5;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .card-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }
        
        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .card-title {
            color: #1a1a1a;
            padding: 15px;
        }
        
        .view-btn {
            display: block;
            background: #E1D4C1;
            text-align: center;
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
            text-decoration: none;
            color: #1a1a1a;
            cursor: pointer;
        }
        
        .create-wishlist {
            background: white;
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 60px 20px;
            text-align: center;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 320px;
        }
        
        .create-wishlist:hover {
            background: #f9f9f9;
            border-color: #E1D4C1;
        }
        
        /* Modal Styles */
        .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 2000;
    overflow-y: auto;
}
        
        .modal-content {
    background: white;
    max-width: 600px;
    margin: 30px auto;
    padding: 30px;
    border-radius: 15px;
    position: relative;
    max-height: 90vh;
    overflow-y: auto;
}
        
        .modal-content h2 {
            margin-bottom: 20px;
        }
        
        .modal-content input, .modal-content textarea, .modal-content select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .modal-content button {
            background: #E1D4C1;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
        }
        
        .drag-area {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            margin: 10px 0;
            cursor: pointer;
            background: #fafafa;
        }
        
        .drag-area:hover {
            border-color: #E1D4C1;
        }
        
        .image-preview {
            margin-top: 10px;
            text-align: center;
        }
        
        .image-preview img {
            max-width: 150px;
            border-radius: 5px;
        }
        
        .remove-img {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .extract-box {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .extract-box input {
            margin: 5px 0;
        }
        
        .url-group {
            display: flex;
            gap: 10px;
        }
        
        .extract-btn {
            background: #2196F3;
            color: white !important;
            white-space: nowrap;
        }
        
        .message-popup {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .message-success { background: #4CAF50; color: white; }
        .message-error { background: #f44336; color: white; }
        .message-warning { background: #ff9800; color: white; }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row input {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="nav-content">
            <span class="welcome-text">Welcome, <?php echo $_SESSION['user_name']; ?>!</span>
            <div>
                <a href="account.php" class="account-link">My Account</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="dashboard-container">
        <h1>My Wishlists</h1>
        
        <div class="action-buttons">
            <button class="action-btn btn-green" onclick="openModal('addGiftModal')">➕ Add Gift Item</button>
            <button class="action-btn btn-blue" onclick="openModal('addToWishlistModal')">📝 Add to Wishlist</button>
            <button class="action-btn btn-yellow" onclick="openModal('manageWishlistModal')">⚙️ Manage Wishlists</button>
        </div>
        
        <div class="wishlist-grid" id="wishlistGrid">
            <?php while($wishlist = mysqli_fetch_assoc($wishlists_result)): ?>
                <div class="wishlist-card">
                    <div class="card-image">
                        <?php 
                        $image_src = 'https://via.placeholder.com/300x200?text=Wishlist';
                        if (!empty($wishlist['cover_image_data'])) {
                            $image_src = 'data:image/jpeg;base64,' . base64_encode($wishlist['cover_image_data']);
                        }
                        ?>
                        <img src="<?php echo $image_src; ?>" alt="Cover">
                    </div>
                    <h3 class="card-title">🎯 <?php echo htmlspecialchars($wishlist['list_name']); ?></h3>
                    <button class="view-btn" onclick="viewWishlistItems(<?php echo $wishlist['wishlist_id']; ?>)">View Items</button>
                </div>
            <?php endwhile; ?>
            
            <div class="create-wishlist" onclick="openModal('createWishlistModal')">
                <h3>+ Create New Wishlist</h3>
            </div>
        </div>
    </div>

    <!-- MODAL: CREATE WISHLIST -->
    <div id="createWishlistModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('createWishlistModal')">&times;</span>
            <h2>✨ Create New Wishlist</h2>
            <div id="createMsg"></div>
            <form id="createWishlistForm" enctype="multipart/form-data">
                <input type="text" name="list_name" placeholder="Wishlist Name" required>
                <div class="drag-area" id="createDropZone">📸 Drag & drop cover image here<br><small>or click to browse</small></div>
                <input type="file" name="cover_image" id="createFileInput" accept="image/*" style="display:none">
                <div id="createPreview"></div>
                <button type="submit">Create Wishlist</button>
            </form>
        </div>
    </div>

   <!-- MODAL: ADD GIFT ITEM -->
<div id="addGiftModal" class="modal">
    <div class="modal-content" style="max-width: 650px; max-height: 85vh; overflow-y: auto;">
        <span class="close-modal" onclick="closeModal('addGiftModal')">&times;</span>
        <h2>➕ Add Gift Item</h2>
        <div id="giftMsg"></div>
        
        <!-- URL EXTRACT SECTION -->
        <div style="background: #f0f8ff; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <label style="font-weight: bold; display: block; margin-bottom: 8px;">🔗 Auto-fill from Amazon Link</label>
            <div style="display: flex; gap: 10px;">
                <input type="text" id="extractUrl" placeholder="Paste Amazon product link" style="flex: 1;">
                <button type="button" onclick="extractProductDetails()" style="background: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">📋 Extract</button>
            </div>
            <small style="color: #666;">Paste Amazon link → Auto-fills name, price, image, description</small>
        </div>
        
        <div style="text-align: center; margin: 10px 0; color: #999;">OR</div>
        
        <form id="addGiftForm" enctype="multipart/form-data">
            <!-- Drag & Drop Image -->
            <div class="drag-area" id="giftDropZone">📸 Drag & drop product image here<br><small>or click to browse</small></div>
            <input type="file" name="gift_image" id="giftFileInput" accept="image/*" style="display:none">
            <div id="giftPreview"></div>
            
            <input type="text" name="product_name" id="product_name" placeholder="Product Name *" required>
            <textarea name="description" id="description" rows="4" placeholder="Description" style="height: 120px;"></textarea>
            
            <div style="display: flex; gap: 15px;">
                <input type="number" name="price" id="price" step="0.01" placeholder="Price ($)" style="flex:1">
                <input type="url" name="image_url" id="image_url" placeholder="Image URL" style="flex:2">
            </div>
            
            <input type="url" name="product_link" id="product_link" placeholder="Product Link">
            
            <div style="display: flex; gap: 10px; margin-top: 20px; margin-bottom: 10px;">
                <button type="submit" style="flex:1;">💾 Save Gift Item</button>
                <button type="button" onclick="clearGiftForm()" style="background: #999; flex:0.5;">Clear</button>
            </div>
        </form>
    </div>
</div>

    <!-- MODAL: ADD TO WISHLIST -->
    <div id="addToWishlistModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('addToWishlistModal')">&times;</span>
            <h2>📝 Add Item to Wishlist</h2>
            <div id="addToMsg"></div>
            <form id="addToWishlistForm">
                <select name="wishlist_id" required>
                    <option value="">Select Wishlist</option>
                    <?php 
                    $wishlist_result = mysqli_query($conn, "SELECT * FROM Wishlist WHERE user_id='$user_id'");
                    while($w = mysqli_fetch_assoc($wishlist_result)): 
                    ?>
                        <option value="<?php echo $w['wishlist_id']; ?>"><?php echo htmlspecialchars($w['list_name']); ?></option>
                    <?php endwhile; ?>
                </select>
                <select name="item_id" required>
                    <option value="">Select Gift Item</option>
                    <?php 
                    $gift_result = mysqli_query($conn, "SELECT * FROM GiftItem");
                    while($g = mysqli_fetch_assoc($gift_result)): 
                    ?>
                        <option value="<?php echo $g['item_id']; ?>"><?php echo htmlspecialchars($g['product_name']) . " - $" . $g['price']; ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit">Add to Wishlist</button>
            </form>
        </div>
    </div>

    <!-- MODAL: MANAGE WISHLISTS -->
    <div id="manageWishlistModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('manageWishlistModal')">&times;</span>
            <h2>⚙️ Manage Wishlists</h2>
            <div id="manageMsg"></div>
            <div id="wishlistList"></div>
        </div>
    </div>

    <!-- MODAL: VIEW ITEMS -->
    <div id="viewItemsModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <span class="close-modal" onclick="closeModal('viewItemsModal')">&times;</span>
            <h2 id="viewTitle">Wishlist Items</h2>
            <div id="itemsList"></div>
        </div>
    </div>

    <script>
        // Modal functions
        function openModal(id) { document.getElementById(id).style.display = 'block'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        
        // ========== AUTO-EXTRACT PRODUCT DETAILS ==========
        async function extractProductDetails() {
            const url = document.getElementById('extractUrl').value;
            if (!url) {
                alert('Please paste a product URL first!');
                return;
            }
            
            showMessage('giftMsg', '⏳ Extracting product details...', 'warning');
            
            // Simulate extraction - in real scenario, you'd call a backend API
            // For demo, we'll extract from URL patterns
            
            let product_name = '';
            let price = '';
            let image_url = '';
            let description = '';
            
            // Try to extract from Amazon URL
            if (url.includes('amazon')) {
                // Extract product name from URL
                const match = url.match(/\/dp\/[A-Z0-9]+\/([^\/?]+)/);
                if (match) {
                    product_name = match[1].replace(/-/g, ' ').substring(0, 100);
                }
                // Try to get ASIN for image
                const asinMatch = url.match(/\/dp\/([A-Z0-9]+)/);
                if (asinMatch) {
                    image_url = `https://images-na.ssl-images-amazon.com/images/P/${asinMatch[1]}.01.L.jpg`;
                }
                price = '49.99';
                description = 'Product from Amazon. Please update description.';
            }
            // Try to extract from Daraz URL
            else if (url.includes('daraz')) {
                const nameMatch = url.match(/\/i\/([^?]+)/);
                if (nameMatch) {
                    product_name = nameMatch[1].replace(/-/g, ' ');
                }
                price = '29.99';
                description = 'Product from Daraz. Please update description.';
            }
            // Generic extraction
            else {
                product_name = 'Product from link';
                price = '';
                description = '';
            }
            
            // If no name found
            if (!product_name) {
                product_name = 'Imported Product';
            }
            
            // Fill the form
            document.getElementById('product_name').value = product_name;
            document.getElementById('description').value = description;
            document.getElementById('price').value = price;
            document.getElementById('image_url').value = image_url;
            document.getElementById('product_link').value = url;
            
            // Show image preview if available
            if (image_url) {
                const previewDiv = document.getElementById('giftPreview');
                previewDiv.innerHTML = `<img src="${image_url}" style="max-width:150px; border-radius:5px;" onerror="this.style.display='none'"><br>
                                         <button type="button" class="remove-img" onclick="clearGiftPreview()">Remove</button>`;
                document.getElementById('giftDropZone').style.display = 'none';
            }
            
            showMessage('giftMsg', '✅ Product details extracted! Review and save.', 'success');
        }
        
        // ========== DRAG & DROP FOR ADD GIFT ==========
        setupDragDrop('giftDropZone', 'giftFileInput', 'giftPreview', 'image_url');
        
        function setupDragDrop(zoneId, inputId, previewId, urlInputId) {
            const zone = document.getElementById(zoneId);
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const urlInput = document.getElementById(urlInputId);
            
            zone.onclick = () => input.click();
            zone.ondragover = (e) => { e.preventDefault(); zone.style.background = '#e8f5e9'; };
            zone.ondragleave = () => { zone.style.background = '#fafafa'; };
            zone.ondrop = (e) => {
                e.preventDefault();
                zone.style.background = '#fafafa';
                const file = e.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        preview.innerHTML = `<img src="${ev.target.result}" style="max-width:150px; border-radius:5px;"><br>
                                             <button type="button" class="remove-img" onclick="clearPreview('${previewId}', '${zoneId}', '${inputId}', '${urlInputId}')">Remove</button>`;
                        zone.style.display = 'none';
                        if (urlInput) urlInput.value = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                }
            };
            input.onchange = () => { if (input.files[0]) zone.ondrop({ dataTransfer: { files: input.files } }); };
        }
        
        function clearPreview(previewId, zoneId, inputId, urlInputId) {
            document.getElementById(previewId).innerHTML = '';
            document.getElementById(zoneId).style.display = 'block';
            document.getElementById(inputId).value = '';
            if (urlInputId) document.getElementById(urlInputId).value = '';
        }
        
        function clearGiftPreview() {
            document.getElementById('giftPreview').innerHTML = '';
            document.getElementById('giftDropZone').style.display = 'block';
            document.getElementById('image_url').value = '';
        }
        
        function showMessage(containerId, message, type) {
            const container = document.getElementById(containerId);
            container.innerHTML = `<div class="message-popup message-${type}">${message}</div>`;
            setTimeout(() => container.innerHTML = '', 3000);
        }
        
        // ========== CREATE WISHLIST ==========
        setupDragDrop('createDropZone', 'createFileInput', 'createPreview', null);
        
        document.getElementById('createWishlistForm').onsubmit = async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const response = await fetch('ajax_create_wishlist.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage('createMsg', result.message, result.success ? 'success' : 'error');
            if (result.success) setTimeout(() => location.reload(), 1000);
        };
        
        // ========== ADD GIFT ITEM ==========
        document.getElementById('addGiftForm').onsubmit = async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const response = await fetch('ajax_add_gift.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage('giftMsg', result.message, result.success ? 'success' : 'error');
            if (result.success) {
                document.getElementById('addGiftForm').reset();
                document.getElementById('giftPreview').innerHTML = '';
                document.getElementById('giftDropZone').style.display = 'block';
                document.getElementById('extractUrl').value = '';
                setTimeout(() => location.reload(), 1000);
            }
        };
        
        // ========== ADD TO WISHLIST ==========
        document.getElementById('addToWishlistForm').onsubmit = async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const response = await fetch('ajax_add_to_wishlist.php', { method: 'POST', body: formData });
            const result = await response.json();
            showMessage('addToMsg', result.message, result.success ? 'success' : 'error');
            if (result.success) setTimeout(() => closeModal('addToWishlistModal'), 1500);
        };
        
        // ========== MANAGE WISHLISTS ==========
        async function loadManageWishlists() {
            const response = await fetch('ajax_get_wishlists.php');
            const wishlists = await response.json();
            const container = document.getElementById('wishlistList');
            container.innerHTML = wishlists.map(w => `
                <div style="border-bottom:1px solid #eee; padding:15px; display:flex; justify-content:space-between; align-items:center;">
                    <span><strong>${escapeHtml(w.list_name)}</strong></span>
                    <div>
                        <button onclick="editWishlist(${w.wishlist_id})" style="background:#ffc107; padding:5px 15px; margin:0 5px;">✏️ Edit</button>
                        <button onclick="deleteWishlist(${w.wishlist_id})" style="background:#dc3545; color:white; padding:5px 15px;">🗑️ Delete</button>
                    </div>
                </div>
            `).join('');
        }
        
        async function editWishlist(id) {
            const newName = prompt('Enter new wishlist name:');
            if (newName) {
                const response = await fetch('ajax_edit_wishlist.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `wishlist_id=${id}&new_name=${encodeURIComponent(newName)}`
                });
                const result = await response.json();
                showMessage('manageMsg', result.message, result.success ? 'success' : 'error');
                if (result.success) loadManageWishlists();
            }
        }
        
        async function deleteWishlist(id) {
            if (confirm('Delete this wishlist? All items will be removed!')) {
                const response = await fetch('ajax_delete_wishlist.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `wishlist_id=${id}`
                });
                const result = await response.json();
                showMessage('manageMsg', result.message, result.success ? 'success' : 'error');
                if (result.success) {
                    loadManageWishlists();
                    setTimeout(() => location.reload(), 1000);
                }
            }
        }
        
        // ========== VIEW WISHLIST ITEMS ==========
        async function viewWishlistItems(id) {
            const response = await fetch(`ajax_get_items.php?wishlist_id=${id}`);
            const data = await response.json();
            document.getElementById('viewTitle').innerHTML = `🎁 ${escapeHtml(data.wishlist_name)}`;
            
            if (data.items.length === 0) {
                document.getElementById('itemsList').innerHTML = '<p style="text-align:center; padding:20px;">No items in this wishlist.</p>';
            } else {
                document.getElementById('itemsList').innerHTML = data.items.map(item => `
                    <div style="border-bottom:1px solid #eee; padding:15px; display:flex; gap:15px; align-items:center;">
                        <img src="${escapeHtml(item.image_url || 'https://via.placeholder.com/60')}" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                        <div style="flex:1;">
                            <strong>${escapeHtml(item.product_name)}</strong>
                            <p style="font-size:12px; color:#666;">${escapeHtml(item.description || '')}</p>
                            <span style="color:#4CAF50;">$${item.price}</span>
                        </div>
                        <button onclick="removeItem(${item.item_id}, ${id})" style="background:#dc3545; color:white; border:none; padding:5px 15px; border-radius:5px;">Remove</button>
                    </div>
                `).join('');
            }
            openModal('viewItemsModal');
        }
        
        async function removeItem(itemId, wishlistId) {
            if (confirm('Remove this item from wishlist?')) {
                const response = await fetch('ajax_remove_item.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `item_id=${itemId}&wishlist_id=${wishlistId}`
                });
                const result = await response.json();
                if (result.success) viewWishlistItems(wishlistId);
            }
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        // Load manage wishlists when modal opens
        document.querySelector('#manageWishlistModal .modal-content').addEventListener('click', function(e) {
            if (e.target.closest('.close-modal')) return;
            loadManageWishlists();
        });
        
// ========== EXTRACT PRODUCT FROM AMAZON LINK ==========
async function extractProductDetails() {
    const url = document.getElementById('extractUrl').value;
    if (!url) {
        alert('Please paste an Amazon product link!');
        return;
    }
    
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '⏳ Extracting...';
    btn.disabled = true;
    
    showMessage('giftMsg', '⏳ Fetching product details from Amazon... This may take a few seconds.', 'warning');
    
    try {
        const response = await fetch('extract_product.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'url=' + encodeURIComponent(url)
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Fill the form
            if (data.product_name) document.getElementById('product_name').value = data.product_name;
            if (data.description) document.getElementById('description').value = data.description;
            if (data.price) document.getElementById('price').value = data.price;
            if (data.image_url) document.getElementById('image_url').value = data.image_url;
            document.getElementById('product_link').value = url;
            
            // Show image preview if available
            if (data.image_url) {
                const previewDiv = document.getElementById('giftPreview');
                previewDiv.innerHTML = `<img src="${data.image_url}" style="max-width:150px; border-radius:5px;" onerror="this.style.display='none'"><br>
                                         <button type="button" class="remove-img" onclick="clearGiftPreview()">Remove</button>`;
                document.getElementById('giftDropZone').style.display = 'none';
            }
            
            let extractedItems = [];
            if (data.product_name) extractedItems.push('Name');
            if (data.price) extractedItems.push('Price');
            if (data.image_url) extractedItems.push('Image');
            if (data.description) extractedItems.push('Description');
            
            showMessage('giftMsg', `✅ Extracted: ${extractedItems.join(', ')}. Review and save.`, 'success');
        } else {
            showMessage('giftMsg', '⚠️ Could not extract. Please fill manually.', 'error');
        }
    } catch (error) {
        showMessage('giftMsg', '❌ Extraction failed. Please fill manually.', 'error');
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}
    </script>
</body>
</html>