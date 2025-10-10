@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <!-- HEADER / MENÚ -->

    <!-- BIENVENIDA -->
    <div class="container text-center my-5">
        <img src="{{ asset('images/logo.jfif') }}" alt="Logo" 
             class="rounded shadow-sm" style="width: 140px; height:auto;">
        <h1 class="fw-bold mt-3">Bienvenido al Sistema Judicial</h1>
        <p class="text-muted fs-5">Gestión y consulta de expedientes de manera segura</p>
    </div>

</div>

<style>
    .hover-scale {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 12px;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }

    #carouselDashboard .carousel-inner img {
        height: 300px;
        object-fit: cover;
    }
</style>
@endsection
