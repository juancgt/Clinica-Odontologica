<?php

namespace App\Http\Controllers;
use App\Antecedentes;
use App\Cita;
use Illuminate\Http\Request;

class AntecedentesController extends Controller
{
    var $path_view          ="admin.antecedentes";
    var $path_controller    ="antecedentes";
    var $title              ="Antecedentes";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        
        /*$date = new \DateTime('2018-10-03 00:00:00');
        return dd($date);*/

        
        $datos=Cita::where(\DB::raw('date(fecha_final)'),date("Y-m-d"))->get();
        //return $datos;
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title);
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        //return $datos;
        return view($this->path_view.'.create')
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //return $request->all();
        //return url($this->path_controller);
        //return url('cita/1');
        $this->validate($request,[
            'Fecha' => 'required|date',
            'descripcion' => 'required'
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

            //return $request->id_cliente;
            $antecedente=new Antecedentes();
            $antecedente->fecha=$request->Fecha;
            $antecedente->descripcion=$request->descripcion;
            $antecedente->id_cliente=$request->id_cliente;
            $antecedente->id_usuario=$id_usuario;
            $antecedente->save();
            //return 1;
            //return $request->id_cliente;

            \DB::commit();
            $success = true;
            return url('cita/'.$request->id_cliente);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            //$error = $e->getMessage();
            \DB::rollback();
            return "false";
        }
        /*if($success)
        {
            return url($this->path_controller);
        }
        else
        {
            \DB::rollback();
        }*/
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $datos=Cita::find($id);
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('id',$id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $antecedente=Antecedentes::find($id);
        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('antecedente',$antecedente)
            ->with('id',$id);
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
        $this->validate($request,[
            'Fecha' => 'required|date',
            'descripcion' => 'required'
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

            $antecedentes=Antecedentes::find($id);
            $antecedentes->fecha=$request->Fecha;
            $antecedentes->descripcion=$request->descripcion;
            $antecedentes->id_usuario=$id_usuario;
            $antecedentes->update();

            \DB::commit();
            $success = true;
            return url('cita/'.$antecedentes->id_cliente);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            \DB::rollback();
            return "false";
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $antecedentes =Antecedentes::find($id);
        $antecedentes->delete();
        return url('cita/'.$antecedentes->id_cliente);
    }
}
