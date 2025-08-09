<?php

namespace App\Http\Controllers;
use App\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    var $path_view          ="admin.cliente";
    var $path_controller    ="cliente";
    var $title              ="Paciente";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $datos=Cliente::orderBy('id', 'desc')->get();
        //return $datos;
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
        return view($this->path_view.".create")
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
        //
        $this->validate($request,[
            'nombre' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'apellido_paterno' => 'nullable|max:30|regex:/^[\pL\s]+$/u',
            'apellido_materno' => 'nullable|max:30|regex:/^[\pL\s]+$/u',
            'ci' => 'nullable|min:7|max:15|alpha_num|unique:cliente',
            'fecha_de_nacimiento' => 'required|date|before:'.date('Y-m-d'),
            'direccion' => 'nullable|max:50|regex:/^[\pL\s\#\d]+$/u',
            'telefono' => 'nullable|numeric|digits_between:4,15',
            'sexo' => 'required|max:9|alpha'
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
        'confirmed' => 'La confirmación de la :attribute no coincide. ',
        'after' => 'La fecha limite tiene que ser superior a la fecha de hoy ',
        'before' => 'La fecha debe ser inferior de la fecha de hoy']
        );

        $success=false;
        \DB::beginTransaction();
        try {

            $id_usuario = \Auth::id();

            $cliente=new Cliente();
            $cliente->nombre=$request->nombre;
            $cliente->paterno=$request->apellido_paterno;
            $cliente->materno=$request->apellido_materno;
            $cliente->ci=$request->ci;
            $cliente->fecha_nacimiento=$request->fecha_de_nacimiento;
            $cliente->direccion=$request->direccion;
            $cliente->telefono=$request->telefono;
            $cliente->sexo=$request->sexo;
            $cliente->id_usuario=$id_usuario;
            $cliente->save();

            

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
        $datos=Cliente::find($id);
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
        $cliente=Cliente::find($id);
        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('cliente',$cliente)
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
            'nombre' => 'required|max:30|regex:/^[\pL\s]+$/u',
            'apellido_paterno' => 'nullable|max:30|regex:/^[\pL\s]+$/u',
            'apellido_materno' => 'nullable|max:30|regex:/^[\pL\s]+$/u',
            'ci' => 'nullable|min:7|max:15|alpha_num',
            'fecha_de_nacimiento' => 'required|date|before:'.date('Y-m-d'),
            'direccion' => 'nullable|max:50|regex:/^[\pL\s\#\d]+$/u',
            'telefono' => 'nullable|numeric|digits_between:4,15',
            'sexo' => 'required|max:9|alpha'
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
        'confirmed' => 'La confirmación de la :attribute no coincide. ',
        'after' => 'La fecha limite tiene que ser superior a la fecha de hoy ',
        'before' => 'La fecha debe ser inferior de la fecha de hoy']
        );


        $success=false;
        \DB::beginTransaction();
        try {
            
            $id_usuario = \Auth::id();

            $cliente=Cliente::find($id);
            $cliente->nombre=$request->nombre;
            $cliente->paterno=$request->apellido_paterno;
            $cliente->materno=$request->apellido_materno;
            $cliente->ci=$request->ci;
            $cliente->fecha_nacimiento=$request->fecha_de_nacimiento;
            $cliente->direccion=$request->direccion;
            $cliente->telefono=$request->telefono;
            $cliente->sexo=$request->sexo;
            $cliente->id_usuario=$id_usuario;
            $cliente->update();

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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cliente =Cliente::find($id);
        if($cliente->estado=='A')
            $cliente->estado='X';
        else
            $cliente->estado='A';
        $cliente->update();
        //$user->delete();
        return url($this->path_controller);
    }
}
