<?

class AnalyticsServerSide
{
    private $fb_pixel_id       = '727255070184437';
    private $fb_access_token   = 'EAAPPKWAFg4kBS3GMu6OylOH4xydnnVat1QVSJB6WsI6ZA7qlRwnBf7TPJZCoLQomeKzUZCBww1MN0hJGtPpKOxUH8lVFAEN7hy1WtbmNCyGEXfl3jknZCZAejUNRfEifOAjmZBU0iCB2PfPpBWt7kpZCTOgadZAqtvjxxMUdooJS2siy0ZA0m4K2huvITvYssjSnqZCgZDZD';
    private $ga_measurement_id = 'G-T0Q9YGZFLZ';
    private $ga_api_secret     = 'XC4UkbAAS0u8RLFjwM9EGQ';
    private $tt_pixel_id        = 'D3ODO9RC77U53GBVNT2G';
    private $tt_access_token    = 'bc04931d3c5a744fd201faa88509ae33b8f26a8d';

    /**
     * Хеширование данных для Facebook (SHA256)
     */
    private function hashData($data)
    {
        return hash('sha256', strtolower(trim($data)));
    }

    /**
     * Отправка события в Facebook Conversions API
     */
    public function sendFacebookPurchase($orderData)
    {
        $url = "https://graph.facebook.com/v18.0/{$this->fb_pixel_id}/events";
        $event = [
            'event_name'  => 'Purchase',
            'event_source_url'  => 'https://stimma.ua/order/',
            'event_time'  => time(),
            'event_id' => $orderData['order_id'],
            'action_source' => 'website',
            'user_data'   => [
                'em'                => $this->hashData($orderData['email']),
                'ph'                => $this->hashData($orderData['phone']),
                'fbc'               => $orderData['fbc'],
                'fbp'               => $orderData['fbp'],
                'client_ip_address' => $orderData['ip'],
                'client_user_agent' => $orderData['user_agent'],
                'external_id'       => $this->hashData($orderData['user_id']),
            ],
            'custom_data' => [
                'value'    => $orderData['total_amount'],
                'currency' => 'UAH',
                'order_id' => $orderData['order_id'],
                "content_type" => "product",
                'contents'          => $orderData['items_fb'],
                "num_items" => count($orderData['items_sku_fb']),
                'content_ids'          => $orderData['items_sku_fb'],
                'utm_source' => $orderData['UTM_SOURCE'],
                'utm_medium' => $orderData['UTM_MEDIUM'],
                'utm_campaign' => $orderData['UTM_CAMPAIGN'],
                'utm_content' => $orderData['UTM_CONTENT'],
                'utm_term' => $orderData['UTM_TERM'],
            ],
        ];

        Bitrix\Main\Diag\Debug::writeToFile($event, "purchase FB ". $orderData['order_id'], '/___purchase.txt');

        return $this->curlRequest($url, [
            'access_token' => $this->fb_access_token,
            'data'         => [$event]
        ]);
    }

    public function sendTikTokPurchase($orderData)
    {
        $url = "https://business-api.tiktok.com/open_api/v1.3/event/track/";
        $payload = [
            'pixel_code' => $this->tt_pixel_id,
            'event_source_id' => $this->tt_pixel_id,
            'event_source' => 'web',
            'data'      => [
                [
                    'event'        => 'CompletePayment',
                    // Стандартное событие покупки в TikTok
                    'event_id'     => $orderData['order_id'],
                    'event_source' => 'web',
                    'event_time'    => time(),
                    'context'      => [
                        'ad'   => [
                            'callback' => $orderData['tt_click_id'] ?? '',
                            // Аналог fbc для TikTok
                        ],
                        'user' => [
                            'email'      => $this->hashData($orderData['email']),
                            'phone_code' => '380',
                            'external_id' => $this->hashData($orderData['user_id']),
                            // Рекомендуется передавать код страны отдельно, если есть
                            'phone'      => $this->hashData($orderData['phone']),
                            'ip'         => $orderData['ip'],
                            'user_agent' => $orderData['user_agent'],
                            'ttclid'     => $orderData['tt_click_id'] ?? '',
                        ],
                    ],
                    'properties'   => [
                        'value'    => $orderData['total_amount'],
                        'currency' => 'UAH',
                    ],
                ]

            ],
            //'access_token' => $this->tt_access_token,
        ];

        $addtionalHeaders = [
            'Access-Token: ' . $this->tt_access_token,
            'access_token: ' . $this->tt_access_token,
            'Content-Type: application/json',
        ];

        Bitrix\Main\Diag\Debug::writeToFile($payload, "purchase tiktok ". $orderData['order_id'], '/___purchase.txt');

        return $this->curlRequest($url, $payload, $addtionalHeaders);
    }

    /**
     * Отправка события в Google Analytics 4 (Measurement Protocol)
     */
    public function sendGooglePurchase($orderData)
    {
         $gaSessionId = null;

        if (preg_match('/\.s(\d+)/', $orderData['ga_session_id'], $matches)) {
            $gaSessionId = $matches[1];
        }


        $url = "https://www.google-analytics.com/mp/collect?measurement_id={$this->ga_measurement_id}&api_secret={$this->ga_api_secret}";
        $payload = [
            'client_id' => str_replace('GA1.1.', '', $orderData['ga_client_id']), // Убираем точки из client_id
            'events'    => [
                [
                    'name'   => 'purchase',
                    'params' => [
                        'session_id'     =>  $gaSessionId,
                        'transaction_id' => $orderData['order_id'],
                        'value'          => $orderData['total_amount'],
                        'currency'       => 'UAH',
                        'items'          => $orderData['items'],
                        // Массив товаров: [['item_id' => '123', 'price' => 10], ...]
                    ],
                ]
            ],
        ];

        Bitrix\Main\Diag\Debug::writeToFile($payload, "purchase GA ". $orderData['order_id'], '/___purchase.txt');

        return $this->curlRequest($url, $payload);
    }

    private function curlRequest($url, $data, $headersParam=false)
    {

        $headers = ['Content-Type: application/json'];
        if($headersParam) $headers = $headersParam;

        $ch = curl_init($url);
        $payload = json_encode($data);

        Bitrix\Main\Diag\Debug::writeToFile($url, "url curlRequest ", '/___purchase.txt');
        Bitrix\Main\Diag\Debug::writeToFile($payload, "curlRequest ", '/___purchase.txt');

        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }
}
