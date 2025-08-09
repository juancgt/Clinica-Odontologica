
<div class="modal-dialog modal-lg">
        <!-- Modal content-->
        {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm form-horizontal']) !!}
        {{csrf_field ()}}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Editar Antecedente</h4>
            </div>
            <div class="modal-body">
                
                <section class="content">
                    
                    <div class="form-group" id="Fecha_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Fecha: </label>
                        <div class="col-md-7 ">
                        <input type="date" class="form-control" name="Fecha" id="Fecha" value="{{$antecedente->fecha}}"><br>
                        <span class="help-block error" id="Fecha_error"></span>
                        </div> 
                    </div>
                    <div class="form-group" id="descripcion_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Descripcion: </label>
                        <div class="col-md-7 ">
                        <textarea name="descripcion" class="form-control mayuscula" id="descripcion"  rows="8">{{$antecedente->descripcion}}</textarea>
                        
                        <span class="help-block error" id="descripcion_error"></span>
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