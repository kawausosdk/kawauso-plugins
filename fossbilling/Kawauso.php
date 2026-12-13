<?php

class Payment_Adapter_Kawauso
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getHtml(array $invoice): string
    {
        $payload = json_encode([
            'version' => 1,
            'settlement_asset' => $this->config['asset'] ?? 'XMR',
            'settlement_address' => $this->config['address'] ?? '',
            'amount_atomic' => (string) ($invoice['total'] ?? '0'),
        ], JSON_THROW_ON_ERROR);
        $fragment = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $url = rtrim($this->config['base_url'] ?? '', '/') . '/pay#' . $fragment;
        return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Pay with Kawauso</a>';
    }

    public function verifySignature(string $body, string $headerSig): bool
    {
        $expected = hash_hmac('sha256', $body, $this->config['webhook_secret'] ?? '');
        return hash_equals($expected, strtolower($headerSig));
    }
}
