<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Carne para Reunión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h1 class="mb-0">
                            <i class="fas fa-fire me-2"></i>
                            Calculadora de Carne para Reunión
                        </h1>
                    </div>
                    
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <!-- Formulario para agregar amigos -->
                        <form action="{{ route('friends.store') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-1"></i>Nombre del amigo:
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="Ej: Juan Pérez"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="kg_per_person" class="form-label">
                                        <i class="fas fa-weight me-1"></i>Kg de carne:
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('kg_per_person') is-invalid @enderror" 
                                           id="kg_per_person" 
                                           name="kg_per_person" 
                                           value="{{ old('kg_per_person', '0.50') }}" 
                                           step="0.01" 
                                           min="0" 
                                           max="10"
                                           required>
                                    @error('kg_per_person')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="price_per_kg" class="form-label">
                                        <i class="fas fa-dollar-sign me-1"></i>Precio por kg (CLP):
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('price_per_kg') is-invalid @enderror" 
                                           id="price_per_kg" 
                                           name="price_per_kg" 
                                           value="{{ old('price_per_kg', '8000') }}" 
                                           step="100" 
                                           min="0" 
                                           max="50000"
                                           required>
                                    @error('price_per_kg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-1"></i>Agregar
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Resumen total -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="alert alert-info text-center h-100 d-flex flex-column justify-content-center">
                                    <h5 class="mb-2">
                                        <i class="fas fa-weight me-2"></i>Total a comprar:
                                    </h5>
                                    <h3 class="mb-0">
                                        <span class="badge bg-primary fs-4">{{ number_format($totalKg, 2) }} kg</span>
                                    </h3>
                                    <small class="text-muted mt-1">para {{ $friends->count() }} persona(s)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-success text-center h-100 d-flex flex-column justify-content-center">
                                    <h5 class="mb-2">
                                        <i class="fas fa-dollar-sign me-2"></i>Costo Total:
                                    </h5>
                                    <h3 class="mb-0">
                                        <span class="badge bg-success fs-4">${{ number_format($totalCost ?? 0, 0, ',', '.') }}</span>
                                    </h3>
                                    <small class="text-muted mt-1">pesos chilenos (CLP)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de amigos -->
                        @if($friends->count() > 0)
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-users me-2"></i>Lista de Amigos ({{ $friends->count() }})
                                    </h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th><i class="fas fa-user me-1"></i>Nombre</th>
                                                    <th><i class="fas fa-weight me-1"></i>Kg</th>
                                                    <th><i class="fas fa-dollar-sign me-1"></i>Precio/kg</th>
                                                    <th><i class="fas fa-calculator me-1"></i>Subtotal</th>
                                                    <th width="80">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($friends as $friend)
                                                    <tr>
                                                        <td>{{ $friend->name }}</td>
                                                        <td>
                                                            <span class="badge bg-secondary">
                                                                {{ number_format($friend->kg_per_person, 2) }} kg
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="text-muted">
                                                                ${{ number_format($friend->price_per_kg, 0, ',', '.') }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success">
                                                                ${{ number_format($friend->kg_per_person * $friend->price_per_kg, 0, ',', '.') }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <form action="{{ route('friends.destroy', $friend) }}" 
                                                                  method="POST" 
                                                                  onsubmit="return confirm('¿Estás seguro de eliminar a {{ $friend->name }}?')"
                                                                  class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" 
                                                                        class="btn btn-danger btn-sm" 
                                                                        title="Eliminar">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-user-plus fs-1 text-muted mb-3"></i>
                                <h5 class="text-muted">No hay amigos agregados aún</h5>
                                <p class="text-muted">Agrega el primer amigo usando el formulario de arriba</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer text-center text-muted">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Tip: Se recomienda 0.5kg por persona como promedio
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
