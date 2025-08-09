    <!-- Content Header (Page header) -->
<style>
img.zoom {

    -webkit-transition: all .2s ease-in-out;
    -moz-transition: all .2s ease-in-out;
    -o-transition: all .2s ease-in-out;
    -ms-transition: all .2s ease-in-out;
}
 
.transition {
    -webkit-transform: scale(1.3); 
    -moz-transform: scale(1.3);
    -o-transform: scale(1.3);
    transform: scale(1.3);
}
</style>
    <section class="content-header">
      <h1>
        EVOLUCION Y TRATAMIENTO ODONTOLOGICO
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Examples</a></li>
        <li class="active">User profile</li>
      </ol>
    </section>
    <section class="content">
        
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                    <li class="active"><a href="#activity" data-toggle="tab">Antecedentes</a></li>
                    <li><a href="#timeline" data-toggle="tab">Odontograma</a></li>
                    <li><a href="#settings" data-toggle="tab" id="saldo">Saldo</a></li>
                    
                    </ul>
                    <div class="tab-content">
                    
                    <div class="active tab-pane" id="activity">
                        <div class="box-header">
                            <h3 class="box-title">Datos del Paciente</h3><br><br>
                            <div class="row">
                                <div class="col-md-4">
                                <b>NOMBRES:</b> {{$cliente->nombre}}
                                </div>
                                <div class="col-md-4">
                                <b>APELLIDO PATERNO:</b> {{$cliente->paterno}}
                                </div>
                                <div class="col-md-4">
                                <b>APELLIDO MATERNO:</b> {{$cliente->materno}}
                                </div>
                            </div><br>
                            <div class="row">
                                <div class="col-md-4">
                                <b>C.I.:</b> {{$cliente->ci}}
                                </div>
                                <div class="col-md-4">
                                <b>DIRECCION:</b> {{$cliente->direccion}}
                                </div>
                                <div class="col-md-4">
                                <b>TELEFONO:</b> {{$cliente->telefono}}
                                </div>
                            </div><br>
                        </div>
                         
                        <div class="box">
                            <div class="box-header">
                            <h3 class="box-title">Antecedentes Generales</h3>
                            <div class="pull-right">
                                <a class="btn btn-sm btn-success openBtn" href="#" role="button">
                                <i class="fa fa-plus">
                                </i>
                                Nuevo
                                </a>
                            </div>
                            
                            </div>
                            <!-- /.box-header -->
                            
                            <div class="box-body no-padding">
                                <table class="table table-condensed">
                                    <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Fecha</th>
                                    <th>Descripcion</th>
                                    <th>Accion</th>
                                    
                                    </tr>
                                    <?php $con=1;?>
                                    @foreach($datos as $item)
                                    <tr>
                                    <td>{{$con++}}</td>
                                    <td>{{$item->fecha}}</td>
                                    <td>{{$item->descripcion}}</td>
                                    <td>
                                        <button class="btn btn-primary" title="Editar" onclick="openModalEditarAntecedente({{$item->id}})"><i class="fa fa-edit"></i></button>
                                        {!! Form::open(['method' => 'DELETE','route' => ['antecedentes.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                        <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Dar de baja"><i class="fa fa-remove"></i></button>
                                        {!! Form::close() !!}
                                    </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
                            <!-- /.box-body -->
                        </div>      
                    </div>
                    <!-- /.tab-pane -->
                    <div class="tab-pane" id="timeline">
                        <div class="box-header" ALIGN="center">
                            <img  src="../img/18.png" title="Diente 18" class="zoom" onclick="ClickDiente(18)">
                            <img  src="../img/17.png" title="Diente 17" class="zoom" onclick="ClickDiente(17)">
                            <img  src="../img/16.png" title="Diente 16" class="zoom" onclick="ClickDiente(16)">
                            <img  src="../img/15.png" title="Diente 15" class="zoom" onclick="ClickDiente(15)">
                            <img  src="../img/14.png" title="Diente 14" class="zoom" onclick="ClickDiente(14)">
                            <img  src="../img/13.png" title="Diente 13" class="zoom" onclick="ClickDiente(13)">
                            <img  src="../img/12.png" title="Diente 12" class="zoom" onclick="ClickDiente(12)">
                            <img  src="../img/11.png" title="Diente 11" class="zoom" onclick="ClickDiente(11)">
                            <img  src="../img/21.png" title="Diente 21" class="zoom" onclick="ClickDiente(21)">
                            <img  src="../img/22.png" title="Diente 22" class="zoom" onclick="ClickDiente(22)">
                            <img  src="../img/23.png" title="Diente 23" class="zoom" onclick="ClickDiente(23)">
                            <img  src="../img/24.png" title="Diente 24" class="zoom" onclick="ClickDiente(24)">
                            <img  src="../img/25.png" title="Diente 25" class="zoom" onclick="ClickDiente(25)">
                            <img  src="../img/26.png" title="Diente 26" class="zoom" onclick="ClickDiente(26)">
                            <img  src="../img/27.png" title="Diente 27" class="zoom" onclick="ClickDiente(27)">
                            <img  src="../img/28.png" title="Diente 28" class="zoom" onclick="ClickDiente(28)">
                        </div>
                        
                        <div class="box-header" ALIGN="center">
                            <img  src="../img/48.png" title="Diente 48" class="zoom" onclick="ClickDiente(48)">
                            <img  src="../img/47.png" title="Diente 47" class="zoom" onclick="ClickDiente(47)">
                            <img  src="../img/46.png" title="Diente 46" class="zoom" onclick="ClickDiente(46)">
                            <img  src="../img/45.png" title="Diente 45" class="zoom" onclick="ClickDiente(45)">
                            <img  src="../img/44.png" title="Diente 44" class="zoom" onclick="ClickDiente(44)">
                            <img  src="../img/43.png" title="Diente 43" class="zoom" onclick="ClickDiente(43)">
                            <img  src="../img/42.png" title="Diente 42" class="zoom" onclick="ClickDiente(42)">
                            <img  src="../img/41.png" title="Diente 41" class="zoom" onclick="ClickDiente(41)">
                            <img  src="../img/31.png" title="Diente 31" class="zoom" onclick="ClickDiente(31)">
                            <img  src="../img/32.png" title="Diente 32" class="zoom" onclick="ClickDiente(32)">
                            <img  src="../img/33.png" title="Diente 33" class="zoom" onclick="ClickDiente(33)">
                            <img  src="../img/34.png" title="Diente 34" class="zoom" onclick="ClickDiente(34)">
                            <img  src="../img/35.png" title="Diente 35" class="zoom" onclick="ClickDiente(35)">
                            <img  src="../img/36.png" title="Diente 36" class="zoom" onclick="ClickDiente(36)">
                            <img  src="../img/37.png" title="Diente 37" class="zoom" onclick="ClickDiente(37)">
                            <img  src="../img/38.png" title="Diente 38" class="zoom" onclick="ClickDiente(38)">
                        </div>
                        <!--niñox-->
                        <div class="box-header" ALIGN="center">  
                            
                            <img  src="../img/55.png" title="Diente 55" class="zoom" onclick="ClickDiente(55)">
                            <img  src="../img/54.png" title="Diente 54" class="zoom" onclick="ClickDiente(54)">
                            <img  src="../img/53.png" title="Diente 53" class="zoom" onclick="ClickDiente(53)">
                            <img  src="../img/52.png" title="Diente 52" class="zoom" onclick="ClickDiente(52)">
                            <img  src="../img/51.png" title="Diente 51" class="zoom" onclick="ClickDiente(51)">
                            <img  src="../img/61.png" title="Diente 61" class="zoom" onclick="ClickDiente(61)">
                            <img  src="../img/62.png" title="Diente 62" class="zoom" onclick="ClickDiente(62)">
                            <img  src="../img/63.png" title="Diente 63" class="zoom" onclick="ClickDiente(63)">
                            <img  src="../img/64.png" title="Diente 64" class="zoom" onclick="ClickDiente(64)">
                            <img  src="../img/65.png" title="Diente 65" class="zoom" onclick="ClickDiente(65)">
                            
                            
                        </div>
                        <div class="box-header" ALIGN="center">
                            <img  src="../img/85.png" title="Diente 85" class="zoom" onclick="ClickDiente(85)">
                            <img  src="../img/84.png" title="Diente 84" class="zoom" onclick="ClickDiente(84)">
                            <img  src="../img/83.png" title="Diente 83" class="zoom" onclick="ClickDiente(83)">
                            <img  src="../img/82.png" title="Diente 82" class="zoom" onclick="ClickDiente(82)">
                            <img  src="../img/81.png" title="Diente 81" class="zoom" onclick="ClickDiente(81)">
                            <img  src="../img/71.png" title="Diente 71" class="zoom" onclick="ClickDiente(71)">
                            <img  src="../img/72.png" title="Diente 72" class="zoom" onclick="ClickDiente(72)">
                            <img  src="../img/73.png" title="Diente 73" class="zoom" onclick="ClickDiente(73)">
                            <img  src="../img/74.png" title="Diente 74" class="zoom" onclick="ClickDiente(74)">
                            <img  src="../img/75.png" title="Diente 75" class="zoom" onclick="ClickDiente(75)">
                            <div class="col-xs-12">
                                <a href="/estadistica_cliente/{{$id}}" target="_blank" class="btn  btn-danger pull-right">Imprimir Estadistica</a>
                                <a href="/historial/{{$id}}" target="_blank" class="btn  btn-danger pull-right">Imprimir Historial</a>
                                
                            </div>
                        </div>
                        
                        <div class="box">
                            {!! Form::open(['route' => 'enfermedad.store','method' => 'POST','class'=>'enviarFormEnfermedad']) !!}
                            <div class="box-header">
                                <div class="row">
                                    <div class="col-xs-4">
                                        <label>Diente</label>
                                    </div>
                                    <div class="col-xs-4">
                                        <label>Fecha</label>
                                    </div>
                                    <div class="col-xs-4">
                                        <label>Patologia</label>
                                    </div>               
                                </div>
                                <div class="row">
                                    <input type="hidden" value="{{$id}}" name="id_cliente">
                                    <div class="form-group col-xs-4" id="diente_error_div">
                                        <input type="text" class="form-control" placeholder="Seleccione" id="diente" name="diente" value="" readonly>
                                        <span class="help-block error" id="diente_error"></span>
                                    </div>
                                    <div class="form-group col-xs-4" id="fecha_error_div">
                                        <input type="date" class="form-control" placeholder="" id="fecha" name="fecha" value="{{date('Y-m-d')}}">
                                        <span class="help-block error" id="fecha_error"></span>
                                    </div>
                                    <div class="form-group col-xs-4" id="patologia_error_div">
                                        <select class="form-control selectpicker" name="patologia" data-live-search="true">
                                        <option value="">Seleccione</option>
                                        @foreach($patologia as $item)
                                            <option value="{{$item->id}}">{{$item->codigo}} - {{$item->nombre}}</option>
                                        @endforeach
                                        </select>
                                        <span class="help-block error" id="patologia_error"></span>
                                    </div>   
                                </div>
                                <div class="row">
                                <div class="col-xs-12">
                                    <div class="pull-right">
                                        
                                        <input type="submit" class="btn btn-block btn-primary" value="Registrar" >
                                    </div>
                                    </div>
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                        <div class="box" id="content_enfermedad" style="overflow-y: scroll; height:300px;">
                            <div class="box-header">
                                ENFERMEDADES - PATOLOGIAS
                            </div>
                            <div class="box-body">
                                <table class="table table-condensed">
                                    <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Fecha</th>
                                    <th>Nro. Diente</th>
                                    <th>Patologia</th>
                                    <th>Acciones</th>
                                    </tr>
                                    <?php $con=1; ?>
                                    @foreach($enfermedad as $item)
                                    <tr>
                                    <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$con++}}</td>
                                    <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$item->fecha}}</td>
                                    <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$item->diente}}</td>
                                    <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$item->patologia->codigo}} - {{$item->patologia->nombre}}</td>
                                    <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})"> 
                                        <button class="btn btn-success  btn-update" onclick="openModalTratamiento({{$item->id}})" title="Agregar Tratamiento"><i class="fa fa-plus"></i></button> 
                                        {!! Form::open(['method' => 'DELETE','route' => ['enfermedad.destroy', $item->id],'style'=>'display:inline','class'=>'enviarFormEnfermedad']) !!}
                                        <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Dar de baja"><i class="fa fa-remove"></i></button>
                                        {!! Form::close() !!}
                                    </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                        <div class="box" id="content_tratamiento" style="overflow-y: scroll; height:300px;">
                            <div class="box-header">
                                TRATAMIENTO
                            </div>
                            <div class="box-body">
                                <table class="table table-condensed">
                                    <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Diagnostico</th>
                                    <th>Tratamiento</th>
                                    <th>Receta</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                    </tr>
                                    
                                </table>
                            </div>
                        </div>
                        
                    </div>
                    <!-- /.tab-pane -->

                    <div class="tab-pane" id="settings">
                        <div class="box" id="content_saldo" style="overflow-y: scroll; height:300px;">
                            
                        </div>
                        <div class="box" id="content_saldo_tratamiento" style="overflow-y: scroll; height:300px;">
                            <div class="box-header">
                                SALDO
                            </div>
                            <div class="box-body">
                                <table class="table table-condensed">
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Monto a pagar</th>
                                    <th>Costo Tratamiento</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                                    
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- /.tab-pane -->
                    </div>
                    <!-- /.tab-content -->
                </div>
            <!-- /.nav-tabs-custom -->
            </div>
        </div>
        
    </section>

