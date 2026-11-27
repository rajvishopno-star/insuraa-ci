<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parsedata_lib {

    private $api_url = 'https://parsedata.insuraa.in/parse';

    public function extract_pdf_from_url($fileUrl)
    {
        $payload = json_encode([
            'file_url' => trim($fileUrl)
        ]);

        $ch = curl_init($this->api_url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT        => 300,
            CURLOPT_CONNECTTIMEOUT => 60,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            return [
                'error' => curl_error($ch)
            ];
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

