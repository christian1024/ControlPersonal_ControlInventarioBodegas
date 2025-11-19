<div class="row">
    <div class="card col-12">
        <div class="card-header">
            <h4>Crear nuevo artículo {{ $elemento->nombre }}</h4>
        </div>
        <form id="New" method="post" class="needs-validation was-validated" action="{{ route('SaveElement') }}" novalidate>
            @csrf
            <input name="TipoElemento" value="{{ $elemento->id }}" type="hidden">
            <div class="card-body">
                <div class="row">
                    @if (count($caracteristicas) > 0)
                        <div class="form-group mb-3 jj col-6">
                            <label class="control-label">Almacén</label>
                            <select id="AlmacenId" type="text" class="form-control" data-size="5" data-live-search="true" name="AlmacenId" required>
                                <option value="">Selecione una opción</option>
                                @foreach($almacenes as $almacene)
                                    <option value="{{ $almacene->id }}">{{ $almacene->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        @foreach($caracteristicas as $caracteristica)
                            <div class="form-group col-6">
                                <label class="control-label">{{ $caracteristica->caracteristica }}</label>
                                <input class="form-control" name="{{ $caracteristica->id }}" {!! ($caracteristica->requerido==1)?'required':'' !!}>
                            </div>
                        @endforeach
                        <div class="form-group mb-3 jj col-6">
                            <label class="control-label">Asignado a</label>
                            <select id="AsignadoId" type="text" class="form-control" data-size="5" data-live-search="true" name="AsignadoId">
                                <option value="">Selecione una opción</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                </div>
            </div>
            <div class="card-footer">
                <div class="col-6 offset-3">
                    <button type="submit" class="btn btn-success btn-lg btn-block"><i class="fas fa-save"></i> Guardar</button>
                </div>
            </div>
            @else
                <div class="alert alert-warning">
                    <a href="{{ route('ListCaracteristicas',['id'=>$elemento->id]) }}"> No existen carartristica, desea crearlas</a>
                </div>
            @endif
        </form>
    </div>
</div>
<script>
    $(function () {
        $('#New select').selectpicker();
        let form = $('#New');

        // On form submit take action, like an AJAX call
        $(form).submit(function (e) {

            if (this.checkValidity() === false) {
                $(this).addClass('was-validated');
                e.preventDefault();
            } else {
                let token = '{{ csrf_token() }}';
                let dataString = form.serialize();
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    data: dataString,
                    url: '{{ route('SaveElement') }}',
                    type: 'post',
                    success: function (Result) {
                        if ($.isEmptyObject(Result.ok === 1)) {
                            form[0].reset();
                            $('#New select').selectpicker('destroy').selectpicker();
                            iziToast.success({
                                timeout: 5000,
                                close: true,
                                title: 'Información: ',
                                message: 'El elemento se creo correctamente',
                                position: 'topRight'
                            })
                        } else {
                            window.location = '/admisiones/' + Result.Data + '/aspirante'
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
    })
</script>
@if(session('tiket'))
    <script>
        $(document).ready(function () {
            iziToast.info({
                timeout: 5000,
                close: true,
                overlay: true,
                title: 'Información: ',
                message: 'El elemento se creo correctamente',
                position: 'center'
            })
        });
    </script>
@endif
