<?php
// Detecta la página activa
$paginaActual = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="navbar navbar-expand-lg sticky-top" style="background:#1a0a2e;border-bottom:1.5px solid rgba(255,180,70,0.25);z-index:999;">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-end gap-1 text-decoration-none" href="index.php">
            <svg width="36" height="44" viewBox="0 0 100 140" aria-hidden="true">
            <path d="M 12 18 Q 58 8,88 12 Q 98 12,96 22 L 18 112 Q 10 122,18 128 Q 28 135,90 131
                  Q 100 131,99 141 Q 98 149,86 149 Q 40 153,8 146 Q -4 142,2 130
                  Q 4 120,16 110 L 88 24 Q 58 19,12 26 Q 0 28,0 18 Z" fill="#EAA8FF"/>
            </svg>
            <span style="font-family:Georgia,serif;font-size:1.45rem;font-style:italic;color:#EAA8FF;line-height:1;margin-bottom:3px;letter-spacing:1px;">avaty</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Menú">
            <span style="color:#EAA8FF;font-size:1.4rem;">&#9776;</span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'index' ? 'nav-active' : '' ?>" href="index.php">
                        <i class="ti ti-home me-1"></i>Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'galeria' ? 'nav-active' : '' ?>" href="Galeria.php">
                        <i class="ti ti-photo me-1"></i>Eventos sociales
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'platos' ? 'nav-active' : '' ?>" href="Platos.php">
                        <i class="ti ti-tools-kitchen-2 me-1"></i>Platos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'cotizacion' ? 'nav-active' : '' ?>" href="Cotizar.php">
                        <i class="ti ti-calculator me-1"></i>Cotizar
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<style>
    .nav-link {
        color: rgba(234,168,255,.65) !important;
        font-size: .83rem;
        letter-spacing: 1px;
        padding: 8px 12px !important;
        border-radius: 7px;
        transition: color .2s, background .2s;
    }
    .nav-link:hover {
        color: #EAA8FF !important;
        background: rgba(139,53,200,.18);
    }
    .nav-active     {
        color: #EAA8FF !important;
        background: rgba(139,53,200,.28) !important;
    }
</style>