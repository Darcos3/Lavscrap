<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Configuracion;
use Spatie\ArrayToXml\ArrayToXml;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Aws\Credentials\Credentials;
use Aws\Credentials\CredentialProvider;
use Aws\CognitoIdentityProvider\CognitoIdentityProviderClient;
use Aws\Signature\SignatureV4;
use Aws\Middleware;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\HandlerStack;

use Aws\CognitoIdentity\CognitoIdentityClient;
use Firebase\JWT\BeforeValidException;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use GuzzleHttp\Exception\InvalidArgumentException;

use App\Models\Bitacora;

use Auth;
use DataTables;
use DateTime;
use Session;
use DateTimeZone;

class ProductoController extends Controller
{
    public function index( Request $request )
    { 
        Session::put('productos', null);
        Session::put('exportados', null);
        Session::put('productos_exp', null);

        $f = Session::put('count_f', count(Producto::where('statusF', '1')->get()));
        $e = Session::put('count_e', count(Producto::where('statusE', '1')->get()));

        $data = Producto::where('price', '>', 0)
            ->where('stock', '>=', 1)
            ->whereRaw('CHAR_LENGTH(codigo_barras) > 5')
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
                    $image = $row->image;
                    $notImage = "img/void.png";

                    if($image == null){
                        $imagen = $notImage;
                    }
                    else {
                        $imagen = $image;
                    }
                    return $imagen;
                })
                ->addColumn('action', function($row){
                    $ruta = "/ver-productos-".$row->id;
                    $name = $row->name;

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

                    $btn3 = "<a href='".$ruta."' class='btn btn-info btn-outline btn-xs text-uppercase' title='Ver '".$name."'><i class='fa fa-eye'></i> Ver</a>";

                    return $btn.' '.$btn2.' '.$btn3;
                })
                ->rawColumns(['image',
                    'action'])
                ->make(true);
        }
        // dd(count($data));

        if(count($data) > 0){
            return view('productos.index');
        }
        else {
            return redirect()->to('/importar');
        }
    }

    public function view( $id ){
        $producto = Producto::find($id);
        
        return view('productos.view', compact('producto'));
    }

    public function importar(Request $request ){
        return view('productos.importar');
    }

    public function countProductos(Request $request ){
        $p = Producto::all();

        // == Inyeccion en bitacora
        Bitacora::Create([
            'elemento' => 'Productos',
            'descripcion' => 'El usuario '. Auth::user()->name . " ha generado la captación de ".count($p)." desde Alegra",
            'accion' => 'Captación de productos',
        ]);
        // == / Fin  de Inyeccion en bitacora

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
            $stock = null;

            foreach ($data as $key => $da) {
                $price = number_format($da->price[0]->price, 0, '', '');

                if($da->customFields != null){
                    $codigoBarras = $da->customFields[0]->value;
                }
                else {
                    $codigoBarras = $da->reference;
                }

                $stock = null;
                if(isset($da->inventory->availableQuantity)){
                    $inventario = $da->inventory->availableQuantity;
                    $s = number_format($inventario, 0, '', '');
                    if( $s < 0  ){
                        $stock = 0;
                    }
                    else {
                        $stock = $s;
                    }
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

                $this->obtenerItems($da, $codigoBarras, $price, $stock, $images, $description, $status, $shipmentType);
            }

        }
    }

    public function obtenerItems( $da, $codigoBarras, $price, $stock, $images, $description, $status, $shipmentType ){
        $prod = new Producto([
            'seller_sku' => $da->reference,
            'name' => mb_strtolower($da->name, 'UTF-8'),
            'category' => mb_strtolower($da->category->name, 'UTF-8'),
            'description' => mb_strtolower($description, 'UTF-8'),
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
            'codigo_barras' => $codigoBarras,
            'statusF' => 0,
            'statusE' => 0,
            'shipment_type' => mb_strtolower($shipmentType, 'UTF-8')
        ]);
        $prod->save();

        return json_encode($prod);
    }

    public function exportar(Request $request){
        $productos = [];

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
                    
                    $_fa = Producto::find($ref);
                    $_fa->statusF = 1;
                    $_fa->save();

                    array_push($exportados, $_fa->seller_sku);
                    Session::put('sku', $_fa->seller_sku);

                    $url = $conf->base_url.'?'.$_sign;

                    $precio = number_format($_fa->precio, 0, '', '');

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
                                    'Price' => $precio,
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
            
                        

                    } catch (\GuzzleHttp\Exception\RequestException $e) {
                        echo $e->getMessage();
                        echo $e->getResponse()->getBody()->getContents();
                    }
                }
            }

            Session::put('exportados', json_encode($exportados));

            // == Inyeccion en bitacora
            Bitacora::Create([
                'elemento' => 'Exportacion',
                'descripcion' => 'El usuario '.Auth::user()->name . " ha exportado ".count($productos)." productos a Falabella. Los elementos son: ".json_encode($exportados),
                'accion' => 'Exportación de productos',
            ]);
            // == / Fin  de Inyeccion en bitacora


            return redirect()->route('productos.index')->with('status', 
            'Producto exportado a Falabella satisfactoriamente | Seller Sku '.json_encode($exportados));
        }

        else if($request->exito == 'exito') {
            $token = $this->tokenExito();
            $urlbase = env('exito_base_uri');
            $url = $urlbase.'?culture=es-CO';
            $eans = [];
            $exportados = [];
            $fileNames = [];
            Session::put('productos_exp', $productos);

            foreach ($productos as $key => $ref) {
                $prod = Producto::find($ref);
                $sku = Session::get('sku');
                array_push($exportados, $prod);
                
                Session::put('sku', $prod->seller_sku);
                Session::put('idProd', $prod->id);
            
                $precio = number_format($prod->price, 0, '', '');
                Session::put('precio', $precio);

                $body = [
                    [
                        "Ean"=> Session::get('sku'),
                        "Name"=> $prod->name,
                        "Category"=> "27238",
                        "Brand"=> 'GENERICO',
                        "Description"=> "<p>".$prod->description."</p>",
                        "KeyWords"=> \Str::slug($prod->name),
                        "PackageHeight"=> "11",
                        "PackageLength"=> "21",
                        "PackageWidth"=> "34",
                        "PackageWeight"=> "1",
                        "SkuShippingSize"=> "1",
                        "ProductHeight"=> "1",
                        "ProductLength"=> "1",
                        "ProductWidth"=> "1",
                        "ProductWeight"=> "1",
                        "Seller"=> "Marketplace",
                        "ProductType"=> 'Technology',
                        "IdSeller" => 14632,
                        // "IdSeller" => "14345",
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
                                "key" => $prod->category, 
                                "value" => $prod->category
                            ]
                        ]
                    ]
                ];

                $payload = json_encode($body);
                $method = 'GET';
                $fileName = null;

                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    "Authorization: {$token}"
                ]);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                if (curl_errno($ch)) {
                    echo "Error de cURL: " . curl_error($ch);
                } else {
                    $data = json_decode($response, true);
                    if (isset($data['data']['fileName'])) {
                        $fileName = $data['data']['fileName'];

                    } else {
                        $fileName = null;
                    };
                }
                curl_close($ch);
            }

            // == Inyeccion en bitacora
            Bitacora::Create([
                'elemento' => 'Exportacion',
                'descripcion' => 'El usuario '.Auth::user()->name . " ha exportado ".count($exportados)." productos al Exito.com. Los elementos son: ".json_encode($exportados),
                'accion' => 'Exportación de productos',
            ]);
            // == / Fin  de Inyeccion en bitacora

            $exps = [];
            $ids = [];
            foreach($productos as $key => $ref){
                $prod = Producto::find($ref);
                $name = $prod->name;
                $id = $prod->id;
                $prod->statusE = 1;
                $prod->save();

                array_push($exps, $prod->codigo_barras);
                array_push($ids, $id);

                $this->productStatus($id, $fileName, $precio);
            }       

            Session::put('fileNames', $fileNames);


            if(count($exportados) > 1){
                return redirect()->route('productos.index')->with('status', 
                'Producto(s) exportado(s) al Éxito.com satisfactoriamente | EAN '.json_encode($exps));
            }
            else {
                return redirect()->route('productos.index')->with('status', 
                'Producto exportado al Éxito.com satisfactoriamente | EAN '.json_encode($exps));
            }
        }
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
    
    public function productStatus($id, $fileName, $precio ){
        $client = new \GuzzleHttp\Client();

        $exp = Session::get('productos_exp');
        $fileNames = Session::get('fileNames');

        $token = $this->tokenExito();
        $culture = '?culture=es-CO';
        $url = env('exito_base_uri').'/status/';
        Session::put('url_status', $url);
        
        foreach ($exp as $value) {
            $name = str_replace('"','', $fileName);

            $response = $client->request('GET', $url, [
                'headers' => [
                    'Authorization' => $token,
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                ],
                'query' => [
                    'culture' => $culture,
                ],
                'json' => [
                    'IdSeller' => 14632,
                    'FileName' => json_encode($name),
                    'Price'       => json_encode($precio)
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            $status = $data['data']['status'];
            if( $status === 1 ){
                // return redirect()->route('status.productos');
                $this->productStatus($id, $fileName, $precio);
            }
            else {
                // dd($data);
                $this->productCheck($id);
            }
        }
    }

    public function productCheck( $id ){
        $client = new Client();

        $region = env('exito_region');
        $service = env('exito_service');
        $accessKey = env('exito_key');
        $secretKey = env('exito_secret');
        $userPoolId = env('exito_userPoolId');
        $authFlow = env('exito_AuthFlow');
        $token = $this->tokenExito();
        $auth = base64_encode(env('exito_username').':'.env('exito_password'));
        $clientId = env('exito_clientId');
        $ean = Session::get('ean');
        $sku = Session::get('sku');
        $fileName = str_replace('"','',Session::get('fileName'));
        $token      = $this->tokenExito(); 
        $producto   = Producto::find($id);

        $body = json_encode([
            "IdSeller" => 14632,
            "Ean"=> (string) $producto->codigo_barras,
            "SellerSku"=> $producto->seller_sku,
            "Response"=> "Aprobado",
            "Comment"=> "",
            "Reason"=> "",
            "IsUpdating"=> true
        ]);

        //  JWKS
        $jwksUrl = "https://cognito-idp.$region.amazonaws.com/$userPoolId/.well-known/jwks.json";
        $jwks = json_decode(file_get_contents($jwksUrl), true);

        // 2. Convertir a llaves
        $keys = JWK::parseKeySet($jwks);

        try {
            // 3. Decodificar JWT con las llaves públicas
            $decoded = JWT::decode($token, $keys);

            // 4. Validar audiencia
            if ($decoded->aud !== $clientId) {
                return response()->json(['error' => 'Token inválido (audiencia)'], 401);
            }

            // dd($decoded);
            $this->notifyOffer($id);
        } catch (\Exception $e) {
            $this->notifyOffer($id);
            return response()->json(['error' => 'Token inválido', 'message' => $e->getMessage()], 401);
        }
    }

    public function notifyOffer( $id ){
        $client = new Client();

        $exportados = Session::get('exportados');
        $region =    env('exito_region');
        $service = env('exito_service');
        $accessKey = env('exito_key');
        $secretKey = env('exito_secret');
        $userPoolId = env('exito_userPoolId');
        $authFlow = env('exito_AuthFlow');
        $token = $this->tokenExito();
        $auth = base64_encode(env('exito_username').':'.env('exito_password'));
        $clientId = env('exito_clientId');
        $ean = Session::get('ean');
        $sku = Session::get('sku');
        $fileName = str_replace('"','',Session::get('fileName'));
        $culture = "?culture=es-CO";
        $exp = Session::get('productos_exp');
        $prods = [];

        $url = "https://af2jnwlpmg.execute-api.us-east-1.amazonaws.com/OfferExternal-pdn{$culture}";

        $producto = Producto::find($id);
        array_push($prods, $producto->name);

        $precio = number_format($producto->price, 0, '', '');
        // dd($precio);

        $body = [
            "IdSeller" => 14632,
            "ListOffers"=> [
                [
                    "EAN" => (string) $producto->codigo_barras,
                    "SellerSku"=> (string) $producto->seller_sku,
                    "DiscountPrice"=> $precio,
                    "AverageFreightCost"=> $precio,
                    "Price"=> $precio,
                    "PromiseDelivery"=> "1 a 10",
                    "Warranty"=> 50,
                    "IsFreeShipping"=> 0,
                    "IsEnviosExito"=> 0,
                    "IsFreightCalculator"=> 0,
                    "IsLogisticsExito"=> 0,
                    "IsUpdatedStock"=> 1,
                    "Currency"=> "COP",
                    "Periodicity"=> 1,
                ]
            ]
        ];

        $response = $client->request('PATCH', $url, [
            'headers' => [
                'Authorization' => "{$token}",
                'Content-Type'  => 'application/json',
            ],
            'json' => $body
        ]);

        // $resp = response()->json([
        //     'status'   => $response->getStatusCode(),
        //     'response' => json_decode($response->getBody(), true),
        // ]);
        

        return $response;
        // dd(response()->json($response)->getBody()->getContent());
    }

}
