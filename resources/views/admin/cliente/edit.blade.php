<style>
    .thumb{
        height: 150px;
        border: 1px solid #000;
        margin: 10px 5px 0 0;
    }
    #img{
        text-align:center;
    }
</style>
<section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-user-plus"></i> Inicio</a></li>
        <li class="active">Crear</li>
        <!--<li class="active">Data tables</li>-->
      </ol>
    </section>
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
            {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm']) !!}
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Registro</h3>
                </div>
                <!-- /.box-header -->
            
            
                <div class="box-body" >
                    <p>* Campo requerido</p>

                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="nombre_error_div">
                            <label class="control-label">* Nombre:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="nombre" value="{{$cliente->nombre}}">
                            <span class="help-block error" id="nombre_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="apellido_paterno_error_div">
                            <label class="control-label">Apellido paterno:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_paterno" value="{{$cliente->paterno}}">
                            <span class="help-block error" id="apellido_paterno_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="apellido_materno_error_div">
                            <label class="control-label">Apellido materno:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_materno" value="{{$cliente->materno}}">
                            <span class="help-block error" id="apellido_materno_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="ci_error_div">
                            <label class="control-label">C.I.:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="ci" value="{{$cliente->ci}}">
                            <span class="help-block error" id="ci_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="fecha_de_nacimiento_error_div">
                            <label class="control-label">* Fecha de nacimiento:</label>
                            <input type="date" class="form-control" placeholder="Introduzca ..." name="fecha_de_nacimiento" value="{{$cliente->fecha_nacimiento}}">
                            <span class="help-block error" id="fecha_de_nacimiento_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="direccion_error_div">
                            <label class="control-label">Direccion:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="direccion" value="{{$cliente->direccion}}">
                            <span class="help-block error" id="direccion_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="telefono_error_div">
                            <label class="control-label">* Telefono:</label>
                            <input type="text" class="form-control" placeholder="Introduzca ..." name="telefono" value="{{$cliente->telefono}}">
                            <span class="help-block error" id="telefono_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="sexo_error_div">
                            <label class="control-label">* Sexo:</label>
                            <select class="form-control selectpicker" name="sexo" data-live-search="true">
                                @if($cliente->sexo==='MASCULINO')
                                <option value="MASCULINO" selected> Masculino</option>
                                <option value="FEMENINO"> Femenino</option>
                                @else
                                <option value="MASCULINO"> Masculino</option>
                                <option value="FEMENINO" selected> Femenino</option>
                                @endif
                            </select>
                            <span class="help-block error" id="sexo_error"></span>
                        </div>
                    </div>
                    
                </div>
                
                <div class="box-footer">
                    <div class="col-sm-3 col-md-offset-9">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
                
            
            </div>
            
            {!! Form::close() !!}
        </div>
    </div>
</section>
<script>
    $(".mayuscula").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })
    $(document).ready(function () {
        $('.selectpicker').selectpicker({
        style: 'btn-default'
        });
        /*$("input").on("keyup", function () {
            this.value=this.value.toUpperCase();
        });*/
    });

</script>
