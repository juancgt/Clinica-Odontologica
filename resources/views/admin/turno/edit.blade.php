<section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-dashboard"></i> Inicio</a></li>
        <li class="active">Crear</li>
        <!--<li class="active">Data tables</li>-->
      </ol>
    </section>
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Registro</h3>
                </div>
                <!-- /.box-header -->
            
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm form-horizontal']) !!}
                <div class="box-body " >
                    <p>* Campo requerido</p>
                <!--<form role="form" action="{{route($path_controller.'.store')}}" method="post">-->
                    <!-- text input -->
                    <div class="form-group" id="turno_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">* Turno</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="turno" value="{{$turno->turno}}">
                        </div>
                        <span class="help-block error" id="turno_error"></span>
                    </div>
                    <div class="form-group" id="cantidad_de_clientes_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Cantidad de Cliente</label>
                        <div class="col-sm-4">
                        <input type="number" class="form-control mayuscula" placeholder="Introduzca ..." name="cantidad_de_clientes" value="{{$turno->cantidad_clientes}}">
                        </div>
                        <span class="help-block error" id="cantidad_de_clientes_error"></span>
                    </div>
                    <div class="form-group" id="hora_inicial_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Hora inicial</label>
                        <div class="col-sm-4">
                        <input type="time" class="form-control" placeholder="Introduzca ..." name="hora_inicial" value="{{$turno->hora_inicial}}">
                        </div>
                        <span class="help-block error" id="hora_inicial_error"></span>
                    </div>
                    <div class="form-group" id="hora_final_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Hora final</label>
                        <div class="col-sm-4">
                        <input type="time" class="form-control" placeholder="Introduzca ..." name="hora_final" value="{{$turno->hora_final}}">
                        </div>
                        <span class="help-block error" id="hora_final_error"></span>
                    </div>
                    <div class="form-group" id="color_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Color</label>
                        <div class="col-sm-4">
                        <input type="color" class="form-control" placeholder="Introduzca ..." name="color" value="{{$turno->color}}">
                        </div>
                        <span class="help-block error" id="color_error"></span>
                    </div>
                   
                    <div class="box-footer">
                        <div class="col-sm-6 col-md-offset-2">
                            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
                        </div>
                    </div>
                <!--</form>-->
                
                </div>
                <!-- /.box-body -->
            {!! Form::close() !!}
            </div>
        </div>
    </div>
</section>

<script>
/*$(document).ready( function () {
    alert("asdasd");*/
    $(".mayuscula").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })
    /*$("textarea").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })*/
//})
</script>