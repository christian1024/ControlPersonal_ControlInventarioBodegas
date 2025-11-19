<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            @if(isset($ruta))
                <a target="_blank" href="{{ $ruta }}" class="btn btn-info"><i class="fas fa-barcode"></i> Generar Etiquetas</a>
            @endif
            <table id="example" class="table table-hover table-bordered">
                <thead>
                <tr>
                    <th>Id Inventario</th>
                    <th>Sede</th>
                    <th>Elemento</th>
                    <th>Creado por</th>
                    <th>Asignado a</th>
                    <th>Fecha Creado</th>
                    <th>Realizar</th>
                </tr>
                </thead>
                <tbody>
                @if (count($reports)>0)
                    @foreach($reports as $report)
                        <tr id="tr_{{ $report->id }}">
                            <td>{{ $report->id_inventarios }}</td>
                            <td>{{ $report->sede }}</td>
                            <td>
                                {{ $report->elemento }}
                                <a class="btn btn-success btn-round btn-sm ml-5 mr-1" data-toggle="collapse" href="#collapseExample_{{ $report->id }}" role="button" aria-expanded="true" aria-controls="collapseExample">
                                    <i class="fas fa-plus-circle"></i>
                                </a>

                                <div class="collapse" id="collapseExample_{{ $report->id }}" style="">
                                    @php($caracteristicas = \App\Http\Controllers\InvReportesController::caracteristicas($report->id))
                                    @if(count($caracteristicas))
                                        @foreach($caracteristicas as $caracteristica)
                                            <strong>{{ $caracteristica->caracteristica }}:</strong><span>{{ $caracteristica->valor }}</span><br>
                                        @endforeach
                                    @endif
                                </div>
                            </td>
                            <td>{{ $report->creado }}</td>
                            <td>{{ $report->asignado }}</td>
                            <td>{{ $report->created_at }}</td>
                            <td>
                                <button value="{{ encrypt($report->id ) }}" type="button" class="btn btn-danger btn-round btn-sm delete"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(function () {
        $('#example').DataTable({
            "language": {
                "lengthMenu": "Registros por página",
                "zeroRecords": "No hay Registros",
                "info": "Mostrando _START_ de _END_ registros.<br> Total de registros: <b>_MAX_</b>",
                "search": "Buscar:",
                "infoEmpty": "No records available",
                'processing': 'Un Momento...',
                "infoFiltered": "(Se encontraron _TOTAL_ registros)"
            },
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<button class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i></button>',
                    titleAttr: 'Excel'
                },
                {
                    extend: 'csvHtml5',
                    text: '<button class="btn btn-default btn-sm"><i class="fas fa-file-csv"></i></button>',
                    titleAttr: 'CSV'
                },
                {
                    extend: 'pdfHtml5',
                    text: '<button class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i></button>',
                    titleAttr: 'PDF'
                },

            ],
        });

    })
    $('.delete').on('click', function () {
        let valor = this.value;
        let per = '{{ auth()->user()->perfil }}'
        if (per === '1') {
            swal({
                    title: "¿Seguro que desea eliminar el elemento?",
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
                        $.ajax({
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                            url: '{{ asset('') }}inventario/elemento/' + valor + '/delete',
                            type: 'get',
                            success: function (Result) {
                                console.log(Result);
                                if (Result.ok === 1) {
                                    swal('Deleted!', 'El elemento se elimino correctamente ', 'success');
                                    console.log($('#tr_' + Result.r).remove());
                                }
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
                    }
                });
        } else {
            swal("Error", "No tiene privilegios para realizar esta acción, consulte con un administrador ", "error")
        }

    })

</script>
