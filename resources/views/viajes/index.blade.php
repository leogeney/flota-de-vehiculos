@extends('layouts.app')

@section('title','Listado De Viajes')

@section('content')

<div class="content-wrapper pb-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="m-0"><i class="fas fa-route mr-2"></i>Viajes</h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-success" id="btnGenerarPrecios">
                        <i class="fas fa-coins mr-1"></i> Generar Tabla de Precios
                    </button>
                    <a href="{{ route('viajes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Nuevo Viaje
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            {{-- Mensajes de éxito y error --}}
            @if(session('successMsg'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('successMsg') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            {{-- Sección de Tabla de Precios (Oculta inicialmente) --}}
            <div class="row mb-4 d-none" id="tablaPreciosContainer">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold mb-0">
                                    <i class="fas fa-table mr-2"></i>Tabla de Precios de Viajes
                                </h3>
                                <button type="button" class="btn btn-light btn-sm" id="btnCerrarPrecios">
                                    <i class="fas fa-times mr-1"></i> Cerrar
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-seedling"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" id="semillaPrecios" 
                                               placeholder="Semilla (opcional)" value="semilla-{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-dollar-sign"></i>
                                            </span>
                                        </div>
                                        <input type="number" class="form-control" id="precioMinimo" 
                                               placeholder="Mínimo" value="50" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-dollar-sign"></i>
                                            </span>
                                        </div>
                                        <input type="number" class="form-control" id="precioMaximo" 
                                               placeholder="Máximo" value="500" min="0">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-info btn-block" id="btnActualizarPrecios">
                                        <i class="fas fa-sync-alt mr-1"></i> Actualizar
                                    </button>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="tablaPrecios">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th class="text-center">ID Viaje</th>
                                            <th>Nombre del Viaje</th>
                                            <th>Vehículo</th>
                                            <th>Tiempo Estimado</th>
                                            <th class="text-center">Precio Base Aleatorio</th>
                                            <th class="text-center">Precio con Descuento (15%)</th>
                                            <th class="text-center">Precio Premium (+20%)</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cuerpoTablaPrecios">
                                        <!-- Los precios se generarán aquí dinámicamente -->
                                    </tbody>
                                    <tfoot class="bg-light">
                                        <tr>
                                            <td colspan="4" class="text-right font-weight-bold">Totales:</td>
                                            <td class="text-center font-weight-bold" id="totalBase">$0.00</td>
                                            <td class="text-center font-weight-bold" id="totalDescuento">$0.00</td>
                                            <td class="text-center font-weight-bold" id="totalPremium">$0.00</td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-right font-weight-bold">Promedios:</td>
                                            <td class="text-center font-weight-bold" id="promedioBase">$0.00</td>
                                            <td class="text-center font-weight-bold" id="promedioDescuento">$0.00</td>
                                            <td class="text-center font-weight-bold" id="promedioPremium">$0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="fas fa-info-circle mr-2 text-primary"></i>Información de la Semilla
                                            </h6>
                                            <p class="card-text mb-1">
                                                <strong>Semilla actual:</strong> 
                                                <span id="semillaActual" class="badge badge-secondary">No generada</span>
                                            </p>
                                            <p class="card-text mb-0">
                                                <small class="text-muted">
                                                    Los precios se generan de forma aleatoria pero consistente usando la semilla especificada.
                                                </small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="fas fa-download mr-2 text-success"></i>Exportar Datos
                                            </h6>
                                            <button type="button" class="btn btn-outline-success btn-sm" id="btnExportarCSV">
                                                <i class="fas fa-file-csv mr-1"></i> Exportar CSV
                                            </button>
                                            <button type="button" class="btn btn-outline-primary btn-sm ml-2" id="btnCopiarTabla">
                                                <i class="fas fa-copy mr-1"></i> Copiar Tabla
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm ml-2" id="btnImprimirTabla">
                                                <i class="fas fa-print mr-1"></i> Imprimir
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Fin de la sección de Tabla de Precios --}}

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold mb-0">
                                    <i class="fas fa-list mr-2 text-primary"></i>Listado de Viajes
                                </h3>
                                <div class="search-box" style="width: 300px;">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white border-right-0">
                                                <i class="fas fa-search text-muted"></i>
                                            </span>
                                        </div>
                                        <input type="text" id="searchTable" class="form-control border-left-0" 
                                               placeholder="Buscar viaje...">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="example1" class="table table-hover align-middle mb-0" style="width:100%">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="text-center" style="width: 60px;">
                                                <i class="fas fa-hashtag text-muted"></i> ID
                                            </th>
                                            <th>
                                                <i class="fas fa-car text-muted"></i> Vehículo
                                            </th>
                                            <th>
                                                <i class="fas fa-road text-muted"></i> viaje
                                            </th>
                                            <th>
                                                <i class="fas fa-align-left text-muted"></i> Descripción
                                            </th>
                                            <th>
                                                <i class="fas fa-clock text-muted"></i> Tiempo Estimado
                                            </th>
                                            <th>
                                                <i class="fas fa-dollar-sign text-muted"></i> Costo Total
                                            </th>
                                            <th>
                                                <i class="fas fa-user text-muted"></i> Registrado por
                                            </th>
                                            <th class="text-center" style="width: 120px;">
                                                <i class="fas fa-toggle-on text-muted"></i> Estado
                                            </th>
                                            <th class="text-center" style="width: 140px;">
                                                <i class="fas fa-cog text-muted"></i> Acciones
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($viajes as $viaje)
                                        <tr>
                                            <td class="text-center font-weight-bold text-muted">
                                                {{ $viaje->id }}
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-dark">{{ $viaje->vehiculo->placa ?? 'N/A' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-secondary">{{ $viaje->viaje->nombre_viaje ?? 'N/A' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-secondary">{{ Str::limit($viaje->descripcion, 30) }}</span>
                                            </td>
                                            <td>
                                                <i class="fas fa-hourglass-half text-info mr-1"></i>
                                                {{ $viaje->tiempo_estimado }}
                                            </td>
                                            <td>
                                                <span class="badge badge-info px-2 py-1">
                                                    ${{ number_format($viaje->costo_total, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-secondary">{{ $viaje->registrado_por }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($viaje->estado)
                                                    <span class="badge badge-success px-3 py-2" style="cursor: pointer;" title="Clic para cambiar estado">
                                                        <i class="fas fa-check-circle mr-1"></i> Activo
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger px-3 py-2" style="cursor: pointer;" title="Clic para cambiar estado">
                                                        <i class="fas fa-times-circle mr-1"></i> Inactivo
                                                    </span>
                                                @endif
                                                <input data-type="viajes" data-id="{{ $viaje->id }}"
                                                    class="toggle-class d-none" type="checkbox" 
                                                    data-onstyle="success"
                                                    data-offstyle="danger" data-toggle="toggle" 
                                                    data-on="Activo"
                                                    data-off="Inactivo" {{ $viaje->estado ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('viajes.edit', $viaje->id) }}"
                                                        class="btn btn-sm btn-info" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>

                                                    <form class="d-inline delete-form"
                                                        action="{{ route('viajes.destroy', $viaje->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        {{-- Agregada sección de paginación en el footer de la card --}}
                        <div class="card-footer bg-white border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    Mostrando {{ $viajes->firstItem() ?? 0 }} a {{ $viajes->lastItem() ?? 0 }}
                                    de {{ $viajes->total() }} registros
                                </div>
                                <div>
                                    {{ $viajes->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection