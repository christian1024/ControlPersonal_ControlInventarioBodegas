@extends('layouts.Principal')

@section('content')

    <div class="container-fluid">
        <div class="col-12 card">
            <div class="card">
                <div class="card-header">
                    <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Datos Iniciales</font></font></h4>
                    <div class="card-header-action">
                        <a data-collapse="#mycard-collapse" class="btn btn-icon btn-info" href="#"><i class="fas fa-minus"></i></a>
                    </div>
                </div>
                <div class="collapse" id="mycard-collapse" style="">
                    <div class="col-12">
                        <form id="createEmpleados" method="POST" action="{{ route('updateEmpleados') }}" enctype="multipart/form-data">
                            <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                            <div class="col-12">
                                <div class="form-row">

                                    <div class="form-group col-3">
                                        <label for="Tipo_Doc" class="col-form-label text-md-right">{{ __('Tipo Documento') }}</label>
                                        <select id="Tipo_Doc" class="form-control labelform" name="Tipo_Doc" required>
                                            @foreach($documento as $doc)
                                                <option value="{{ $doc->id }}" {{ ($doc->id == $detalles->idTipoDocumento)?'selected':'' }}> {{$doc->Identificacion}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Numero Documento') }}</label>
                                        <input type="number" id="Numero_Documento" class="form-control labelform {{ $errors->has('Numero_Documento') ? ' is-invalid' : '' }}" disabled name="Numero_Documento" value="{{ $detalles->NumeroDocumento }}" autofocus required>
                                        <input name="Numero_Documento" type="hidden" value="{{ $detalles->NumeroDocumento }}">
                                        @if ($errors->has('Numero_Documento'))
                                            <span class="invalid-feedback">
                                             <strong>{{ $errors->first('Numero_Documento') }}</strong>
                                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Fecha Expedición') }}</label>
                                        <input type="date" class="form-control labelform {{ $errors->has('Fecha_Expedicion') ? ' is-invalid' : '' }}" name="Fecha_Expedicion" value="{{ $detalles->FechaExpedicionCedula }}" autofocus required>
                                        @if ($errors->has('Fecha_Expedicion'))
                                            <span class="invalid-feedback">
                                             <strong>{{ $errors->first('Fecha_Expedicion') }}</strong>
                                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Fecha Nacimiento') }}</label>
                                        <input type="date" class="form-control labelform {{ $errors->has('Fecha_Nacimiento') ? ' is-invalid' : '' }}" name="Fecha_Nacimiento" value="{{ $detalles->FechaNacimiento }}" autofocus required>
                                        @if ($errors->has('Fecha_Nacimiento'))
                                            <span class="invalid-feedback">
                                             <strong>{{ $errors->first('Fecha_Nacimiento') }}</strong>
                                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Nombres y Apellidos') }}</label>
                                        <input type="text" class="form-control labelform {{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ $detalles->name }}" autofocus required>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback">
                                             <strong>{{ $errors->first('name') }}</strong>
                                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="RH" class="col-form-label text-md-right">{{ __('Grupo Sanguineo') }}</label>
                                        <select id="RH" class="form-control labelform" name="RH" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($rhs as $rh)
                                                <option value="{{ $rh->id }}" {{ ($rh->id == $detalles->idGrupoSanguineo)?'selected':'' }}> {{$rh->Rh}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Genero" class="col-form-label text-md-right">{{ __('Sexo') }}</label>
                                        <select id="Genero" class="form-control labelform" name="Genero" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($Generos as $Genero)
                                                <option value="{{ $Genero->id }}" {{ ($Genero->id == $detalles->idGenero)?'selected':'' }}> {{$Genero->Genero}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Telefono Movil') }}</label>
                                        <input type="number" class="form-control labelform {{ $errors->has('Movil') ? ' is-invalid' : '' }}" name="movil" value="{{ $detalles->TelefonoMovil }}" autofocus>
                                        @if ($errors->has('movil'))
                                            <span class="invalid-feedback">
                                        <strong>{{ $errors->first('movil') }}</strong>
                                     </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Telefono Fijo') }}</label>
                                        <input type="number" class="form-control labelform {{ $errors->has('Fijo') ? ' is-invalid' : '' }}" name="fijo" value="{{ $detalles->TelefonoFijo }}" autofocus>
                                        @if ($errors->has('fijo'))
                                            <span class="invalid-feedback">
                                               <strong>{{ $errors->first('fijo') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="IDpaisNa" class="col-form-label text-md-right">{{ __('Pais Nacimiento') }}</label>
                                        <select id="IDpaisNa" class="form-control labelform" name="IDpaisNa" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($pais as $pai)
                                                <option value="{{ $pai->id }}" {{ ($pai->id == $detalles->idPaisNacimiento)?'selected':'' }}> {{$pai->Pais}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Departamento_NacimientoNa" class="col-form-label text-md-right">{{ __('Departamento Nacimiento') }}</label>
                                        <select id="Departamento_NacimientoNa" class="form-control labelform" name="Departamento_NacimientoNa" required>
                                            @foreach($deparamentos as $Departamento)
                                                <option value="{{ $Departamento->id }}" {{ ($Departamento->id == $detalles->idDepartamentoNacimiento)?'selected':'' }}> {{$Departamento->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Ciudad_NacimientoNa" class="col-form-label text-md-right">{{ __('Ciudad Nacimiento') }}</label>
                                        <select id="Ciudad_NacimientoNa" class="form-control labelform" name="Ciudad_NacimientoNa" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($Ciudades as $Ciudad)
                                                <option value="{{ $Ciudad->id }}" {{ ($Ciudad->id == $detalles->idCiudadNacimiento)?'selected':'' }}> {{$Ciudad->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Dirección Residencia') }}</label>
                                        <input type="text" class="form-control labelform {{ $errors->has('DireccionRecidencia') ? ' is-invalid' : '' }}" name="DireccionRecidencia" value="{{ $detalles->DireccionRecidencia }}" autofocus required>
                                        @if ($errors->has('DireccionRecidencia'))
                                            <span class="invalid-feedback">
                                       <strong>{{ $errors->first('DireccionRecidencia') }}</strong>
                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Barrio Residencia') }}</label>
                                        <input type="text" class="form-control labelform {{ $errors->has('BarrioRecidencia') ? ' is-invalid' : '' }}" name="BarrioRecidencia" value="{{ $detalles->BarrioRecidencia }}" autofocus required>
                                        @if ($errors->has('DireccionRecidencia'))
                                            <span class="invalid-feedback">
                                       <strong>{{ $errors->first('DireccionRecidencia') }}</strong>
                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="IDpaisReci" class="col-form-label text-md-right">{{ __('Pais Residencia') }}</label>
                                        <select id="IDpaisReci" class="form-control labelform" name="IDpaisReci" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($pais as $pai)
                                                <option value="{{ $pai->id }}" {{ ($pai->id == $detalles->idPaisResidencia)?'selected':'' }}> {{$pai->Pais}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Departamento_Recidencia" class="col-form-label text-md-right">{{ __('Departamento Residencia') }}</label>
                                        <select id="Departamento_Recidencia" class="form-control labelform" name="Departamento_Recidencia" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($deparamentos as $Departamento)
                                                <option value="{{ $Departamento->id }}" {{ ($Departamento->id == $detalles->idDepartamentoResidencia)?'selected':'' }}> {{$Departamento->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Ciudad_Recidencia" class="col-form-label text-md-right">{{ __('Ciudad Residencia') }}</label>
                                        <select id="Ciudad_Recidencia" class="form-control labelform" name="Ciudad_Recidencia" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($Ciudades as $Ciudad)
                                                <option value="{{ $Ciudad->id }}" {{ ($Ciudad->id == $detalles->idCiudadResidencia)?'selected':'' }}> {{$Ciudad->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Tipo_Vivienda" class="col-form-label text-md-right">{{ __('Tipo Vivienda') }}</label>
                                        <select id="Tipo_Vivienda" class="form-control labelform" name="Tipo_Vivienda" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($tipoViviendas as $tipoVivienda)
                                                <option value="{{ $tipoVivienda->id }}" {{ ($tipoVivienda->id == $detalles->idTipoVivienda)?'selected':'' }}> {{$tipoVivienda->TipoVivienda}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="LibretaMilitar" class="col-form-label text-md-right">{{ __('Libreta Militar') }}</label>
                                        <select id="LibretaMilitar" class="form-control labelform" name="LibretaMilitar" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            <option value="Si"{{ ($detalles->LibretaMilitar=='Si')?'selected':'' }}>Si</option>
                                            <option value="No"{{ ($detalles->LibretaMilitar=='No')?'selected':'' }}>No</option>

                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="name" class="col-form-label text-md-right">{{ __('Distrito') }}</label>
                                        <input id="Distrito" type="text" value="{{ $detalles->DistritoClase }}" class="form-control labelform {{ $errors->has('Distrito') ? ' is-invalid' : '' }}" name="Distrito">

                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Departamento_Expedicion" class="col-form-label text-md-right">{{ __('Departamento Expedición') }}</label>
                                        <select id="Departamento_Expedicion" class="form-control labelform" name="Departamento_Expedicion" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($deparamentos as $Departamento)
                                                <option value="{{ $Departamento->id }}" {{ ($Departamento->id == $detalles->idDepartamentoExpedicion)?'selected':'' }}> {{$Departamento->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Ciudad_Expedicion" class="col-form-label text-md-right">{{ __('Ciudad Expedición') }}</label>
                                        <select id="Ciudad_Expedicion" class="form-control labelform" name="Ciudad_Expedicion" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($Ciudades as $Ciudad)
                                                <option value="{{ $Ciudad->id }}" {{ ($Ciudad->id == $detalles->idCiudadExpedicion)?'selected':'' }}> {{$Ciudad->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Ciudad_Laboral" class="col-form-label text-md-right">{{ __('Ciudad Laboral') }}</label>
                                        <select id="Ciudad_Laboral" class="form-control labelform" name="Ciudad_Laboral" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($Ciudades as $Ciudad)
                                                <option value="{{ $Ciudad->id }}" {{ ($Ciudad->id == $detalles->idCiudadLaboral)?'selected':'' }}> {{$Ciudad->Nombre}} </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Tipo_Persona" class="col-form-label text-md-right">{{ __('Tipo Persona') }}</label>
                                        <select id="Tipo_Persona" class="form-control labelform" name="Tipo_Persona" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($tipoPersonas as $tipoPersona)
                                                <option value="{{ $tipoPersona->id }}" {{ ($tipoPersona->id == $detalles->idTipoPersona)?'selected':'' }}> {{$tipoPersona->TipoPersona}} </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Estado Civil') }}</label>
                                        <select id="Estado_Civil" class="form-control labelform" name="Estado_Civil" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach($Estodocicils as $Estodocicil)
                                                <option value="{{ $Estodocicil->id }}" {{ ($Estodocicil->id == $detalles->idEstadoCivil)?'selected':'' }}> {{$Estodocicil->EstadoCivil}} </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Fecha_Inicio_laboral" class="col-form-label text-md-right">{{ __('Fecha Inicio laboral') }}</label>
                                        <input type="date" class="form-control labelform {{ $errors->has('Fecha_Inicio_laboral') ? ' is-invalid' : '' }}" name="Fecha_Inicio_laboral" value="{{ $detalles->FechaIncio }}" autofocus required>
                                        @if ($errors->has('Fecha_Inicio_laboral'))
                                            <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Fecha_Inicio_laboral') }}</strong>
                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Área') }}</label>
                                        <select id="idArea" class="form-control labelform" name="Area" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach( $areas as $area)
                                                <option value="{{ $area->id }}" {{ ($area->id == $detalles->IdArea)?'selected':'' }}> {{ $area->Area }}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Cargo') }}</label>
                                        <select id="idCargos" class="form-control labelform" name="idCargos" required>
                                            <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                            @foreach( $cargos as $cargo)
                                                <option value="{{ $cargo->id }}" {{ ($cargo->id == $detalles->IdCargo)?'selected':'' }}> {{ $cargo->Cargo }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Tipo Contrato') }}</label>
                                        <select id="TipoContrato" class="form-control labelform" name="TipoContrato" required>
                                            @foreach( $contratos as $contrato)
                                                <option value="{{ $contrato->id }}" {{ ($contrato->id == $detalles->IdTipoContrato)?'selected':'' }}> {{ $contrato->TipoContrato }}</option>
                                            @endforeach
                                        </select>
                                    </div>



                                    <div class="form-group col-3">
                                        <label for="Fecha_Inicio_Contrato" class="col-form-label text-md-right">{{ __('Fecha Inicio contrato') }}</label>
                                        <input type="date" class="form-control labelform {{ $errors->has('Fecha_Inicio_Contrato') ? ' is-invalid' : '' }}" name="Fecha_Inicio_Contrato" value="{{ $detalles->FechaIncioContrato }}" autofocus required>
                                        @if ($errors->has('Fecha_Inicio_Contrato'))
                                            <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Fecha_Inicio_Contrato') }}</strong>
                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Numero Contrato') }}</label>
                                        <input type="text" class="form-control labelform {{ $errors->has('Numero_Contrato') ? ' is-invalid' : '' }}" name="Numero_Contrato" value="{{ $detalles->NumeroContrato }}" autofocus>
                                        @if ($errors->has('Numero_Contrato'))
                                            <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Numero_Contrato') }}</strong>
                                    </span>
                                        @endif
                                    </div>

                                    {{--<div class="form-group col-3">
                                        <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Correo') }}</label>
                                        <input type="email" id="email" onblur="ExisteEmail(this)" class="form-control labelform {{ $errors->has('Correo') ? ' is-invalid' : '' }}" name="Correo" value="{{ old('Correo') }}" autofocus required>
                                        @if ($errors->has('Numero_Contrato'))
                                            <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Numero_Contrato') }}</strong>
                                    </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-3">
                                        <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Contraseña') }}</label>
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                        @enderror
                                    </div>--}}
                                    <div class="form-group col-3">
                                        <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Correo') }}</label>
                                        <input type="text"  class="form-control labelform" disabled value="{{ $detalles->email }}" autofocus>
                                    </div>

                                    <div class="form-group col-3">

                                        <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Foto') }}</label>
                                        @php($img=( $detalles->imagen)?$detalles->imagen:'Noimg.png')
                                        <img src="{{ asset('FotosEmpleados/') }}/{{ $img }}" class="card-img-top" width="30" height="250" alt="User Image">
                                        <label>{{ $detalles->imagen }}</label>
                                    </div>
                                    @if(empty($detalles->hojavida))
                                        <div class="form-group col-3">
                                            <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Hoja De vida') }}</label>
                                            <i class="fa fa-file-pdf card-img-top" width="10%" style="font-size:60px; color:red"></i>
                                            <label>NO TIENE HOJA DE VIDA</label>
                                        </div>
                                    @else
                                        <div class="form-group col-3">
                                            <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Hoja De vida') }}</label>
                                            <i class="fa fa-file-pdf card-img-top" width="10%" style="font-size:60px; color:red"></i>
                                            <label>{{ $detalles->hojavida }}</label>
                                            <a target="_blank" class="btn btn-success btn-round btn-sm" href="{{ route('media', ['dato'=>$detalles->hojavida] ) }}">
                                                <i data-toggle="tooltip" data-placement="left" title="Descargar Hoja de Vida" class="fa fa-print"></i>
                                            </a>
                                        </div>

                                    @endif


                                </div>
                            </div>
                            <div class="col-12 btn-group btn-group-lg">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-6">
                                    <button class="btn btn-success  btn-lg btn-block">Guardar</button>
                                </div>
                                <div class="col-lg-3" style="margin-top: 10px"></div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Agregar Idiomas</font></font></h4>
                    <div class="card-header-action">
                        <a data-collapse="#Idiomas" class="btn btn-icon btn-info" href="#Idiomas"><i class="fas fa-minus"></i></a>
                    </div>
                </div>
                <div class="collapse" id="Idiomas" style="">
                    <div class="table table-responsive " style="height: 200px">
                        <div class="form-group">
                            <label>Idioma Nativo</label>
                            <input value="{{ $detalles->idiomaNativo }}" class="labelform col-3" DISABLED>
                        </div>
                        <table class="table table-hover" id="customers">
                            <thead>
                            <tr>
                                <th>Item</th>
                                <th>Idioma Adicional</th>
                                <th>Nivel lectura</th>
                                <th>Nivel Escritura</th>
                                <th>Nivel Pronunciacion</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php($count = 1)
                            @foreach( $idiomas as $idioma )
                                <tr>
                                    <td>{{ $count }}</td>
                                    <td>{{ $idioma->idiomaAdicionalHablado }}</td>
                                    <td>{{ $idioma->NivelIdiomaLectura }}</td>
                                    <td>{{ $idioma->NivelIdiomaEscrito }}</td>
                                    <td>{{ $idioma->NivelIdiomaHablado }}</td>
                                </tr>
                                @php($count++)

                            @endforeach
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>

                                <td>
                                    <button type="button" id="add" class="btn btn-success"><i class="fa fa-plus-circle"></i></button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Agregar Experiencia Laboral</font></font></h4>
                    <div class="card-header-action">
                        <a data-collapse="#ExperienciaLaboral" class="btn btn-icon btn-info" href="#ExperienciaLaboral"><i class="fas fa-minus"></i></a>
                    </div>
                </div>
                <div class="collapse" id="ExperienciaLaboral" style="">
                    <div class="table table-responsive " style="height: 200px">
                        <table class="table table-hover" id="customers">
                            <thead>
                            <tr>
                                <th>Item</th>
                                <th>nombre empresa</th>
                                <th>cargo</th>
                                <th>Fecha Ingreso</th>
                                <th>Fecha Retiro</th>
                                <th>Jefe Inmediato</th>
                                <th>Telefono Jefe</th>
                                <th>Funciones</th>
                                <th>direccion</th>
                                <th>Telefono Empresa</th>
                                <th>Motivo Retiro</th>
                                <th>Observacion</th>
                                <th>Departamento</th>
                                <th>Ciudad</th>

                            </tr>
                            </thead>
                            <tbody>
                            @php($count = 1)
                            @foreach( $Exlaborals as $Exlaboral )
                                <tr>
                                    <td>{{ $count }}</td>
                                    <td>{{ $Exlaboral->empresa }}</td>
                                    <td>{{ $Exlaboral->cargo }}</td>
                                    <td>{{ $Exlaboral->FechaIngreso }}</td>
                                    <td>{{ $Exlaboral->FechaRetiro }}</td>
                                    <td>{{ $Exlaboral->JefeInmediato }}</td>
                                    <td>{{ $Exlaboral->TelefonoJefe }}</td>
                                    <td>{{ $Exlaboral->Funciones }}</td>
                                    <td>{{ $Exlaboral->direccion }}</td>
                                    <td>{{ $Exlaboral->TelefonoEmpresa }}</td>
                                    <td>{{ $Exlaboral->MotivoRetiro }}</td>
                                    <td>{{ $Exlaboral->Observacion }}</td>
                                    <td>{{ $Exlaboral->NombreDepar }}</td>
                                    <td>{{ $Exlaboral->NombreCiud }}</td>
                                </tr>
                                @php($count++)
                            @endforeach
                            <tr>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="button" id="add2" class="btn btn-success"><i class="fa fa-plus-circle"></i></button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Agregar Informacion Academica</font></font></h4>
                    <div class="card-header-action">
                        <a data-collapse="#InforamacionACADEMICA" class="btn btn-icon btn-info" href="#ExperienciaLaboral"><i class="fas fa-minus"></i></a>
                    </div>
                </div>
                <div class="collapse" id="InforamacionACADEMICA" style="">
                    <div class="table table-responsive " style="height: 200px">
                        <table class="table table-hover" id="customers">
                            <thead>
                            <tr>
                                <th>Item</th>
                                <th>Instituto</th>
                                <th>Titulo</th>
                                <th>Fecha Finalizacion</th>

                            </tr>
                            </thead>
                            <tbody>
                            @php($count = 1)
                            @foreach( $estudios as $estudio )
                                <tr>
                                    <td>{{ $count }}</td>
                                    <td>{{ $estudio->Titulo }}</td>
                                    <td>{{ $estudio->Institucion }}</td>
                                    <td>{{ $estudio->FechaFinal }}</td>
                                </tr>
                                @php($count++)
                            @endforeach
                            <tr>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="button" id="add3" class="btn btn-success"><i class="fa fa-plus-circle"></i></button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Agregar Informacion Seguridad Social</font></font></h4>
                    <div class="card-header-action">
                        <a data-collapse="#SeguridadSocial" class="btn btn-icon btn-info" href="#ExperienciaLaboral"><i class="fas fa-minus"></i></a>
                    </div>
                </div>
                <div class="collapse" id="SeguridadSocial" style="">
                    <div class="table table-responsive " style="height: 200px">
                        <table class="table table-hover" id="customers">
                            <thead>
                            <tr>
                                <th>Item</th>
                                <th>Riesgo Profesional</th>
                                <th>Pension Compartida</th>
                                <th>Pension Suspendida</th>
                                <th>Pago Exterior</th>
                                <th>Tipo Afiliacion</th>
                                <th>Entidad</th>
                                <th>Fecha Afiliacion</th>

                            </tr>
                            </thead>
                            <tbody>
                            @php($count = 1)
                            @foreach( $SeguridadSocial as $SeguridadSocias )
                                <tr>
                                    <td>{{ $count }}</td>
                                    <td>{{ $SeguridadSocias->seguridadSocialTable }}</td>
                                    <td>{{ $SeguridadSocias->PensionCompartia }}</td>
                                    <td>{{ $SeguridadSocias->MesaPensionalSuspendida }}</td>
                                    <td>{{ $SeguridadSocias->PagoExtranjero }}</td>
                                    <td>{{ $SeguridadSocias->TipoAfiliacio }}</td>
                                    <td>{{ $SeguridadSocias->entidad }}</td>
                                    <td>{{ $SeguridadSocias->FechaAfiliacion }}</td>
                                </tr>
                                @php($count++)
                            @endforeach
                            <tr>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="button" id="add4" class="btn btn-success"><i class="fa fa-plus-circle"></i></button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- modal agregar idioma--}}
    <div class="modal" id="newIdioma" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Idioma</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="#addResiduo" action="{{ route('NewIdioma') }}" method="post">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="{{ $detalles->NumeroDocumento }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="residuo" class="control-label">Idioma Adicional</label>
                            <input class="form-control" type="text" required="required" id="IdiomaAdicional" name="IdiomaAdicional">
                        </div>
                        <div class="form-group">
                            <label for="EsatadoEmbalaje" class="control-label">Nivel Lectura</label>
                            <select class="form-control" name="NivelIdiomaLectura" required="required" id="NivelIdiomaLectura">
                                <option value="10%">10%</option>
                                <option value="20%">20%</option>
                                <option value="30%">30%</option>
                                <option value="40%">40%</option>
                                <option value="50%">50%</option>
                                <option value="60%">60%</option>
                                <option value="70%">70%</option>
                                <option value="80%">80%</option>
                                <option value="90%">90%</option>
                                <option value="1000%">100%</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="EsatadoEmbalaje" class="control-label">Nivel Escritura</label>
                            <select class="form-control" name="NivelIdiomaEscritura" required="required" id="NivelIdiomaEscritura">
                                <option value="10%">10%</option>
                                <option value="20%">20%</option>
                                <option value="30%">30%</option>
                                <option value="40%">40%</option>
                                <option value="50%">50%</option>
                                <option value="60%">60%</option>
                                <option value="70%">70%</option>
                                <option value="80%">80%</option>
                                <option value="90%">90%</option>
                                <option value="1000%">100%</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="EsatadoEmbalaje" class="control-label">Nivel Pronunciacion</label>
                            <select class="form-control" name="NivelIdiomaPronunciacion" required="required" id="NivelIdiomaPronunciacion">
                                <option value="10%">10%</option>
                                <option value="20%">20%</option>
                                <option value="30%">30%</option>
                                <option value="40%">40%</option>
                                <option value="50%">50%</option>
                                <option value="60%">60%</option>
                                <option value="70%">70%</option>
                                <option value="80%">80%</option>
                                <option value="90%">90%</option>
                                <option value="1000%">100%</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- modal agregar Expereiciena laboral--}}

    <div class="modal" id="NewExperiencialab" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Experiencia laboral</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('NewExperiencialaboral') }}" method="post">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="{{ $detalles->NumeroDocumento }}">
                    <div class="modal-body row col-12">
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Empresa</label>
                            <input class="form-control" type="text" required="required" id="Empresa" name="Empresa">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Cargo</label>
                            <input class="form-control" type="text" required="required" id="Cargo" name="Cargo">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Fecha Ingreso</label>
                            <input class="form-control" type="date" id="FechaIngreso" name="FechaIngreso">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Fecha Retiro</label>
                            <input class="form-control" type="date" id="FechaRetiro" name="FechaRetiro">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Jefe Inmediato</label>
                            <input class="form-control" type="text" required="required" id="jefe" name="jefe">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Numero Jefe</label>
                            <input class="form-control" type="number" id="Numjefe" name="Numjefe">
                        </div>
                        <div class="form-group col-7">
                            <label for="residuo" class="control-label">Funcion</label>
                            <input class="form-control" type="text" required="required" id="Funcion" name="Funcion">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Direccion</label>
                            <input class="form-control" type="text" required="required" id="Direccion" name="Direccion">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Telefono empresa</label>
                            <input class="form-control" type="text" required="required" id="TelEmpresa" name="TelEmpresa">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Motivo Retiro</label>
                            <input class="form-control" type="text" required="required" id="MotivoRetiro" name="MotivoRetiro">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Observacion</label>
                            <input class="form-control" type="text" id="Observacion" name="Observacion">
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Departamento</label>
                            <select id="Departamentompre" class="form-control labelform" name="Departamentompre" required>
                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                @foreach($deparamentos as $deparamento)
                                    <option value="{{ $deparamento->id }}">{{ $deparamento->Nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-4">
                            <label for="residuo" class="control-label">Ciudad</label>
                            <select id="Ciudadempre" class="form-control labelform" name="Ciudadempre" required>
                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>

                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--MODAL AGREAGAR INFORMACION ACADEMICA--}}
    <div class="modal" id="NewInfoAcademica" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Informacion Academica</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="#addResiduo" action="{{ route('NewInformacionAcademica') }}" method="post">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="{{ $detalles->NumeroDocumento }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="residuo" class="control-label">Instituto</label>
                            <input class="form-control" type="text" required="required" autocomplete="off" name="Instituto">
                        </div>
                        <div class="form-group">
                            <label for="residuo" class="control-label">Titulo</label>
                            <input class="form-control" type="text" required="required" autocomplete="off" id="IdiomaAdicional" name="Titulo">
                        </div>
                        <div class="form-group">
                            <label for="residuo" class="control-label">Fecha Finalizacion</label>
                            <input class="form-control" type="date" required="required" name="FechaFinalizacion">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--MODAL AGREAGAR Seguridad Social--}}
    <div class="modal fade bd-example-modal-lg" id="NewSeguridadSocial" tabindex="-1" role="dialog">
        <div class="modal-dialog  modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Informacion Seguridad Social</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('newSeguridadSocial') }}" method="post">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="{{ $detalles->NumeroDocumento }}">
                    <div class="modal-body modal-body row col-12">
                        <div class="form-group col-12">
                            <label for="EsatadoEmbalaje" class="control-label">Riesgo Profesional</label>
                            <select class="form-control" name="RiesgoProfesional" required="required" id="RiesgoProfesional">
                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                <option value="0,522%">0,522%</option>
                                <option value="1,044%">1,044%</option>
                                <option value="2,436%">2,436%</option>
                                <option value="2,436%">2,436%</option>
                                <option value="6,96%">6,96%</option>
                            </select>
                        </div>

                        <div class="form-group col-4">
                            <div>
                                <label class="control-label">Pension Compartida</label>
                            </div>
                            <div>
                                <div>
                                    <label class="">Si
                                        <input type="radio" name="radioCom" value="Si">
                                        <span class="checkmark"></span>
                                    </label>
                                    <label class="">No
                                        <input type="radio" name="radioCom" value="No" checked>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-4">
                            <div>
                                <label for="EsatadoEmbalaje" class="control-label">Pension Suspendida</label>
                            </div>
                            <div>
                                <div>
                                    <label class="">Si
                                        <input type="radio"  name="radioSus" value="Si">
                                        <span class="checkmark"></span>
                                    </label>
                                    <label class="">No
                                        <input type="radio" name="radioSus" value="No" checked>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-3">
                            <div>
                                <label class="control-label">Pago Exterior</label>
                            </div>
                            <div>
                                <div>
                                    <label class="">Si
                                        <input type="radio"name="radioExte" value="Si">
                                        <span class="checkmarkA"></span>
                                    </label>
                                    <label class="">No
                                        <input type="radio" name="radioExte" value="No" checked>
                                        <span class="checkmarkA"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-4">
                            <label class="control-label">Tipo Afiliacion</label>
                            <select class="form-control" name="TipoAfiliacion" required="required">
                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                <option value="Fondo de cesantías">Fondo de cesantías</option>
                                <option value="Caja de compensación">Caja de compensación</option>
                                <option value="Salud">Salud</option>
                                <option value="Pensión Obligatoria">Pensión Obligatoria</option>
                                <option value="Pensión Voluntaria">Pensión Voluntaria%</option>
                                <option value="Medicina Prepagada">Medicina Prepagada</option>
                                <option value="Fondo de empleados">Fondo de empleados</option>
                                <option value="Otros">Otros</option>
                            </select>
                        </div>
                        <div class="form-group col-4">
                            <label class="control-label">Entidad</label>
                            <select class="form-control" name="Entidad" required="required">
                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                <option value="Fondo de cesantías">Colfondos</option>
                                <option value="Caja de compensación">Compensar</option>
                                <option value="Salud">Sanitas</option>
                            </select>
                        </div>
                        <div class="form-group col-4">
                            <label class="control-label">Fecha Afiliacion</label>
                            <input class="form-control" type="date" required="required" name="FechaFinalizacion">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function ExisteEmail() {
            let dato = $("#email").val();
            //console.log(dato);
            $.ajax({
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                data: {dato},
                url: '{{ route('ExisteEmail') }}',
                type: 'post',
                success: function (Result) {
                    if (Result.ok === 1) {
                        swal("Error!", "Correo ya Existe", "error");
                        $("#email").val('');
                    }
                }
            });
        }

        $('#LibretaMilitar').change(function () {
            let a = $('#LibretaMilitar').val();
            if (a === 'Si') {
                $('#Distrito').removeAttr('disabled')
            } else {
                $('#Distrito').attr('disabled', 'disabled');
                $('#Distrito').val('');

            }
        });

        $('#add').click(function () {
            $('#newIdioma').modal('show');
        });
        $('#add2').click(function () {
            $('#NewExperiencialab').modal('show');
        });
        $('#add3').click(function () {
            $('#NewInfoAcademica').modal('show');
        });
        $('#add4').click(function () {
            $('#NewSeguridadSocial').modal('show');
        });


        $(document).ready(function () {

            $("#IDpaisNa").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Departamentos',
                    data: {Pais: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        console.log(Result);
                        $("#Departamento_NacimientoNa").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Departamento_NacimientoNa").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Departamento_NacimientoNa').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });

            $("#Departamento_NacimientoNa").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Ciudades',
                    data: {Depar: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        console.log(Result);
                        $("#Ciudad_NacimientoNa").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Ciudad_NacimientoNa").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Ciudad_NacimientoNa').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });

            $("#IDpaisReci").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Departamentos',
                    data: {Pais: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        console.log(Result);
                        $("#Departamento_Recidencia").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Departamento_Recidencia").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Departamento_Recidencia').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });

            $("#Departamento_Recidencia").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Ciudades',
                    data: {Depar: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        //console.log(Result);
                        $("#Ciudad_Recidencia").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Ciudad_Recidencia").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Ciudad_Recidencia').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });

            $("#Departamento_Expedicion").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Ciudades',
                    data: {Depar: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        //console.log(Result);
                        $("#Ciudad_Expedicion").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Ciudad_Expedicion").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Ciudad_Expedicion').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });


            $("#Departamentompre").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Ciudades',
                    data: {Depar: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        //console.log(Result);
                        $("#Ciudadempre").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Ciudadempre").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Ciudadempre').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });

            $("#idArea").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Cargos',
                    data: {dato: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        //console.log(Result);
                        $("#idCargos").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#idCargos").append('<option value="' + item.id + '">' + item.Cargo + '</option>');
                            /*donde esta este select*/
                        });
                        $('#idCargos').selectpicker({
                            size: 4,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });
            });

        });

    </script>

@endsection
