<?php

namespace App\Http\Controllers;

use App\Patologia;
use App\Enfermedad;
use Illuminate\Http\Request;

class EstadisticaController extends Controller
{
    public function index()
    {
        return view('admin.estadistica.index');
    }
    public function get_datos()
    {
        //return "aqweqwed";
        $color=array("#f56954","#00a65a","#f39c12","#00c0ef","#3c8dbc","#d2d6de","##B1E828","#F6F61A","#0EDCF8","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de","#d2d6de");
        $patologia=Patologia::orderBy('id')->get();
        $labels=array();
        $data=array();
        $i=0;
        $sum=0;
        foreach($patologia as $item)
        {
            $enfermedad=Enfermedad::select(\DB::raw('count(*) as total'))->where('id_patologia',$item->id)->get();
            $sum+=$enfermedad[0]->total;
        }
        foreach($patologia as $item)
        {
            $labels[]=$item->nombre;
            $enfermedad=Enfermedad::select(\DB::raw('count(*) as total'))->where('id_patologia',$item->id)->get();
            //$data[]=$enfermedad[0]->total;
            $por=round(($enfermedad[0]->total*100)/$sum,1);
            $age = array("value"=>$enfermedad[0]->total, "color"=>$color[$i], "highlight"=>$color[$i],"label"=>$item->nombre." $por % ");
            $data[]=$age;
            $i++;
            //return $enfermedad;
        }
        return $data;

    
        $result=array();
        $result[]=$labels;
        $result[]=$data;
        //return $data;
        return $result;
    }
}   
