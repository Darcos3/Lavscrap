    public function productCheck(  ){
        $client = new Client();

        $region = env('exito_region');
        $service = env('exito_service');
        $accessKey = env('exito_key');
        $secretKey = env('exito_secret');
        $userPool = env('exito_userPoolId');
        $authFlow = env('exito_AuthFlow');
        $auth = base64_encode(env('exito_username').':'.env('exito_password'));

        $ean = Session::get('ean');
        $sku = Session::get('sku');
        $token = $this->tokenExito();
        $fileName = str_replace('"','',Session::get('fileName'));
        
        $now = new DateTime('now', new DateTimeZone('UTC'));
        $amzDate = $now->format('Ymd\THis\Z'); 
        $date = $now->format('Ymd'); 

        $url = env('exito_base_uri')."/notifyproduct/{$fileName}";
        $body = json_encode([
            "IdSeller" => 14632,
            "Ean"=> $ean,
            "SellerSku"=> $sku,
            "Response"=> "Aprobado",
            "Comment"=> "",
            "Reason"=> "",
            "IsUpdating"=> false
        ]);

        $credentials = new Credentials(
            $accessKey,
            $secretKey
        );
        
        // 2. Crear request
        $request = new GuzzleHttpRequest(
            'PATCH',
            $url,
            ['Content-Type' => 'application/json'],
            $body
        );

         // 3. Firmar con Signature V4
        $signer = new SignatureV4($service, $region);
        $signedRequest = $signer->signRequest($request, $credentials);

        // 4. Enviar request firmada
        $client = new Client();
        $response = $client->send($signedRequest);
        
        dd(response()->json($response->getBody()->getContents()));
    }
