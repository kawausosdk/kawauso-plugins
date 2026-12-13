<?php

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

function kawauso_link(array $params): string
{
    $payload = json_encode([
        'version' => 1,
        'settlement_asset' => $params['asset'] ?? 'XMR',
        'settlement_address' => $params['address'] ?? '',
        'amount_atomic' => (string) ($params['amount'] ?? '0'),
    ], JSON_THROW_ON_ERROR);
    $fragment = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    $url = rtrim($params['baseUrl'] ?? '', '/') . '/pay#' . $fragment;
    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Pay with Kawauso</a>';
}

function kawauso_verify_hmac(string $payload, string $signature, string $secret): bool
{
    $expected = hash_hmac('sha256', $payload, $secret);
    return hash_equals($expected, strtolower($signature));
}
