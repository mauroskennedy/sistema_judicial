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
                    {{-- Mensaje de éxito --}}
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $user->nombre) }}" required>
                                @error('nombre')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Apellido Paterno <span class="text-danger">*</span></label>
                                <input type="text" name="apellido_pat" class="form-control" value="{{ old('apellido_pat', $user->apellido_pat) }}" required>
                                @error('apellido_pat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Apellido Materno</label>
                                <input type="text" name="apellido_mat" class="form-control" value="{{ old('apellido_mat', $user->apellido_mat) }}">
                                @error('apellido_mat')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">CI</label>
                                <input type="text" name="ci" class="form-control" value="{{ old('ci', $user->ci) }}">
                                @error('ci')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Nueva Contraseña</label>
                                <input type="password" name="password" class="form-control" placeholder="Dejar vacío si no deseas cambiarla">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="">Seleccione rol</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="usuarios" {{ old('role', $user->role) == 'usuarios' ? 'selected' : '' }}>Usuario</option>
                                </select>
                                @error('role')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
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
