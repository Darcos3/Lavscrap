<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rol;
use App\Models\Bitacora;
use Carbon\Carbon;
use DataTables;
use Session;
use Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index( Request $request )
    {   
        $users = User::orderByDesc('id')->get();
        $roles = Rol::all();
        // dd($roles);

        if ($request->ajax()) {
            return DataTables::of($users)->addIndexColumn()
                ->addColumn('usuario', function($row){
                    return $row->name;
                })
                ->addColumn('email', function($row){
                    return $row->email;
                })
                ->addColumn('fecha', function($row){
                    return Carbon::parse($row->created_at);
                })
                ->addColumn('rol', function($row){
                    if($row->rol == 1){ return "<span class='text-info'><i class='fa fa-star'></i><i class='fa fa-star'></i><i class='fa fa-star'></i> Super Administrador</span>"; }
                    if($row->rol == 2){ return "<span class='text-success'><i class='fa fa-star-half-o'></i><i class='fa fa-star-half-o'></i> Administrador</span>"; }
                    if($row->rol == 3){ return "<span class='text-warning'><i class='fa fa-star-half'></i> Vendedor</span>"; }
                    // return $rol;
                })
                ->addColumn('status', function($row){
                    if($row->status == 1){
                        $btn = "<button type='button' class='btn btn-info btn-xs user-1' value='".$row->id."' title='Descativar a ".$row->name."'><i class='fa fa-battery-three-quarters'></i> || Desactivar</button>";
                    }else {
                        $btn = "<button type='button' class='btn btn-danger btn-xs user-0' value='".$row->id."' title='Activar a ".$row->name."'><i class='fa fa-battery-empty'></i> || Activar</button>";
                    }
                    return $btn;
                })
                ->addColumn('action', function($row){
                    $ruta = "/usuario-ver-".$row->id;
                    
                    $btn = "<a href='".$ruta."' class='btn btn-info btn-outline btn-xs text-uppercase' title='Ver ".$row->name."'><i class='fa fa-eye'></i> Visualizar </a>";
                    return $btn;
                })
                ->rawColumns(['usuario', 'email', 'fecha', 'rol', 'status','action'])
                ->make(true);
        }
        return view('usuarios.index', compact('roles'));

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
        User::Create([
            'name' => $request->nombre,
            'email' => $request->correo,
            'password' => Hash::make('12345678'),
            'status' => 0,
            'rol' => $request->rol
        ]);
        
        return redirect()->Route('usuarios.index')->with('status', 'Un nuevo usuario se ha creado en el sistema!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {   
        $usuario = User::find($id);
        $rol = Rol::find($usuario->rol);
        $fecha = Carbon::parse($usuario->created_at)->format('d/m/Y');
        $fecha_updated = Carbon::parse($usuario->updated_at)->format('d/m/Y');

        return view("usuarios.view", compact('usuario', 'rol', 'fecha', 'fecha_updated'));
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
    public function update($status, $id){
    }

    public function status($status, $id)
    {
        $user = User::find($id);
        $user->status = $status;
        $user->save();
        return redirect()->to('usuarios');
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


    public function bitacoraUsuario($id, Request $request){
        
        if ($request->ajax()) {
            $bitacoras = Bitacora::where('user_id', $id)->get();

            return DataTables::of($bitacoras)->addIndexColumn()
                ->addColumn('created_at', function($row){
                    return Carbon::parse($row->created_at)->format('d/m/Y');
                })
                ->rawColumns(['created_at'])
                ->make(true);
        }

        return view('usuarios.view');
    }

    public function rolesIndex( Request $request )
    { 
        $data = Rol::all();

        if ($request->ajax()) {
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('created_at', function($row){
                    return Carbon::parse($row->created_at)->format('d/m/Y');
                })
                ->rawColumns(['created_at'])
                ->make(true);
        }

        return view('usuarios.index');
    }
}
