@extends('layouts.Principal')

@section('content')
    <div class="section-header">
        <h1>Agregar Inventario</h1>
    </div>
    <div class="row">
        <div class="card col-12 ">
            <div class="card-body">
                <div class="form-group mb-3 jj">
                    <select id="TipoElemento" type="text" class="form-control" data-size="5" data-live-search="true" name="TipoElemento" required>
                        <option value="">Selecione una opción</option>
                        @foreach($tipoElementos as $tipoElemento)
                            <option value="{{ $tipoElemento->id }}">{{ $tipoElemento->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div id="aqui"></div>
    <script>
        $(function () {
            $('#TipoElemento').selectpicker()
                .on('change', function () {
                    if (this.value.length > 0) {
                        let url = '{{ asset('') }}inventario/elemento/' + this.value + '/crear';
                        setTimeout(function () {
                            $("#aqui").load(url);
                        }, 1);
                    }
                });

        });

    </script>
@endsection
