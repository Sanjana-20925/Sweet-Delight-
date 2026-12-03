<?php
// Set the response header to tell the client (browser) that the data is JSON
header('Content-Type: application/json');

// --- 1. Validate Input ---
$search_id = isset($_GET['id']) ? trim($_GET['id']) : null;
$search_name = isset($_GET['name']) ? trim($_GET['name']) : null;

// If neither ID nor Name is provided, exit with an error
if (!$search_id && !$search_name) {
    http_response_code(400); // Bad Request
    echo json_encode(["error" => "Either Product ID or Product Name is required."]);
    exit();
}


// --- 2. Read and Decode Data ---
$json_file = 'data.json'; 
if (!file_exists($json_file)) {
    http_response_code(500); // Internal Server Error
    echo json_encode(["error" => "Data file not found."]);
    exit();
}

$products = json_decode(file_get_contents($json_file), true);

if ($products === null || !is_array($products)) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid JSON data format."]);
    exit();
}


// --- 3. Search Logic (Prioritize ID) ---
$found_product = null;

foreach ($products as $product) {
    // Search by ID (if provided)
    if ($search_id && isset($product['id'])) {
        // Use strcasecmp for a case-insensitive comparison
        if (strcasecmp($product['id'], $search_id) === 0) {
            $found_product = $product;
            break; 
        }
    } 
    // If ID was NOT provided, or didn't match, search by Name
    else if (!$search_id && $search_name && isset($product['name'])) {
        // Use strcasecmp for a case-insensitive comparison
        if (strcasecmp($product['name'], $search_name) === 0) {
            $found_product = $product;
            break; 
        }
    }
}


// --- 4. Output Result ---
if ($found_product) {
    // Product found: output the single record as a JSON object
    echo json_encode($found_product);
} else {
    // Product not found: output an appropriate 404 error
    http_response_code(404); // Not Found
    echo json_encode(["error" => "Product not found."]);
}

?>