<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        {!! Form::open(['route' => 'antecedentes.store','method' => 'POST','class'=>'enviarForm form-horizontal']) !!}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Registro de antecedente</h4>
            </div>
            <div class="modal-body">
                
                <section class="content">
                    <input type="hidden" value="{{$id}}" name="id_cliente">
                    <div class="form-group" id="Fecha_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Fecha: </label>
                        <div class="col-md-7 ">
                        <input type="date" class="form-control" name="Fecha" id="Fecha" value="{{date('Y-m-d')}}"><br>
                        <span class="help-block error" id="Fecha_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="descripcion_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Descripcion: </label>
                        <div class="col-md-7 ">
                        <textarea name="descripcion" class="form-control mayuscula" id="descripcion"  rows="8"></textarea>
                        
                        <span class="help-block error" id="descripcion_error"></span>
                        </div> 
                    </div>
                    
                </section>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>

<div class="modal fade" id="modaltratamiento" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        {!! Form::open(['route' => 'tratamiento.store','method' => 'POST','class'=>'enviarFormTratamiento form-horizontal']) !!}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Reigistro de tratamiento</h4>
            </div>
            <div class="modal-body">
                
                <section class="content">
                    <input type="hidden" value="0" name="id_enfermedad" id="id_enfermedad">
                    <div class="form-group" id="diagnostico_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Diagnostico: </label>
                        <div class="col-md-7 ">
                        <textarea name="diagnostico" class="form-control mayuscula" id="diagnostico"  rows="4"></textarea>
                        
                        <span class="help-block error" id="diagnostico_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="tratamiento_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Tratamiento: </label>
                        <div class="col-md-7 ">
                        <textarea name="tratamiento" class="form-control mayuscula" id="tratamiento"  rows="4"></textarea>
                        
                        <span class="help-block error" id="tratamiento_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="precio_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Precio: </label>
                        <div class="col-md-7 ">
                        <input type="number" class="form-control mayuscula" name="precio" id="precio" value="0">
                        <span class="help-block error" id="precio_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="receta_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Receta: </label>
                        <div class="col-md-7 ">
                        <textarea name="receta" class="form-control mayuscula" id="receta"  rows="4"></textarea>
                        
                        <span class="help-block error" id="receta_error"></span>
                        </div> 
                    </div>
                    
                </section>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>


