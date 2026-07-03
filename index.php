<?php
session_start();
include 'conexion.php';

// 1. Cargar productos desde base de datos
$query_prod = "SELECT * FROM productos ORDER BY FIELD(categoria, 'Salado', 'Dulce', 'Premium'), nombre ASC";
$resultado_prod = $conn->query($query_prod);

// 2. Cargar URL del mapa desde base de datos
$query_mapa = "SELECT valor FROM configuracion WHERE clave = 'mapa_url' LIMIT 1";
$resultado_mapa = $conn->query($query_mapa);
$mapa_url = ($resultado_mapa && $resultado_mapa->num_rows > 0) ? $resultado_mapa->fetch_assoc()['valor'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Dulce Trigo - Alta Panadería Corporativa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="d-none">
        <span id="usuario-sesion-nombre"><?php echo isset($_SESSION['usuario']['nombre']) ? htmlspecialchars($_SESSION['usuario']['nombre']) : ''; ?></span>
        <span id="usuario-sesion-email"><?php echo isset($_SESSION['usuario']['email']) ? htmlspecialchars($_SESSION['usuario']['email']) : ''; ?></span>
        <span id="usuario-sesion-rol"><?php echo isset($_SESSION['usuario']['rol']) ? htmlspecialchars($_SESSION['usuario']['rol']) : ''; ?></span>
    </div>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#" onclick="navegarA('inicio')">
                <i class="bi bi-patch-check-fill text-warning me-2 fs-4"></i>
                <span class="font-cinzel fw-black tracking-wide text-white fs-5">EL DULCE TRIGO</span>
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-uppercase fs-8 fw-bold tracking-wider ps-lg-4 gap-2">
                    <li class="nav-item"><a class="nav-link active" id="nav-inicio" href="#" onclick="navegarA('inicio')">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" id="nav-tienda" href="#" onclick="navegarA('tienda')">Tienda Virtual</a></li>
                    <li class="nav-item"><a class="nav-link" id="nav-registro" href="#" onclick="navegarA('registro')">Mi Cuenta</a></li>
                    <?php if(isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-warning" id="nav-admin" href="#" onclick="navegarA('admin')"><i class="bi bi-shield-lock-fill"></i> Panel Admin</a></li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-light btn-sm py-2 px-3 rounded-pill text-uppercase fs-8 position-relative" data-bs-toggle="offcanvas" data-bs-target="#panelCarrito">
                        <i class="bi bi-bag-fill text-warning me-1"></i> Pedido
                        <span id="badge-contador" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                    </button>
                    <div id="wrapper-auth-btn"></div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container pt-5 mt-5">
        
        <div id="vista-inicio" class="vista-seccion activa">
            <div class="hero-premium text-center mb-5 shadow-sm">
                <span class="text-warning text-uppercase tracking-widest fw-bold d-block mb-2 fs-8">Tradición Artesanal & Calidad de Gran Plataforma</span>
                <h1 class="font-cinzel display-4 fw-black mb-3">EL ARTE HECHO PAN</h1>
                <p class="max-w-xl mx-auto fs-6 opacity-75 mb-4">Procesos de fermentación prolongada e ingredientes premium traídos directamente a tu mesa.</p>
                <button class="btn btn-gold py-2.5 px-5 rounded-pill text-uppercase fs-8 shadow-sm" onclick="navegarA('tienda')">Explorar Menú Completo</button>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="font-cinzel fw-bold mb-3 text-dark">Nuestra Pasión</h2>
                    <p class="text-muted lh-lg fs-7">En El Dulce Trigo garantizamos un sabor inigualable y frescura diaria. Contamos con un sistema automatizado para coordinar tus despachos directamente con nuestra planta central de horneado en Bolivia.</p>
                </div>
                <div class="col-md-6">
                    <div class="ratio ratio-21x9 rounded-4 overflow-hidden shadow-sm border bg-light">
                        <iframe id="iframe-google-maps" src="<?php echo htmlspecialchars($mapa_url); ?>" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div id="vista-tienda" class="vista-seccion">
            <div class="text-center mb-5">
                <span class="text-warning text-uppercase tracking-widest fw-bold fs-8 d-block mb-1">Catálogo Comercial Activo</span>
                <h2 class="font-cinzel fw-black text-dark">NUESTRAS MÁS DE 20 ESPECIALIDADES</h2>
            </div>

            <div class="row g-4">
                <?php if($resultado_prod && $resultado_prod->num_rows > 0): ?>
                    <?php while($prod = $resultado_prod->fetch_assoc()): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="card h-100 product-card shadow-sm border bg-white">
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="font-cinzel fw-bold fs-6 text-dark m-0 lh-sm"><?php echo htmlspecialchars($prod['nombre']); ?></h5>
                                        <i class="bi <?php echo $prod['icono_bootstrap']; ?> text-warning fs-5 ms-2"></i>
                                    </div>
                                    <p class="text-muted fs-8 mb-4 flex-grow-1"><?php echo htmlspecialchars($prod['descripcion']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                        <span class="price-tag text-dark fw-bold fs-5">Bs. <?php echo number_format($prod['precio'], 2); ?></span>
                                        <button class="btn btn-gold btn-sm rounded-pill px-3 py-1.5 fs-8 fw-bold" onclick="agregarAlCarrito(<?php echo $prod['id']; ?>, '<?php echo addslashes($prod['nombre']); ?>', <?php echo $prod['precio']; ?>)">Añadir</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center"><p class="text-muted py-5">Sincronizando productos con la base de datos...</p></div>
                <?php endif; ?>
            </div>
        </div>

        <div id="vista-registro" class="vista-seccion">
            <div class="row justify-content-center g-4">
                <?php if(!isset($_SESSION['usuario'])): ?>
                    
                    <div class="col-md-5">
                        <div class="card bg-white p-4 border rounded-4 shadow-sm h-100">
                            <h3 class="font-cinzel fw-bold text-center mb-4 text-dark"><i class="bi bi-shield-lock-fill text-warning"></i> Ingreso</h3>
                            <?php if(isset($_GET['status']) && $_GET['status'] === 'error_credenciales'): ?>
                                <div class="alert alert-danger p-2 small text-center mb-3">Credenciales incorrectas en el sistema.</div>
                            <?php endif; ?>
                            <?php if(isset($_GET['status']) && $_GET['status'] === 'registro_exitoso'): ?>
                                <div class="alert alert-success p-2 small text-center mb-3">¡Cuenta creada con éxito! Ya puedes ingresar.</div>
                            <?php endif; ?>
                            <form action="login_proceso.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold fs-8 text-dark">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control shadow-none" required placeholder="cliente@dulcetrigo.bo">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold fs-8 text-dark">Contraseña</label>
                                    <input type="password" name="password" class="form-control shadow-none" required placeholder="******">
                                </div>
                                <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill text-uppercase fs-8 shadow-sm">Autenticarse</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="card bg-white p-4 border rounded-4 shadow-sm h-100">
                            <h3 class="font-cinzel fw-bold text-center mb-4 text-dark"><i class="bi bi-person-plus-fill text-warning"></i> Registrarse</h3>
                            <?php if(isset($_GET['status']) && $_GET['status'] === 'email_existe'): ?>
                                <div class="alert alert-danger p-2 small text-center mb-3">El correo ingresado ya tiene una cuenta asociada.</div>
                            <?php endif; ?>
                            <form action="registro_proceso.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold fs-8 text-dark">Nombre Completo</label>
                                    <input type="text" name="nombre" class="form-control shadow-none" required placeholder="Ej. Juan Pérez">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold fs-8 text-dark">Correo Electrónico Personal</label>
                                    <input type="email" name="email" class="form-control shadow-none" required placeholder="juan.perez@gmail.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold fs-8 text-dark">Establecer Contraseña</label>
                                    <input type="password" name="password" class="form-control shadow-none" required placeholder="Crea tu contraseña">
                                </div>
                                <button type="submit" class="btn btn-dark w-100 py-2 rounded-pill text-uppercase fs-8 text-white shadow-sm">Crear Cuenta Cliente</button>
                            </form>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="col-md-5">
                        <div class="card bg-white p-4 border rounded-4 shadow-sm text-center">
                            <i class="bi bi-person-check-fill text-success display-4 mb-2"></i>
                            <h3 class="font-cinzel fw-bold text-dark">Sesión Conectada</h3>
                            <div class="bg-light p-3 rounded-3 text-start mb-4 fs-7">
                                <strong>Usuario Activo:</strong> <span class="float-end text-dark"><?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></span><br>
                                <strong>Identificador Email:</strong> <span class="float-end text-dark"><?php echo htmlspecialchars($_SESSION['usuario']['email']); ?></span><br>
                                <strong>Rol Asignado:</strong> <span class="float-end text-warning fw-bold text-uppercase"><?php echo htmlspecialchars($_SESSION['usuario']['rol']); ?></span>
                            </div>
                            <a href="index.php?action=logout" class="btn btn-outline-danger w-100 py-2 rounded-pill fw-bold text-uppercase fs-8">Cerrar Sesión Activa</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="vista-admin" class="vista-seccion">
            <div class="card bg-white p-4 border rounded-4 shadow-sm mx-auto" style="max-width: 550px;">
                <div class="d-flex align-items-center gap-2 text-danger mb-3">
                    <i class="bi bi-sliders fs-4"></i>
                    <h4 class="font-cinzel fw-bold m-0">Panel Técnico Administrador</h4>
                </div>
                <hr>
                <?php if(isset($_GET['status']) && $_GET['status'] === 'mapa_actualizado'): ?>
                    <div class="alert alert-success p-2 small text-center mb-3">¡Mapa e Iframe sincronizados en BD!</div>
                <?php endif; ?>
                <form action="mapa_proceso.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-8 text-dark">Actualizar Link Iframe Google Maps (Base de Datos)</label>
                        <textarea name="mapa_url" rows="4" class="form-control fs-8 shadow-none" required placeholder="https://www.google.com/maps/embed..."><?php echo htmlspecialchars($mapa_url); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2 rounded-pill fw-bold text-uppercase fs-8 shadow-sm">Guardar Nueva Ubicación en BD</button>
                </form>
            </div>
        </div>

    </main>

    <div class="offcanvas offcanvas-end border-0 shadow" tabindex="-1" id="panelCarrito">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title font-cinzel fw-bold text-dark"><i class="bi bi-cart3 text-warning me-2"></i> Mi Pedido Virtual</h5>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column bg-white">
            <div class="flex-grow-1 overflow-y-auto" id="contenedor-items-carrito"></div>
            <div class="border-top pt-3 mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-dark">Total de la Orden:</span>
                    <span class="fs-4 fw-bold text-warning" id="resumen-total">Bs. 0.00</span>
                </div>
                <button class="btn btn-success w-100 py-2.5 text-uppercase fw-bold fs-7 shadow d-flex align-items-center justify-content-center gap-2" style="background-color: #25D366; border: none; border-radius: 50px;" onclick="procesarCompraFinal()">
                    <i class="bi bi-whatsapp fs-5"></i> Enviar Despacho Directo
                </button>
                <button class="btn btn-link btn-sm w-100 py-2 text-danger fw-semibold mt-2 border-0 text-decoration-none" onclick="vaciarCarritoCompleto()">Vaciar Todo</button>
            </div>
        </div>
    </div>

    <?php
    if(isset($_GET['action']) && $_GET['action'] === 'logout'){
        session_destroy();
        echo "<script>sessionStorage.clear(); localStorage.removeItem('dt_carrito'); window.location.href='index.php';</script>";
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>
    
    <?php if(isset($_GET['view'])): ?>
        <script>document.addEventListener('DOMContentLoaded', () => { navegarA('<?php echo htmlspecialchars($_GET['view']); ?>'); });</script>
    <?php endif; ?>
</body>
</html>