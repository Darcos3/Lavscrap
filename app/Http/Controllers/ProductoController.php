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
use Aws\CognitoIdentityProvider\CognitoIdentityProviderClient;
use DataTables;
use DateTime;
use Session;

// use Illuminate\Http\Request;

class ProductoController extends Controller
{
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
                        $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-outline btn-xs text-uppercase">falabella</a>';
                    }
                    else {
                        $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-xs text-uppercase">falabella</a>';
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
            $url = 'https://akaxxado2l.execute-api.us-east-1.amazonaws.com/products-massive-pdn/?culture=es-CO';
            $headers = [
                'Content-Type' => 'application/json',
                'Authorization'=> 'Bearer '.$token
            ];
            foreach ($productos as $key => $ref) {
                $ref = Producto::where('id', $id)->first();

                // dd($ref->seller_sku);
                $body = [
                    "Ean"=> ".$ref->seller_sku.",
                    "Name"=> $ref->name,
                    "Category"=> "27238",
                    "Brand"=> null,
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
                    "Seller"=> "Marketplace",
                    "ProductType"=> 'Technology',
                    "ImageUrl1"=> $ref->image,
                    "ImageUrl2"=> $ref->image,
                    "ImageUrl3"=> null,
                    "ImageUrl4"=> null,
                    "ImageUrl5"=> null,
                    "ModifyImage" => null,
                    "IsLogisticsExito" => "0",
                    "MeasurementUnit" => "Unidad",
                    "ConversionFactor" => "1",
                    "DrainedFactor" => null,
                    "EanCombo" => null,
                    "features" => [ "key" => $ref->category, "value" => $ref->category ]
                ];
                
                try {
                    $response = $client->post($url, [
                        'headers' => $headers,
                        'json' => $body
                    ]);
                    return json_decode($response->getBody()->getContents());

                    // $status = 'https://akaxxado2l.execute-api.us-east-1.amazonaws.com/products-massive-pdn/status?culture=es-CO';
                    // $resp = $client->get($status, [
                    //     'headers' => $headers,
                    //     // 'debug' => fopen(storage_path('logs/guzzle-debug.log'), 'a')
                    // ]);

        
                    $ref->statusE = 1;
                    $ref->save();
                    // echo $response;
                    // dd($response);
                } catch (\GuzzleHttp\Exception\RequestException $e) {
                    echo $e->getMessage();
                    echo $e->getResponse()->getBody()->getContents();
                }
            }

            return redirect()->route('productos.index')->with('status', 'Producto exportado a Exito satisfactoriamente | EAN '.json_encode($productos));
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
        // Prod
        // $key = 'AKIARELKIL4EJZ5CNO5L';
        // $secret = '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';
        // $AuthFlow = 'ADMIN_NO_SRP_AUTH';
        // $username = 'ferreteriaelectroventas@gmail.com';
        // $password = 'Unsdqjw55.';
        // $clientId = '5u1ti45fu2059g34hk3tsg8cor';
        // $userPoolId = 'us-east-1_c0znSQ6Jf';

        // Prueba
        $key = 'AKIARELKIL4EJZ5CNO5L';
        $secret = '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';
        $AuthFlow = 'ADMIN_NO_SRP_AUTH';
        $username = 'ferreteriaelectroventas@gmail.com';
        $clientId = '70g8qsumrel1v5fs145mu2kpuu';
        $userPoolId = 'us-east-1_ppTDs0lPz';
        $password = 'Ckdermv74.';


        $credent = new Credentials($key, $secret);
        $client = new CognitoIdentityProviderClient([
            'region' => 'us-east-1',
            'credentials' => $credent
        ]);

        $response = $client->adminInitiateAuth([
            'AuthFlow' => $AuthFlow,
            'AuthParameters' => [
                'USERNAME' => $username,
                'PASSWORD' => $password
            ],
            'ClientId' => $clientId,
            'UserPoolId' => $userPoolId,
        ]);

        $array = collect($response);
        $token = $array['AuthenticationResult']['IdToken'];
        $token2 = $array['AuthenticationResult'];

        // $hash = hash_hmac('sha256', $token, false);
        // dd(base64_encode($hash));

        return $token;        
    }

}
