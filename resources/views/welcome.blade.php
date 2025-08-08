<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Carousel Test</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Testing Bootstrap Carousel</h2>

    <div id="demoCarousel" class="carousel slide" data-bs-ride="carousel">

        {{-- Indicators --}}
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demoCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demoCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demoCarousel" data-bs-slide-to="2"></button>
        </div>

        {{-- Slides --}}
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://picsum.photos/id/1018/1200/500" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Gambar Pertama</h5>
                    <p>Contoh caption slide pertama.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="https://picsum.photos/id/1023/1200/500" class="d-block w-100" alt="Slide 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Gambar Kedua</h5>
                    <p>Contoh caption slide kedua.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="https://picsum.photos/id/1036/1200/500" class="d-block w-100" alt="Slide 3">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Gambar Ketiga</h5>
                    <p>Contoh caption slide ketiga.</p>
                </div>
            </div>
        </div>

        {{-- Controls --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#demoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
