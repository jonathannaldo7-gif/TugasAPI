<?php

namespace App\Services;

use Config\LibraryApi;

class LibraryService
{
    protected LibraryApi $config;

    public function __construct()
    {
        $this->config = config('LibraryApi');
    }

    // ======================
    // 📚 GET ALL BOOKS
    // ======================
    public function getBooks(array $params = []): array
    {
        $url = $this->config->baseUrl . '/books';

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        return $this->fetch($url);
    }

    // ======================
    // 📖 DETAIL BOOK
    // ======================
    public function getBook(int $id): array
    {
        return $this->fetch($this->config->baseUrl . '/books/' . $id);
    }

    // ======================
    // 👤 GET MEMBERS
    // ======================
    public function getMembers(): array
    {
        return $this->fetch($this->config->baseUrl . '/members');
    }

    // ======================
    // 🔧 CORE CURL
    // ======================
    private function fetch(string $url, string $method = 'GET', array $body = []): array
    {
        $ch = curl_init();

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json'
            ],
        ];

        if ($method === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($body);
        }

        curl_setopt_array($ch, $options);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            return ['error' => $error];
        }

        $data = json_decode($response, true);

        if ($httpCode >= 400) {
            return ['error' => $data['message'] ?? 'Error API'];
        }

        return $data;
    }
}
