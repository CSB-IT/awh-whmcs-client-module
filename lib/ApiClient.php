<?php

namespace WHMCS\Module\Registrar\Awh;

require_once __DIR__ . '/ApiConnectionException.php';

class ApiClient
{
    private const LIVE_URL = 'https://api.awh.hu';
    private const TEST_URL = 'https://api-dev.awh.hu';

    private string $apiToken;
    private string $baseUrl;
    private array $lastResponse = [];

    public function __construct(string $apiToken, bool $testMode = false)
    {
        $this->apiToken = $apiToken;
        $this->baseUrl = $testMode ? self::TEST_URL : self::LIVE_URL;
    }

    /**
     * Make a GET request.
     *
     * @param string $endpoint e.g. '/domains' or '/domains/example.com/nameservers'
     * @param array $queryParams Optional query string parameters
     * @return array The 'data' key from the JSON response
     * @throws ApiConnectionException when the API cannot be reached
     * @throws \Exception on API error
     */
    public function get(string $endpoint, array $queryParams = []): array
    {
        return $this->request('GET', $endpoint, $queryParams);
    }

    /**
     * Make a POST request.
     *
     * @param string $endpoint
     * @param array $body JSON body data
     * @return array The 'data' key from the JSON response
     * @throws \Exception
     */
    public function post(string $endpoint, array $body = []): array
    {
        return $this->request('POST', $endpoint, [], $body);
    }

    /**
     * Make a PUT request.
     *
     * @param string $endpoint
     * @param array $body JSON body data
     * @return array The 'data' key from the JSON response
     * @throws \Exception
     */
    public function put(string $endpoint, array $body = []): array
    {
        return $this->request('PUT', $endpoint, [], $body);
    }

    /**
     * Make a PATCH request.
     *
     * @param string $endpoint
     * @param array $body JSON body data
     * @return array The 'data' key from the JSON response
     * @throws \Exception
     */
    public function patch(string $endpoint, array $body = []): array
    {
        return $this->request('PATCH', $endpoint, [], $body);
    }

    /**
     * Make a DELETE request.
     *
     * @param string $endpoint
     * @return array The 'data' key from the JSON response
     * @throws \Exception
     */
    public function delete(string $endpoint): array
    {
        return $this->request('DELETE', $endpoint);
    }

    /**
     * Get the full last response (status + data or error).
     */
    public function getLastResponse(): array
    {
        return $this->lastResponse;
    }

    /**
     * Core HTTP request method.
     */
    private function request(string $method, string $endpoint, array $queryParams = [], array $body = []): array
    {
        $url = $this->baseUrl . $endpoint;

        if (!empty($queryParams)) {
            $url .= '?' . http_build_query($queryParams);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

        $headers = [
            'Authorization: Bearer ' . $this->apiToken,
            'Accept: application/json',
        ];

        if ($method !== 'GET' && !empty($body)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            $headers[] = 'Content-Type: application/json';
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        $rawResponse = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new ApiConnectionException('cURL Error: ' . $error);
        }

        curl_close($ch);

        // Log the API call via WHMCS module logging
        // The $action string is built from method + endpoint for readability
        $logAction = $method . ' ' . $endpoint;
        $logRequest = $method === 'GET' ? $queryParams : $body;
        logModuleCall('awh', $logAction, $logRequest, $rawResponse, null, [$this->apiToken]);

        $decoded = json_decode($rawResponse, true);
        if (!is_array($decoded)) {
            throw new \Exception('Invalid JSON response from API');
        }

        $this->lastResponse = $decoded;

        // Check for API-level errors
        if (($decoded['status'] ?? '') === 'error') {
            $errorMsg = $decoded['error']['message'] ?? 'Unknown API error';
            $errorCode = $decoded['error']['code'] ?? 'API_ERROR';
            throw new \Exception('[' . $errorCode . '] ' . $errorMsg);
        }

        // Return the data payload
        return $decoded['data'] ?? [];
    }

    /**
     * Create an ApiClient from WHMCS module params.
     * Convenience factory method.
     *
     * @param array $params The WHMCS module $params array
     * @return self
     */
    public static function fromParams(array $params): self
    {
        return new self(
            $params['ApiToken'] ?? '',
            ($params['TestMode'] ?? '') === 'on'
        );
    }
}
