<?php

namespace App\Http\Controllers;
use App\Tratamiento;
use Illuminate\Http\Request;

class TratamientoController extends Controller
{
    //
    var $path_view          ="admin.tratamiento";
    var $path_controller    ="tratamiento";
    var $title              ="Tratamiento";

    public function index()
    {
        $datos=Tratamiento::all();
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
        //return $request->all();
        $this->validate($request,[
            'diagnostico' => 'required|max:200',
            'tratamiento' => 'nullable|max:200',
            'receta' => 'nullable|max:200',
            'precio' => 'required|numeric'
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

            $tratamiento=new Tratamiento();
            $tratamiento->diagnostico=$request->diagnostico;
            $tratamiento->tratamiento=$request->tratamiento;
            $tratamiento->receta=$request->receta;
            $tratamiento->precio=$request->precio;
            $tratamiento->id_enfermedad=$request->id_enfermedad;
            $tratamiento->id_usuario=$id_usuario;
            $tratamiento->save();

            

            \DB::commit();
            $success = true;
            return url($this->path_controller.'/'.$request->id_enfermedad);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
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
        //return "asd";
        $datos=Tratamiento::where('id_enfermedad',$id)->get();
        //return $datos;
        return view($this->path_view.'.show')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title)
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
        $tratamiento=Tratamiento::find($id);
        return view($this->path_view.".edit")
        ->with('title',$this->title)
        ->with('path_view',$this->path_view)
        ->with('path_controller',$this->path_controller)
        ->with('id',$id)
        ->with('tratamiento',$tratamiento);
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
            'diagnostico' => 'required|max:200',
            'tratamiento' => 'nullable|max:200',
            'receta' => 'nullable|max:200',
            'precio' => 'required|numeric'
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

            $tratamiento=Tratamiento::find($id);
            $tratamiento->diagnostico=$request->diagnostico;
            $tratamiento->tratamiento=$request->tratamiento;
            $tratamiento->precio=$request->precio;
            $tratamiento->receta=$request->receta;
            $tratamiento->id_usuario=$id_usuario;
            $tratamiento->update();

            \DB::commit();
            $success = true;
            return url($this->path_controller."/".$tratamiento->id_enfermedad);
            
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
        $tratamiento =Tratamiento::find($id);
        $tratamiento->delete();
        return url($this->path_controller."/".$tratamiento->id_enfermedad);
    }

    public function ajax_tratamiento($id)
    {
        return url($this->path_controller.'/'.$id);
    }
}
