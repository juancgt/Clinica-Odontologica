<?php

namespace App\Http\Controllers;
use App\Enfermedad;
use App\Pdf;
use App\Cliente;
use App\Tratamiento;
use App\Patologia;
use Illuminate\Http\Request;

class EnfermedadController extends Controller
{
    var $path_view          ="admin.enfermedad";
    var $path_controller    ="enfermedad";
    var $title              ="Enfermedad";
    protected $pdf;
    public function __construct()
    {
        //$this->pdf = new Pdf('L','mm','A4');
        $this->pdf = new Pdf('P','mm','A4');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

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
        //return $request->all();
        $this->validate($request,[
            'diente' => 'required|numeric',
            'fecha' => 'required|date',
            'patologia' => 'required|numeric'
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

            $enfermedad=new Enfermedad();
            $enfermedad->diente=$request->diente;
            $enfermedad->fecha=$request->fecha;
            $enfermedad->id_patologia=$request->patologia;
            $enfermedad->id_cliente=$request->id_cliente;
            $enfermedad->id_usuario=$id_usuario;
            $enfermedad->save();

            \DB::commit();
            $success = true;
            return url($this->path_controller.'/'.$request->id_cliente);
            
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
        $datos=Enfermedad::where('id_cliente',$id)->get();
        //return $datos;
        return view($this->path_view.'.show')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {   
       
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
        /*$this->validate($request,[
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
            \DB::rollback();
            return "false";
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
        $enfermedad =Enfermedad::find($id);
        $enfermedad->delete();
        return url($this->path_controller.'/'.$enfermedad->id_cliente);
    }
    public function historial($id)
    {
        $cliente=Cliente::find($id);
        $this->pdf->AliasNbPages();
        $this->pdf->AddPage();
        $this->pdf->SetFont('Arial', 'B', 16);
        $this->pdf->Cell(189,5,"HISTORIAL MEDICO DENTAL",0,1,"C");
        $this->pdf->SetFont('Arial', '', 8);
        $fecha_actual=date('d/m/Y');

        $date_expire = $cliente->fecha_nacimiento;    
        $date = new \DateTime($date_expire);
        $now = new \DateTime();
        $annos = $now->diff($date);

        $this->pdf->Cell(189,5,"Fecha: $fecha_actual",0,1,"R");
        $this->pdf->SetFont('Arial', 'B', 11);
        $this->pdf->Cell(189,10,"DATOS DEL CLIENTE",0,1,"L");
        $this->pdf->SetFont('Arial', '', 11);
        $this->pdf->Cell(119,5,"NOMBRES Y APELLIDOS: $cliente->nombre $cliente->paterno $cliente->materno",0,0);
        $this->pdf->Cell(70,5,"EDAD: $annos->y",0,1);

        $this->pdf->Cell(119,5,"DIRECCION: $cliente->direccion",0,0);
        $this->pdf->Cell(70,5,"C.I.: $cliente->ci",0,1);

        $this->pdf->Cell(119,5,"SEXO: $cliente->sexo",0,0);
        $this->pdf->Cell(70,5,"TELEFONO: $cliente->telefono",0,1);

        $this->pdf->Cell(189,10,"ENFERMEDADES O PATOLOGIAS",0,1,"L");

        $enfermedad=Enfermedad::where('id_cliente',$id)->orderBy('diente')->get();
        
        $num=1;
        foreach($enfermedad as $item)
        {
            //$this->pdf->Cell(90,5,$num++.". NOMBRE: ".$item->patologia->nombre,1,0,"L");
            $this->pdf->SetFont('Arial', 'B', 11);
            $this->pdf->Cell(100,8,$num++.")  DIENTE: ".$item->diente." - ".$item->patologia->nombre,0,0,"L");
            $this->pdf->Cell(89,8,"FECHA: ".$item->fecha,0,1,"L");
            //$this->pdf->Cell(10,5,"",0,0,"L");
            //$this->pdf->SetFillColor(204,204,204);
            
            /*$this->pdf->Cell(63,5,"DIAGNOSTICO",1,0,"C",true);
            $this->pdf->Cell(63,5,"TRATAMIENTO",1,0,"C",true);
            $this->pdf->Cell(63,5,"RECETA",1,1,"C",true);*/
            $tratamiento=Tratamiento::where('id_enfermedad',$item->id)->get();
            //return $tratamiento;
            //if(sizeof($tratamiento)>0)
            //{
                $header = array("DIAGNOSTICO","TRATAMIENTO", "RECETA");
            
            //}
            
            $tam=array(63,63,63);
            $pp=189;
            $pp=1;
            $data=array();
            
            foreach($tratamiento as $t)
            {
                //$this->pdf->Cell(10,5,"",0,0,"L");
                $fil=array();
                $fil[]=$t->diagnostico;
                $fil[]=$t->tratamiento;
                $fil[]=$t->receta;
                //return $fil;
                $data[]=$fil;
                
                /*$this->pdf->Cell(63,5,$t->diagnostico,1,0,"L");
                $this->pdf->Cell(63,5,$t->tratamiento,1,0,"L");
                $this->pdf->Cell(63,5,$t->receta,1,1,"L");*/
            }
            //if(sizeof($tratamiento)>0)
                $this->pdf->BasicTable($header,$data,$tam,$pp);
                //break;
            
        }
        //return $data;
        
        //$this->pdf->AddPage();
        //$this->pdf->Cell(50, 25, 'Hello World!');
        $headers=['Content-Type' => 'application/pdf'];
        return \Response::make($this->pdf->Output(),200,$headers);
    }
    public function estadistica_cliente($id)
    {
        $cliente=Cliente::find($id);
        $this->pdf->AliasNbPages();
        $this->pdf->AddPage();
        $this->pdf->SetFont('Arial', 'B', 16);
        $this->pdf->Cell(189,5,"ESTADISTICAS",0,1,"C");
        $this->pdf->SetFont('Arial', '', 8);
        $fecha_actual=date('d/m/Y');

        $date_expire = $cliente->fecha_nacimiento;    
        $date = new \DateTime($date_expire);
        $now = new \DateTime();
        $annos = $now->diff($date);

        $this->pdf->Cell(189,5,"Fecha: $fecha_actual",0,1,"R");
        $this->pdf->SetFont('Arial', 'B', 11);
        $this->pdf->Cell(189,10,"DATOS DEL CLIENTE",0,1,"L");
        $this->pdf->SetFont('Arial', '', 11);
        $this->pdf->Cell(119,5,"NOMBRES Y APELLIDOS: $cliente->nombre $cliente->paterno $cliente->materno",0,0);
        $this->pdf->Cell(70,5,"EDAD: $annos->y",0,1);

        $this->pdf->Cell(119,5,"DIRECCION: $cliente->direccion",0,0);
        $this->pdf->Cell(70,5,"C.I.: $cliente->ci",0,1);

        $this->pdf->Cell(119,5,"SEXO: $cliente->sexo",0,0);
        $this->pdf->Cell(70,5,"TELEFONO: $cliente->telefono",0,1);

        $this->pdf->SetFont('Arial', 'B', 11);
        $this->pdf->Cell(189,10,"ENFERMEDADES O PATOLOGIAS",0,1,"L");

        
        $patologia=Patologia::all();
        //return $patologia;
        $num=1;
        $header = array("Nro","PATOLOGIA", "CANTIDAD");
        $tam=array(9,120,60);
        $pp=189;
        $pp=1;
        $data=array();

        foreach($patologia as $item)
        {
            $enfermedad=Enfermedad::where('id_cliente',$id)->where('id_patologia',$item->id)->get();
            $fil=array();
            $fil[]=$num++;
            $fil[]=$item->codigo." - ".$item->nombre;
            $fil[]=sizeof($enfermedad);
            //return $fil;
            $data[]=$fil;
        }
        $this->pdf->BasicTable($header,$data,$tam,$pp);

        $headers=['Content-Type' => 'application/pdf'];
        return \Response::make($this->pdf->Output(),200,$headers); 
    }
    public function receta($id_enfermedad)
    {
        //return $id_enfermedad;
        $array=explode("-",$id_enfermedad);
        $enfermedad=Enfermedad::find($array[0]);
        $id=$enfermedad->id_cliente;
        $cliente=Cliente::find($id);
        $this->pdf->AliasNbPages();
        $this->pdf->AddPage();
        $this->pdf->SetFont('Arial', 'B', 16);
        $this->pdf->Cell(189,5,"RECETA",0,1,"C");
        $this->pdf->SetFont('Arial', '', 8);
        $fecha_actual=date('d/m/Y');

        $date_expire = $cliente->fecha_nacimiento;    
        $date = new \DateTime($date_expire);
        $now = new \DateTime();
        $annos = $now->diff($date);

        $this->pdf->Cell(189,5,"Fecha: $fecha_actual",0,1,"R");
        /*$this->pdf->SetFont('Arial', 'B', 11);
        $this->pdf->Cell(189,10,"DATOS DEL CLIENTE",0,1,"L");*/
        $this->pdf->SetFont('Arial', '', 11);
        $this->pdf->Cell(189,10,"NOMBRE DEL PACIENTE: $cliente->nombre $cliente->paterno $cliente->materno",0,1);

        $this->pdf->SetFont('Arial', 'B', 11);
        $this->pdf->Cell(189,10,"TRATAMIENTO",0,1);
        $tratamiento=Tratamiento::where('id_enfermedad',$id_enfermedad)->get();
        //return $tratamiento;
        $diag="";
        foreach($tratamiento as $item)
        {
            $diag=$diag.$item->tratamiento."\n";
        }
        $this->pdf->SetFont('Arial', '', 11);
        $this->pdf->MultiCell(189,5,$diag,1,1);

        $this->pdf->SetFont('Arial', 'B', 11);
        $this->pdf->Cell(189,10,"RECETA",0,1);

        
        $tratamiento=Tratamiento::find($array[1]);

        $this->pdf->SetFont('Arial', '', 11);
        $this->pdf->MultiCell(189,5,$tratamiento->receta,1,1);
        

        $headers=['Content-Type' => 'application/pdf'];
        return \Response::make($this->pdf->Output(),200,$headers);
    }

}
