<?php
require_once 'Head.php';
require_once 'Navbar.php';

$origen = $_GET['origen'] ?? '';
?>
<div class="container py-5">

    <div class="text-center mb-5">
        <h1>Solicita tu Cotización</h1>
        <p class="lead">
            Completa el siguiente formulario y nuestro equipo se pondrá en contacto contigo.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-body">
                    <?php if ($origen == 'menu'): ?>
                        <div class="alert alert-warning border-0 shadow-sm mb-4">
                            <h5 class="mb-2">
                                🍽 Solicitud de Menú Completo
                            </h5>

                            <p class="mb-0">
                                Complete sus datos y un asesor de Zavaty le enviará el catálogo completo
                                de menús, paquetes y servicios disponibles.
                            </p>
                        </div>
                    <?php endif; ?>

                    <form action="procesar_cotizacion.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" name="telefono" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de Evento</label>
                            <select name="evento" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option>Boda</option>
                                <option>15 Años</option>
                                <option>Cumpleaños</option>
                                <option>Evento Empresarial</option>
                                <option>Bautizo</option>
                                <option>Primera Comunión</option>
                                <option>Grado</option>
                                <option>Otro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fecha del Evento</label>
                            <input type="date" name="fecha" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Número de Invitados</label>
                            <input type="number" name="invitados" class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ubicación del Evento</label>
                            <input type="text" name="ubicacion" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Servicios Requeridos</label>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios[]" value="Buffet">
                                <label class="form-check-label">Buffet</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios[]" value="Meseros">
                                <label class="form-check-label">Meseros</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios[]" value="Decoracion">
                                <label class="form-check-label">Decoración</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios[]" value="Sonido">
                                <label class="form-check-label">Sonido</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="servicios[]" value="Refrigerios">
                                <label class="form-check-label">Refrigerios</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Comentarios Adicionales</label>
                            <textarea name="comentarios" rows="5" class="form-control"></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg">
                                Solicitar Cotización
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

<?php
require_once 'Footer.php';
?>