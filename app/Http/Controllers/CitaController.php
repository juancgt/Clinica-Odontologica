<?php

namespace App\Http\Controllers;
use App\Cita;
use App\User;
use App\Cliente;
use App\Turno;
use App\Antecedentes;
use App\Patologia;
use App\Tratamiento;
use App\Enfermedad;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    var $path_view          ="admin.cita";
    var $path_controller    ="cita";
    var $title              ="Cita";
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
   
    public function get_hora($id_turno,$fecha)
    {
        $turno=Turno::find($id_turno);
        $hora_ini = $turno->hora_inicial;
        list($horas, $minutos, $segundos) = explode(':', $hora_ini);
        $minutos_ini = ($horas * 60 ) + $minutos;

        $hora_fin = $turno->hora_final;
        list($horas, $minutos, $segundos) = explode(':', $hora_fin);
        $minutos_fin = ($horas * 60 ) + $minutos;

        $dif=(int)(($minutos_fin-$minutos_ini)/$turno->cantidad_clientes);
        

        $date = new \DateTime($fecha);
        $date->modify('+'.$minutos_ini.' minute');
        $fec_ini=$date->format('Y-m-d H:i:s');
        
        $horas=array();
        $fec_sgt=$fec_ini;

        $horas_usadas=Cita::where(\DB::raw('date(fecha_inicial)'),$fecha)->get();
        

        for($i=0;$i<$turno->cantidad_clientes;$i++)
        {
            $bol=true;
            foreach($horas_usadas as $item)
            {
                if($fec_sgt == $item->fecha_inicial)
                {
                    $bol=false;
                    break;
                }
            }
            if($bol)
                $horas[]=$fec_sgt;
            
            $date = new \DateTime($fec_sgt);
            $date->modify('+'.$dif.' minute');
            $fec_sgt=$date->format('Y-m-d H:i:s');
        }
        
        return $horas;
    }
    public function get_cita()
    {
        //$cita=Cita::select("id","id_turno as title","fecha_inicial as start","fecha_final as end")->get();//->toArray();

        $cita=Cita::all();
        //return $cita;
        $datos=array();

        //$con=0;
        $con = array();
        foreach(Turno::all() as $item)
        {
            $con[$item->id]=0;
            //array_push($con,$key=>$value);
        }
        //return $con;
        foreach($cita as $item)
        {
            /*$hora_ini = $item->turno->hora_inicial;
            list($horas, $minutos, $segundos) = explode(':', $hora_ini);
            $minutos_ini = ($horas * 60 ) + $minutos;

            $hora_fin = $item->turno->hora_final;
            list($horas, $minutos, $segundos) = explode(':', $hora_fin);
            $minutos_fin = ($horas * 60 ) + $minutos;

            $dif=(int)(($minutos_fin-$minutos_ini)/$item->turno->cantidad_clientes);*/
     
            
            /*foreach($con as $key=>$value)
            {
                if($key==$item->id_turno)
                {
                    $date = new \DateTime($item->fecha_inicial);
                    //$date->modify('+2 hours');
                    $date->modify('+'.$minutos_ini+($value*$dif).' minute');
                    $con[$key]=$value+1;
                    break;
                }
            }*/
           
            //$date->modify('+'.(($ini/60)/60).' second');
           // return $date->format('d-m-Y H:i:s');
            //$fechaaaa= new DateTime($item->fecha_inicial);



            $datos[]=array("id"=>$item->id,"title"=>trim("CLIENTE:: ".$item->cliente->nombre." ".$item->cliente->paterno." ".$item->cliente->materno."   MEDICO:: ".$item->usuario->perfil->nombre." ".$item->usuario->perfil->paterno." ".$item->usuario->perfil->materno."  TURNO:: ".$item->turno->turno),"start"=>$item->fecha_inicial,"end"=>$item->fecha_final,"color"=>$item->turno->color);
            //return $datos;
        }
        
        return response()->json($datos);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        
        /*$date = new \DateTime('2018-10-03 00:00:00');
        return dd($date);*/

        $user=User::where('estado','A')->get();
        $cliente=Cliente::where('estado','A')->get();
        $turno=Turno::where('estado','A')->get();
        $datos=Cita::all();
        //return $datos;
        return view($this->path_view.'.create')
            ->with('path_controller',$this->path_controller)
            ->with('medico',$user)
            ->with('cliente',$cliente)
            ->with('turno',$turno)
            ->with('datos',$datos)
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
        //return url($this->path_controller);
        
        $this->validate($request,[
            'turno' => 'required|numeric',
            'medico' => 'required|numeric',
            'cliente' => 'required|numeric',
            'fecha' => 'required|date'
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

            //$ultima_hora=;
            $turno=Turno::find($request->turno);
            $hora_ini = $turno->hora_inicial;
            list($horas, $minutos, $segundos) = explode(':', $hora_ini);
            $minutos_ini = ($horas * 60 ) + $minutos;

            $hora_fin = $turno->hora_final;
            list($horas, $minutos, $segundos) = explode(':', $hora_fin);
            $minutos_fin = ($horas * 60 ) + $minutos;

            $dif=(int)(($minutos_fin-$minutos_ini)/$turno->cantidad_clientes);
            //return $dif;
            
            
            /*$fecha_final=Cita::select('fecha_final')->where('id_turno',$request->turno)->where(\DB::raw('date(fecha_final)'),$request->fecha)->orderBy('fecha_final','desc')->first();
            if($fecha_final==NULL)
            {
                $date = new \DateTime($request->fecha);
                $date->modify('+'.$minutos_ini.' minute');
                $fec_ini=$date->format('Y-m-d H:i:s');
            }
            else
            {
                $fec_ini=$fecha_final->fecha_final;
            }*/
            //return $request->hora;
            $date = new \DateTime($request->hora);
            $date->modify('+'.$dif.' minute');
            $fec_fin=$date->format('Y-m-d H:i:s');
            //return $request->fecha;
            //return $fec_ini." -- ".$fec_fin;


            $id_usuario = \Auth::id();

            $cita=new Cita();
            $cita->id_turno=$request->turno;
            $cita->id_cliente=$request->cliente;
            $cita->id_usuario=$request->medico;
            $cita->fecha_inicial=$request->hora;
            $cita->fecha_final=$fec_fin;
            $cita->save();

            

            \DB::commit();
            $success = true;
            return url($this->path_controller."/create");
            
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
        //return date('d/m/Y');
        $cliente=Cliente::find($id);
        $datos=Antecedentes::where("id_cliente",$id)->get();
        $patologia=Patologia::where('estado','A')->get();
        $tratamiento=Tratamiento::all();

        $enfermedad=Enfermedad::where('id_cliente',$id)->orderBy('fecha','desc')->get();
        //return $enfermedad;
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('patologia',$patologia)
            ->with('tratamiento',$tratamiento)
            ->with('enfermedad',$enfermedad)
            ->with('cliente',$cliente)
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
            'nombre' => 'required|max:30',
            'apellido_paterno' => 'nullable|max:30|alpha',
            'apellido_materno' => 'nullable|max:30|alpha',
            'ci' => 'nullable|min:7|max:15|alpha_num',
            'fecha_de_nacimiento' => 'required|date',
            'direccion' => 'nullable|max:50',
            'telefono' => 'required|numeric|digits_between:4,15',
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
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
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
