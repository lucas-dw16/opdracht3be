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
        <div class="col-md-10">

            <h1>{{ $title }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="Sluiten" data-bs-dismiss="alert"></button>
                </div>
                <meta http-equiv="refresh" content="3;url={{ route('product.index') }}">
            @endif

            <table class="table table-striped table-bordered table-hover mt-4 shadow-sm align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Barcode</th>
                        <th>Naam</th>
                        <th class="text-center">Verpakkingseenheid (kg)</th>
                        <th class="text-center">Aantal Aanwezig</th>
                        <th class="text-center">Allergenen Info</th>
                        <th class="text-center">Leverantie Info</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->Barcode }}</td>
                            <td>{{ $product->Naam }}</td>
                            <td class="text-center">{{ $product->VerpakkingsEenheid }}</td>
                            <td class="text-center">{{ $product->AantalAanwezig }}</td>
                            <td class="text-center">
                                <form action="{{ route('product.allergenenInfo', $product->Barcode) }}" method="POST">
                                    @csrf
                                    @method('GET')
                                    <button type="submit" class="btn btn-danger btn-sm">Allergenen Info</button>
                                </form>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('product.leverantieInfo', $product->Barcode) }}" method="POST">
                                    @csrf
                                    @method('GET')
                                    <button type="submit" class="btn btn-success btn-sm">Leverantie Info</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Geen producten beschikbaar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</body>

</html>
