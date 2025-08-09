<div class="box content_enfermedad">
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
            @foreach($datos as $item)
            <tr>
            <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$con++}}</td>
            <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$item->fecha}}</td>
            <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$item->diente}}</td>
            <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})">{{$item->patologia->codigo}} - {{$item->patologia->nombre}}</td>
            <td id="fila_enfermedad" class="{{$item->id}}" onmouseover="cambiar_color({{$item->id}})" onmouseout="cambiar_color_({{$item->id}})" onclick="ver_tratamiento({{$item->id}})"> 
                <!--<button class="btn btn-primary" title="Editar Patologia"><i class="fa  fa-edit""></i></button>-->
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