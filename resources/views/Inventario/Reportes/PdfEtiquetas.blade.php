<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<html lang="es">
<head>
    <title>pdf</title>
</head>
<body>
<div align="center">
    <h2>
        VICCENCI MANAGEMENT CENTER
    </h2>
    <span>Etiquetas</span>
</div>
<hr>
@if(count($codes)>0)
    @php($count = 0)
    <table>
        @foreach($codes as $code)
            @if ($count == 0)
                <tr>
                    @endif
                    <td style="border: #606160 solid 1px">
                        <div style="margin-left: 20px; margin-bottom: 10px; margin-right: 20px; width: 120px;">
                            <img alt="" src="data:image/png;base64,{{ $code }}">
                        </div>
                    </td>
                    @php($count++)
                    @if ($count == 3)
                </tr>
                @php($count=0)
            @endif
        @endforeach
    </table>
@endif

</body>
</html>

