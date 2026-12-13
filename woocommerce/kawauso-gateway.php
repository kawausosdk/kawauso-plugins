<?php

if (!defined('ABSPATH')) {
    exit;
}

class WC_Gateway_Kawauso
{
    public string $id = 'kawauso';

    public function build_checkout_url(string $base_url, array $fragment): string
    {
        $json = wp_json_encode($fragment);
        $encoded = rtrim(strtr(base64_encode((string) $json), '+/', '-_'), '=');
        return untrailingslashit($base_url) . '/pay#' . $encoded;
    }

    public function verify_webhook_signature(string $raw_body, string $secret): bool
    {
        $sig = $_SERVER['HTTP_X_PRIVACYPAY_SIGNATURE'] ?? '';
        $expected = hash_hmac('sha256', $raw_body, $secret);
        return hash_equals($expected, strtolower((string) $sig));
    }
}
