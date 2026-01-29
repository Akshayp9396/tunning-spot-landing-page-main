
<?php


header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Content-Type-Options: nosniff');

header('X-XSS-Protection: 1; mode=block');     
header('Expect-CT: max-age=0');  
header('Feature-Policy: geolocation=(), microphone=(), camera=()'); 
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
header_remove('Server');
header('X-Powered-By:');

header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://fonts.googleapis.com https://fonts.gstatic.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self'  https:; font-src 'self' https://fonts.gstatic.com; connect-src 'self'; frame-ancestors 'none'");


header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

if ($_SERVER['REQUEST_METHOD'] === 'TRACE') {
    http_response_code(405);
    header('Content-Type: text/plain');
    exit('Method Not Allowed');
}

ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');

?>