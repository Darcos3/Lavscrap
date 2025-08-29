<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuracion;
use App\Models\Producto;

use Session;

class ConfiguracionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $config = Configuracion::where('tipo', 'alegra')->first();
        $fala = Configuracion::where('tipo', 'falabella')->first();
        $exito = Configuracion::where('tipo', 'exito')->first();

        $f = Session::put('count_f', count(Producto::where('statusF', '1')->get()));
        $e = Session::put('count_e', count(Producto::where('statusE', '1')->get()));

        return view('configuracion.index', compact('config', 'fala', 'exito'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $base = $request->base_url;
        $user = $request->usuario;
        $pass = $request->password;
        $tipo = $request->tipo;
        $secret = $request->client_secret;
        $key = $request->api_key;

        Configuracion::create([
            'base_url' => $base,
            'user' => $user,
            'password' => $pass,
            'api_key' => $key,
            'client_secret' => $secret,
            'tipo' => $tipo
        ]);

        return redirect()->route('configuracion.index')->with('status', $tipo);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // $base = $request->base_url;
        $user = $request->usuario;
        $pass = $request->password;
        // $tipo = $request->tipo;
        $secret = $request->client_secret;
        $key = $request->api_key;

        $config = Configuracion::find($id);

        $config->update([
            // 'base_url' => $base,
            'user' => $user,
            'password' => $pass,
            'api_key' => $key,
            'client_secret' => $secret,
            // 'tipo' => $tipo
        ]);

        return redirect()->route('configuracion.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getItems(){
        $client = new \GuzzleHttp\Client();
        $url = 'https://api.alegra.com/api/v1/items?status=active';


        $response = $client->request('GET', $url, [
            'headers' => [
                'accept' => 'application/json',
                'authorization' => 'Basic RmFjdHVyYWNpb25mZWxlY3Ryb3ZlbnRhc0BnbWFpbC5jb206MWNmYzNkYzdiY2FmM2M0NjYxMmQ=',
            ],
        ]);

        return json_decode($response->getBody());
    }
}
