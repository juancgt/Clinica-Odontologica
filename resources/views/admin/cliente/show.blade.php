<link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">

    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
      <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-user-plus"></i> Inicio</a></li>
        <li class="active">Ver</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title">Ver Datos</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <table class="table table-condensed">
              
                <tr>
                  <th>Nombres: </th>
                  <td>{{$datos->nombre}}</td>
                </tr>
                <tr>
                  <th>Apellido Paterno: </th>
                  <td>{{$datos->paterno}}</td>
                </tr>
                <tr>
                  <th>Apellido Materno: </th>
                  <td>{{$datos->materno}}</td>
                </tr>
                <tr>
                  <th>C.I.: </th>
                  <td>{{$datos->ci}}</td>
                </tr>
                <tr>
                  <th>Fecha de nacimiento: </th>
                  <td>{{$datos->fecha_nacimiento}}</td>
                </tr>
                <?php 
                $date_expire = $datos->fecha_nacimiento;    
                $date = new DateTime($date_expire);
                $now = new DateTime();
                $annos = $now->diff($date);
                ?>
                <tr>
                  <th>Edad: </th>
                  <td>{{$annos->y}}</td>
                </tr>
                <tr>
                  <th>Sexo: </th>
                  <td>{{$datos->sexo}}</td>
                </tr>
                <tr>
                  <th>Direccion: </th>
                  <td>{{$datos->direccion}}</td>
                </tr>
                <tr>
                  <th>Telefono: </th>
                  <td>{{$datos->telefono}}</td>
                </tr>
                <tr>
                  <th>Estado: </th>
                  <td>
                  @if($datos->estado==='A')
                    HABILITADO
                  @else
                    DESHABILITADO
                  @endif
                  </td>
                </tr>
                <tr>
                  <th>Fecha de Creacion: </th>
                  <td>{{$datos->created_at}}</td>
                </tr>
                <tr>
                <td>
                <a href="/historial/{{$id}}" target="_blank" class="btn  btn-danger pull-right">Imprimir Historial</a>
                </td>
                </tr>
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
    $('#example1').DataTable()

  })
</script>
