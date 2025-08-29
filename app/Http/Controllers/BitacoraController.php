<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bitacora;
use App\Models\Producto;
use App\Models\User;
use DataTables;
use Carbon\Carbon;
use Session;


class BitacoraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {   
        $bitacoras = Bitacora::all();

        $f = Session::put('count_f', count(Producto::where('statusF', '1')->get()));
        $e = Session::put('count_e', count(Producto::where('statusE', '1')->get()));

        if ($request->ajax()) {
            return DataTables::of($bitacoras)->addIndexColumn()
                ->addColumn('usuario', function($row){
                    $usuario = User::find($row->user_id);
                    return $usuario->name;
                })
                ->addColumn('fecha', function($row){
                    return Carbon::parse($row->created_at)->format('d/m/Y');
                })
                ->addColumn('action', function($row){
                    $ruta1 = "/ver-".$row->id;

                    $btn1 = "<a href='".$ruta1."' class='btn btn-info btn-outline btn-xs text-uppercase' title='Ver elemento'".$row->id."'><i class='fa fa-eye'></i> Ver</a>";

                    return $btn1;
                })
                ->rawColumns(['usuario', 'fecha', 'action'])
                ->make(true);
        }

        return view('bitacora.index');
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
        Bitacora::create([
            'user_id' => Auth::user()->id,
            'elemento' => $request->elemento, 
            'accion' => $request->accion,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->route('roles.index');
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
        //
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
}
