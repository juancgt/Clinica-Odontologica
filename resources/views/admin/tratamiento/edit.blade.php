
<div class="modal-dialog modal-lg">
        <!-- Modal content-->
        {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarFormEditTratamiento form-horizontal']) !!}
        {{csrf_field ()}}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Editar Tratamiento</h4>
            </div>
            <div class="modal-body">
                
                <section class="content">
                    
                    <div class="form-group" id="diagnostico_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Diagnostico: </label>
                        <div class="col-md-7 ">
                        <textarea name="diagnostico" class="form-control mayuscula" id="diagnostico"  rows="4">{{$tratamiento->diagnostico}}</textarea>
                        
                        <span class="help-block error" id="diagnostico_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="tratamiento_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Tratamiento: </label>
                        <div class="col-md-7 ">
                        <textarea name="tratamiento" class="form-control mayuscula" id="tratamiento"  rows="4">{{$tratamiento->tratamiento}}</textarea>
                        
                        <span class="help-block error" id="tratamiento_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="precio_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Precio: </label>
                        <div class="col-md-7 ">
                        <input type="number" class="form-control mayuscula" name="precio" id="precio" value="{{$tratamiento->precio}}">
                        <span class="help-block error" id="precio_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="receta_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Receta: </label>
                        <div class="col-md-7 ">
                        <textarea name="receta" class="form-control mayuscula" id="receta"  rows="4">{{$tratamiento->receta}}</textarea>
                        
                        <span class="help-block error" id="receta_error"></span>
                        </div> 
                    </div>
                    
                </section>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Editar</button>
            </div>
        </div>
        {!! Form::close() !!}
    </div>

<script>
    $(".mayuscula").on("keyup", function () {
    this.value=this.value.toUpperCase();
    });
</script>