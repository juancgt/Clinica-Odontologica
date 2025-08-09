<?php

namespace App\Http\Controllers;
use App\Turno;
use Illuminate\Http\Request;

class Turnocontroller extends Controller
{
    var $path_view          ="admin.turno";
    var $path_controller    ="turno";
    var $title              ="Turno";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $datos=Turno::all();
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
            'turno' => 'required|max:30|alpha',
            'cantidad_de_clientes' => 'required|numeric',
            'hora_inicial' => 'required',
            'hora_final' => 'required',
            'color' => 'required'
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

            $turno=new Turno();
            $turno->turno=$request->turno;
            $turno->cantidad_clientes=$request->cantidad_de_clientes;
            $turno->hora_inicial=$request->hora_inicial;
            $turno->hora_final=$request->hora_final;
            $turno->color=$request->color;
            $turno->id_usuario=$id_usuario;
            $turno->save();

            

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
        /*$datos=Cliente::find($id);
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('id',$id);*/
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {   
        $turno=Turno::find($id);
        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('turno',$turno)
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
            'turno' => 'required|max:30',
            'cantidad_de_clientes' => 'required|numeric',
            'hora_inicial' => 'required',
            'hora_final' => 'required',
            'color' => 'required'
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

            $turno=Turno::find($id);
            $turno->turno=$request->turno;
            $turno->cantidad_clientes=$request->cantidad_de_clientes;
            $turno->hora_inicial=$request->hora_inicial;
            $turno->hora_final=$request->hora_final;
            $turno->color=$request->color;
            $turno->id_usuario=$id_usuario;
            $turno->update();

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
        $turno =Turno::find($id);
        if($turno->estado=='A')
            $turno->estado='X';
        else
            $turno->estado='A';
        $turno->update();
        //$user->delete();
        return url($this->path_controller);
    }
}
