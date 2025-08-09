<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Clinica Odontologica</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="../css/_all-skins.min.css">
  <!-- Morris chart -->
  <!--<link rel="stylesheet" href="../css/morris.css">-->
  <!-- jvectormap -->
  <link rel="stylesheet" href="../css//jquery-jvectormap.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="../css/bootstrap-datepicker.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../css/daterangepicker.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../css/bootstrap3-wysihtml5.min.css">

  <!--para las alertas al crear editar registros-->
  <link rel="stylesheet" href="../css/sweetalert2.min.css">


  <!-- Latest compiled and minified CSS -->
  <link rel="stylesheet" href="../css/bootstrap-select.min.css">
  <!-- Latest compiled and minified CSS -->
  <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">

  <!-- fullCalendar -->
  <link rel="stylesheet" href="../css/fullcalendar.min.css">
  <link rel="stylesheet" href="../css/fullcalendar.print.min.css" media="print">


<!-- Latest compiled and minified JavaScript -->



  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <!--<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">-->
  <style>
  body{
    padding: 0px !important;
  }
  </style>
</head>
<body class="hold-transition skin-blue sidebar-mini" id="bodyMenu">

@yield('content')
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="../js/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../js/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<!--<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>-->
<!-- Bootstrap 3.3.7 -->
<script src="../js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<!--
<script src="../js/raphael.min.js"></script>
<script src="../js/morris.min.js"></script>-->
<!-- Sparkline -->
<script src="../js/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="../js/jquery-jvectormap-1.2.2.min.js"></script>
<script src="../js/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="../js/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../js/moment.min.js"></script>
<script src="../js/daterangepicker.js"></script>
<!-- datepicker -->
<script src="../js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="../js/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="../js/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="../js/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="../js/adminlte.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!--<script src="../js/dashboard.js"></script>-->
<!-- AdminLTE for demo purposes -->
<script src="../js/demo.js"></script>

<!--para las alertas al crear editar registros-->
<script src="../js/sweetalert2.min.js"></script>

<script src="../js/bootstrap-select.min.js"></script>

<script src="../js/jquery.dataTables.min.js"></script>
<script src="../js/dataTables.bootstrap.min.js"></script>
<!-- fullCalendar -->
<script src="../js/moment.js"></script>
<script src="../js/fullcalendar.min.js"></script>
<script src='../js/es.js'></script>

<!-- ChartJS -->
<script src="../js/Chart.js/Chart.js"></script>

<script>
var click=-1;
var clickk=-1;
$(function(){
    



    $(document).on("click",".cargar_href",function() {
        
        var ruta=$(this).attr("href");
        //alert(ruta);
        url = ruta;
        $("#content_prc").load(ruta);
        //$( "#content_prc" ).height( 10000 )
        
        var r = verificarSesion(ruta)
        ///////variables globales a default ///////////
        var items = [];
        var persona;
        var exist = false;
        var index;
        var total = 0;
        ///////////////////////////////////////////////
        /*if($( "#bodyMenu" ).hasClass( "control-sidebar-open" )){
            $( "#bodyMenu" ).removeClass( "control-sidebar-open" )
        }*/
        return false;
    });

    function verificarSesion(ruta){
        $.ajax({
            url: ruta,
            statusCode: {
            401: function() {
                swal(
                    'Error!',
                    'Su Session Termino actualice la pagina',
                    'error'
                )
                setTimeout(
                    function() {
                        location.reload(true);
                    }, 2500);
            }
            },
            success: function () {
                //console.log("sesion valida")
            }
        });
    }
});

