<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400,
        'read_and_close'  => false
    ]);
}

require_once 'config/database.php';
require_once 'includes/cart_functions.php';

$db = Database::getInstance()->getConnection();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastelería Cielito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="assets/css/styles.css" rel="stylesheet">
    <link href="../assets/css/estilostarjetas.css" rel="stylesheet">

</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container-fluid p-0">
    <img src="assets/images/banner1.AVIF" class="w-100" alt="Banner principal" style="max-height: 300px; object-fit: cover;">
</div>

<div class="banner text-white py-5">
    <div class="container text-center">
        <h1>¡Bienvenido a Pastelería Cielito!</h1>
        <p>Los pasteles más deliciosos hechos con amor</p>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Nuestros Pasteles</h2>

    <!-- 🎂 Tarjetas interactivas -->
    <div class="d-flex justify-content-center gap-3 mb-4 flex-wrap" id="filtro-categorias">
        <div class="card filtro-card text-bg-light border border-secondary-subtle active" data-filtro="todos" style="cursor:pointer; min-width: 100px;">
            <div class="card-body text-center py-2">🍰<br><span class="fw-semibold text-dark">Todos</span></div>
        </div>
        <div class="card filtro-card text-bg-light border border-secondary-subtle" data-filtro="torta" style="cursor:pointer; min-width: 100px;">
            <div class="card-body text-center py-2">🎂<br><span class="fw-semibold text-dark">Tortas</span></div>
        </div>
        <div class="card filtro-card text-bg-light border border-secondary-subtle" data-filtro="galleta" style="cursor:pointer; min-width: 100px;">
            <div class="card-body text-center py-2">🍪<br><span class="fw-semibold text-dark">Galletas</span></div>
        </div>
        <div class="card filtro-card text-bg-light border border-secondary-subtle" data-filtro="pastelito" style="cursor:pointer; min-width: 100px;">
            <div class="card-body text-center py-2">🧁<br><span class="fw-semibold text-dark">Pastelitos</span></div>
        </div>
        <div class="card filtro-card text-bg-light border border-secondary-subtle" data-filtro="pan" style="cursor:pointer; min-width: 100px;">
            <div class="card-body text-center py-2">🍞<br><span class="fw-semibold text-dark">Pan</span></div>
        </div>
        
    </div>

    <!-- 🧁 Catálogo dinámico -->
    <div class="row" id="catalogo-productos">
        <!-- Se llenará con productos vía JavaScript -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function cargarProductos(tipo = '') {
    fetch('fetch_productos.php?tipo=' + tipo)
        .then(res => res.text())
        .then(html => {
            document.getElementById('catalogo-productos').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('catalogo-productos').innerHTML = '<div class="col-12"><div class="alert alert-danger">Error al cargar productos.</div></div>';
        });
}

// 🟡 Inicial
cargarProductos();

// 🎯 Interacción con tarjetas
document.querySelectorAll('.filtro-card').forEach(card => {
    card.addEventListener('click', function () {
        document.querySelectorAll('.filtro-card').forEach(c => c.classList.remove('border-primary', 'active'));
        this.classList.add('border-primary', 'active');
        const tipo = this.dataset.filtro;
        cargarProductos(tipo === 'todos' ? '' : tipo);
    });
});

// 🛒 Manejo de formularios dinámicos
document.addEventListener('submit', function (e) {
    if (e.target.classList.contains('add-to-cart-form')) {
        e.preventDefault();
        const productId = e.target.getAttribute('data-product-id');
        const quantity = e.target.querySelector('input[name="quantity"]').value;

        fetch('/pasteleria/cart/add_to_cart_ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}&quantity=${quantity}`
        })
        .then(res => res.json())
        .then(data => {
            showToast(data.message, data.status === 'success' ? 'bg-success' : 'bg-warning');

            if (data.status === 'success' && typeof data.cart_total !== 'undefined') {
                const cartCount = document.getElementById('cart-count');
                if (cartCount) {
                    cartCount.textContent = data.cart_total;
                }
            }
        })
        .catch(() => {
            showToast('🔒 Primero debes iniciar sesión como usuario para añadir productos al carrito.', 'bg-danger');
        });
    }
});

function showToast(message, bgClass = 'bg-primary') {
    const toastContainer = document.createElement('div');
    toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
    toastContainer.style.zIndex = 1055;

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white ${bgClass} border-0 show`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');

    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
        </div>
    `;

    toastContainer.appendChild(toast);
    document.body.appendChild(toastContainer);

    const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
    bsToast.show();

    setTimeout(() => {
        toastContainer.remove();
    }, 4500);
}
</script>
</body>
</html>
