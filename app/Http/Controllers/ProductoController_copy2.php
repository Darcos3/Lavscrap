<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Configuracion;
use Spatie\ArrayToXml\ArrayToXml;
use Illuminate\Support\Facades\Http;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Aws\Credentials\Credentials;
use Aws\Credentials\CredentialProvider;
use Aws\CognitoIdentityProvider\CognitoIdentityProviderClient;
use Aws\Signature\SignatureV4;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;

use GuzzleHttp\Psr7\Request as Psr7Request;

use DataTables;
use DateTime;
use Session;
use DateTimeZone;

class ProductoController extends Controller
{
    public $exito_base = "https://n8pu9xx2ba.execute-api.us-east-1.amazonaws.com/products-massive/";
    public $exito_host = "n8pu9xx2ba.execute-api.us-east-1.amazonaws.com";

    public $exito_base_pdn = "https://akaxxado2l.execute-api.us-east-1.amazonaws.com/products-massive-pdn/";
    public $exito_host_pdn = "akaxxado2l.execute-api.us-east-1.amazonaws.com";

    public function index( Request $request )
    { 
        Session::put('productos', null);

        $data = Producto::where('price', '>' ,'0')
            ->where('stock', '>=', 1)
            ->orderBy('price')
            ->get();

        $data = $data->groupBy('seller_sku');

        $prods = [];

        foreach ($data as $key => $d) {
            $ele = $d[0];
            array_push($prods, $ele);
        }

        if ($request->ajax()) {
            return DataTables::of($prods)->addIndexColumn()
                ->addColumn('image', function($row){
                    
                    // $headers = $request->header($row->image);

                    // if( @get_headers($row->image) ){
                    //     $image = '<img src="'.$row->image.'" class="img responsive img-rounded productos" style="width: 50px; height: 50px;">';
                    // }
                    // else {
                    //     $path = asset('img/void.png') ;
                    //     $image = '<img src="'.$path.'" class="img responsive img-rounded productos" style="width: 50px; height: 50px;">';
                    // }

                    // return '<p>'.$headers.'</p>';
                })
                ->addColumn('action', function($row){
                    if( $row->statusF == 0 ){
                        $btn = '<a href="javascript:void(0)" class="btn btn-success btn-outline btn-xs text-uppercase">falabella</a>';
                    }
                    else {
                        $btn = '<a href="javascript:void(0)" class="btn btn-success btn-xs text-uppercase">falabella</a>';
                    }

                    if( $row->statusE == 0 ){
                        $btn2 = '<a href="javascript:void(0)" class="btn btn-warning btn-outline btn-xs text-uppercase">exito</a>';
                    }
                    else {
                        $btn2 = '<a href="javascript:void(0)" class="btn btn-warning btn-xs text-uppercase">exito</a>';
                    }
                    return $btn.' '.$btn2;
                })
                ->rawColumns([
                    // 'image',
                    'action'])
                ->make(true);
        }

        return view('productos.index');
    }

    public function importar(Request $request ){
        return view('productos.importar');
    }

    public function countProductos(Request $request ){
        $p = Producto::all();
        return json_encode(count($p));
    }

    public function postItems(Request $request){
        $total = $request->data;
        //OBTENER TODOS LOS DATOS
        $items0 = [];
        $items1 = [];
        $items2 = [];
        $client = new \GuzzleHttp\Client();
        $n_items = 0;
        $pages = intval(round($total/30) - 1);
        $it = 0;
        for ($i=1; $i <= $total; $i+= 30) { 
            $response = $client->request('GET', 'https://api.alegra.com/api/v1/items/?start='.$i, [
                'headers' => [
                    'accept' => 'application/json',
                    'authorization' => 'Basic RmFjdHVyYWNpb25mZWxlY3Ryb3ZlbnRhc0BnbWFpbC5jb206MWNmYzNkYzdiY2FmM2M0NjYxMmQ=',
                ],
            ]);
            $data = json_decode($response->getBody());
            array_push($items0, $data);

            foreach ($data as $key => $da) {
                $price = $da->price[0]->price;
                if(isset($da->inventory->availableQuantity)){
                    $stock = $da->inventory->availableQuantity;
                }
                else {
                    $stock = 0;
                }

                if(isset( $da->images )){
                    $images = $da->images[0]->url;
                } else {
                    $images = null;
                }

                if( $da->description != null ){
                    $description = $da->description;
                }
                else {
                    $description = null;
                }
                if($da->status == 'active'){
                    $status = 1;
                }
                else {
                    $status = 0;
                }

                $shipmentType = 'dropshipping';
                $this->obtenerItems($da, $price, $stock, $images, $description, $status, $shipmentType);
            }
        }
    }

