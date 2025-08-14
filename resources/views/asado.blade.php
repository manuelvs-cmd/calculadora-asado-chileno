<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Asado/Disco - Carnes y Verduras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .category-card {
            transition: transform 0.2s;
        }
        .category-card:hover {
            transform: translateY(-2px);
        }
        .category-vacuno { border-left: 5px solid #dc3545; }
        .category-cerdo { border-left: 5px solid #fd7e14; }
        .category-pollo { border-left: 5px solid #ffc107; }
        .category-mariscos { border-left: 5px solid #0dcaf0; }
        .category-verduras { border-left: 5px solid #198754; }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white text-center">
                        <h1 class="mb-0">
                            <i class="fas fa-fire me-2"></i>
                            Calculadora de Asado/Disco Chileno
                        </h1>
                        <p class="mb-0 mt-2">Organiza tu asado con carnes, verduras y mariscos</p>
                    </div>
                </div>
            </div>
        </div>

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

        <div class="row">
            <!-- Panel izquierdo: Formularios -->
            <div class="col-lg-4">
                <!-- Agregar amigo -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Agregar Amigo</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('friends.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name') }}" placeholder="Ej: Juan Pérez" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus me-1"></i>Agregar Amigo
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Agregar producto -->
                @if($friends->count() > 0)
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Agregar Producto</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('order-items.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="friend_id" class="form-label">Amigo:</label>
                                <select class="form-select" id="friend_id" name="friend_id" required>
                                    <option value="">Seleccionar amigo...</option>
                                    @foreach($friends as $friend)
                                        <option value="{{ $friend->id }}" {{ old('friend_id') == $friend->id ? 'selected' : '' }}>
                                            {{ $friend->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="product_id" class="form-label">Producto:</label>
                                <select class="form-select" id="product_id" name="product_id" required onchange="updatePrice()">
                                    <option value="">Seleccionar producto...</option>
                                    @foreach($productsByCategory as $category => $categoryProducts)
                                        <optgroup label="{{ ucfirst($category) }}">
                                            @foreach($categoryProducts as $product)
                                                <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->default_price }}"
                                                        data-unit="{{ $product->unit }}"
                                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }} ({{ $product->unit }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-6">
                                    <label for="quantity" class="form-label">Cantidad:</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" 
                                           value="{{ old('quantity', '0.50') }}" step="0.01" min="0.01" max="50" required>
                                    <small class="text-muted" id="unit-label">kg</small>
                                </div>
                                <div class="col-6">
                                    <label for="price_per_unit" class="form-label">Precio:</label>
                                    <input type="number" class="form-control" id="price_per_unit" name="price_per_unit" 
                                           value="{{ old('price_per_unit') }}" step="100" min="1" max="100000" required>
                                    <small class="text-muted">CLP</small>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 mt-3">
                                <i class="fas fa-plus me-1"></i>Agregar Producto
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            <!-- Panel derecho: Resúmenes y listas -->
            <div class="col-lg-8">
                <!-- Resumen por categorías -->
                <div class="row mb-4">
                    @php
                        $categories = [
                            'vacuno' => ['icon' => 'fas fa-cow', 'color' => 'danger', 'name' => 'Vacuno'],
                            'cerdo' => ['icon' => 'fas fa-piggy-bank', 'color' => 'warning', 'name' => 'Cerdo'],
                            'pollo' => ['icon' => 'fas fa-drumstick-bite', 'color' => 'warning', 'name' => 'Pollo'],
                            'mariscos' => ['icon' => 'fas fa-fish', 'color' => 'info', 'name' => 'Mariscos'],
                            'verduras' => ['icon' => 'fas fa-carrot', 'color' => 'success', 'name' => 'Verduras']
                        ];
                    @endphp
                    
                    @foreach($categories as $key => $category)
                    <div class="col-md-2 col-6 mb-3">
                        <div class="card category-card category-{{ $key }} h-100">
                            <div class="card-body text-center p-3">
                                <i class="{{ $category['icon'] }} fs-2 text-{{ $category['color'] }} mb-2"></i>
                                <h6 class="card-title mb-1">{{ $category['name'] }}</h6>
                                <h5 class="text-{{ $category['color'] }} mb-0">
                                    {{ number_format($totals[$key], 2) }} kg
                                </h5>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Costo total -->
                <div class="card mb-4 border-success">
                    <div class="card-body bg-success bg-opacity-10 text-center">
                        <h4 class="text-success mb-2">
                            <i class="fas fa-dollar-sign me-2"></i>Costo Total del Asado
                        </h4>
                        <h2 class="text-success mb-0">
                            ${{ number_format($totalCost, 0, ',', '.') }} CLP
                        </h2>
                        <small class="text-muted">para {{ $friends->count() }} persona(s)</small>
                    </div>
                </div>

                <!-- Lista de amigos y sus productos -->
                @if($friends->count() > 0)
                    @foreach($friends as $friend)
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-user me-2"></i>{{ $friend->name }}
                                <span class="badge bg-success ms-2">
                                    ${{ number_format($friend->total_cost, 0, ',', '.') }}
                                </span>
                            </h5>
                            <form action="{{ route('friends.destroy', $friend) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar a {{ $friend->name }} y todos sus productos?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        
                        @if($friend->orderItems->count() > 0)
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Producto</th>
                                            <th>Categoría</th>
                                            <th>Cantidad</th>
                                            <th>Precio Unit.</th>
                                            <th>Subtotal</th>
                                            <th width="50"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($friend->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $categories[$item->product->category]['color'] }}">
                                                    {{ ucfirst($item->product->category) }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($item->quantity, 2) }} {{ $item->product->unit }}</td>
                                            <td>${{ number_format($item->price_per_unit, 0, ',', '.') }}</td>
                                            <td>
                                                <strong>${{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                                            </td>
                                            <td>
                                                <form action="{{ route('order-items.destroy', $item) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @else
                        <div class="card-body text-center text-muted">
                            <i class="fas fa-shopping-cart fs-1 mb-2"></i>
                            <p class="mb-0">Sin productos agregados</p>
                        </div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-user-plus fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">¡Comienza agregando amigos!</h5>
                            <p class="text-muted">Usa el formulario de la izquierda para agregar el primer amigo</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updatePrice() {
            const select = document.getElementById('product_id');
            const priceInput = document.getElementById('price_per_unit');
            const unitLabel = document.getElementById('unit-label');
            
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption.value) {
                priceInput.value = selectedOption.dataset.price;
                unitLabel.textContent = selectedOption.dataset.unit;
            }
        }
    </script>
</body>
</html>
