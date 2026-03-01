<?php
// Simple endpoint to set a same-origin HttpOnly token cookie for /aa/.
// Accepts POST with form-encoded or JSON body. Responds to OPTIONS for preflight.
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'OPTIONS') {
    // Allow simple preflight from browser (no CORS needed for same-origin but safe)
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    echo json_encode(['success' => true, 'message' => 'OK']);
    exit();
}

if ($method !== 'POST') {
    http_response_code(405);
    // Return debug info to help trace callers
    $debug = [
        'success' => false,
        'message' => 'Method not allowed',
        'request_method' => $method,
        'remote_addr' => $_SERVER['REMOTE_ADDR'] ?? null,
    ];
    // Log for server-side inspection
    error_log('set_token.php: Method not allowed from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    echo json_encode($debug);
    exit();
}

$token = null;

// Try form-encoded
if (isset($_POST['token']) && !empty($_POST['token'])) {
    $token = $_POST['token'];
}

// Try JSON body
if (!$token) {
    $raw = file_get_contents('php://input');
    if ($raw) {
        $json = json_decode($raw, true);
        if (is_array($json) && !empty($json['token'])) {
            $token = $json['token'];
        }
    }
}

if (!$token) {
    http_response_code(400);
    // Return debug info (mask token absence)
    $debug = ['success' => false, 'message' => 'Missing token', 'request_method' => $method];
    error_log('set_token.php: Missing token for request from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . ' raw:' . substr((string)$raw,0,200));
    echo json_encode($debug);
    exit();
}

// Set cookie for the /aa path so middleware can read it on subsequent requests.
$expire = time() + 7 * 24 * 3600; // 7 days
// Use setcookie; path is /aa/ to match middleware redirects
// HttpOnly true so JS cannot read it; secure flag omitted for local dev
setcookie('token', $token, $expire, '/aa/', '', false, true);

$masked = substr($token, 0, 8) . '...' . substr($token, -6);
error_log('set_token.php: token set for ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . ' token_preview:' . $masked);

// Return success with limited debug info
echo json_encode(['success' => true, 'token_preview' => $masked]);
exit();
