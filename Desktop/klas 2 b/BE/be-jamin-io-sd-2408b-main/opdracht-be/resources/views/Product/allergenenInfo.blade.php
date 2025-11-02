@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamin - {{ $title }}</title>
</head>

<body>
    <div class="container d-flex justify-content-center mt-5">
        <div class="col-md-9">

            <h1>{{ $title }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="Sluiten" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($product)
                <div class="mt-3 mb-4">
                    <p><strong>Naam:</strong> {{ $product->ProductNaam }}</p>
                    <p><strong>Barcode:</strong> {{ $product->Barcode }}</p>
                </div>
            @else
                <p class="text-muted">Geen productinformatie gevonden.</p>
            @endif

            <h3>Allergenen</h3>

            <table class="table table-striped table-bordered table-hover mt-2 shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">Naam</th>
                        <th class="text-center">Omschrijving</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allergenen as $a)
                        <tr>
                            <td class="text-center">{{ $a->AllergeenNaam }}</td>
                            <td class="text-center">{{ $a->AllergeenOmschrijving ?? $a->Omschrijving }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">
                                In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</body>

</html>
