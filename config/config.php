<?php

declare(strict_types=1);

define('BASE_URL', '/ExtasIT');

function base_url(string $path = ''): string {
    $normalized = '/' . ltrim($path, '/');
    return BASE_URL . ($normalized === '/' ? '' : $normalized);
}


// <?php

// declare(strict_types=1);

// $host = $_SERVER['HTTP_HOST'] ?? '';

// if (
//     $host === 'localhost' ||
//     $host === '127.0.0.1' ||
//     str_starts_with($host, 'localhost:')
// ) {
//     // XAMPP
//     define('BASE_URL', '/ExtasIT');
// } else {
//     // Live: https://extasit.com
//     define('BASE_URL', '');
// }

// function base_url(string $path = ''): string
// {
//     $normalized = '/' . ltrim($path, '/');

//     return BASE_URL . ($normalized === '/' ? '' : $normalized);
// }