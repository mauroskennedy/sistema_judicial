@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- SECCIÓN DE BIENVENIDA -->
    <div class="text-center my-5">
        <img src="{{ asset('images/logo.jfif') }}" alt="Logo"
             class="rounded shadow-sm mb-3" style="width: 140px; height:auto;">
        <h1 class="fw-bold text-primary">Bienvenido al Sistema Judicial</h1>
        <p class="text-muted fs-5">Gestión y consulta de expedientes de manera segura y eficiente</p>
    </div>

    <!-- CARRUSEL DE IMÁGENES -->
    <div id="carouselDashboard" class="carousel slide mx-auto shadow-lg rounded overflow-hidden" style="max-width: 900px;" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/foto.jpg') }}" class="d-block w-100" alt="Imagen 1">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/foto2.jpg') }}" class="d-block w-100" alt="Imagen 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/foto3.jpg') }}" class="d-block w-100" alt="Imagen 3">

            </div>
        </div>

        <!-- Controles -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselDashboard" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselDashboard" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>


</div>

<style>
    #carouselDashboard .carousel-inner img {
        height: 400px;
        object-fit: cover;
    }
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 14px;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }
</style>
@endsection
