
<div class="modal-dialog modal-lg">
        <!-- Modal content-->
        {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarFormEditSaldo form-horizontal']) !!}
        {{csrf_field ()}}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Reigistro de Saldo</h4>
            </div>
            <div class="modal-body">
                
                <section class="content">
                    
                    <input type="hidden" value="{{$id}}" name="id_saldo" id="id_saldo">
                    <div class="form-group" id="monto_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">Monto: </label>
                        <div class="col-md-7 ">
                        <input type="number" class="form-control mayuscula montos" name="s" id="monto" value="{{$saldo->monto}}" min="1" max="0">
                        <span class="help-block error" id="monto_error"></span>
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