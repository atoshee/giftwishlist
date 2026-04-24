<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] != "POST" || empty($_POST['url'])) {
    echo json_encode(['success' => false, 'message' => 'No URL provided']);
    exit();
}

$url = $_POST['url'];
$result = ['success' => false, 'product_name' => '', 'description' => '', 'price' => '', 'image_url' => ''];

// Try to get page content
$html = @file_get_contents($url);
if (!$html) {
    echo json_encode(['success' => false, 'message' => 'Could not fetch URL']);
    exit();
}

// Try to find product name
if (preg_match('/<title>(.*?)<\/title>/i', $html, $matches)) {
    $title = $matches[1];
    // Clean up title
    $title = preg_replace('/\s*[–\-|].*$/', '', $title);
    $title = preg_replace('/\s*(Amazon|Daraz|Shopee|Walmart|eBay)\s*.*$/i', '', $title);
    $result['product_name'] = trim($title);
}

// Try to find price
if (preg_match('/price[^>]*>.*?[\$€£]?(\d+(?:[.,]\d{2})?)/i', $html, $matches)) {
    $result['price'] = str_replace(',', '.', $matches[1]);
} elseif (preg_match('/[\$€£](\d+(?:[.,]\d{2})?)/i', $html, $matches)) {
    $result['price'] = str_replace(',', '.', $matches[1]);
}

// Try to find image
if (preg_match('/<meta[^>]*property="og:image"[^>]*content="([^"]+)"/i', $html, $matches)) {
    $result['image_url'] = $matches[1];
} elseif (preg_match('/<img[^>]*class="[^"]*product-image[^"]*"[^>]*src="([^"]+)"/i', $html, $matches)) {
    $result['image_url'] = $matches[1];
} elseif (preg_match('/<img[^>]*id="[^"]*product[^"]*"[^>]*src="([^"]+)"/i', $html, $matches)) {
    $result['image_url'] = $matches[1];
}

// Try to find description
if (preg_match('/<meta[^>]*name="description"[^>]*content="([^"]+)"/i', $html, $matches)) {
    $result['description'] = substr(trim($matches[1]), 0, 500);
} elseif (preg_match('/<div[^>]*class="[^"]*description[^"]*"[^>]*>(.*?)<\/div>/is', $html, $matches)) {
    $desc = trim(strip_tags($matches[1]));
    $result['description'] = substr($desc, 0, 500);
}

$result['success'] = true;
echo json_encode($result);
?>