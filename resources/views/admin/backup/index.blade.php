<div class="row">
        <div class="col-xs-12 clearfix">
            <a id="create-new-backup-button" href="{{ url('backup/create') }}" class="btn btn-primary pull-right"
               style="margin-bottom:2em;"><i
                    class="fa fa-plus"></i> Create New Backup
            </a>
            <button id="backup">Crear nuevo Backup</button>
            <a href="C:/wamp64/www/clinica_odontologica/backup.bat" data-toggle="modal">Ver Programa</a>
        </div>
</div>
<script>
$('#backup').click(function(){
        
        window.open('file:///C:/wamp64/www/clinica_odontologica/backup.bat')
        //window.open('C:/wamp64/www/clinica_odontologica/backup.bat')
});
</script>
