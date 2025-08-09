<div class="box content_tratamiento">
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
            <?php $con=1; ?>
            @foreach($datos as $item)
            <tr>
            <td>{{$con++}}</td>
            <td>{{$item->monto}}</td>
            <td>{{$tratamiento->precio}}</td>
            <td>{{$item->created_at}}</td>
            <td>
                {!! Form::open(['method' => 'DELETE','route' => ['saldo.destroy', $item->id],'style'=>'display:inline','class'=>'enviarFormEditSaldo']) !!}
                <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Dar de baja"><i class="fa fa-remove"></i></button>
                {!! Form::close() !!}
            </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>