/*$(document).on("submit",".enviarFormTablaPago",function(e) {
    //var formulario = new FormData();    
    //formulario.append( 'file', input.files[0] );
   // /alert("adasd");
    //return false;
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            //return false;
            $('.enviarFormTablaPago').trigger("reset");
            $('.datosTrTabla').remove();
                //$('#tablaDatos').append('asdasdasd');
            for(var i=0; i < data.length; i++){
                if(i==0)
                    $('.odd').remove();
                //$('#tablaDatos tr:last').after("as");
                $('#tablaDatos').append('<tr class="datosTrTabla">'+
                                                    '<td>'+ data[i]['monto']+'</td>'+
                                                    '<td>'+ data[i]['fecha_creacion'] +'</td>'+
                                                    '<td>'+ 
                                                    (data[i]['estado']=='A' ? 
                                                    '<span class="label label-primary">Activo</span>'
                                                    :
                                                    '<span class="label label-danger">Inactivo</span>'+
                                                    '</td>'
                                                    )+
                                                    '<td class="text-center">'+
                                                    '<a class="btn btn-primary btn-update cargar_href"><i class="fa fa-edit"></i></a>'+
                                                    '<a class="btn btn-danger btn-delete"><i class="fa fa-remove"></i></a>'+
                                                    '<a class="btn btn-info cargar_href"><i class="fa fa-eye"></i></a>'+
                                                    '</td>'+
                                                '</tr>');
            }
                //$('.odd').remove();
 
        },
        error: function(data){
             swal(
                'Error!',
                'Hubo un problema al guardar el Formulario',
                'error'
             )
            //Errores
        }
    })
});*/
/*$(document).on("submit",".enviarFormTablaSesion",function(e) {
    //var formulario = new FormData();    
    //formulario.append( 'file', input.files[0] );
   // /alert("adasd");
    //return false;
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            //return false;
            $('.enviarFormTablaSesion').trigger("reset");
            $('.datosTrTabla').remove();
                //$('#tablaDatos').append('asdasdasd');
            for(var i=0; i < data.length; i++){
                if(i==0)
                    $('.odd').remove();
                //$('#tablaDatos tr:last').after("as");
                $('#tablaDatos').append('<tr class="datosTrTabla">'+
                                                    '<td>'+ data[i]['nombre']+' '+data[i]['paterno']+' '+data[i]['materno']+' - '+data[i]['ci']+'</td>'+
                                                    '<td>'+ data[i]['forma_pago'] +'</td>'+
                                                    '<td>'+ data[i]['tiempo']+' Días '+data[i]['costo']+'Bs.'+'</td>'+
                                                    '<td>'+ data[i]['saldo'] +'</td>'+
                                                    '<td>'+ 
                                                    (data[i]['estado']=='A' ? 
                                                    '<span class="label label-primary">Activo</span>'
                                                    :
                                                    '<span class="label label-danger">Inactivo</span>'+
                                                    '</td>'
                                                    )+
                                                    '<td class="text-center">'+
                                                    '<a class="btn btn-primary btn-update cargar_href"><i class="fa fa-edit"></i></a>'+
                                                    '<a class="btn btn-danger btn-delete"><i class="fa fa-remove"></i></a>'+
                                                    '<a class="btn btn-info cargar_href"><i class="fa fa-eye"></i></a>'+
                                                    '</td>'+
                                                '</tr>');
            }
                //$('.odd').remove();
 
        },
        error: function(data){
             swal(
                'Error!',
                'Hubo un problema al guardar el Formulario',
                'error'
             )
            //Errores
        }
    })
});*/
$(document).on("submit",".enviarFormTabla",function(e) {
    //var formulario = new FormData();    
    //formulario.append( 'file', input.files[0] );
   // /alert("adasd");
    //return false;
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            $("#content_prc").load(data); 
        },
        error: function(data){
            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }
            //Errores
        }
    })
});
//destroyForm
$(document).on("submit",".destroyForm",function(e) {
        
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Se realizo de forma correcta!',
                'success'
            )
            $('.enviarForm').trigger("reset");
            //$("#content_prc").load(url);
            $("#content_prc").load(data);
        },
        error: function(data){
            swal(
                'Error!',
                'Hubo un problema',
                'error'
            )
        }
    })
    return false;
});
$(document).on("submit",".enviarForm",function(e) {

    
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            $('.enviarForm').trigger("reset");
            
            $("#content_prc").load(data);
            /* para la ventana modal */
            //$(".modal-backdrop").remove();

            //$("#modal-default").modal('hide');//ocultamos el modal
            $('body').removeClass('modal-open');//eliminamos la clase del body para poder hacer scroll
            $('.modal-backdrop').remove();//eliminamos el backdrop del modal
        },
        error: function(data){
            console.log(data);
            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});

$(document).on("submit",".enviarFormEnfermedad",function(e) {  
    //alert("entro");
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            $('.enviarFormEnfermedad').trigger("reset");
            
            $("#content_enfermedad").load(data);
            
            //$(".modal-backdrop").remove();

            //$("#modal-default").modal('hide');//ocultamos el modal
            //$('body').removeClass('modal-open');//eliminamos la clase del body para poder hacer scroll
            //$('.modal-backdrop').remove();//eliminamos el backdrop del modal
        },
        error: function(data){
            console.log(data);
            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});  


$(document).on("submit",".enviarFormTratamiento",function(e) {  
    //alert("entro");
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            $('.enviarFormTratamiento').trigger("reset");
            
            $("#content_tratamiento").load(data);
            
            //$(".modal-backdrop").remove();

            $("#modaltratamiento").modal('hide');//ocultamos el modal
            $('body').removeClass('modal-open');//eliminamos la clase del body para poder hacer scroll
            $('.modal-backdrop').remove();//eliminamos el backdrop del modal
        },
        error: function(data){
            console.log(data);
        
            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});  


