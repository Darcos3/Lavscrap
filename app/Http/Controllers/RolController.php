<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\Bitacora;
use App\Models\Producto;
use App\Http\Controllers\BitacoraController;

use Session;
use DataTables;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index( Request $request )
    { 
        $roles = Rol::all();

        if ($request->ajax()) {
            return DataTables::of($roles)->addIndexColumn()
                ->addColumn('id', function($row){
                    return $row->id;
                })->addColumn('descripcion', function($row){
                    return $row->descripcion;
                })
                ->addColumn('status', function($row){
                    return $row->status;
                })
                ->rawColumns(['id','descripcion', 'status'])
                ->make(true);
        }
        return view('roles.index');


        // return view('usuarios.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('roles.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Rol::create([
            'user_id' => Auth::user()->id,
            'rol' => $request->rol, 
            'descripcion' => $request->descripcion,
            'status' => $request->status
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
        $role = Rol::find($id);
        $role->rol($request->rol);
        $role->descripcion($request->descripcion);
        $role->status($request->status);
        $role->save();

        // == Inyeccion en bitacora
        $bitacora = new BitacoraController();
        if($request->status == 1){
            $descripcion = 'El usuario '.Auth::user()->name . " ha activado el rol ".$role->rol;
            $accion = 'Activación';
        }
        else {
            $descripcion = 'El usuario '. Auth::user()->name . " ha desactivado el rol ".$role->rol;
            $accion = 'Desactivación';
        }
        $bitacora->store('roles', $descripcion, $accion);
        // == / Fin  de Inyeccion en bitacora


        return redirect()->route('roles.index');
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
        

    }
}
