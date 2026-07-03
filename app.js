let carritoItems = [];
let usuarioLogueado = null;

document.addEventListener('DOMContentLoaded', () => {
    verificarSesionDesdePHP();
    
    if(localStorage.getItem('dt_carrito')) {
        try { 
            carritoItems = JSON.parse(localStorage.getItem('dt_carrito')); 
        } catch(e) { 
            carritoItems = []; 
        }
    }
    
    if(localStorage.getItem('dt_mapa_url')) {
        const urlSalvada = localStorage.getItem('dt_mapa_url');
        if(document.getElementById('input-mapa-url')) document.getElementById('input-mapa-url').value = urlSalvada;
        if(document.getElementById('iframe-google-maps')) document.getElementById('iframe-google-maps').src = urlSalvada;
    }
    
    actualizarInterfazCarrito();
    renderizarBotonAuth();
});

function verificarSesionDesdePHP() {
    const nombreHTML = document.getElementById('usuario-sesion-nombre');
    const emailHTML = document.getElementById('usuario-sesion-email');
    const rolHTML = document.getElementById('usuario-sesion-rol');

    if (nombreHTML && nombreHTML.innerText.trim() !== "") {
        usuarioLogueado = {
            nombre: nombreHTML.innerText.trim(),
            email: emailHTML.innerText.trim(),
            rol: rolHTML.innerText.trim()
        };
    } else {
        usuarioLogueado = null;
    }
}

function navegarA(seccionId) {
    document.querySelectorAll('.vista-seccion').forEach(seccion => {
        seccion.classList.remove('activa');
    });
    
    const seccionObjetivo = document.getElementById(`vista-${seccionId}`);
    if(seccionObjetivo) {
        seccionObjetivo.classList.add('activa');
    }

    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.classList.remove('active');
    });
    const linkActivo = document.getElementById(`nav-${seccionId}`);
    if(linkActivo) linkActivo.classList.add('active');
}

function agregarAlCarrito(id, nombre, precio) {
    const existe = carritoItems.find(item => item.id === id);
    if(existe) {
        existe.cantidad += 1;
    } else {
        carritoItems.push({ id, nombre, precio: parseFloat(precio), cantidad: 1 });
    }
    salvarYActualizar();
}

function alterarCantidad(id, cambio) {
    const item = carritoItems.find(i => i.id === id);
    if(item) {
        item.cantidad += cambio;
        if(item.cantidad <= 0) {
            carritoItems = carritoItems.filter(i => i.id !== id);
        }
    }
    salvarYActualizar();
}

function vaciarCarritoCompleto() {
    carritoItems = [];
    salvarYActualizar();
}

function salvarYActualizar() {
    localStorage.setItem('dt_carrito', JSON.stringify(carritoItems));
    actualizarInterfazCarrito();
}

function actualizarInterfazCarrito() {
    const contenedor = document.getElementById('contenedor-items-carrito');
    const badge = document.getElementById('badge-contador');
    const resumenTotal = document.getElementById('resumen-total');
    
    if(!contenedor) return;
    
    contenedor.innerHTML = "";
    let totalAcumulado = 0;
    let totalItems = 0;

    carritoItems.forEach(item => {
        totalAcumulado += item.precio * item.cantidad;
        totalItems += item.cantidad;

        contenedor.innerHTML += `
            <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded-3 border">
                <div class="pe-2">
                    <h6 class="m-0 fs-8 fw-bold text-dark">${item.nombre}</h6>
                    <small class="text-muted">Bs. ${item.precio.toFixed(2)} x ${item.cantidad}</small>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button class="btn btn-sm btn-dark p-1 px-2 rounded" onclick="alterarCantidad(${item.id}, -1)">-</button>
                    <span class="fw-bold px-2 text-dark">${item.cantidad}</span>
                    <button class="btn btn-sm btn-dark p-1 px-2 rounded" onclick="alterarCantidad(${item.id}, 1)">+</button>
                </div>
            </div>
        `;
    });

    if(badge) badge.innerText = totalItems;
    if(resumenTotal) resumenTotal.innerText = `Bs. ${totalAcumulado.toFixed(2)}`;
}

function renderizarBotonAuth() {
    const wrapper = document.getElementById('wrapper-auth-btn');
    if(!wrapper) return;

    if(usuarioLogueado) {
        wrapper.innerHTML = `
            <button class="btn btn-gold btn-sm py-2 px-3 rounded-pill text-uppercase fs-8" onclick="navegarA('registro')">
                <i class="bi bi-person-fill text-white me-1"></i> Hola, ${usuarioLogueado.nombre.split(' ')[0]}
            </button>
        `;
    } else {
        wrapper.innerHTML = `
            <button class="btn btn-gold btn-sm py-2 px-3 rounded-pill text-uppercase fs-8" onclick="navegarA('registro')">
                <i class="bi bi-lock-fill text-white me-1"></i> Mi Cuenta
            </button>
        `;
    }
}

function procesarCompraFinal() {
    if(carritoItems.length === 0) {
        alert('Por favor, añade delicias al pedido primero.');
        return;
    }
    if(!usuarioLogueado) {
        alert('Por seguridad, inicia sesión con tu cuenta de usuario.');
        navegarA('registro');
        return;
    }
    
    const numeroCelularWA = '78453454';
    let mensaje = `✨ *El Dulce Trigo - Nueva Orden de Panes* ✨\n\n*Cliente:* ${usuarioLogueado.nombre}\n*Email:* ${usuarioLogueado.email}\n\n*Detalle del Pedido:*\n`;
    
    carritoItems.forEach(i => {
        mensaje += `• ${i.cantidad}x _${i.nombre}_ → Bs. ${(i.precio * i.cantidad).toFixed(2)}\n`;
    });
    
    const total = carritoItems.reduce((acc, c) => acc + (c.precio * c.cantidad), 0);
    mensaje += `\n*Monto Total Neto:* Bs. ${total.toFixed(2)}\n\n_Listo para coordinar de inmediato._`;
    
    alert('Pedido validado con éxito. Abriendo WhatsApp corporativo...');
    vaciarCarritoCompleto();
    window.open(`https://wa.me/591${numeroCelularWA}?text=${encodeURIComponent(mensaje)}`, '_blank');
    navegarA('inicio');
}

function actualizarMapaAdmin() {
    const urlInput = document.getElementById('input-mapa-url');
    if (urlInput) {
        const url = urlInput.value;
        localStorage.setItem('dt_mapa_url', url);
        if(document.getElementById('iframe-google-maps')) {
            document.getElementById('iframe-google-maps').src = url;
        }
        alert('Ubicación actualizada correctamente de forma local.');
    }
}