$(document).on("submit",".enviarFormEditTratamiento",function(e) {  
    //alert("entro");
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            //$('.enviarFormSaldo').trigger("reset");
            $("#content_tratamiento").load(data);
            //ver_saldo(0,0);
            //$("#content_saldo_tratamiento").load(data);
            
            //$(".modal-backdrop").remove();

            $("#modaleditsaldo").modal('hide');//ocultamos el modal
            $('body').removeClass('modal-open');//eliminamos la clase del body para poder hacer scroll
            $('.modal-backdrop').remove();//eliminamos el backdrop del modal
        },
        error: function(data){
            console.log(data);
        
            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});  
$(document).on("submit",".enviarFormEditSaldo",function(e) {  
    //alert("entro");
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            //$('.enviarFormSaldo').trigger("reset");
            $("#content_saldo").load(data);
            ver_saldo(0,0);
            //$("#content_saldo_tratamiento").load(data);
            
            //$(".modal-backdrop").remove();

            $("#modaleditsaldo").modal('hide');//ocultamos el modal
            $('body').removeClass('modal-open');//eliminamos la clase del body para poder hacer scroll
            $('.modal-backdrop').remove();//eliminamos el backdrop del modal
        },
        error: function(data){
            console.log(data);
        
            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});  
$(document).on("submit",".enviarFormSaldo",function(e) {  
    //alert("entro");
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    //e.preventDefault(e);
    //alert($("#id_cliente").val());
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            $("#content_saldo").load("/saldo/"+$("#id_cliente").val());
            $('.enviarFormSaldo').trigger("reset");
            
            $("#content_saldo_tratamiento").load(data);
            
            //$(".modal-backdrop").remove();

            $("#modalsaldo").modal('hide');//ocultamos el modal
            $('body').removeClass('modal-open');//eliminamos la clase del body para poder hacer scroll
            $('.modal-backdrop').remove();//eliminamos el backdrop del modal
            
        },
        error: function(data){
            console.log(data);
        
            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});  



    function ver_tratamiento(id)
    {
        $("."+click).css("background-color", "white");
        click=id;
        
        //alert(id);
        $.ajaxSetup({
            header:$('meta[name="_token"]').attr('content')
        })
        //e.preventDefault(e);
        $.ajax({
            type:"GET",
            url:'/ajax_tratamiento/'+id,
            //data: id,
            processData: false,
            contentType: false,
            cache: false,
            success: function(data){
                console.log(data);
                /*swal(
                    'Exito!',
                    'Formulario fue guardado Correctamente!',
                    'success'
                )*/
                //$('.enviarFormTratamiento').trigger("reset");
                
                $("#content_tratamiento").load(data);
                
                //$(".modal-backdrop").remove();


            },
            error: function(data){
                console.log(data);
                //console.log(data.responseJSON);
                //var keys=Object.keys(data.responseJSON);
                //console.log(keys);

                /*$('.form-group').removeClass("has-error").addClass("");

                $(".error").empty();
                for(key in data.responseJSON)
                {
                    $("#"+key+"_error_div").addClass('has-error');
                    $("#"+key+"_error").append(data.responseJSON[key]);
                }*/

            }
        })
        return false;
    }
    function ver_saldo(id1,id2)
    {
        //alert("entro");
        $(".saldo_"+clickk).css("background-color", "white");
        clickk=id1+"_"+id2;
        
        //alert(id);
        $.ajaxSetup({
            header:$('meta[name="_token"]').attr('content')
        })
        //e.preventDefault(e);
        $.ajax({
            type:"GET",
            url:'/saldoclienteajax/'+id1+"_"+id2,
            //data: id,
            processData: false,
            contentType: false,
            cache: false,
            success: function(data){
                console.log(data);
                /*swal(
                    'Exito!',
                    'Formulario fue guardado Correctamente!',
                    'success'
                )*/
                //$('.enviarFormTratamiento').trigger("reset");
                
                $("#content_saldo_tratamiento").load(data);
                
                //$(".modal-backdrop").remove();


            },
            error: function(data){
                //console.log(data);
                //console.log(data.responseJSON);
                //var keys=Object.keys(data.responseJSON);
                //console.log(keys);

                /*$('.form-group').removeClass("has-error").addClass("");

                $(".error").empty();
                for(key in data.responseJSON)
                {
                    $("#"+key+"_error_div").addClass('has-error');
                    $("#"+key+"_error").append(data.responseJSON[key]);
                }*/

            }
        })
        return false;
    }
    function cambiar_color(id)
    {
        $("."+id).css("background-color", "#81cdf9");
    }

    function cambiar_color_(id)
    {
        if(id!=click)
        {
            $("."+id).css("background-color", "white");
        }
    }  

    function cambiar_color_saldo(id1,id2)
    {
        //alert(id1+"--"+id2);
        $(".saldo_"+id1+"_"+id2).css("background-color", "#81cdf9");
    }

    function cambiar_color_saldo_(id1,id2)
    {
        if(id1+"_"+id2!=clickk)
        {
            $(".saldo_"+id1+"_"+id2).css("background-color", "white");
        }
    }    






