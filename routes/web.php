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
    return view('layouts.login');
});
Route::get('login', function () {
    return view('layouts.login');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/Principal', function () {
    return view('layouts.Principal');
})->name('Welcome');
Route::group(['prefix' => 'inventario'], function () {
    Route::get('sede/create', 'InvSedeController@ViewCreate')->name('ViewCreateAlmacen');
    Route::get('sede/{id}/delete', 'InvSedeController@delete')->name('DeleteAlmacen');
    Route::post('sede/create', 'InvSedeController@CreateSede')->name('CreateSede');
    Route::get('tipo/elemento', 'InvTipoElemento@index')->name('IndexTipoElemento');
    Route::post('tipo/elemento/new', 'InvTipoElemento@elementSave')->name('elementSave');
    Route::post('tipo/elemento/edit', 'InvTipoElemento@elementSaveEdit')->name('elementSaveEdit');
    Route::get('elemento/{id}/caracteristicas', 'InvTipoElemento@viewCaractristicasElement')->name('ListCaracteristicas');
    Route::post('elemento/caracteristicas/new', 'InvTipoElemento@NewCaracteristicas')->name('NewCaracteristicas');
    Route::post('elemento/caracteristicas/edit', 'InvTipoElemento@EditCaracteristicas')->name('EditCaracteristicas');
    Route::get('elemento/crear', 'InvElemetosController@index')->name('NewElementView');
    Route::get('elemento/{idTipo}/crear', 'InvElemetosController@viewCreateElemento')->name('NewElementViewForm');
    Route::post('elemento/new/create', 'InvElemetosController@SaveElement')->name('SaveElement');
    Route::get('reporte/general', 'InvReportesController@index')->name('ViewReporteGeneral');
    Route::get('reporte/fecha/creacion', 'InvReportesController@ViewReporteFechas')->name('ViewReporteFechas');
    Route::get('reporte/{idAlmacen}/{idElemento}/get', 'InvReportesController@reporte')->name('ViewReporte');
    Route::get('reporte/fecha/{fechaIni}/{fechaFin}/get', 'InvReportesController@reporteporFecha')->name('reporteporFecha');
    Route::get('etiquetas/fecha/{fechaIni}/{fechaFin}/get', 'InvReportesController@EtiqutasporFecha')->name('EtiqutasporFecha');
    Route::get('elemento/{id}/delete', 'InvElemetosController@delete')->name('DeleteElemento');
    Route::get('view/get/element', 'InvReportesController@ViewSearchInventario')->name('ViewSearchInventario');
    Route::post('get/element/', 'InvReportesController@SearchInventario')->name('SearchInventario');
    Route::post('reasignar/element/', 'InvElemetosController@UpdateAsignacion')->name('UpdateAsignacion');
});

Route::get('/Personal', 'PersonalController@VistaPersonal');
Route::post('/crearEmpleados', 'PersonalController@crearEmpleados')->name('crearEmpleados');
Route::post('/updateEmpleados', 'PersonalController@updateEmpleados')->name('updateEmpleados');
Route::get('/Detalles/{dato}/empelado', 'PersonalController@DetallesEmpleado');
Route::post('/NewIdioma', 'PersonalController@NewIdioma')->name('NewIdioma');
Route::post('/NewExperiencialaboral', 'PersonalController@NewExperiencialaboral')->name('NewExperiencialaboral');
Route::get('/carnet/{NumeroDocumento}', 'PersonalController@carne')->name('carnet');
Route::get('/Inactivar/{NumeroDocumento}/empleado', 'PersonalController@inactivarEmpleado')->name('InactivarEmpl');
Route::get('/media/{dato}', 'PersonalController@descargarhoja')->name('media');
Route::post('/NewInformacionAcademica', 'PersonalController@newinfoAcademica')->name('NewInformacionAcademica');
Route::post('/newSeguridadSocial', 'PersonalController@newSeguridadSocial')->name('newSeguridadSocial');

/*srutas que llenan seelct-*/
Route::post('/Departamentos', 'PersonalController@Departamentos');
Route::post('/Ciudades', 'PersonalController@Ciudades');
Route::post('/ExisteEmpleado', 'PersonalController@ExisteEmpleado')->name('ExisteEmpleado');
Route::post('/ExisteEmail', 'PersonalController@ExisteEmail')->name('ExisteEmail');
Route::post('/Cargos', 'PersonalController@Areas')->name('Areas');
