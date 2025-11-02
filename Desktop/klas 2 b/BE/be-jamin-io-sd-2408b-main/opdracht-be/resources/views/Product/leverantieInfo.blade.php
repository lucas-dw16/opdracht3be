@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Leverantie Info' }}</title>
</head>
<body>
<div class="container d-flex justify-content-center mt-4">
    <div class="col-md-9">

        <h1>{{ $title ?? 'Leverantie Info' }}</h1>

        {{-- Leverancier info --}}
        @if(isset($Leverancier) && count($Leverancier) > 0)
            @php $leverancier = $Leverancier[0]; @endphp
            <div class="mb-3 p-3 border rounded shadow-sm">
                <p><strong>Naam Leverancier:</strong> {{ $leverancier->NaamLeverancier ?? 'Onbekend' }}</p>
                <p><strong>Naam Contactpersoon:</strong> {{ $leverancier->ContactPersoon ?? 'Onbekend' }}</p>
                <p><strong>Leveranciernummer:</strong> {{ $leverancier->LeverancierNummer ?? '-' }}</p>
                <p><strong>Mobiel:</strong> {{ $leverancier->Mobiel ?? '-' }}</p>
            </div>
        @else
            <div class="alert alert-warning">
                Geen leverancier gevonden.
            </div>
        @endif

        {{-- Product leverantie info --}}
        <table class="table table-striped table-bordered table-hover mt-4 align-middle shadow-sm">
            <thead>
                <tr>
                    <th class="text-center">Naam Leverancier</th>
                    <th class="text-center">Datum Levering</th>
                    <th class="text-center">Aantal</th>
                    <th class="text-center">Datum Eerstvolgende Levering</th>
                    <th class="text-center">Aantal Aanwezig</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($leverant) && count($leverant) > 0)
                    @foreach($leverant as $lever)
                        <tr>
                            <td>{{ $lever->NaamLeverancier ?? 'Onbekend' }}</td>
                            <td>{{ $lever->DatumLevering ?? '-' }}</td>
                            <td class="text-center">{{ $lever->Aantal ?? 0 }}</td>
                            <td class="text-center">{{ $lever->DatumEerstVolgendeLevering ?? '-' }}</td>
                            <td class="text-center">{{ $lever->AantalAanwezig ?? 0 }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center" colspan="5">
                            Er is van dit product op dit moment geen voorraad aanwezig of geen leveringen bekend.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

    </div>
</div>
</body>
</html>
