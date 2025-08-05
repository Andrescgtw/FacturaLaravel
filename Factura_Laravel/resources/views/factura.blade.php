<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura con Laravel</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Formulario de Factura</h1>

        <form method="POST" action="/factura">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre del Cliente</label>
                <input type="text" name="cliente" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del Producto</label>
                <input type="text" name="producto" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" name="cantidad" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio Unitario</label>
                <input type="number" name="precio" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">IVA (%)</label>
                <input type="number" name="iva" class="form-control" step="0.01">
            </div>

            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>

        @if(isset($total))
            <div class="alert alert-info mt-4">
                <h4>Resultado</h4>
                <p><strong>Cliente:</strong> {{ $cliente }}</p>
                <p><strong>Producto:</strong> {{ $producto }}</p>
                <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
                <p><strong>Precio unitario:</strong> ${{ number_format($precio, 2) }}</p>
                <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
                <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($valorIva, 2) }}</p>
                <p><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>
            </div>
        @endif
    </div>
</body>

</html>