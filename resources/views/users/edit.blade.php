@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white fw-bold">
                    <h4 class="mb-0">Editar Usuario</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" value="{{ $user->nombre }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido_pat" class="form-label fw-semibold">Apellido Paterno <span class="text-danger">*</span></label>
                                <input type="text" name="apellido_pat" class="form-control" value="{{ $user->apellido_pat }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido_mat" class="form-label fw-semibold">Apellido Materno</label>
                                <input type="text" name="apellido_mat" class="form-control" value="{{ $user->apellido_mat }}">
                            </div>
                            <div class="col-md-6">
                                <label for="ci" class="form-label fw-semibold">CI</label>
                                <input type="text" name="ci" class="form-control" value="{{ $user->ci }}">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="usuarios" {{ $user->role == 'usuarios' ? 'selected' : '' }}>Usuario</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-danger shadow-sm">Cancelar</a>
                            <button type="submit" class="btn btn-success shadow-sm">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
