<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use DataTables;
use Session;

class ExportacionesController extends Controller
{
    public function statusF(Request $request){
        
        $f = Session::put('count_f', count(Producto::where('statusF', '1')->get()));
        $e = Session::put('count_e', count(Producto::where('statusE', '1')->get()));

        if( $request->ajax()) {
            $data = Producto::where('statusF', 1)->get();


            return DataTables::of($data)->addIndexColumn()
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
                    
                    $btn3 = "<a href='".$ruta."' class='btn btn-info btn-outline btn-xs text-uppercase' title='Ver '".$name."'><i class='fa fa-eye'></i> Ver</a>";
                    return $btn3;
                })
                ->rawColumns(['image','action'])
                ->make(true);
        }
        return view('exportaciones.indexF');
    }

    public function statusE( Request $request ){
        $f = Session::put('count_f', count(Producto::where('statusF', '1')->get()));
        $e = Session::put('count_e', count(Producto::where('statusE', '1')->get()));

        if( $request->ajax()) {
            $data = Producto::where('statusE', 1)->get();

            return DataTables::of($data)->addIndexColumn()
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
                    
                    $btn3 = "<a href='".$ruta."' class='btn btn-info btn-outline btn-xs text-uppercase' title='Ver '".$name."'><i class='fa fa-eye'></i> Ver</a>";
                    return $btn3;
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }
        return view('exportaciones.indexE');
    }
}
