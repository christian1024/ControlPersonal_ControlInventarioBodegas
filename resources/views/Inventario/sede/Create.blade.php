@extends('layouts.Principal')

@section('content')
    <div class="section-header">
        <h1>Crear Sede</h1>
    </div>
    <div class="row">
        <div class="col-12 col-md-4 col-lg-4">
            <div class="card">
                <form id="NewSede" method="post" action="{{ route('CreateSede') }}" class="needs-validation was-validated" novalidate>
                    @csrf
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="card-header">
                        <h4>Crear Almacén</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="Nombre" class="control-label">Nombre</label>
                            <input pattern="(^[^$%&*|<>#]*$)" id="Nombre" name="Nombre" type="text" class="form-control" required="">
                            <div class="invalid-feedback">
                                Campo requerido, solo permite letras y/o números
                            </div>
                        </div>
                        <div class="form-group jj">
                            <label for="Pais" class="control-label">País</label>
                            <select id="Pais" class="form-control" name="Pais">
                                <option value="1">Colombia</option>
                            </select>
                        </div>
                        <div class="form-group jj">
                            <label for="Departamento" class="control-label">Departamento</label>
                            <select id="Departamento" class="form-control" data-size="5" data-live-search="true" name="Departamento" required="">
                                <option value="">Selecione una opción</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}">{{ $departamento->Nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group jj">
                            <label class="control-label" for="Ciudad">Ciudad</label>
                            <select id="Ciudad" class="form-control" name="Ciudad">
                            </select>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button id="guardar" class="btn btn-primary">
                            <i id="Isave" class="fas fa-save"></i> Crear
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-12 col-md-8 col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-hover table-bordered">
                            <thead>
                            <tr>
                                <th>Nombres</th>
                                <th>Ciudad</th>
                                <th>Realizar</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if (count($almacenes)>0)
                                @foreach($almacenes as $almacen)
                                    <tr>
                                        <td>{{ $almacen->nombre }}</td>
                                        <td>{{ $almacen->ciudad }}</td>
                                        <td>
                                            <button data-datos="{{ json_encode($almacen) }}" class="btn btn-success btn-round btn-sm edit"><i class="fas fa-edit"></i></button>
                                            <a href="{{ route('ViewReporteGeneral') }}" class="btn btn-warning btn-round btn-sm"><i class="fas fa-tools"></i> </a>
                                            <button value="{{ encrypt($almacen->id) }}" type="button" class="btn btn-danger btn-round btn-sm delete"><i class="fas fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function () {
            $('#NewSede select').selectpicker();
            $("#Departamento").change(function () {
                let elegido = $(this).val();
                let token = '{{ csrf_token() }}';
                $.ajax({
                    headers: {'X-CSRF-TOKEN': token},
                    url: '/Ciudades',
                    data: {Depar: elegido},//este para que lo uso??? son los datos que esta enviando
                    type: 'post',

                    success: function (Result) {
                        console.log(Result);
                        $("#Ciudad").empty().selectpicker('destroy');
                        $.each(Result.Data, function (i, item) {
                            $("#Ciudad").append('<option value="' + item.id + '">' + item.Nombre + '</option>');
                            /*donde esta este select*/
                        });
                        $('#Ciudad').selectpicker({
                            size: 5,
                            liveSearch: true,
                        });

                    },
                    error: function (e) {
                        console.log(e);
                        $.each(error.responseJSON.errors, function (i, item) {
                            iziToast.error({
                                timeout: 5000,
                                close: true,
                                overlay: true,
                                title: 'Información: ',
                                displayMode: 'once',
                                message: item,
                                position: 'topRight'
                            });
                        });
                    }
                });
            });
        });
        $('.edit').on('click', function () {
            let data = $(this).data('datos');
            $('#Nombre').val(data.nombre)
            $('#id').val(data.id)
            $('#Ciudad').val(data.ciudad)
        });
        $('.delete').on('click', function () {
            let valor = this.value;
            swal({
                    title: "¿Seguro que desea eliminar la sede?",
                    text: "Es posible que contenga información de inventario que se perderá si realiza esta opción",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "No, cancelar",
                    closeOnConfirm: false,
                },
                function (isConfirm) {
                    if (isConfirm) {
                        window.location = '{{ asset('') }}inventario/sede/' + valor + '/delete';
                    }
                });
        })
        /* $('#NewSede').on('submit', function () {
             $('#guardar').attr('disabled', true);
             $('#Isave').removeClass('fas fa-save').addClass('fas fa-spinner fa-pulse');
         })*/
    </script>
    @if(session('tiket'))
        <script>
            $(document).ready(function () {
                iziToast.info({
                    timeout: 5000,
                    close: true,
                    overlay: true,
                    title: 'Información: ',
                    displayMode: 'once',
                    message: 'El almacen se creo correctamente',
                    position: 'center'
                })
            });
        </script>
    @endif
    @if(session('delete'))
        <script>
            $(document).ready(function () {
                swal('Deleted!', '{{ session('delete') }}', 'success');
            });
        </script>
    @endif
    @if(session('no'))
        <script>
            $(document).ready(function () {
                iziToast.error({
                    timeout: 5000,
                    close: true,
                    overlay: true,
                    title: 'Información: ',
                    displayMode: 'once',
                    message: '{{ session('no') }}',
                    position: 'center'
                })
            });
        </script>
    @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <script>
                $(document).ready(function () {
                    iziToast.error({
                        timeout: 5000,
                        close: true,
                        overlay: true,
                        title: 'Error: ',
                        message: '{{ $error }}',
                        position: 'topRight'
                    })
                });
            </script>
        @endforeach
    @endif
@endsection

