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
        <h1>Crear artículo</h1>
    </div>
    <div class="row">

    </div>
    <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-hover table-bordered">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>Tipo de artículo</th>
                            <th class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary btn-round btn-sm" data-toggle="modal" data-target="#new">
                                    Nuevo <i class="fas fa-plus-circle"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @php($Elementos=[])
                        @if (count($tipoElementos)>0)
                            @foreach($tipoElementos as $tipoElemento)
                                @php($Elementos[]=$tipoElemento->nombre)
                                <tr>
                                    <td>{{ $tipoElemento->id }}</td>
                                    <td>{{ $tipoElemento->nombre }}</td>
                                    <td>
                                        <a href="" class="btn btn-success btn-circle btn-xl btn-sm" data-toggle="modal" data-target="#exampleModal" data-whatever="{{ json_encode($tipoElemento)  }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('ListCaracteristicas',['id'=>$tipoElemento->id]) }}" class="btn btn-info btn-round btn-sm"><i class="fas fa-list-ol"></i> </a>
                                        <button type="button" class="btn btn-danger btn-round btn-sm delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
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
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo artículo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('elementSaveEdit') }}" class="needs-validation was-validated" novalidate>
                    <div class="modal-body">
                        @csrf
                        <input name="id" id="id" type="hidden">
                        <div class="form-group">
                            <label for="Elemento">Nombre artículo</label>
                            <input pattern="(^[^$%&*|<>#]*$)" type="text" name="Elemento" class="form-control" id="Elemento" required>
                            <div class="invalid-feedback">
                                Campo requerido, solo permite letras y/o números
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
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo artículo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('elementSave') }}" class="needs-validation was-validated" novalidate>
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label for="Elemento">Nombre artículo</label>
                            <input pattern="(^[^$%&*|<>#]*$)" type="text" name="Elemento" class="form-control" id="Elemento" required>
                            <div class="invalid-feedback">
                                Campo requerido, solo permite letras y/o números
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
    <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-html5-1.6.1/datatables.min.css"/>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-html5-1.6.1/datatables.min.js"></script>
    <script>
        function split(val) {
            return val.split(/,\*/);
        }

        function extractLast(term) {
            return split(term).pop();
        }

        let emails = @json($Elementos);
        $(function () {
            $('#example').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel', 'pdf'
                ]
            });
            $("#Elemento")
                .autocomplete({
                    source: function (request, response) {
                        let results = ($.ui.autocomplete.filter(
                            emails, extractLast(request.term)
                        ));

                        response(results.slice(0, 8));
                    },
                    select: function (event, ui) {
                        let terms = split(this.value);
                        // remove the current input
                        terms.pop();
                        // add the selected item
                        terms.push(ui.item.value);
                        // add placeholder to get the comma-and-space at the end
                        terms.push("");
                        this.value = terms.join("");
                        return false;
                    }
                });
        });
        $('#exampleModal').on('show.bs.modal', function (event) {
            let button = $(event.relatedTarget);
            let recipient = button.data('whatever');

            let modal = $(this);
            modal.find('.modal-title').text('Editar el código ' + recipient.id);
            modal.find('#id').val(recipient.id);
            modal.find('#Elemento').val(recipient.nombre)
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
                    displayMode: 'once',
                    message: 'El elemento se creo correctamente',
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
