<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Instagram Downloader - Pratama</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/ig.css') }}">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat fixed;
        }

        .overlay {
            backdrop-filter: blur(7px);
            background: rgba(255, 255, 255, 0.6);
            border-radius: 20px;
        }

        .download-card img {
            max-width: 100%;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="p-4 shadow overlay">
                <div class="premium-card">

                <h3 class="text-center mb-3 fw-bold">Instagram Downloader</h3>

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('download') }}">
                    @csrf
                    <label class="fw-semibold">Masukkan URL Instagram:</label>
                    <input type="text" name="url" class="form-control mb-3" placeholder="https://www.instagram.com/..." required>

                    <button class="btn btn-primary w-100">Download</button>
                </form>

                @isset($medias)
                    <hr class="my-4">

                    <h5 class="text-center fw-semibold">Hasil Download</h5>

                    <p class="text-center small">
                        Sumber: <a href="{{ $source }}" target="_blank">Klik di sini</a>
                    </p>

                    <div class="row">
                        @foreach($medias as $m)
                            <div class="col-md-6 mt-3">
                                <div class="download-card p-2 shadow-sm bg-white rounded">
                                    @if($m['type'] === 'image')
                                        <img src="{{ $m['url'] }}" class="img-fluid mb-2">
                                    @endif

                                    <a href="{{ $m['url'] }}" class="btn btn-success w-100" download>
                                        Download
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endisset

            </div>
        </div>
    </div>
</div>

</body>
</html>
