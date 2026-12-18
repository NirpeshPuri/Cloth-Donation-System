<?php

// Pusher expects a scheme ("https"), not a URL ("https://"). Normalize
// accidental URL-style values and omit host entirely for Pusher Channels.
$pusherScheme = strtolower(str_replace([':', '/', '\\'], '', trim((string) env('PUSHER_SCHEME', 'https'))));
$pusherScheme = in_array($pusherScheme, ['http', 'https'], true) ? $pusherScheme : 'https';

$pusherCluster = trim((string) env('PUSHER_APP_CLUSTER', 'mt1')) ?: 'mt1';
$pusherHost = trim(str_replace('\\', '', (string) env('PUSHER_HOST', '')));
$pusherHost = preg_replace('#^https?://#i', '', $pusherHost);
$pusherHost = rtrim($pusherHost, '/');

// Pusher Channels uses this host for a blank PUSHER_HOST. Providing it
// explicitly prevents an empty host from ever producing "https://:443".
if ($pusherHost === '') {
    $pusherHost = 'api-'.$pusherCluster.'.pusher.com';
}

$pusherOptions = [
    'cluster' => $pusherCluster,
    'host' => $pusherHost,
    'port' => env('PUSHER_PORT', 443),
    'scheme' => $pusherScheme,
    'useTLS' => $pusherScheme === 'https',
];

// The web server may use a different php.ini than the CLI. Give Pusher's
// Guzzle client an app-local CA bundle so HTTPS verification is consistent.
$pusherCaBundle = env('PUSHER_CA_BUNDLE', storage_path('certificates/cacert.pem'));
$pusherVerifySsl = filter_var(env('PUSHER_SSL_VERIFY', true), FILTER_VALIDATE_BOOL);
$pusherClientOptions = ! $pusherVerifySsl
    ? ['verify' => false]
    : (is_file($pusherCaBundle) ? ['verify' => $pusherCaBundle] : []);

return [

    'default' => env('BROADCAST_CONNECTION', 'null'),

    'connections' => [
        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => $pusherOptions,
            'client_options' => $pusherClientOptions,
        ],
    ],
];