    public function obtenerItems( $da, $price, $stock, $images, $description, $status, $shipmentType ){
        $falab = new Producto([
            'seller_sku' => $da->reference,
            'name' => $da->name,
            'category' => $da->category->name,
            'description' => $description,
            'brand' => null,
            'product_id' => $da->id,
            'condition' => 'nuevo',
            'megapixels' => null,
            'optical_zoom' => null,
            'system_memory' => null,
            'number_cpus' => null,
            'network' => null,
            'operator_code' => null,
            'price' => $price,
            'stock' => $stock,
            'image' => $images,
            // 'status' => $status,
            'statusF' => 0,
            'statusE' => 0,
            'shipment_type' => $shipmentType
        ]);
        $falab->save();

        return json_encode($falab);
    }

    public function exportar(Request $request){
        $productos = [];
        Session::get('productos');
        $client = new \GuzzleHttp\Client();

        foreach (json_decode($request->productos) as $key => $id) {
            array_push($productos, $id);
        }
        if( $request->falabella == 'falabella' ){
            array_push($productos, $request->producto);
            $conf = Configuracion::where('tipo', 'falabella')->first();
            $_sign = $this->_accessExportFalabella($conf->user, $conf->api_key);
            $tienda = 'FE';

            // dd(Producto::where('id'));
            $exportados = [];

            foreach ($productos as $key => $ref) {
                if( $ref != null ){
                    $_fa = Producto::where('id', $ref)->first();
                    array_push($exportados, $_fa->seller_sku);
                    Session::put('sku', $_fa->seller_sku);
                    $url = $conf->base_url.'?'.$_sign;
                    $data_1 =  [ 
                        'Product' => [
                            'SellerSku' => $_fa->seller_sku,
                            'ParentSku' => '',
                            'Name' => $_fa->name,
                            'PrimaryCategory' => 100,
                            // 'Categories' => '2518,2519',
                            'Description' => $_fa->description,
                            'Brand' => 'GENERICO',
                            'ProductId' => $_fa->id,
                            'Condition' => 'new',
                            'ShipmentType' => 'dropshipping',
                            'ProductData' => [
                                // 'Megapixels' => 0,
                                // 'OpticalZoom' => 0,
                                // 'SystemMemory' => 0,
                                // 'NumberCpus' => 0,
                                // 'Network' => 'This is network',
                                'TaxPercentage' => 19,
                                'PackageWeight' => 2,
                                'PackageWidth' => 2,
                                'PackageLength' => 2,
                                'PackageHeight' => 3,
                                // 'Genero' => 'Hombre',
                                // 'DisciplinaZapatillas' => 5046,
                                'ConditionType' => 'Nuevo',
                                'CapacidadDeCarga' => 1
                                // 'Tipo' => 'ferreteria',
                                // 'MaterialDelForro' => 'industrial',
                                // 'MaterialDeLaSuela' => 'industrial',
                            ],
                            // 'DisciplinaZapatillas' => 'Nuevo',
                            'Talla' => '1 US',
                            'Variation' => 222,
                            'Color' => 'Plata',
                            'ColorBasico' => 'Plata',
                            'BusinessUnits' => [
                                'BusinessUnit' => [
                                    'OperatorCode' => 'faco',
                                    'Price' => number_format($_fa->price,2),
                                    'SpecialPrice' => '',
                                    'SpecialFromDate'=> '',
                                    'Stock' => intval($_fa->stock),
                                    'Status' => 'active'
                                ]
                            ],
                        ]
                    ];
                    $body = ArrayToXml::convert($data_1, 'Request');
                    $agent = $conf->user.'/PHP/8.1/SC4B220/'.$tienda;

                    try {
                        $response = $client->post($url, [
                            'headers' => [
                                'Authorization' => 'Bearer ' . $conf->password,
                                'Content-Type'  => 'text/xml',
                                'Accept'        => 'text/xml',
                                'User-Agent' => $agent,
                            ],
                            'body' => $body
                            // 'debug' => fopen(storage_path('logs/guzzle-debug.log'), 'a')
                        ]);

                        $getBody = json_decode($response->getBody());
                        $requestID = null;
                        $urlFeed=null;
                        $dataFeed=null;
                        $response2=null;

                        foreach ($getBody as $value) {
                            $requestID = $value->Head->RequestId;
                            $dataFeed = $this->_signFeed($conf->user, $requestID, $conf->api_key);
                            $urlFeed = $conf->base_url.'/?'.$dataFeed;
                            $response2 = $client->request('GET', $urlFeed, [
                                'headers' => [
                                    'accept' => 'application/json',
                                ],
                            ]);

                            // return json_decode($response2->getBody());
                        }
                        $sign_img = $this->_accessImportFalabellaImage($conf->user, $conf->api_key);
                        $url_img = $conf->base_url.'?'.$sign_img;

                        if( $_fa->image != null ){
                            $data_2 = [ 
                                'SellerSku' => $_fa->seller_sku,
                                'Images' => [
                                    'Image' => $_fa->image
                                ]
                            ];
            
                            $body_2 = ArrayToXml::convert($data_2, 'ProductImage');
                            $response_i = $client->post($url_img, [
                                'headers' => [
                                    'Authorization' => 'Bearer ' . $conf->password,
                                    'Content-Type'  => 'text/xml',
                                    'Accept'        => 'text/xml',
                                    'User-Agent' => $agent,
                                ],
                                'body' => $body_2
                                // 'debug' => fopen(storage_path('logs/guzzle-debug.log'), 'a')
                            ]);
                            // return $response_i->getBody();
                        }
            
                        $_fa->statusF = 1;
                        $_fa->save();

                    } catch (\GuzzleHttp\Exception\RequestException $e) {
                        echo $e->getMessage();
                        echo $e->getResponse()->getBody()->getContents();
                    }
                }
            }
            return redirect()->route('productos.index')->with('status', 
            'Producto exportado a Falabella satisfactoriamente | Seller Sku'.json_encode($exportados));
        }

        else if($request->exito == 'exito') {
            $token = $this->tokenExito();
            // dd($token);
            $ean = uniqid();
            $url = $this->exito_base_pdn.'?culture=es-CO';
            // dd($url);
            foreach ($productos as $key => $ref) {
                $ref = Producto::where('id', $id)->first();
                Session::put('sku', $ref->seller_sku);

                $body = [[
                    "Id"=> $ref->id,
                    "Ean"=> $ean,
                    "Name"=> $ref->name,
                    "Category"=> "27238",
                    "Brand"=> 'GENERICO',
                    "Description"=> "<p>".$ref->description."</p>",
                    "KeyWords"=> \Str::slug($ref->name),
                    "PackageHeight"=> "11",
                    "PackageLength"=> "21",
                    "PackageWidth"=> "34",
                    "PackageWeight"=> "1",
                    "SkuShippingSize"=> "1",
                    "ProductHeight"=> "1",
                    "ProductLength"=> "1",
                    "ProductWidth"=> "1",
                    "ProductWeight"=> "1",
                    "ProductType"=> 'Technology',
                    "Seller"=> "Marketplace",
                    // "IdSeller" => 14632,
                    "IdSeller" => 14345,
                    "ImageUrl1"=> 'https://www.citypng.com/public/uploads/preview/google-high-resolution-flat-logo-701751694791459t6wvlq2hos.png',
                    "ImageUrl2"=> 'https://www.citypng.com/public/uploads/preview/google-high-resolution-flat-logo-701751694791459t6wvlq2hos.png',
                    "ImageUrl3"=> null,
                    "ImageUrl4"=> null,
                    "ImageUrl5"=> null,
                    "ModifyImage" => null,
                    "IsLogisticsExito" => "0",
                    "MeasurementUnit" => "Unidad",
                    "ConversionFactor" => "1",
                    "DrainedFactor" => null,
                    "EanCombo" => null,
                    "features" => [
                        [
                            "key" => $ref->category, 
                            "value" => $ref->category
                        ]
                    ]
                ]];

                try {
                    $payload = json_encode($body);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Content-Type: application/json',
                        "Authorization: Bearer {$token}"
                        // "Authorization: {$hash['Authorization']}"
                    ]);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                    // Ejecución
                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if ($httpCode == 200) {
                        $_ref= Producto::find($id);
                        $_ref->statusE = 1;
                        $_ref->save();

                        // echo "HTTP Code: {$httpCode}\nResponse: {$response}\n";
                        dd($response);
                        $data = json_decode($response, true);
                        $fileName = json_encode($data['data']['fileName']);
                        Session::put('ean', $ean);
                        Session::put('fileName', $fileName);
                        // return response()->json($response);
                    } else {
                        // Manejo de error
                        Log::error("Error exportando producto ID {$producto->id}: {$response}");
                    }
                    // return redirect()->to('/status-productos');
                    

                } catch (\GuzzleHttp\Exception\RequestException $e) {
                    echo $e->getMessage();
                    echo $e->getResponse()->getBody()->getContents();
                }
            }
        }
    }

    public function productStatus( Request $request ){

        $name = str_replace('"','',Session::get('fileName'));
        $url = $this->exito_base_pdn . "/status/{$name}";
        $token = $this->tokenExito();
        // 
        $accessKey = env('exito_key');
$secretKey = env('exito_secret');
$region = 'us-east-1';
$service = 'execute-api';
$host = $this->exito_host_pdn;
$endpoint = "https://$host/status?culture=es-CO";
$method = 'GET';
$canonicalUri = '/status';
$canonicalQueryString = 'culture=es-CO';
$contentType = 'application/json';
$date = gmdate('Ymd\THis\Z');
$shortDate = gmdate('Ymd');

// Paso 1: Crear Canonical Request
$canonicalHeaders = "host:$host\nx-amz-date:$date\n";
$signedHeaders = 'host;x-amz-date';
$payloadHash = hash('sha256', '');
$canonicalRequest = "$method\n$canonicalUri\n$canonicalQueryString\n$canonicalHeaders\n$signedHeaders\n$payloadHash";

// Paso 2: Crear String to Sign
$algorithm = 'AWS4-HMAC-SHA256';
$credentialScope = "$shortDate/$region/$service/aws4_request";
$stringToSign = "$algorithm\n$date\n$credentialScope\n" . hash('sha256', $canonicalRequest);

// Paso 3: Calcular la Firma
function getSignatureKey($accessKey, $dateStamp, $regionName, $serviceName) {
    $kDate = hash_hmac('sha256', $dateStamp, "AWS4$accessKey", true);
    $kRegion = hash_hmac('sha256', $kDate, $regionName, true);
    $kService = hash_hmac('sha256', $kRegion, $serviceName, true);
    $kSigning = hash_hmac('sha256', $kService, "aws4_request", true);
    return $kSigning;
}
$signingKey = getSignatureKey($secretKey, $shortDate, $region, $service);
$signature = hash_hmac('sha256', $stringToSign, $signingKey);

// Paso 4: Armar la cabecera Authorization
$authorizationHeader = "$algorithm Credential=$accessKey/$credentialScope, SignedHeaders=$signedHeaders, Signature=$signature";

// Paso 5: Enviar la petición
$headers = [
    "Authorization: $authorizationHeader",
    "x-amz-date: $date"
];

$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    echo 'Respuesta: ' . $response;
}

