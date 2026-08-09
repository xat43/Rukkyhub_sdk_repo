<?php

namespace Rukkyhub;

class Client
{
    const DEFAULT_BASE_URL = 'https://rukkyhub.com/api/v1';

    protected $apiKey;
    protected $baseUrl;
    protected $timeout;

    public function __construct(string $apiKey, string $baseUrl = self::DEFAULT_BASE_URL, int $timeout = 30)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    /**
     * Send a request to the RukkyHub API.
     *
     * @param string $action
     * @param array  $params
     * @return array
     * @throws RukkyhubException
     */
    public function request(string $action, array $params = []): array
    {
        $data = array_merge(['action' => $action], $params);

        $ch = curl_init($this->baseUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'X-API-KEY: ' . $this->apiKey,
                'Accept: application/json',
            ],
        ]);

        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($errno !== 0) {
            throw new RukkyhubException('cURL error: ' . $error, $errno);
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            throw new RukkyhubException('Invalid API response (HTTP ' . $httpCode . ')', $httpCode);
        }

        if ($httpCode >= 400 || isset($decoded['error'])) {
            $message = (string) ($decoded['error'] ?? 'RukkyHub API request failed');
            throw new RukkyhubException($message, $httpCode, $decoded);
        }

        return $decoded;
    }

    public function balance(): array
    {
        return $this->request('balance');
    }

    public function services(array $params = []): array
    {
        return $this->request('services', $params);
    }

    public function add(int $service, string $link, int $quantity = 1, array $extra = []): array
    {
        return $this->request('add', array_merge(['service' => $service, 'link' => $link, 'quantity' => $quantity], $extra));
    }

    public function addCustomComments(int $service, string $link, array $comments): array
    {
        return $this->request('add', [
            'service' => $service,
            'link' => $link,
            'comments' => implode("\n", $comments),
        ]);
    }

    public function addBulk(array $orders): array
    {
        return $this->request('add_bulk', ['orders' => json_encode($orders)]);
    }

    public function status($order): array
    {
        return $this->request('status', ['order' => $order]);
    }

    public function cancel($order): array
    {
        return $this->request('cancel', ['order' => $order]);
    }

    public function vtuAirtime(string $serviceName, string $phone, $amount, string $pin): array
    {
        return $this->request('vtu_airtime', [
            'service_name' => $serviceName,
            'phone' => $phone,
            'amount' => $amount,
            'pin' => $pin,
        ]);
    }

    public function vtuData(string $network, string $plan, string $phone, string $pin): array
    {
        return $this->request('vtu_data', [
            'network' => $network,
            'plan' => $plan,
            'phone' => $phone,
            'pin' => $pin,
        ]);
    }

    public function vtuCable(string $cable, string $package, string $phone, string $pin): array
    {
        return $this->request('vtu_cable', [
            'cable' => $cable,
            'package' => $package,
            'phone' => $phone,
            'pin' => $pin,
        ]);
    }

    public function vtuStatus($order): array
    {
        return $this->request('vtu_status', ['order' => $order]);
    }

    public function giftcardCards(): array
    {
        return $this->request('giftcard_cards');
    }

    /**
     * Fallback for any action.
     */
    public function __call($name, $arguments)
    {
        return $this->request(strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $name)), $arguments[0] ?? []);
    }
}
