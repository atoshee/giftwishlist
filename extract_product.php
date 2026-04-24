<?php
header('Content-Type: application/json');

if (!isset($_POST['url'])) {
    echo json_encode(['success' => false, 'message' => 'No URL provided']);
    exit();
}

$url = $_POST['url'];
$result = [
    'success' => false,
    'product_name' => '',
    'description' => '',
    'price' => '',
    'image_url' => '',
    'product_link' => $url
];

// Extract ASIN from Amazon URL
preg_match('/(?:dp|product)\/([A-Z0-9]{10})/', $url, $matches);
if (isset($matches[1])) {
    $asin = $matches[1];
    
    // Using Amazon's product advertising API alternative - direct product page
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n" .
                        "Accept-Language: en-US,en;q=0.9\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    
    // Try to fetch the product page
    $amazonUrl = "https://www.amazon.com/dp/{$asin}";
    $html = @file_get_contents($amazonUrl, false, $context);
    
    if ($html) {
        // Extract Product Name from JSON data
        if (preg_match('/"productTitle":"([^"]+)"/', $html, $match)) {
            $result['product_name'] = html_entity_decode($match[1]);
        } elseif (preg_match('/<title>([^<]+)<\/title>/', $html, $match)) {
            $title = $match[1];
            $title = preg_replace('/\s*:\s*Amazon\.com:?\s*/', '', $title);
            $title = preg_replace('/\s*\|.*$/', '', $title);
            $result['product_name'] = trim($title);
        }
        
        // Extract Price
        if (preg_match('/"priceToPay":"(\d+(?:\.\d{2})?)"/', $html, $match)) {
            $result['price'] = $match[1];
        } elseif (preg_match('/<span class="a-price-whole">(\d+)<\/span>.*?<span class="a-price-fraction">(\d+)<\/span>/s', $html, $match)) {
            $result['price'] = $match[1] . '.' . $match[2];
        } elseif (preg_match('/"displayPrice":"\$(\d+(?:\.\d{2})?)"/', $html, $match)) {
            $result['price'] = $match[1];
        }
        
        // Extract Image URL
        if (preg_match('/"large":"(https:\\/\\/[^"]+)"/', $html, $match)) {
            $result['image_url'] = str_replace('\\/', '/', $match[1]);
        } elseif (preg_match('/<img[^>]*src="(https:\\/\\/m\.media-amazon\.com\/images\/I\/[^"]+\.jpg)"/', $html, $match)) {
            $result['image_url'] = $match[1];
        } else {
            // Fallback image URL
            $result['image_url'] = "https://images-na.ssl-images-amazon.com/images/P/{$asin}.01.L.jpg";
        }
        
        // Extract Description (About this item)
        if (preg_match('/<div id="feature-bullets" class="[^"]*">(.*?)<\/div>/s', $html, $match)) {
            $desc = strip_tags($match[1]);
            $desc = preg_replace('/\s+/', ' ', $desc);
            $desc = trim($desc);
            // Clean up the description
            $desc = str_replace('›', '', $desc);
            $desc = preg_replace('/\s*See more\s*/', '', $desc);
            $result['description'] = substr($desc, 0, 800);
        }
        
        // If still no description, try alternative
        if (empty($result['description']) && preg_match('/<div id="productDescription"[^>]*>(.*?)<\/div>/s', $html, $match)) {
            $result['description'] = trim(strip_tags($match[1]));
        }
        
        $result['success'] = true;
    }
}

// If ASIN extraction failed, try to get from URL directly
if (!$result['success'] && !empty($url)) {
    $html = @file_get_contents($url);
    if ($html && preg_match('/<title>([^<]+)<\/title>/', $html, $match)) {
        $result['product_name'] = trim($match[1]);
        $result['success'] = true;
    }
}

// Remove any null values
foreach ($result as $key => $value) {
    if (empty($value) && $key !== 'success' && $key !== 'product_link') {
        $result[$key] = '';
    }
}

echo json_encode($result);
?>