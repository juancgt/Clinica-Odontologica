

    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><i class="fa fa-user-plus"></i class="active"> Inicio</li>
        <!--<li><a href="#">Tables</a></li>
        <li class="active">Data tables</li>-->
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Lista</h3>
              <div class="pull-right">
                <a class="btn btn-sm btn-danger cargar_href" href="{{url('/estadistica')}}" role="button">
                <i class="fa fa-file-pdf-o">
                </i>
                Estadisticas
                </a>
              </div>
              <div class="pull-right">
                <a class="btn btn-sm btn-success cargar_href" href="{{ route($path_controller.'.create') }}" role="button">
                <i class="fa fa-plus">
                </i>
                Nuevo
                </a>
              </div>
              
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Paciente</th>
                    <th>Medico</th>
                    <th>Turno</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                  <?php $con=1;?>
                    @foreach($datos as $key=>$item)
                    <tr>
                        <td>{{$con++}}</td>
                        <td>{{$item->cliente->nombre}} {{$item->cliente->paterno}} {{$item->cliente->materno}} - {{$item->cliente->ci}}</td>
                        <td>{{$item->usuario->perfil->nombre}} {{$item->usuario->perfil->paterno}} {{$item->usuario->perfil->materno}}</td>
                        <td>{{$item->turno->turno}}</td>
                        <td>{{$item->fecha_inicial}}</td>
                        <td>
                          @if($item->estado==='A')
                          <span class="label label-success">Atendido</span>
                          @else
                          <span class="label label-danger">En espera</span>
                          @endif
                        </td>
                        <td class="text-center">
                            {{--<a class="btn btn-primary btn-update cargar_href" href="{{ route($path_controller.'.edit',$item->id) }}" title="Editar"><i class="fa fa-edit"></i></a>
                            @if($item->estado==='A')
                            {!! Form::open(['method' => 'DELETE','route' => [$path_controller.'.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Dar de baja"><i class="fa fa-remove"></i></button>
                            {!! Form::close() !!}
                            @else
                            {!! Form::open(['method' => 'DELETE','route' => [$path_controller.'.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                <button class="btn btn-success " data-toggle="tooltip" data-placement="bottom" title="Habilitar"><i class="fa fa-check"></i></button>
                            {!! Form::close() !!}
                            @endif--}}
                            @permission('PLAN_TRATAMIENTO')
                            <a class="btn btn-info cargar_href" href="{{ route($path_controller.'.show',$item->id_cliente) }}" title="Ver"><i class="fa fa-eye"></i></a>
                            @endpermission
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>Cliente</th>
                    <th>Medico</th>
                    <th>Turno</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </tfoot>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->

<!-- DataTables -->


<script>
  $(function () {
    $('#example1').DataTable({
      "ordering": false
    })

  })
</script>
