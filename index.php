<!-- Tries to time out visitors if they arent authorized... otherwise has a maze of links for scrapers -->

<?php

// Log all visitors immediately
if ($_SERVER['REMOTE_ADDR'] != '192.168.1.1' && $_SERVER['REMOTE_ADDR'] != '86.20.93.238') {
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $log_file = ($request_uri === '/') ? 'visitors.txt' : 'breachers.txt';
    $ips_file = ($request_uri === '/') ? 'ips.txt' : 'breacher-ips.txt';
    
    # get all the current ip's in the naughty list
    $existing_ips = file_exists($ips_file) ? file($ips_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
    
    
    
    # write log
    $log_entry = "\n-------------------------\nREQUEST_URI: " . $request_uri .
                 "\nPORT: " . ($_SERVER['REMOTE_PORT'] ?? '') .
                 "\nDate and time: " . date("Y.m.d, H:i:s") .
                 "\nBrowser: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown') .
                 "\nIP-address: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n";

    if ($handle = fopen($log_file, 'a')) {
        fwrite($handle, $log_entry);
        fclose($handle);
    }

    # check if ip already in naughty list
    if (!in_array($ip, $existing_ips)) {
        if ($handle = fopen($ips_file, 'a')) {
            fwrite($handle, $ip . "\n");
            fclose($handle);
            if ($ips_file === 'breacher-ips.txt') {
                if ($hantle = fopen('breacher-rules.txt', 'a')) {
                    $rule = 'ipfw add 100 deny ip from ' . $ip . ' to any';
                    fwrite($hantle, $rule . "\n");
                    fclose($hantle);
                }
            }
        }
    }
}

// List of allowed IP addresses
$allowed_ips = ['86.20.93.238', '127.0.0.1', '::1', '192.168.1.1'];

// If IP not allowed, simulate no server
if (!in_array($_SERVER['REMOTE_ADDR'], $allowed_ips)) {
    // Delay to simulate a "dead" connection
    sleep(rand(8, 15)); // wait 8-15 seconds randomly

    // Drop the connection without sending anything
    header_remove(); // Remove any headers that might have been set
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
    exit; // Exit silently
}

// For allowed visitors: show the loop counter
$count = isset($_GET['count']) ? intval($_GET['count']) + 1 : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loop #<?= $count ?></title>
</head>
<body>
    <h1>Loop Count: <?= $count ?></h1>
    <p><a href="?count=<?= $count ?>">Keep looping</a></p>
</body>
</html>
