@extends('layouts.Principal')

@section('content')
    <style>

        .ui-autocomplete {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            display: none;
            float: left;
            min-width: 160px;
            padding: 5px 0;
            margin: 2px 0 0;
            list-style: none;
            font-size: 14px;
            text-align: left;
            background-color: #ffffff;
            border: 1px solid #cccccc;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 4px;
            -webkit-box-shadow: 0 6px 12px rgba(0, 0, 0, 0.175);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.175);
            background-clip: padding-box;
        }

        .ui-autocomplete > li > div {
            display: block;
            padding: 3px 20px;
            clear: both;
            font-weight: normal;
            line-height: 1.42857143;
            color: #333333;
            white-space: nowrap;
        }

        .ui-state-hover,
        .ui-state-active,
        .ui-state-focus {
            text-decoration: none;
            color: #262626;
            background-color: #f5f5f5;
            cursor: pointer;
        }

        .ui-helper-hidden-accessible {
            border: 0;
            clip: rect(0 0 0 0);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
        }
    </style>
    <div class="section-header">
        <h1>Características del artículo {{ $elemento->nombre }}</h1>
    </div>
    <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-hover table-bordered">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>Tipo de característica</th>
                            <th>Requerida</th>
                            <th class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary btn-round btn-sm" data-toggle="modal" data-target="#new">
                                    Nuevo <i class="fas fa-plus-circle"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>N/A</td>
                            <td>N° Inventario</td>
                            <td>
                                <div class="badge badge-success">
                                    <i class="fas fa-check-circle"></i>
                                    SI
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        @if (count($caracteristicas)>0)
                            @foreach($caracteristicas as $caracteristica)
                                <tr>
                                    <td>{{ $caracteristica->id }}</td>
                                    <td>{{ $caracteristica->caracteristica }}</td>
                                    <td>
                                        <div class="badge {!! $caracteristica->requerido==1?'badge-success':'badge-light' !!}">
                                            <i class="fas fa-check-circle"></i>
                                            {!! $caracteristica->requerido==1?'SI':'NO' !!}
                                        </div>
                                    </td>
                                    <td>
                                        <a href="" class="btn btn-success btn-round btn-sm" data-toggle="modal" data-target="#exampleModal" data-whatever="{{ json_encode($caracteristica)  }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="" class="btn btn-info btn-round btn-sm"><i class="fas fa-list-ol"></i> </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        <tr>
                            <td>N/A</td>
                            <td>Almacen</td>
                            <td>
                                <div class="badge badge-success">
                                    <i class="fas fa-check-circle"></i>
                                    SI
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>N/A</td>
                            <td>Creado por</td>
                            <td>
                                <div class="badge badge-success">
                                    <i class="fas fa-check-circle"></i>
                                    SI
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>N/A</td>
                            <td>Actualizado por</td>
                            <td>
                                <div class="badge badge-light">
                                    <i class="fas fa-check-circle"></i>
                                    NO
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>N/A</td>
                            <td>Eliminado por</td>
                            <td>
                                <div class="badge badge-light">
                                    <i class="fas fa-check-circle"></i>
                                    NO
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>N/A</td>
                            <td>Asignado a</td>
                            <td>
                                <div class="badge badge-light">
                                    <i class="fas fa-check-circle"></i>
                                    NO
                                </div>
                            </td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('EditCaracteristicas') }}" class="needs-validation was-validated" novalidate>
                    <div class="modal-body">
                        @csrf
                        <input name="id" id="id" type="hidden">
                        <div class="form-group">
                            <label for="Caracteristica">Característica</label>
                            <input pattern="(^[^$%&*|<>#]*$)" type="text" name="Caracteristica" class="form-control" id="Caracteristica" required>
                            <div class="invalid-feedback">
                                Campo requerido, solo permite letras y/o números
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">El campo es requerido</label>
                            <div class="selectgroup w-100">
                                <label class="selectgroup-item">
                                    <input type="radio" id="si" name="requerido" value="1" class="selectgroup-input">
                                    <span class="selectgroup-button">SI</span>
                                </label>
                                <label class="selectgroup-item">
                                    <input type="radio" id="no" name="requerido" value="0" class="selectgroup-input">
                                    <span class="selectgroup-button">NO</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times-circle"></i> Cerrar</button>
                        <button type="submit" class="btn btn-primary">Editar <i class="fas fa-plus-circle"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="new" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nueva Característica</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('NewCaracteristicas') }}" class="needs-validation was-validated" novalidate>
                    <div class="modal-body">
                        @csrf
                        <input type="hidden" name="elemento" value="{{ $elemento->id }}">
                        <div class="form-group">
                            <label for="Caracteristica">Característica</label>
                            <input pattern="(^[^$%&*|<>#]*$)" type="text" name="Caracteristica" class="form-control" id="Caracteristica" required>
                            <div class="invalid-feedback">
                                Campo requerido, solo permite letras y/o números
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">El campo es requerido</label>
                            <div class="selectgroup w-100">
                                <label class="selectgroup-item">
                                    <input type="radio" name="requerido" value="1" class="selectgroup-input" checked="">
                                    <span class="selectgroup-button">SI</span>
                                </label>
                                <label class="selectgroup-item">
                                    <input type="radio" name="requerido" value="0" class="selectgroup-input">
                                    <span class="selectgroup-button">NO</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times-circle"></i> Cerrar</button>
                        <button type="submit" class="btn btn-primary">Crear <i class="fas fa-plus-circle"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-html5-1.6.1/datatables.min.css"/>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-html5-1.6.1/datatables.min.js"></script>
    <script>
        $(function () {
            $('#example').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel', 'pdf'
                ]
            });
        });
        $('#exampleModal').on('show.bs.modal', function (event) {
            let button = $(event.relatedTarget);
            let recipient = button.data('whatever');

            let modal = $(this);
            modal.find('.modal-title').text('Editar característica código ' + recipient.id);
            modal.find('#id').val(recipient.id);
            modal.find('#Caracteristica').val(recipient.caracteristica);
            if (recipient.requerido === '1') {
                modal.find('#si').attr('checked', true)
            } else {
                modal.find('#no').attr('checked', true)
            }

        });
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
                    message: 'La característica se creo correctamente',
                    position: 'center'
                })
            });
        </script>
    @endif
    @if(session('edit'))
        <script>
            $(document).ready(function () {
                iziToast.info({
                    timeout: 5000,
                    close: true,
                    overlay: true,
                    title: 'Información: ',
                    displayMode: 'once',
                    message: '{{ session('edit') }}',
                    position: 'center'
                })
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
