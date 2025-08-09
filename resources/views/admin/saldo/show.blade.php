<div class="box-header">
    TRATAMIENTO
</div>
<div class="box-body">
    <table class="table table-condensed">
        <tr>
        <th style="width: 10px">#</th>
        <th>Nro Diente</th>
        <th>Diagnostico</th>
        <th>Tratamiento</th>
        <th>Costo Tratamiento</th>
        <th>Saldo a cuenta</th>
        <th>Saldo por cobrar</th>
        <th>Estado</th>
        <th>Acciones</th>
        </tr>
        <?php $con=1; ?>
        @foreach($enfermedad as $e)
        @foreach($e->tratamiento as $item)
        <tr>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$con++}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$e->diente}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$item->diagnostico}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$item->tratamiento}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$item->precio}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$model->saldo_actual($id,$item->id)}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">{{$item->precio-$model->saldo_actual($id,$item->id)}}</td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})">
            @if($item->precio>$model->saldo_actual($id,$item->id))
            <span class="label label-danger">Deudor</span> 
            @else
            <span class="label label-primary">Pagado</span> 
            @endif
        </td>
        <td id="fila_enfermedad" class="saldo_{{$id}}_{{$item->id}}" onmouseover="cambiar_color_saldo({{$id}},{{$item->id}})" onmouseout="cambiar_color_saldo_({{$id}},{{$item->id}})" onclick="ver_saldo({{$id}},{{$item->id}})"> 
            <!--<button class="btn btn-primary" title="Editar Patologia"><i class="fa  fa-edit""></i></button>-->
            @if($item->precio>$model->saldo_actual($id,$item->id))
                <button class="btn btn-success  btn-update" onclick="openModalSaldo({{$id}},{{$item->id}},{{$item->precio-$model->saldo_actual($id,$item->id)}})" title="Agregar Tratamiento"><i class="fa fa-plus"></i></button> 
            @endif
        </td>
        </tr>
        @endforeach
        @endforeach
    </table>
</div>