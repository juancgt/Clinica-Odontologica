    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
      <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-user-plus"></i> Inicio</a></li>
      <li class="active">Crear</li>
        <!--<li><a href="#">Tables</a></li>
        <li class="active">Data tables</li>-->
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-body no-padding">
                    <!-- THE CALENDAR -->
                    <div id="calendar"></div>
                    </div>
                    <!-- /.box-body -->
                </div>
            <!-- /. box -->
            </div>
        <!-- /.col -->
        </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
    {!! Form::open(['route' => $path_controller.'.store','method' => 'POST','class'=>'enviarForm form-horizontal']) !!}
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Agendar Cita</h4>
            </div>
            <div class="modal-body">
                    <div class="form-group" id="turno_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">* Turno</label>
                        <div class="col-md-7 ">
                            <select class="form-control selectpicker" name="turno" data-live-search="true" onchange="changeFunc(value);">
                                <option value=""> Seleccione</option>
                                @foreach($turno as $item)
                                    <option value="{{$item->id}}"> {{$item->turno}}</option>
                                @endforeach
                            </select><br>
                            <span class="help-block error" id="turno_error"></span>
                        </div>
                        
                    </div>
                    <div class="form-group" id="medico_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">* Medico</label>
                        <div class="col-md-7 ">
                            <select class="form-control selectpicker" name="medico" data-live-search="true">
                                <option value=""> Seleccione</option>
                                @foreach($medico as $item)
                                
                                    <option value="{{$item->id}}"> {{$item->perfil->nombre}} {{$item->perfil->paterno}} {{$item->perfil->materno}}</option>
                                @endforeach
                            </select><br>
                            <span class="help-block error" id="medico_error"></span>
                        </div>
                        
                    </div>
                    <div class="form-group" id="cliente_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">* Paciente</label>
                        <div class="col-md-7 ">
                            <select class="form-control selectpicker" name="cliente" data-live-search="true">
                                <option value=""> Seleccione</option>
                                @foreach($cliente as $item)
                                    <option value="{{$item->id}}"> {{$item->nombre}} {{$item->paterno}} {{$item->materno}} - {{$item->ci}}</option>
                                @endforeach
                            </select><br>
                            <span class="help-block error" id="cliente_error"></span>
                        </div>
                        
                    </div>
                    <div class="form-group" id="fecha_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">* Fecha</label>
                        <div class="col-md-7 ">
                        <input type="text" class="form-control" name="fecha" id="fecha" readonly><br>
                        <span class="help-block error" id="fecha_error"></span>
                        </div>
                    </div>
                    <div class="form-group" id="hora_error_div">
                        <label class="col-sm-2 col-md-offset-1 control-label">* Hora</label>
                        <div class="col-md-7 ">
                            <select class="form-control " name="hora" id="horaoption" >
                                <option value=""> Seleccione</option>

                            </select><br>
                            <span class="help-block error" id="hora_error"></span>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Agregar</button>
            </div>
        </div>
        <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    {!! Form::close() !!}

<script>
/*calendar*/
    function changeFunc(id) {
        //alert($i);
        //alert();
        var fecha=$('#fecha').val();
        $.ajaxSetup({
            header:$('meta[name="_token"]').attr('content')
        })
        $.ajax({
            type:"GET",
            url:'/get_hora/'+id+'/'+fecha,
            //data: id,
            processData: false,
            contentType: false,
            cache: false,
            success: function(data){
                console.log(data);
                $('#horaoption option').remove()
                for(var i=0;i<data.length; i++)
                {
                    //$("#hora").append(new Option("option text", data[i]));
                   
                    //console.log("asdasd");
                    

                    $('#horaoption').append (new Option( data[i], data[i], false, false));
                }
                /*swal(
                    'Exito!',
                    'Formulario fue guardado Correctamente!',
                    'success'
                )*/
                //$('.enviarFormTratamiento').trigger("reset");
                
                //$("#content_tratamiento").load(data);
                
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
$(function () {


    



/* initialize the external events
 -----------------------------------------------------------------*/
    function init_events(ele) {
        ele.each(function () {

            // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
            // it doesn't need to have a start or end
            var eventObject = {
                title: $.trim($(this).text()) // use the element's text as the event title
            }

            // store the Event Object in the DOM element so we can get to it later
            $(this).data('eventObject', eventObject)

            // make the event draggable using jQuery UI
            $(this).draggable({
            zIndex        : 1070,
            revert        : true, // will cause the event to go back to its
            revertDuration: 0  //  original position after the drag
            })

         })
    }

    init_events($('#external-events div.external-event'))

    /* initialize the calendar
    -----------------------------------------------------------------*/
    //Date for the calendar events (dummy data)
    var date = new Date()
    var d    = date.getDate(),
        m    = date.getMonth(),
        y    = date.getFullYear()
    $('#calendar').fullCalendar({
        header    : {
            left  : 'prev,next today',
            center: 'title',
            right : 'month,list'
            //right : 'month,agendaWeek,agendaDay,list'
        },
        buttonText: {
            today: 'hoy',
            month: 'mes',
            //week : 'semana',
            //day  : 'día',
            list :  'agenda'
        },
        //Random default events
        events    : '/get_cita',

        dayClick: function(date){

            var check = moment(date).format('YYYY-MM-DD');
            var today = moment(new Date()).format('YYYY-MM-DD');
            if (check >= today) 
            {
                $("#fecha").val(date.format());
                $("#modal-default").modal();
            }
        },
        //editable  : true,
        droppable : true, // this allows things to be dropped onto the calendar !!!
        drop      : function (date, allDay) { // this function is called when something is dropped
            // retrieve the dropped element's stored Event Object
            var originalEventObject = $(this).data('eventObject')

            // we need to copy it, so that multiple events don't have a reference to the same object
            var copiedEventObject = $.extend({}, originalEventObject)

            // assign it the date that was reported
            copiedEventObject.start           = date
            copiedEventObject.allDay          = allDay
            copiedEventObject.backgroundColor = $(this).css('background-color')
            copiedEventObject.borderColor     = $(this).css('border-color')

            // render the event on the calendar
            // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
            $('#calendar').fullCalendar('renderEvent', copiedEventObject, true)

            // is the "remove after drop" checkbox checked?
            if ($('#drop-remove').is(':checked')) {
                // if so, remove the element from the "Draggable Events" list
                $(this).remove()
            }
        }
        
    })

    /* ADDING EVENTS */
    /*
    var currColor = '#3c8dbc' //Red by default
    //Color chooser button
    var colorChooser = $('#color-chooser-btn')
    $('#color-chooser > li > a').click(function (e) {
    e.preventDefault()
    //Save color
    currColor = $(this).css('color')
    //Add color effect to button
    $('#add-new-event').css({ 'background-color': currColor, 'border-color': currColor })
    })
    $('#add-new-event').click(function (e) {
    e.preventDefault()
    //Get value and make sure it is not null
    var val = $('#new-event').val()
    if (val.length == 0) {
    return
    }

    //Create events
    var event = $('<div />')
    event.css({
    'background-color': currColor,
    'border-color'    : currColor,
    'color'           : '#fff'
    }).addClass('external-event')
    event.html(val)
    $('#external-events').prepend(event)

    //Add draggable funtionality
    init_events(event)

    //Remove event from text input
    $('#new-event').val('')
    })*/
})
/*end calendar*/






    $(document).ready(function () {
        $('.selectpicker').selectpicker({
        style: 'btn-default'
        });
        /*$("input").on("keyup", function () {
            this.value=this.value.toUpperCase();
        });*/
    });
</script>
