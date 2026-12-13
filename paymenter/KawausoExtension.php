<?php

namespace App\Extensions\Gateways\Kawauso;

class KawausoExtension
{
    public function getCheckoutUrl(string $baseUrl, array $fragment): string
    {
        $json = json_encode($fragment, JSON_THROW_ON_ERROR);
        $b64 = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        return rtrim($baseUrl, '/') . '/pay#' . $b64;
    }

    public function verifyWebhook(string $payload, string $signature, string $secret): bool
    {
        $expected = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expected, strtolower($signature));
    }
}
