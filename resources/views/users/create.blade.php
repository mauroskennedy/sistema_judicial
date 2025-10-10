@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white fw-bold">
                    <h4 class="mb-0">Nuevo Usuario</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido_pat" class="form-label fw-semibold">Apellido Paterno <span class="text-danger">*</span></label>
                                <input type="text" name="apellido_pat" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido_mat" class="form-label fw-semibold">Apellido Materno</label>
                                <input type="text" name="apellido_mat" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="ci" class="form-label fw-semibold">CI</label>
                                <input type="text" name="ci" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Contraseña <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="admin">Admin</option>
                                    <option value="usuarios">Usuario</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-danger shadow-sm">Cancelar</a>
                            <button type="submit" class="btn btn-success shadow-sm">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
