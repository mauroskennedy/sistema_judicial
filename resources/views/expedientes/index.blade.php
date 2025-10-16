@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Expedientes</h3>
        @if(Auth::user()->role == 'admin')
        <a href="{{ route('expedientes.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Nuevo Expediente
        </a>
        @endif
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table id="expedientesTable" class="table table-hover table-bordered mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Número de Libro</th>
                        <th>Cliente</th>
                        <th>CI</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Despacho</th>
                        <th>Fecha</th>
                        @if(Auth::user()->role == 'admin')
                        <th class="text-center">Acciones</th>
                        @else
                        <th style="display:none;"></th> <!-- columna invisible para usuarios normales -->
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($expedientes as $index => $expediente)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $expediente->numero_libro }}</td>
                        <td>{{ $expediente->user->nombre }} {{ $expediente->user->apellido_pat }} {{ $expediente->user->apellido_mat }}</td>
                        <td>{{ $expediente->user->ci }}</td>
                        <td>{{ $expediente->tipo->nombre_tipo }}</td>
                        <td>{{ $expediente->estado->nombre_estados }}</td>
                        <td>
                            @if($expediente->despacho)
                                {{ $expediente->despacho->nombre_despacho }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $expediente->fecha ? \Carbon\Carbon::parse($expediente->fecha)->format('d/m/Y') : '-' }}</td>
                        <!-- Siempre renderiza la columna de acciones -->
                        <td class="text-center">
                            @if(Auth::user()->role == 'admin')
                                <a href="{{ route('expedientes.edit', $expediente->id) }}" class="btn btn-sm btn-warning shadow-sm">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <form action="{{ route('expedientes.destroy', $expediente->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm"
                                        onclick="return confirm('¿Está seguro de eliminar este expediente?')">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-3">
                            El Usuario No tiene expedientes registrados
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#expedientesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
        language: {
            search: "Buscar:",
            lengthMenu: "Mostrar _MENU_ registros",
            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
            infoEmpty: "Mostrando 0 a 0 de 0 registros",
            infoFiltered: "(filtrado de _MAX_ registros totales)",
            zeroRecords: "No se encontraron resultados",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },
        }
    });
});
</script>
@endsection
