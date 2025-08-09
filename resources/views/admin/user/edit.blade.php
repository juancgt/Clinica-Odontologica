<style>
    .thumb{
        height: 150px;
        /*border: 1px solid #000;*/
        margin: 10px 5px 0 0;
    }
    #img{
        text-align:center;
    }
    .fa-minus-square{
        color:red;
    }
    .fa-plus-square{
        color:green;
    }
    .input-group
    {
        margin-bottom:15px;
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
            {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm','enctype'=>'multipart/form-data']) !!}
            
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Registro</h3>
                </div>
                <!-- /.box-header -->
            
            
                <div class="box-body" >
                    <p>* Campo requerido</p>

                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="usuario_error_div">
                            <label class="control-label">* Usuario:</label>
                            <input type="text" class="form-control" placeholder="Introduzca ..." name="usuario" value="{{$user->name}}">
                            <span class="help-block error" id="usuario_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="email_error_div">
                            <label class="control-label">* Correo:</label>
                            <input type="email" class="form-control" placeholder="Introduzca ..." name="email" value="{{$user->email}}">
                            <span class="help-block error" id="email_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="contraseña_error_div">
                            <label class="control-label">* Contraseña:</label>
                            <input type="password" class="form-control" placeholder="Introduzca ..." name="contraseña" >
                            <span class="help-block error" id="contraseña_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="contraseña_confirmation_error_div">
                            <label class="control-label">* Confirmar contraseña:</label>
                            <input type="password" class="form-control" placeholder="Introduzca ..." name="contraseña_confirmation" >
                            <span class="help-block error" id="contraseña_confirmation_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="email_error_div">
                            <label class="control-label">* Correo:</label>
                            <input type="email" class="form-control" placeholder="Introduzca ..." name="email" value="{{$user->email}}">
                            <span class="help-block error" id="email_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="rol_error_div">
                            <label for="rol" class="control-label">* Rol:</label>
                            <select class="form-control selectpicker" name="rol" data-live-search="true">
                                <option value=""> Seleccione</option>
                            @foreach($roles as $key=>$item)
                                <?php $bol=false;?>
                                @foreach($rol as $kkey=>$iitem)
                                    @if($item->id===$iitem->id)
                                        <?php $bol=true;?>
                                    @endif
                                @endforeach
                                @if($bol)
                                    <option value="{{$item->id}}" selected>{{$item->name}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endif
                            @endforeach
                            </select>
                            <span class="help-block error" id="rol_error"></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="nombre_error_div">
                            <label class="control-label">* Nombre(s):</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="nombre" value="{{$perfil->nombre}}">
                            <span class="help-block error" id="nombre_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="apellido_paterno_error_div">
                            <label class="control-label">Apellido Paterno:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_paterno" value="{{$perfil->paterno}}">
                            <span class="help-block error" id="apellido_paterno_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="apellido_materno_error_div">
                            <label class="control-label">Apellido Materno:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_materno" value="{{$perfil->materno}}">
                            <span class="help-block error" id="apellido_materno_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="ci_error_div">
                            <label class="control-label">C.I.:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="ci" value="{{$perfil->ci}}">
                            <span class="help-block error" id="ci_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2" id="direccion_error_div">
                            <label class="control-label">Dirección:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="direccion" value="{{$perfil->direccion}}">
                            <span class="help-block error" id="direccion_error"></span>
                        </div>
                        <div class="form-group col-md-4" id="telefono_error_div">
                            <label class="control-label">Telefono:</label>
                            <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="telefono" value="{{$perfil->telefono}}">
                            <span class="help-block error" id="telefono_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4 col-md-offset-2 img" id="foto_error_div">
                            <label class="control-label">Foto:</label>
                            <input type="file" class="form-control" placeholder="Introduzca ..." name="foto" id="files">
                            <span class="help-block error" id="foto_error"></span>
                            <output id="list">
                                @if($perfil->foto!=null)
                                <img class="thumb" src="data:image/jpeg;base64,{{$perfil->foto}}" alt="Imagen de Usuario">
                                @else
                                <img class="thumb" src="../img/incognito.jpg" alt="Imagen de Usuario">
                                @endif
                            </output>
                        </div>
                        <div class="form-group col-md-4" id="especialidad_error_div">
                            <label class="control-label">Especialidad:</label>
                            <a href="#content_input" class="agregar" title="Agregar"><i class="fa fa-plus-square"></i></a>
                            <div class="content_input" id="content_input">
                                <?php $con=0;?>
                                @foreach($user->especialidad as $item)
                                
                                    @if($con++==0)
                                    <div class="form-group">
                                    <input type="text" class="form-control mayuscula" name="especialidad[]" value="{{$item->nombre}}">
                                    </div> 
                                    @else
                                    <div class="input-group divv{{$con-2}}">
                                    <input type="text" class="form-control mayuscula" name="especialidad[]" value="{{$item->nombre}}">
                                    <a href="#content_input" onclick="eliminar_div('divv{{$con-2}}')" class="input-group-addon eliminar" title="Eliminar"><i class="fa fa-minus-square"></i></a>
                                    </div>
                                    @endif
                                
                                @endforeach
                                    
                                
                            </div>
                            <span class="help-block error" id="especialidad_error"></span>
                        </div>
                    </div>
                  




                </div>
                
                <div class="box-footer">
                    <div class="col-sm-6 col-md-offset-2">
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
    function archivo(evt) {
        var files = evt.target.files; // FileList object

        // Obtenemos la imagen del campo "file".
        for (var i = 0, f; f = files[i]; i++) {
        //Solo admitimos imágenes.
        if (!f.type.match('image.*')) {
            continue;
        }

        var reader = new FileReader();

        reader.onload = (function(theFile) {
            return function(e) {
                // Insertamos la imagen
                document.getElementById("list").innerHTML = ['<img class="thumb" src="', e.target.result,'" title="', escape(theFile.name), '"/>'].join('');
            };
        })(f);

        reader.readAsDataURL(f);
        }
    }

    document.getElementById('files').addEventListener('change', archivo, false);

    var num=0;
    $(".agregar").click(function(){
        //alert("entro");
        
        $(".content_input").append('<div class="input-group div'+num+'">'+
                                    '<input type="text" class="form-control mayuscula" name="especialidad[]">'+
                                    '<a href="#content_input" onclick="eliminar_div(\'div'+num+'\')" class="input-group-addon eliminar" title="Eliminar"><i class="fa fa-minus-square"></i></a>'+
                                    '</div>');
        num++;
    });
    function eliminar_div(id)
    {
        $("."+id).remove();
        //num--;
    };
</script>