curl_close($ch);


        
        
        // $this->productCheck();
    }

    public function productCheck(  ){
        
        $client = new \GuzzleHttp\Client();
        $ean = Session::get('ean');
        $sku = Session::get('sku');
        $token = Session::get('token');
        $credential = Session::get('credential');
        $fileName = str_replace('"','',Session::get('fileName'));
        
        $now = new DateTime('now', new DateTimeZone('UTC'));
        $amzDate = $now->format('Ymd\THis\Z'); // 20250818T183100Z
        $date = $now->format('Ymd'); 

        $url = 'https://akaxxado2l.execute-api.us-east-1.amazonaws.com/products-massive-pdn/notifyproduct/'.$fileName;
        // $url = 'https://n8pu9xx2ba.execute-api.us-east-1.amazonaws.com/products-massive/notifyproduct/'.$fileName;
        $method = 'PATCH';

        $body = json_encode([
            "Ean"=> $ean,
            "SellerSku"=> $sku,
            "Response"=> "Aprobado",
            "Comment"=> "",
            "Reason"=> "",
            "IsUpdating"=> false
        ]);

        try {
            // $response = new GuzzleRequest('PATCH', $url, [
            //     "headers" => [
            //         'Authorization' => $credential,
            //         'Content-Type' => 'application/json',
            //         'Host' => parse_url($url, PHP_URL_HOST),
            //         'X-Amz-Date' => $date,
            //     ],
            //     "body" => $body
            // ]);

            // dd(response()->json($response));
            $payload = json_encode($body, JSON_UNESCAPED_SLASHES);

            
            $headers = signAwsRequest($method, $url, $payload);

            // Enviar con Guzzle
            $response = $client->request($method, $url, [
                'headers' => $headers,
                'body' => $payload,
            ]);

        } catch (\Exception $e) {
            echo response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
        // return redirect()->route('productos.index')->with('status', 'Producto exportado a Exito satisfactoriamente | EAN '.json_encode($productos));

    }

    public function saveProductos( Request $request){
        $prod = $request->data;
        $prods = [];

        $p = Producto::find($prod);
        array_push($prods, $p);
        Session::forget('productos');
        Session::push('productos', $prods);

        return Session::get('productos');
    }

    public function getProductosSession( Request $request ){
        return collect(Session::get('productos'));
    }

    /*********************************************
     * 
     *  FALABELLA
     * 
     * ***/ 

    public function _accessExportFalabella($user, $apiKey){
        date_default_timezone_set('UTC');
        $time = new DateTime();;

        $params = array(
            // 'Action' => 'GetProducts',
            'Action' => 'ProductCreate',
            'Format' => 'JSON',
            'Timestamp' => $time->format(DateTime::ISO8601),
            // 'Timestamp' => '2025-06-06T23:56:04',
            'UserID' =>  $user,
            'Version'   => '1.0',
            // 'SkuSellerList' => "['ASM_A8010']"
        );
        ksort($params);

        $encoded = array();
        foreach ($params as $name => $value) {
            $encoded[] = rawurlencode($name) . '=' . rawurlencode($value);
        }

        $concatenated = implode('&', $encoded);
        $signature = rawurlencode(hash_hmac('sha256', $concatenated, $apiKey, false));
        
        $params['Signature'] = $signature;
        $query =  http_build_query($params);

        // dd( $params );
        return $query;
    }

    public function _accessImportFalabellaImage($user, $apiKey){
        date_default_timezone_set('UTC');
        $time = new DateTime();;

        $params = array(
            'Action' => 'Image',
            'Format' => 'XML',
            'Timestamp' => $time->format(DateTime::ISO8601),
            'UserID' =>  $user,
            'Version'   => '1.0'
        );
        ksort($params);

        $encoded = array();
        foreach ($params as $name => $value) {
            $encoded[] = rawurlencode($name) . '=' . rawurlencode($value);
        }

        $concatenated = implode('&', $encoded);
        $signature = rawurlencode(hash_hmac('sha256', $concatenated, $apiKey, false));
        
        $params['Signature'] = $signature;
        $query =  http_build_query($params);
        return $query;
    }

    public function _signFeed($user, $feed, $apiKey){
        date_default_timezone_set('UTC');
        $time = new DateTime();
        $url = "https://sellercenter-api.falabella.com/?Action=&";
        // dd($apiKey);

        $params = array(
            'FeedID' => $feed,
            'Action' => 'FeedStatus',
            'Format' => 'JSON',
            'Timestamp' => $time->format(DateTime::ISO8601),
            // 'Timestamp' => '2025-14-08T23:56:04',
            'UserID' =>  $user,
            'Version'   => '1.0'
        );
        ksort($params);

        $encoded = array();
        foreach ($params as $name => $value) {
            $encoded[] = rawurlencode($name) . '=' . rawurlencode($value);
        }

        $concatenated = implode('&', $encoded);
        $signature = rawurlencode(hash_hmac('sha256', $concatenated, $apiKey, false));
        
        $params['Signature'] = $signature;
        $query =  http_build_query($params);
        // dd($query);
        return $query;
    }

    /************************************************
     * 
     * 
     *  EXITO
     * 
     * ***/

    public function tokenExito(){
        $key = env('exito_key');
        $secret = env('exito_secret');
        $region = env('exito_region');
        $service = env('exito_service');

        $now = new DateTime('now', new DateTimeZone('UTC'));
        $amzDate = $now->format('Ymd\THis\Z'); // 20250818T183100Z
        $date = $now->format('Ymd'); 

        $credentialScope = "$date/$region/$service/aws4_request";
        $signedHeaders = 'content-type;host;x-amz-date';
        
        $client = new CognitoIdentityProviderClient([
            'version' => '2016-04-18',
            'region' => $region,
            'credentials' => [
                'key' => $key,
                'secret' => $secret
            ],
        ]);

        $response = $client->adminInitiateAuth([
            'AuthFlow' => env('exito_AuthFlow'),
            'AuthParameters' => [
                'USERNAME' => env('exito_username'),
                'PASSWORD' => env('exito_password')
            ],
            'ClientId' => env('exito_clientId'),
            'UserPoolId' => env('exito_userPoolId'),
        ]);

        $array = collect($response);
        $token = $array['AuthenticationResult']['IdToken'];

        Session::put('token', $token);

        return $token;        
    }

    public function hashSHA($url){
        $accessKey = env('exito_key');
        $secretKey = env('exito_secret');
        $region = 'us-east-1'; // tu región
        $service = 'execute-api'; // porque es API Gateway

        $credentials = new Credentials($accessKey, $secretKey);
        $signer = new SignatureV4($service, $region);

        $client = new Client();

        // Crear request sin firmar
        $request = new Psr7Request('GET', $url, [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer '.$this->tokenExito()
        ]);

        // Firmar request
        $signedRequest = $signer->signRequest($request, $credentials);

        // Enviar con Guzzle
        $response = $client->send($signedRequest);

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        return $data;

    }

    public function signSHA($url){
        // Credenciales AWS
        $credentials = new Credentials(env('exito_key'), env('exito_secret'));
        $signer = new SignatureV4('execute-api', 'us-east-1');

        // Crear petición PSR-7
        $request = new Psr7Request('GET', $url, ['Accept' => 'application/json']);

        // Firmar la petición
        $signedRequest = $signer->signRequest($request, $credentials);

        // Convertir headers a array para cURL
        $headers = [];
        foreach ($signedRequest->getHeaders() as $name => $values) {
            $headers[] = $name . ': ' . implode(', ', $values);
        }

        dd($headers);
        return $firma = [
            "firma" => $signedRequest->getUri(),
            "headers" => $headers
        ];
    }

}
