<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//Route::group(['middleware' => ['permission:ADMINISTRADOR']], function() {
Route::group(['middleware' => ['auth']], function() {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::resource('/role','RoleController');
    Route::resource('/permission','PermissionController');
    Route::resource('/user','UserController');
    Route::resource('/perfil','PerfilController');
    Route::resource('/cliente','ClienteController');
    //Route::resource('/medico','MedicoController');
    Route::resource('/especialidad','EspecialidadController');
    Route::resource('/turno','TurnoController');
    Route::resource('/cita','CitaController');
    Route::get('/get_cita','CitaController@get_cita');
    Route::get('/get_hora/{id}/{fecha}','CitaController@get_hora');
    Route::resource('/antecedentes','AntecedentesController');
    Route::resource('/patologia','PatologiaController');
    Route::resource('/tratamiento','TratamientoController');
    Route::resource('/enfermedad','EnfermedadController');
    Route::get('/ajax_tratamiento/{id}','TratamientoController@ajax_tratamiento');
    Route::get('/historial/{id}','EnfermedadController@historial');
    Route::get('/estadistica_cliente/{id}','EnfermedadController@estadistica_cliente');
    Route::get('/receta/{id}','EnfermedadController@receta');
    Route::resource('/estadistica','EstadisticaController');
    Route::get('/get_datos','EstadisticaController@get_datos');
    Route::resource('/saldo','SaldoController');
    Route::get('/saldocliente/{id}','SaldoController@cargar_saldo_cliente');
    Route::get('/saldoclienteajax/{id}','SaldoController@cargar_saldo_cliente_ajax');
    Route::resource('/backup','BackupController');
});


