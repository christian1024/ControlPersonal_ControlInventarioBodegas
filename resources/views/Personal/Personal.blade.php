@extends('layouts.Principal')

@section('content')
    <div class="container-fluid">

        <div class="col-12 card">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                @can('CrearFuncionario')
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Nuevo Funcionario</a>
                    </li>
                @endcan
                @can('TablaDetallesFuncionario')
                    <li class="nav-item">
                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Detalles Funcionarios</a>
                    </li>
                @endcan
                {{-- <li class="nav-item">
                     <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
                 </li>--}}
            </ul>
            <div class="tab-content" id="myTabContent">
                @can('CrearFuncionario')
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="col-12">
                            <form id="createEmpleados" class="needs-validation" novalidate method="POST" action="{{ route('crearEmpleados') }}" enctype="multipart/form-data">
                                <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                <div class="col-12">
                                    <div class="form-row">

                                        <div class="form-group col-3">
                                            <label for="Tipo_Doc" class="col-form-label text-md-right">{{ __('Tipo Documento') }}</label>
                                            <select id="Tipo_Doc" class="form-control labelform" name="Tipo_Doc" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Cedula</option>
                                                <option value="2">Cedula Extranjeria</option>
                                                <option value="3">Pasaporte</option>
                                                <option value="4">tarjeta Identidad</option>
                                                <option value="4">Nuip</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Numero Documento') }}</label>
                                            <input type="text" id="Numero_Documento" onblur="Existe(this)" class="form-control labelform {{ $errors->has('Numero_Documento') ? ' is-invalid' : '' }}" name="Numero_Documento" value="{{ old('Numero_Documento') }}" autofocus required>
                                            @if ($errors->has('Numero_Documento'))
                                                <span class="invalid-feedback">
                                             <strong>{{ $errors->first('Numero_Documento') }}</strong>
                                                    </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Fecha Expedicion') }}</label>
                                            <input type="date" class="form-control labelform {{ $errors->has('Fecha_Expedicion') ? ' is-invalid' : '' }}" name="Fecha_Expedicion" value="{{ old('Fecha_Expedicion') }}" autofocus required>
                                            @if ($errors->has('Fecha_Expedicion'))
                                                <span class="invalid-feedback">
                                             <strong>{{ $errors->first('Fecha_Expedicion') }}</strong>
                                                    </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Fecha Nacimiento') }}</label>
                                            <input type="date" class="form-control labelform {{ $errors->has('Fecha_Nacimiento') ? ' is-invalid' : '' }}" name="Fecha_Nacimiento" value="{{ old('Fecha_Nacimiento') }}" autofocus required>
                                            @if ($errors->has('Fecha_Nacimiento'))
                                                <span class="invalid-feedback">
                                             <strong>{{ $errors->first('Fecha_Nacimiento') }}</strong>
                                                    </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Nombres y Apellidos') }}</label>
                                            <input type="text" class="form-control labelform {{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" autofocus required>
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
                                                <option value="1">A-</option>
                                                <option value="2">A+</option>
                                                <option value="3">AB-</option>
                                                <option value="4">AB+</option>
                                                <option value="5">B-</option>
                                                <option value="6">B+</option>
                                                <option value="7">O
                                                <option>
                                                <option value="8">O-</option>
                                                <option value="9">O+</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Genero" class="col-form-label text-md-right">{{ __('Sexo') }}</label>
                                            <select id="Genero" class="form-control labelform" name="Genero" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Masculino</option>
                                                <option value="2">Femenino</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Telefono Movil') }}</label>
                                            <input type="text" class="form-control labelform {{ $errors->has('Movil') ? ' is-invalid' : '' }}" name="movil" value="{{ old('movil') }}" id="movil" autofocus required>
                                            @if ($errors->has('movil'))
                                                <span class="invalid-feedback">
                                        <strong>{{ $errors->first('movil') }}</strong>
                                     </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Telefono Fijo') }}</label>
                                            <input type="text" id="fijo" class="form-control labelform {{ $errors->has('Fijo') ? ' is-invalid' : '' }}" name="fijo" value="{{ old('fijo') }}" autofocus>
                                            @if ($errors->has('fijo'))
                                                <span class="invalid-feedback">
                                               <strong>{{ $errors->first('fijo') }}</strong>
                                            </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="IDpaisNa" class="col-form-label text-md-right">{{ __('País Nacimiento') }}</label>
                                            <select id="IDpaisNa" class="form-control labelform" name="IDpaisNa" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Colombia</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Departamento_NacimientoNa" class="col-form-label text-md-right">{{ __('Departamento Nacimiento') }}</label>
                                            <select id="Departamento_NacimientoNa" class="form-control labelform" name="Departamento_NacimientoNa" required>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Ciudad_NacimientoNa" class="col-form-label text-md-right">{{ __('Ciudad Nacimiento') }}</label>
                                            <select id="Ciudad_NacimientoNa" class="form-control labelform" name="Ciudad_NacimientoNa" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Dirección Residencia') }}</label>
                                            <input type="text" class="form-control labelform {{ $errors->has('DireccionRecidencia') ? ' is-invalid' : '' }}" name="DireccionRecidencia" value="{{ old('DireccionRecidencia') }}" autofocus required>
                                            @if ($errors->has('DireccionRecidencia'))
                                                <span class="invalid-feedback">
                                       <strong>{{ $errors->first('DireccionRecidencia') }}</strong>
                                    </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Barrio Residencia') }}</label>
                                            <input type="text" class="form-control labelform {{ $errors->has('BarrioRecidencia') ? ' is-invalid' : '' }}" name="BarrioRecidencia" value="{{ old('BarrioRecidencia') }}" autofocus required>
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
                                                <option value="1">Colombia</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Departamento_Recidencia" class="col-form-label text-md-right">{{ __('Departamento Residencia') }}</label>
                                            <select id="Departamento_Recidencia" class="form-control labelform" name="Departamento_Recidencia" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Ciudad_Recidencia" class="col-form-label text-md-right">{{ __('Ciudad Residencia') }}</label>
                                            <select id="Ciudad_Recidencia" class="form-control labelform" name="Ciudad_Recidencia" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Tipo_Vivienda" class="col-form-label text-md-right">{{ __('Tipo Vivienda') }}</label>
                                            <select id="Tipo_Vivienda" class="form-control labelform" name="Tipo_Vivienda" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Familiar</option>
                                                <option value="2">Arriendo</option>
                                                <option value="3">Vivienda Propia Con hipoteca</option>
                                                <option value="4">Vivienda Propia Sin hipoteca</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="LibretaMilitar" class="col-form-label text-md-right">{{ __('Libreta Militar') }}</label>
                                            <select id="LibretaMilitar" class="form-control labelform" name="LibretaMilitar" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="Si">Si</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="name" class="col-form-label text-md-right">{{ __('Distrito') }}</label>
                                            <input id="Distrito" type="text" class="form-control labelform {{ $errors->has('Distrito') ? ' is-invalid' : '' }}" disabled name="Distrito">

                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Departamento_Expedicion" class="col-form-label text-md-right">{{ __('Departamento Expedición') }}</label>
                                            <select id="Departamento_Expedicion" class="form-control labelform" name="Departamento_Expedicion" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                @foreach($deparamentos as $deparamento)
                                                    <option value="{{ $deparamento->id }}">{{ $deparamento->Nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Ciudad_Expedicion" class="col-form-label text-md-right">{{ __('Ciudad Expedición') }}</label>
                                            <select id="Ciudad_Expedicion" class="form-control labelform" name="Ciudad_Expedicion" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Ciudad_Laboral" class="col-form-label text-md-right">{{ __('Ciudad Laboral') }}</label>
                                            <select id="Ciudad_Laboral" class="form-control labelform" name="Ciudad_Laboral" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                @foreach($Ciudades as $Ciudad)
                                                    <option value="{{ $Ciudad->id }}">{{ $Ciudad->Nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Tipo_Persona" class="col-form-label text-md-right">{{ __('Tipo Persona') }}</label>
                                            <select id="Tipo_Persona" class="form-control labelform" name="Tipo_Persona" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Aspirante</option>
                                                <option value="2">Empleado</option>
                                                <option value="3">Contratista</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Estado Civil') }}</label>
                                            <select id="Estado_Civil" class="form-control labelform" name="Estado_Civil" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Soltero</option>
                                                <option value="2">Casado</option>
                                                <option value="3">Union Libre</option>
                                                <option value="4">Viudo</option>
                                                <option value="5">Divorciado</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Fecha_Inicio_laboral" class="col-form-label text-md-right">{{ __('Fecha Inicio laboral') }}</label>
                                            <input type="date" class="form-control labelform {{ $errors->has('Fecha_Inicio_laboral') ? ' is-invalid' : '' }}" name="Fecha_Inicio_laboral" value="{{ old('Fecha_Inicio_laboral') }}" autofocus required>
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
                                                    <option value="{{ $area->id }}"> {{ $area->Area }}</option>
                                                @endforeach

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Cargo') }}</label>
                                            <select id="idCargos" class="form-control labelform" name="idCargos" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>


                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Estado_Civil" class="col-form-label text-md-right">{{ __('Tipo Contrato') }}</label>
                                            <select id="TipoContrato" class="form-control labelform" name="TipoContrato" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="1">Indefinido</option>
                                                <option value="2">Aprendizaje</option>
                                                <option value="3">Temporal</option>

                                            </select>
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Fecha_Inicio_Contrato" class="col-form-label text-md-right">{{ __('Fecha Inicio contrato') }}</label>
                                            <input type="date" class="form-control labelform {{ $errors->has('Fecha_Inicio_Contrato') ? ' is-invalid' : '' }}" name="Fecha_Inicio_Contrato" value="{{ old('Fecha_Inicio_Contrato') }}" autofocus required>
                                            @if ($errors->has('Fecha_Inicio_Contrato'))
                                                <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Fecha_Inicio_Contrato') }}</strong>
                                    </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Numero Contrato') }}</label>
                                            <input type="text" class="form-control labelform {{ $errors->has('Numero_Contrato') ? ' is-invalid' : '' }}" name="Numero_Contrato" value="{{ old('Numero_Contrato') }}" autofocus>
                                            @if ($errors->has('Numero_Contrato'))
                                                <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Numero_Contrato') }}</strong>
                                    </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="Numero_Contrato" class="col-form-label text-md-right">{{ __('Correo') }}</label>
                                            <input type="email" id="email" onblur="ExisteEmail(this)" class="form-control labelform {{ $errors->has('Correo') ? ' is-invalid' : '' }}" name="Correo" value="{{ old('Correo') }}" autofocus required>
                                            @if ($errors->has('Numero_Contrato'))
                                                <span class="invalid-feedback">
                                       <strong>{{ $errors->first('Numero_Contrato') }}</strong>
                                    </span>
                                            @endif
                                        </div>


                                        <div class="form-group col-3">
                                            <label for="password" class="col-form-label text-md-right">{{ __('Contraseña') }}</label>
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                            @error('password')
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror
                                            <div id="ps1" class="invalid-feedback" role="alert">
                                                <span id="letter" class="text-danger"><i class="fa fa-times" aria-hidden="true"></i> Al menos debería tener <strong>una letra.</strong></span><br>
                                                <span id="capital" class="text-danger"><i class="fa fa-times" aria-hidden="true"></i> Al menos debería tener <strong>una letra en mayúsculas.</strong></span><br>
                                                <span id="number" class="text-danger"><i class="fa fa-times" aria-hidden="true"></i> Al menos debería tener <strong>un número.</strong></span><br>
                                                <span id="length" class="text-danger"><i class="fa fa-times" aria-hidden="true"></i> Debería tener <strong>8 carácteres</strong> como mínimo.</span><br>
                                                <span id="special" class="text-danger"><i class="fa fa-times" aria-hidden="true"></i> Debería tener <strong>un carácteres</strong> como especial.</span><br>
                                            </div>
                                        </div>


                                        <div class="form-group col-3">
                                            <label for="">Cargar Foto </label>
                                            <input type="file" class="form-control" name="img" id="img" required="required">
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="">Cargar Hoja de vida Fisica</label>
                                            <input type="file" class="form-control" accept="application/pdf" name="HojaVida" id="HojaVida" required="required">
                                        </div>

                                        <div class="form-group col-3">
                                            <label for="IdiomaNativo" class="col-form-label text-md-right">{{ __('Idioma Nativo') }}</label>
                                            <select id="IdiomaNativo" class="form-control labelform" name="IdiomaNativo" required>
                                                <option selected="true" value="" disabled="disabled">Seleccione Uno</option>
                                                <option value="Español">Español</option>
                                                <option value="Ingles">Ingles</option>
                                                <option value="Chino">Chino</option>
                                                <option value="Portugues">Portugues</option>
                                                <option value="Aleman">Aleman</option>
                                                <option value="Italiano">Italiano</option>

                                            </select>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-12 btn-group btn-group-lg">
                                    <div class="col-lg-3"></div>
                                    <div class="col-lg-6">
                                        <button class="btn btn-success  btn-lg btn-block" id="btnGuardar">Guardar</button>
                                    </div>
                                    <div class="col-lg-3" style="margin-top: 10px"></div>
                                </div>

                            </form>
                        </div>
                    </div>
                @endcan
                @can('TablaDetallesFuncionario')
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="thead-dark">
                                    <tr>

                                        <th>Nombre y Apellidos</th>
                                        <th>Documento</th>
                                        <th>Area</th>
                                        <th>Cargo</th>
                                        @can('FilaAcciones')
                                            <th> Acciones</th>
                                        @endcan
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach( $Empleados as $Empleado)
                                        <tr>
                                            <td>{{ $Empleado->name }}</td>
                                            <td>{{ $Empleado->NumeroDocumento }}</td>
                                            <td>{{ $Empleado->Area }}</td>
                                            <td>{{ $Empleado->Cargo }}</td>
                                            <td>
                                                @can('BtnDetallesFuncionario')
                                                    <button class="btn btn-primary btn-round btn-sm" onclick="DetallesEmpleado(' {{ $Empleado->NumeroDocumento }}')">
                                                        <i data-toggle="tooltip" data-placement="left" title="Detalles Empleado" class="fa fa-edit"></i>
                                                    </button>
                                                @endcan
                                                @can('BtnCarnetFuncionario')
                                                    <a target="_blank" class="btn btn-success btn-round btn-sm" href="{{ route('carnet', ['NumeroDocumento'=>$Empleado->NumeroDocumento] ) }}">
                                                        <i data-toggle="tooltip" data-placement="left" title="Imprimir Carnet" class="fa fa-print"></i>
                                                    </a>
                                                @endcan
                                                @can('BtnInactivarFuncionario')
                                                    <button class="btn btn-danger btn-round btn-sm" onclick="InactivarEmpleado(' {{ $Empleado->NumeroDocumento }}')">
                                                        <i data-toggle="tooltip" data-placement="left" title="Inactivar" class="fas fa-trash-alt"></i>
                                                    </button>
                                                @endcan

                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endcan
            </div>

        </div>
    </div>

    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        $('#Numero_Documento').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        $('#movil').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        $('#fijo').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        $('#a').click(function () {
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-bottom-center",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            toastr["success"]("El empleado Fue creado Correctamente");
        });

        $(document).ready(function () {
            $('#LibretaMilitar').change(function () {
                let a = $('#LibretaMilitar').val();
                if (a === 'Si') {
                    $('#Distrito').removeAttr('disabled')
                } else {
                    $('#Distrito').attr('disabled', 'disabled');
                    $('#Distrito').val('');

                }
            });

            $("#IDpaisNa").change(function () {
                let elegido = $(this).val();
                let token = $('#token').val();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Departamentos',
                    data: {Pais: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        //console.log(Result);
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
                        //console.log(Result);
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
                        //console.log(e);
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
                        //console.log(Result);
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


            @if(session()->has('creado'))
            $(document).ready(function () {
                toastr.options = {
                    "closeButton": false,
                    "debug": false,
                    "newestOnTop": false,
                    "progressBar": false,
                    "positionClass": "toast-bottom-center",
                    "preventDuplicates": false,
                    "onclick": null,
                    "showDuration": "300",
                    "hideDuration": "1000",
                    "timeOut": "5000",
                    "extendedTimeOut": "1000",
                    "showEasing": "swing",
                    "hideEasing": "linear",
                    "showMethod": "fadeIn",
                    "hideMethod": "fadeOut"
                };
                toastr["success"]("El empleado Fue creado Correctamente");
            });
            @endif
        });

        function Existe() {
            let dato = $("#Numero_Documento").val();
            //console.log(dato);
            $.ajax({
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                data: {dato},
                url: '{{ route('ExisteEmpleado') }}',
                type: 'post',
                success: function (Result) {
                    if (Result.ok === 1) {
                        swal("Error!", "Numero de Documento ya Existe", "error");
                        $("#Numero_Documento").val('');
                    }
                }
            });
        }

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

        function DetallesEmpleado($Dato) {
            console.log($Dato);
            window.location.href = '/Detalles/' + btoa($Dato) + '/empelado';
        }

        function InactivarEmpleado(dato) {
            //console.log(dato);

            swal({
                    title: "",
                    text: "Esta Seguro de eliminar el empleado",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Si, Eliminar!",
                    cancelButtonText: "No, Cancelar!",
                    closeOnConfirm: false,
                    closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        swal("Eliminado!", "Se elimino Correctamente.", "success");
                        window.location.href = '/Inactivar/' + btoa(dato) + '/empleado';
                    } else {
                        swal("Cancelado", "Se cancelo de forma Correcta", "error");
                    }
                });

        }

        /*let uploadField = document.getElementById("img");
        uploadField.onchange = function () {
            if (this.files[0].size > 307200) {
                swal("Error!", "La foto supera el maximo de peso soportado", "error");
                this.value = "";
            }
        };*/
        $('input[id="img"]').on('change', function () {
            var ext = $(this).val().split('.').pop();
            //let tamanio=$(this)[0].files[0].size;
            //alert(tamanio);
            if ($(this).val() != '') {
                if ($(this)[0].files[0].size > 15000000) {
                    swal("Error!", "Tamaño de la imagen muy Grande", "error");
                    $(this).val('');
                } else {

                }

            }
        });

        $('input[id="HojaVida"]').on('change', function () {
            var ext = $(this).val().split('.').pop();
            if ($(this).val() != '') {
                if (ext == "pdf") {
                    if ($(this)[0].files[0].size > 15000000) {
                        swal("Error!", "Tamaño del archivo muy Grande", "error");
                        $(this).val('');
                    } else {

                    }
                } else {
                    $(this).val('');
                    alert("Extensión no permitida: " + ext);
                }
            }
        });


        $('#password').keyup(validate).focus(function () {
            $('#ps1').show();
        }).blur(function () {
            $('#ps1').hide();
        });

        $('#password-confirm').keyup(validate).focus(function () {
            $('#ps2').show();
        }).blur(function () {
            $('#ps2').hide();
        });

        // $('input[type=password]').keyup(validate).click(validate);
        function validate() {
            let pswd = $(this).val();
            let elm = 'ps2';
            if (this.id === 'password') {
                elm = 'ps1'
            }
            let error = 0;
            //validate the length
            if (pswd.length < 8) {
                error += 1;
                $('#' + elm + ' #length').removeClass('text-success').addClass('text-danger');
                $('#' + elm + ' #length i').removeClass('fa-check-square-o').addClass('fa-times');
            } else {
                $('#' + elm + ' #length').removeClass('text-danger').addClass('text-success');
                $('#' + elm + ' #length i').removeClass('fa-times').addClass('fa-check-square-o');
            }
            //validate letter
            if (pswd.match(/[A-z]/)) {
                $('#' + elm + ' #letter').removeClass('text-danger').addClass('text-success');
                $('#' + elm + ' #letter i').removeClass('fa-times').addClass('fa-check-square-o');
            } else {
                error += 1;
                $('#' + elm + ' #letter').removeClass('text-success').addClass('text-danger');
                $('#' + elm + ' #letter i').removeClass('fa-check-square-o').addClass('fa-times');
            }
            //validate capital letter
            if (pswd.match(/[A-Z]/)) {
                $('#' + elm + ' #capital').removeClass('text-danger').addClass('text-success');
                $('#' + elm + ' #capital i').removeClass('fa-times').addClass('fa-check-square-o');
            } else {
                error += 1;
                $('#' + elm + ' #capital').removeClass('text-success').addClass('text-danger');
                $('#' + elm + ' #capital i').removeClass('fa-check-square-o').addClass('fa-times');
            }

            //validate number
            if (pswd.match(/\d/)) {
                $('#' + elm + ' #number').removeClass('text-danger').addClass('text-success');
                $('#' + elm + ' #number i').removeClass('fa-times').addClass('fa-check-square-o');
            } else {
                error += 1;
                $('#' + elm + ' #number').removeClass('text-success').addClass('text-danger');
                $('#' + elm + ' #number i').removeClass('fa-check-square-o').addClass('fa-times');
            }

            //validate number
            if (pswd.match("[!,%,&,@,#,$,^,*,?,_,~]")) {
                $('#' + elm + ' #special').removeClass('text-danger').addClass('text-success');
                $('#' + elm + ' #special i').removeClass('fa-times').addClass('fa-check-square-o');
            } else {
                error += 1;
                $('#' + elm + ' #special').removeClass('text-success').addClass('text-danger');
                $('#' + elm + ' #special i').removeClass('fa-check-square-o').addClass('fa-times');
            }
            //console.log(error);
            if (error > 0) {
                $('#btnGuardar').attr('disabled', true);
            } else {
                $('#btnGuardar').attr('disabled', false);
            }
        }


    </script>
@endsection
