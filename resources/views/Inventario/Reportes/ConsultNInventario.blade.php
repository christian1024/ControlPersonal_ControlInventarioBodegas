@extends('layouts.Principal')

@section('content')
    <div class="section-header">
        <h1>Consulta por número de inventario</h1>
    </div>
    <div class="card card-primary">
        <div class="card-body">
            <form action="{{ route('SearchInventario') }}" method="post" class="needs-validation" novalidate>
                @csrf
                <div class="section-title">Nº de inventario</div>
                <div class="form-group">
                    <div class="input-group mb-3">
                        <input name="numero" id="validationTooltip03" pattern="(^[0-9]+$)" type="text" class="form-control" placeholder="Nº de inventario" aria-label="Nº de inventario" required>
                        <div class="invalid-tooltip">
                            Campo requerido, solo permite números
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Buscar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @if(isset($result) && !empty($result))
        <div class="card card-hero">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-barcode"></i>
                </div>
                <h4>{{ $result->id_inventarios }}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="tickets-list">
                            <div class="ticket-title">
                                <h4>Sede</h4>
                            </div>
                            <div class="ticket-info">
                                <div style="margin-left: 15px">{{ $result->sede }}</div>
                            </div>
                        </div>
                        <div class="tickets-list">
                            <div class="ticket-title">
                                <h4>Elemento</h4>
                            </div>
                            <div class="ticket-info">
                                <div style="margin-left: 15px">{{ $result->elemento }}</div>
                            </div>
                        </div>
                        <div class="tickets-list">
                            <div class="ticket-title">
                                <h4>Creado por</h4>
                            </div>
                            <div class="ticket-info">
                                <div style="margin-left: 15px">{{ $result->creado }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="col-md-12 d-flex justify-content-center">
                            @if($result->asignado)
                                <div class="tickets-list">
                                    <div class="ticket-title">
                                        <h4>Asignado a</h4>
                                    </div>
                                    <div class="ticket-info">
                                        <div id="asigDiv">{{ $result->asignado }}</div>
                                        @if ($result->imagen)
                                            <img style="max-height: 100px" alt="img" class="img-thumbnail img-shadow" src="{{ asset('FotosEmpleados/') }}">
                                        @else
                                            <img style="max-height: 100px" alt="img" class="img-thumbnail img-shadow" src="{{ asset('FotosEmpleados/Noimg.png') }}">
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-12 d-flex justify-content-center">
                            <div class="tickets-list">
                                <div class="ticket-title">
                                    <h4>Etiquetas de inventario</h4>
                                </div>
                                <div class="ticket-info d-flex justify-content-center">
                                    <img alt="" class="img-thumbnail img-shadow" src="data:image/png;base64,{{ $code }} ">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                @if(auth()->user()->perfil==1)
                    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#exampleModal">
                        <i class="fas fa-people-arrows"></i> Cambiar asignación
                    </button>
                @endif
            </div>
        </div>
        @if(auth()->user()->perfil==1)
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Cambiar asignación </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form class="needs-validation was-validated" id="NewAsig" novalidate>
                            <div class="modal-body">
                                @csrf
                                <input name="id" value="{{ encrypt($result->id) }}" id="id" type="hidden">
                                <div class="form-group">
                                    <label class="control-label">Asignar a</label>
                                    <select id="AsignadoId" type="text" class="form-control" data-size="5" data-live-search="true" name="AsignadoId">
                                        <option value="">Selecione una opción</option>
                                        <option value="null">Nadie</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times-circle"></i> Cerrar</button>
                                <button type="submit" id="btnAsig" class="btn btn-primary">Editar <i class="fas fa-plus-circle"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @else
        @if(isset($code))
            <script>
                $(function () {
                    iziToast.warning({
                        timeout: 5000,
                        close: true,
                        title: 'Información: ',
                        message: 'No se encontraron resultados ',
                        position: 'topRight'
                    });
                })
            </script>
        @endif
    @endif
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
        $('#btnAsig').on('click', function () {
            let valor = $('#AsignadoId');
            if (valor.val().length > 0) {
                $.ajax({
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    data: $('#NewAsig').serialize(),
                    url: '{{ route('UpdateAsignacion') }}',
                    type: 'post',
                    success: function (Result) {
                        if ($.isEmptyObject(Result.ok === 1)) {
                            iziToast.success({
                                timeout: 5000,
                                close: true,
                                title: 'Información: ',
                                message: 'La asignación se realizó correctamente  ',
                                position: 'topRight'
                            });
                            $('#asigDiv').html(valor.val() === 'null' ? '' : $('#AsignadoId :selected').text());
                            $('#exampleModal').modal('hide');
                        }
                        //console.log(r);
                    },
                    error: function (error) {
                        switch (error.status) {
                            case 404:
                                alert("page not found");
                                break;
                            case 500:
                                alert('<i class="fa fa-exclamation-circle fa-4x text-danger"></i> <strong class="text-danger"><br>Perdón esto no suele pasar<br>Error interno, por favor intente de nuevo más tarde. </strong>');
                                break;
                            case 419:
                                alert('<i class="fa fa-exclamation-circle fa-4x text-danger"></i> <strong class="text-danger"><br>El tiempo de la sesión termino<br>Por favor ingresa nuevamente al sistema. </strong>')
                                break;
                        }
                        $.each(error.responseJSON.errors, function (i, item) {
                            alertify.error(item)
                        });
                    }
                });            // <- end '.ajax()'
                return false;  // <- block default form action
            }
        })
    </script>
@endsection
