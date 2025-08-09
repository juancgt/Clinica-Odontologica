<?php

namespace App\Http\Controllers;
use App\Enfermedad;
use App\Cliente;
use App\Antecedentes;
use App\Patologia;
use App\Tratamiento;
use App\Saldo;

use Illuminate\Http\Request;

class SaldoController extends Controller
{
    var $path_view          ="admin.saldo";
    var $path_controller    ="saldo";
    var $title              ="Saldo";

    public function index()
    {

    }

    public function store(Request $request)
    {
        
        //return $request->all();
        $this->validate($request,[
            'monto' => 'required|numeric',
            'id_tratamiento' => 'required|numeric',
            'id_cliente' => 'required|numeric'
        ],
        ['required'   => 'El campo :attribute es obligatorio. ',
        'different'  => 'El campo ubicacion y traslado deben ser diferente. ',
        'date'       => 'La fecha no es invalida. ',
        'numeric'       => 'El campo :attribute debe contener datos numericos. ',
        'unique'       => 'El :attribute ya existe. ',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos. ',
        'max' => 'El :attribute no debe ser mayor a :max caracteres. ',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos. ',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute. ',
        'min' => 'El :attribute debe tener al menos :min caracteres. ',
        'digits_between' => 'El :attribute debe tener entre :min y :max dígitos. ',
        'email'=>'El correo electrónico debe ser una dirección de correo electrónico válida. ',
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
        );

        $success=false;
        \DB::beginTransaction();
        try {

            $id_usuario = \Auth::id();

            $saldo=new Saldo();
            $saldo->monto=$request->monto;
            $saldo->id_tratamiento=$request->id_tratamiento;
            $saldo->id_cliente=$request->id_cliente;
            $saldo->id_usuario=$id_usuario;
            $saldo->save();

            

            \DB::commit();
            $success = true;
            return url('saldocliente/'.$request->id_cliente."_".$request->id_tratamiento);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            \DB::rollback();
            return "false";
        }
    }
    public function edit($id)
    {
        $saldo=Saldo::find($id);
        return view($this->path_view.".edit")
        ->with('title',$this->title)
        ->with('path_view',$this->path_view)
        ->with('path_controller',$this->path_controller)
        ->with('id',$id)
        ->with('saldo',$saldo);
    }
    public function update(Request $request, $id)
    {
        //return $request->all();
        $this->validate($request,[
        'monto' => 'required|numeric'
        //'id_tratamiento' => 'required|numeric',
        //'id_cliente' => 'required|numeric'
        ],
        ['required'   => 'El campo :attribute es obligatorio. ',
        'different'  => 'El campo ubicacion y traslado deben ser diferente. ',
        'date'       => 'La fecha no es invalida. ',
        'numeric'       => 'El campo :attribute debe contener datos numericos. ',
        'unique'       => 'El :attribute ya existe. ',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos. ',
        'max' => 'El :attribute no debe ser mayor a :max caracteres. ',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos. ',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute. ',
        'min' => 'El :attribute debe tener al menos :min caracteres. ',
        'digits_between' => 'El :attribute debe tener entre :min y :max dígitos. ',
        'email'=>'El correo electrónico debe ser una dirección de correo electrónico válida. ',
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
        );



        $success=false;
        \DB::beginTransaction();
        try {
            
            $id_usuario = \Auth::id();

            $saldo=Saldo::find($id);
            $saldo->monto=$request->monto;
            $saldo->id_usuario=$id_usuario;
            $saldo->update();

            \DB::commit();
            $success = true;
            return url($this->path_controller."/".$saldo->id_cliente);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            //$error = $e->getMessage();
            \DB::rollback();
            return "false";
        }
    }
    public function show($id)
    {
        //return $id;
        //return date('d/m/Y');
        $cliente=Cliente::find($id);
        $datos=Antecedentes::where("id_cliente",$id)->get();
        $patologia=Patologia::all();
        $tratamiento=Tratamiento::all();

        $enfermedad=Enfermedad::where('id_cliente',$id)->orderBy('fecha','desc')->get();
        //return $enfermedad;
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('patologia',$patologia)
            ->with('model',$this)
            ->with('tratamiento',$tratamiento)
            ->with('enfermedad',$enfermedad)
            ->with('cliente',$cliente)
            ->with('id',$id);
    }
    public function destroy($id)
    {
        $saldo =Saldo::find($id);
        $saldo->delete();
        return url($this->path_controller."/".$saldo->id_cliente);
    }
    public function cargar_saldo_cliente($id)
    {
        $array=explode("_",$id);
        $datos=Saldo::where('id_cliente',$array[0])->where('id_tratamiento',$array[1])->get();
        $max=0;
        foreach($datos as $item)
        {
            $max+=$item->monto;
        }
        $tratamiento=Tratamiento::find($array[1]);
        //return $datos;
        //$datos=Tratamiento::where('id_enfermedad',$id)->get();
        //return $datos;
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('tratamiento',$tratamiento)
            ->with('title',$this->title)
            ->with('max',$max)
            ->with('id',$id);
    }

    public function cargar_saldo_cliente_ajax($id)
    {
        return url('saldocliente/'.$id);
    }

    public function saldo_actual($id_cliente,$id_tratamiento)
    {
        $saldo=Saldo::select(\DB::raw('SUM(monto) as total'))->where('id_cliente',$id_cliente)->where('id_tratamiento',$id_tratamiento)->get();
        $total=0;
        if($saldo[0]->total!=null)
            $total=$saldo[0]->total;
        return $total;
    }
}
