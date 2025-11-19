<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<html lang="es">
<head>
    <title>pdf</title>
    <style>
        @page {
            margin: 0px;
        }

        body {
            margin: 0;
        }

        .datosc {
            margin-top: 20px;
            padding-top: 0;
            padding-left: 5px;
            color: #0b3769;
            text-align: center;

        }

        .datosf {
            margin-top: 190px;
            padding-top: 0;
            padding-left: 5px;
            text-align: center;
        }

        .dieta {
            color: #FFFFFF;
            margin-top: -2px;
            padding: 1px;
            margin-bottom: -10px;
            background-color: #e54d13;
            position: absolute;
            height: 25px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="datosc">
    <div>
        <span style="font-size: 20px;">VICCENCI MANAGEMENT CENTER</span>
    </div>
</div>
<div style="margin-left: 65px;position: absolute">
    <div style="border: solid 3px #0b3769; border-radius: 6px; width: 140px;height: 180px">
        @php($img=( $detalles->imagen)?$detalles->imagen:'Noimg.png')
        <img src="{{ public_path('FotosEmpleados/') }}/{{ $img }}" class="card-img-top" width="140" height="180" alt="User Image">
        {{--<img style="border-radius: 5px" alt="img" src="{{ public_path('FotosEmpleados/Noimg.png') }}" --}}
    </div>
</div>
<div class="datosf">
    <span style="font-size: 20px; color:#0b3769"> {{$detalles->name}}</span><br>
    <div style="margin-top: 10px">
        <?php
        use CodeItNow\BarcodeBundle\Utils\BarcodeGenerator as BarcodeGeneratorAlias;

        $barcode = new BarcodeGeneratorAlias();
        $barcode->setText(strval($detalles->NumeroDocumento));
        $barcode->setType(BarcodeGeneratorAlias::Code128);
        $barcode->setScale(2);
        $barcode->setThickness(25);
        $barcode->setFontSize(10);
        $code = $barcode->generate();

        ?>
        <img alt="" src="data:image/png;base64,{{ $code }} " style="max-width: 100%">
    </div>
</div>
</body>
</html>