<div class="modal fade" id="modaleditsaldo" role="dialog">
    
</div>


<div class="modal fade" id="modalsaldo" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        {!! Form::open(['route' => 'saldo.store','method' => 'POST','class'=>'enviarFormSaldo form-horizontal']) !!}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Reigistro de Saldo</h4>
            </div>
            <div class="modal-body">
                
                <section class="content">
                    <input type="hidden" value="" name="id_tratamiento" id="id_tratamiento">
                    <input type="hidden" value="{{$id}}" name="id_cliente" id="id_cliente">
                    <div class="form-group" id="monto_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Monto: </label>
                        <div class="col-md-7 ">
                        <input type="number" class="form-control mayuscula monto" name="monto" id="monto" value="1" max="0" min="1">
                        <span class="help-block error" id="monto_error"></span>
                        </div> 
                    </div>
                    
                </section>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Agregar</button>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>


<script>
    
    function ClickDiente(a)
    {
        //alert(a);
        $("#diente").val(a);
    }
    $(document).ready(function () {
        $('.selectpicker').selectpicker({
        style: 'btn-default'
        });
    });
    $('.openBtn').on('click',function(){
        $('#myModal').modal({show:true});
        /*$('.modal-body').load('/antecedentes/create',function(){
            $('#myModal').modal({show:true});
        });*/
    });

    
    /*$("#fila_enfermedad").mouseover(function(){
        alert("asdasd");
        $("p").css("background-color", "yellow");
    });*/

  
    $("#saldo").click(function(){
        //alert("{{$id}}");
        $("#content_saldo").load("/saldo/{{$id}}");
    });

    
    function openModalEditarAntecedente(id)
    {
        //$("#id_tratamiento").val(id2);
        $('#modaleditsaldo').modal({show:true});
        $("#modaleditsaldo").load("/antecedentes/"+id+"/edit");
    }
    function openModalEditarTratamiento(id)
    {
        //$("#id_tratamiento").val(id2);
        $('#modaleditsaldo').modal({show:true});
        $("#modaleditsaldo").load("/tratamiento/"+id+"/edit");
    }
    function openModalEditarSaldo(id,max)
    {
        alert(max);
        //$("#id_tratamiento").val(id2);
        $('#modaleditsaldo').modal({show:true});
        $("#modaleditsaldo").load("/saldo/"+id+"/edit");
        $('#monto').attr("max", max);
    }
    function openModalSaldo(id1,id2,max)
    {
        //alert(max);
        $("#id_tratamiento").val(id2);
        $('#modalsaldo').modal({show:true});
        $('.monto').attr("max", max);
    }
    function openModalTratamiento(id)
    {
        
        $("#id_enfermedad").val(id);
        $('#modaltratamiento').modal({show:true});
    }
    /*$('.openModalTratamiento').on('click',function(){
        $('#modaltratamiento').modal({show:true});
    });*/

    $('.zoom').hover(function() {
            $(this).addClass('transition');
        }, function() {
            $(this).removeClass('transition');
    });

    $(".mayuscula").on("keyup", function () {
        this.value=this.value.toUpperCase();
    });
    
    $(".fila_enfermedad").mouseover(function(){
        //$(".fila_enfermedad").css("background-color", "yellow");
        //alert("asdasd");
    });
    
    
    
      
</script>