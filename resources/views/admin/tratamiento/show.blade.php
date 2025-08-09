<div class="box content_tratamiento">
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
            <?php $con=1; ?>
            @foreach($datos as $item)
            <tr>
            <td>{{$con++}}</td>
            <td>{{$item->diagnostico}}</td>
            <td>{{$item->tratamiento}}</td>
            <td>{{$item->receta}}</td>
            <td>{{$item->precio}}</td>
            <td>
                
                <button class="btn btn-primary" title="Editar Saldo" onclick="openModalEditarTratamiento({{$item->id}})"><i class="fa fa-edit"></i></button>
                <a href="/receta/{{$id}}-{{$item->id}}" target="_" class="btn btn-danger" title="Imprimir Receta"><i class="fa  fa-file-pdf-o"></i></a>
                {!! Form::open(['method' => 'DELETE','route' => ['tratamiento.destroy', $item->id],'style'=>'display:inline','class'=>'enviarFormEditTratamiento']) !!}
                    <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Dar de baja"><i class="fa fa-remove"></i></button>
                {!! Form::close() !!}
            </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>