//grafica

  var la;
  var d;
  //var length;
  $.ajax({
        type:"GET",
        url:"/get_datos",
        
        processData: false,
        contentType: false,
        cache: false,
        success: function (data)
        {
            
            la=data[0];
            d=data[1];
            //console.log(la);
        },
        error: function(data){
            //console.log(data);
        }
    });
  $(function () {
    
    
    /* ChartJS
     * -------
     * Here we will create a few charts using ChartJS
     */

    //--------------
    //- AREA CHART -
    //--------------

    // Get context with jQuery - using jQuery's .get() method.

    console.log(d);
    var areaChartData = {
      labels  : la,
      datasets: [
        {
          label               : 'Electronics',
          fillColor           : 'rgba(210, 214, 222, 1)',
          strokeColor         : 'rgba(210, 214, 222, 1)',
          pointColor          : 'rgba(210, 214, 222, 1)',
          pointStrokeColor    : '#c1c7d1',
          pointHighlightFill  : '#fff',
          pointHighlightStroke: 'rgba(220,220,220,1)',
          data                : d
        }
      ]
    }

    var areaChartOptions = {
      //Boolean - If we should show the scale at all
      showScale               : true,
      //Boolean - Whether grid lines are shown across the chart
      scaleShowGridLines      : false,
      //String - Colour of the grid lines
      scaleGridLineColor      : 'rgba(0,0,0,.05)',
      //Number - Width of the grid lines
      scaleGridLineWidth      : 1,
      //Boolean - Whether to show horizontal lines (except X axis)
      scaleShowHorizontalLines: true,
      //Boolean - Whether to show vertical lines (except Y axis)
      scaleShowVerticalLines  : true,
      //Boolean - Whether the line is curved between points
      bezierCurve             : true,
      //Number - Tension of the bezier curve between points
      bezierCurveTension      : 0.3,
      //Boolean - Whether to show a dot for each point
      pointDot                : false,
      //Number - Radius of each point dot in pixels
      pointDotRadius          : 4,
      //Number - Pixel width of point dot stroke
      pointDotStrokeWidth     : 1,
      //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
      pointHitDetectionRadius : 20,
      //Boolean - Whether to show a stroke for datasets
      datasetStroke           : true,
      //Number - Pixel width of dataset stroke
      datasetStrokeWidth      : 2,
      //Boolean - Whether to fill the dataset with a color
      datasetFill             : true,
      //String - A legend template
      legendTemplate          : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].lineColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
      maintainAspectRatio     : true,
      //Boolean - whether to make the chart responsive to window resizing
      responsive              : true
    }

    //Create the line chart
    //areaChart.Line(areaChartData, areaChartOptions)

    //-------------
    //- LINE CHART -
    //--------------


    //-------------
    //- PIE CHART -
    //-------------
    // Get context with jQuery - using jQuery's .get() method.

    


    //-------------
    //- BAR CHART -
    //-------------
    var barChartCanvas                   = $('#barChart').get(0).getContext('2d')
    var barChart                         = new Chart(barChartCanvas)
    var barChartData                     = areaChartData
    barChartData.datasets[0].fillColor   = '#00a65a'
    barChartData.datasets[0].strokeColor = '#00a65a'
    barChartData.datasets[0].pointColor  = '#00a65a'
    var barChartOptions                  = {
      //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
      scaleBeginAtZero        : true,
      //Boolean - Whether grid lines are shown across the chart
      scaleShowGridLines      : true,
      //String - Colour of the grid lines
      scaleGridLineColor      : 'rgba(0,0,0,.05)',
      //Number - Width of the grid lines
      scaleGridLineWidth      : 1,
      //Boolean - Whether to show horizontal lines (except X axis)
      scaleShowHorizontalLines: true,
      //Boolean - Whether to show vertical lines (except Y axis)
      scaleShowVerticalLines  : true,
      //Boolean - If there is a stroke on each bar
      barShowStroke           : true,
      //Number - Pixel width of the bar stroke
      barStrokeWidth          : 2,
      //Number - Spacing between each of the X value sets
      barValueSpacing         : 5,
      //Number - Spacing between data sets within X values
      barDatasetSpacing       : 1,
      //String - A legend template
      legendTemplate          : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      //Boolean - whether to make the chart responsive
      responsive              : true,
      maintainAspectRatio     : true
    }

    barChartOptions.datasetFill = false
    barChart.Bar(barChartData, barChartOptions)
  })
</script>
</body>
</html>
