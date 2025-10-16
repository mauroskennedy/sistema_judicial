@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white fw-bold">
                    <h4 class="mb-0">Editar Expediente</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('expedientes.update', $expediente->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Número de Libro -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Número de Libro <span class="text-danger">*</span></label>
                                <input type="text" name="numero_libro" class="form-control" 
                                       value="{{ old('numero_libro', $expediente->numero_libro) }}" required>
                                @error('numero_libro')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Cliente -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Cliente <span class="text-danger">*</span></label>
                                <select name="user_id" class="form-select select2" required>
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                            {{ old('user_id', $expediente->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->nombre }} {{ $user->apellido_pat }} {{ $user->apellido_mat }} | CI: {{ $user->ci }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Tipo -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tipo <span class="text-danger">*</span></label>
                                <select name="tipo_id" class="form-select" required>
                                    <option value="">Seleccione tipo</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id }}" 
                                            {{ old('tipo_id', $expediente->tipo_id) == $tipo->id ? 'selected' : '' }}>
                                            {{ $tipo->nombre_tipo }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tipo_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                                <select name="estado_id" class="form-select" required>
                                    <option value="">Seleccione estado</option>
                                    @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}" 
                                            {{ old('estado_id', $expediente->estado_id) == $estado->id ? 'selected' : '' }}>
                                            {{ $estado->nombre_estados }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('estado_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Despacho -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Despacho <span class="text-danger">*</span></label>
                                <select name="despacho_id" class="form-select" required>
                                    <option value="">Seleccione el despacho</option>
                                    @foreach($despachos as $despacho)
                                        <option value="{{ $despacho->id }}" 
                                            {{ old('despacho_id', $expediente->despacho_id) == $despacho->id ? 'selected' : '' }}>
                                            {{ $despacho->nombre_despacho }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('despacho_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Fecha -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de Apertura</label>
                                <input type="date" name="fecha" class="form-control" 
                                       value="{{ old('fecha', $expediente->fecha ? \Carbon\Carbon::parse($expediente->fecha)->format('Y-m-d') : '') }}">
                                @error('fecha')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('expedientes.index') }}" class="btn btn-secondary shadow-sm">Cancelar</a>
                            <button type="submit" class="btn btn-success shadow-sm">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Seleccione un cliente",
        width: '100%'
    });
});
</script>
@endsection
