<?php

namespace Kimet\Trade\Connectors;

class BaseHttpConnector extends \Kimet\Trade\Connectors\BaseConnector
{
    protected $baseUrl;
    protected $headers = [];

    public function __construct($baseUrl, array $headers = [])
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->headers = $headers;
    }

    protected function request($method, $endpoint, $data = null, $responseClassData = false)
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
        $ch = curl_init();

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $this->formatHeaders($this->headers),
        ];

        if (in_array(strtoupper($method), ['POST', 'PUT']) && $data !== null) {
            $options[CURLOPT_POSTFIELDS] = $this->prepareBodyPostData($data);
        }

        curl_setopt_array($ch, $options);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($error) throw new \Exception("cURL error: $error");

        return [
            'status' => $httpCode,
            'body' => $this->processResponseBody($response, $responseClassData),
        ];
    }

    protected function prepareBodyPostData($data)
    {
        return is_array($data) ? http_build_query($data) : $data;
    }

    protected function processResponseBody($response, $dataClass = false)
    {
        if (is_string($response)) {

            return $dataClass ? new $dataClass(json_decode($response, true)) : json_decode($response, true);
        }

        return $dataClass ? new $dataClass($response) : $response;
    }

    public function get($endpoint, array $params = [], $responseClassData = false)
    {
        if (!empty($params)) {
            $endpoint .= '?' . http_build_query($params);
        }
        return $this->request('GET', $endpoint, null, $responseClassData);
    }

    public function post($endpoint, $data = null, $responseClassData = false)
    {
        return $this->request('POST', $endpoint, $data, $responseClassData);
    }

    public function put($endpoint, $data = null, $responseClassData = false)
    {
        return $this->request('PUT', $endpoint, $data, $responseClassData);
    }

    protected function formatHeaders(array $headers)
    {
        $result = [];
        foreach ($headers as $key => $value) {
            $result[] = "$key: $value";
        }
        return $result;
    }
}