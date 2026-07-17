let productosFactura = [];

document.addEventListener('DOMContentLoaded', function () {
    const btnAgregar = document.getElementById('btn-agregar-producto');
    if (!btnAgregar) return;

    btnAgregar.addEventListener('click', agregarProducto);
    document.getElementById('facturaForm')?.addEventListener('submit', validarEnvio);
});

function agregarProducto() {
    const selectProd = document.getElementById('id_producto');
    const cantidadEl = document.getElementById('cantidad');
    if (!selectProd || !cantidadEl) return;

    const opcion = selectProd.selectedOptions[0];
    const idProd = opcion?.value;
    const cantidad = parseInt(cantidadEl.value);

    if (!idProd || idProd === '' || isNaN(cantidad) || cantidad < 1) {
        alert("⚠️ Seleccione un producto y una cantidad válida.");
        return;
    }

    const nombre = opcion.textContent.split(' - ')[0];
    const precio = parseFloat(opcion.getAttribute('data-precio'));
    const subtotal = precio * cantidad;

    productosFactura.push({ id_producto: idProd, cantidad, precio, subtotal, nombre });
    renderizarTabla();
}

function renderizarTabla() {
    const tbody = document.getElementById('cuerpo-factura');
    const totalEl = document.getElementById('total-factura');
    const totalInput = document.getElementById('total_input');
    const jsonInput = document.getElementById('productos_json');

    if (!tbody || !totalEl || !totalInput || !jsonInput) return;

    tbody.innerHTML = '';
    let total = 0;

    productosFactura.forEach((item, i) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.nombre}</td>
            <td>${item.cantidad}</td>
            <td>$${item.precio.toLocaleString('es-CO')}</td>
            <td>$${item.subtotal.toLocaleString('es-CO')}</td>
            <td><button type="button" class="action-btn delete-btn" onclick="eliminarProducto(${i})">🗑️</button></td>
        `;
        tbody.appendChild(tr);
        total += item.subtotal;
    });

    totalEl.textContent = '$' + total.toLocaleString('es-CO');
    totalInput.value = total;
    jsonInput.value = JSON.stringify(productosFactura);
}

function eliminarProducto(index) {
    if (index >= 0 && index < productosFactura.length) {
        productosFactura.splice(index, 1);
        renderizarTabla();
    }
}

function validarEnvio(e) {
    if (productosFactura.length === 0) {
        e.preventDefault();
        alert("❌ Debe agregar al menos un producto a la factura.");
    }
}