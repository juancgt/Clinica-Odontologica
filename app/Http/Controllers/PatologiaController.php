<?php

namespace App\Http\Controllers;
use App\Patologia;
use Illuminate\Http\Request;

class PatologiaController extends Controller
{
    //
    var $path_view          ="admin.patologia";
    var $path_controller    ="patologia";
    var $title              ="Patologia";

    public function index()
    {
        $datos=Patologia::all();
        return view($this->path_view.".index")
        ->with('datos',$datos)
        ->with('title',$this->title)
        ->with('path_view',$this->path_view)
        ->with('path_controller',$this->path_controller);
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->path_view.".create")
        ->with('title',$this->title)
        ->with('path_view',$this->path_view)
        ->with('path_controller',$this->path_controller);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $this->validate($request,[
            'codigo' => 'required|numeric|unique:patologia',
            'nombre' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'descripcion' => 'nullable|max:150|regex:/^[\pL\s]+$/u'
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

            $patologia=new Patologia();
            $patologia->codigo=$request->codigo;
            $patologia->nombre=$request->nombre;
            $patologia->descripcion=$request->descripcion;
            $patologia->id_usuario=$id_usuario;
            $patologia->save();

            

            \DB::commit();
            $success = true;
            return url($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            //$error = $e->getMessage();
            \DB::rollback();
            return "false";
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $patologia=Patologia::find($id);
        return view($this->path_view.".edit")
        ->with('title',$this->title)
        ->with('path_view',$this->path_view)
        ->with('path_controller',$this->path_controller)
        ->with('id',$id)
        ->with('patologia',$patologia);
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
            'codigo' => 'required|numeric|unique:patologia',
            'nombre' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'descripcion' => 'nullable|max:150|regex:/^[\pL\s]+$/u'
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

            $patologia=Patologia::find($id);
            $patologia->codigo=$request->codigo;
            $patologia->nombre=$request->nombre;
            $patologia->descripcion=$request->descripcion;
            $patologia->id_usuario=$id_usuario;
            $patologia->update();

            \DB::commit();
            $success = true;
            return url($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            //$error = $e->getMessage();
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
        //$array=explode("-",$id);
        $patologia = Patologia::find($id);
        //$patologia->delete();
        if($patologia->estado=='A')
            $patologia->estado='X';
        else
            $patologia->estado='A';
        $patologia->update();
        return url($this->path_controller);
    }
}
