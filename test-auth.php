<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Auth Debug Test</title>
</head>
<body>
    <h1>Authentication Debug</h1>
    
    <h2>PHP $_COOKIE:</h2>
    <pre><?php print_r($_COOKIE); ?></pre>
    
    <h2>Token from Cookie:</h2>
    <pre><?php 
    $token = $_COOKIE['token'] ?? 'NOT FOUND';
    echo $token;
    ?></pre>
    
    <h2>JWT Decode Test:</h2>
    <pre><?php
    require_once('./bootstrap.php');
    use _Helpers\JWT;
    
    if (isset($_COOKIE['token'])) {
        $jwt = new JWT();
        print_r($_COOKIE['token']);
        $payload = $jwt->decodeJWT($_COOKIE['token']);
        echo "Payload:\n";
        print_r($payload);
        
        if ($payload) {
            echo "\n\nRole: " . ($payload['role'] ?? 'NOT SET');
            echo "\nIs Admin: " . (($payload['role'] ?? '') === 'admin' ? 'YES' : 'NO');
        } else {
            echo "\n\nFailed to decode JWT!";
        }
    } else {
        echo "No token cookie found!";
    }
    $token = $_COOKIE['token'] ?? '';
    $secret = getenv('JWT_SECRET') !== false ? getenv('JWT_SECRET') : 'rijhubaltoken8888812ddd';
    echo "secret(len=" . strlen($secret) . ") md5=" . md5($secret) . "\n\n";

    $parts = explode('.', $token);
    $headerPayload = $parts[0] . '.' . $parts[1];

    $expected_raw = hash_hmac('sha256', $headerPayload, $secret, true);
    $expected_b64url = rtrim(strtr(base64_encode($expected_raw), '+/', '-_'), '=');
    $actual_b64url = $parts[2];

    echo "expected_b64url= $expected_b64url\n";
    echo "actual_b64url=   $actual_b64url\n\n";

    echo 'sig_match: ';
    var_dump(hash_equals($expected_raw, base64_decode(strtr($actual_b64url, '-_', '+/') . str_repeat('=', (4 - strlen($actual_b64url) % 4) % 4))));
    echo "len=".strlen($secret)." md5=".md5($secret)."\n";
    foreach (str_split($secret) as $i=>$c) printf("%02d:%02x ", $i, ord($c));
    print_r(getenv('JWT_SECRET'));
    ?></pre>
    
    <h2>JavaScript Cookie:</h2>
    <pre id="js-cookie"></pre>
    
    <script>
        document.getElementById('js-cookie').textContent = document.cookie;
    </script>
</body>
</html>
