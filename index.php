<?php
$pagina = 'index';
require 'Head.php';
require 'Navbar.php';
?>
<section style="background:linear-gradient(rgba(26,10,46,.75),rgba(26,10,46,.88)),url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1920&q=80');background-size:cover;background-position:center;min-height:95vh;display:flex;align-items:center;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <p class="eyebrow mb-3" style="color:var(--oro)">ZAVATY RECEPCIONES</p>
                <h1 class="font-display text-white" style="font-size:4.8rem;font-weight:600;line-height:1">Creamos experiencias inolvidables</h1>
                <p style="color:rgba(234,168,255,.7);font-size:1rem;max-width:600px">Especialistas en matrimonios, quinceañeras, eventos empresariales y celebraciones sociales con gastronomía premium.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="cotizar.php" class="btn-oro">Cotizar Evento</a>
                    <a href="Galeria.php" class="chip">Ver Eventos</a>
                </div>
            </div></div></div></section>

<section class="py-5"><div class="container">
        <p class="eyebrow">SERVICIOS PREMIUM</p>
        <h2 class="font-display mb-5" style="font-size:2.8rem">Celebraciones para cada ocasión</h2>
        <div class="row g-4">
            <?php $s = [['Matrimonios', 'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=800&q=80'], ['Quinceañeras', 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=800&q=80'], ['Corporativos', 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&q=80'], ['Sociales', 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=800&q=80']];
            foreach ($s as $i) { ?>
                <div class="col-md-3"><div class="section-card overflow-hidden"><img src="<?= $i[1] ?>" style="width:100%;height:250px;object-fit:cover"><div class="p-3"><h5 class="font-display"><?= $i[0] ?></h5></div></div></div>
<?php } ?>
        </div></div></section>

<section style="background:#fff;padding:80px 0">
    <div class="container"><div class="row align-items-center">
            <div class="col-lg-6"><img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=1200&q=80" class="img-fluid rounded-4"></div>
            <div class="col-lg-6"><p class="eyebrow">EXPERIENCIA ZAVATY</p><h2 class="font-display">Mucho más que un evento</h2><p>Diseñamos experiencias gastronómicas y decorativas memorables.</p><ul><li>Chef en vivo</li><li>Candy Bar</li><li>Wedding Planner</li><li>Decoración temática</li><li>Coctelería premium</li></ul></div>
        </div></div></section>

<section style="background:linear-gradient(90deg,#1a0a2e,#2e1050);padding:40px 0"><div class="container"><div class="row text-center">
            <div class="col-md-3"><h2 class="text-oro font-display">200+</h2><p class="text-white">Eventos</p></div>
            <div class="col-md-3"><h2 class="text-oro font-display">12+</h2><p class="text-white">Años</p></div>
            <div class="col-md-3"><h2 class="text-oro font-display">50K+</h2><p class="text-white">Invitados</p></div>
            <div class="col-md-3"><h2 class="text-oro font-display">4.9</h2><p class="text-white">Calificación</p></div>
        </div></div></section>

<section style="background:#1a0a2e;padding:70px 0;text-align:center"><div class="container">
        <h2 class="font-display text-white">Construyamos juntos una experiencia inolvidable</h2>
        <a href="Galeria.php" class="btn-oro mt-3">Ver Eventos</a>
    </div></section>
<?php require 'Footer.php'; ?>
