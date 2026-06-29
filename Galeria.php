<?php
$pagina = 'galeria';
require_once 'Head.php';
require_once 'Navbar.php';


$filtroActivo = $_GET['tipo'] ?? 'todos';

$eventos = [
  ['Matrimonio',  'Boda García & López',      '250 personas · Jun 2024', 'ti-heart',    'matrimonio',  true,
   'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=70'],
  ['Quinceañera', 'XV de Valentina',           '180 personas · May 2024', 'ti-sparkles', 'quinceanera', false,
   'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?w=600&q=70'],
  ['Corporativo', 'Gala Bancolombia 2024',     '400 personas · Abr 2024', 'ti-building', 'corporativo', false,
   'https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&q=70'],
  ['Social',      'Reunión familiar Pérez',    '80 personas  · Mar 2024', 'ti-users',    'social',      false,
   'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&q=70'],
  ['Matrimonio',  'Boda Martínez & Ruiz',      '320 personas · Dic 2023', 'ti-heart',    'matrimonio',  false,
   'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=600&q=70'],
  ['Quinceañera', 'XV de Sofía',               '200 personas · Nov 2023', 'ti-sparkles', 'quinceanera', false,
   'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=600&q=70'],
  ['Corporativo', 'Lanzamiento Éxito S.A.',    '350 personas · Oct 2023', 'ti-building', 'corporativo', false,
   'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=70'],
  ['Social',      'Cumpleaños 50 de Carlos',   '120 personas · Sep 2023', 'ti-users',    'social',      false,
   'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=70'],
  ['Matrimonio',  'Boda Rivera & Salcedo',     '280 personas · Ago 2023', 'ti-heart',    'matrimonio',  false,
   'https://images.unsplash.com/photo-1591604021695-0c69b7c05981?w=600&q=70'],
];

$testimonios = [
  ['AM', 'Andrea Morales',   'Matrimonio · 2024',  'El servicio fue impecable. Todos los invitados quedaron encantados con la comida y la presentación. Los recomendaría sin dudar.'],
  ['CR', 'Carlos Restrepo',  'Corporativo · 2024', 'El chef en vivo fue el alma de la fiesta. Jamás habíamos visto algo tan profesional para un evento empresarial en Medellín.'],
  ['LV', 'Luz Vélez',        'Quinceañera · 2023', 'Los XV de mi hija fueron perfectos gracias a ellos. El menú superó todas nuestras expectativas. ¡El candy bar fue increíble!'],
];

$filtrados = $filtroActivo === 'todos'
  ? $eventos
  : array_values(array_filter($eventos, fn($e) => $e[4] === $filtroActivo));
?>

<!-- Hero -->
<section style="background:linear-gradient(135deg,#1a0a2e 0%,#2e1050 100%);padding:52px 0 40px;">
  <div class="container">
    <p class="eyebrow mb-2" style="color:var(--oro);">Portafolio</p>
    <h1 class="font-display text-white mb-2" style="font-size:2.6rem;font-weight:600;line-height:1.15;">
      Momentos que<br>hemos creado
    </h1>
    <p style="color:rgba(234,168,255,.6);font-size:.85rem;max-width:480px;">
      Más de 200 eventos realizados en toda Colombia. Bodas, quinceañeras, galas corporativas y celebraciones familiares con el sello Zavaty.
    </p>
    <div class="d-flex align-items-center gap-3 mt-3">
      <span style="font-size:.75rem;color:rgba(234,168,255,.45);"><i class="ti ti-photo me-1"></i>+200 eventos</span>
      <span style="color:rgba(255,180,70,.3);">|</span>
      <span style="font-size:.75rem;color:rgba(234,168,255,.45);"><i class="ti ti-star me-1"></i>4.9 valoración</span>
      <span style="color:rgba(255,180,70,.3);">|</span>
      <span style="font-size:.75rem;color:rgba(234,168,255,.45);"><i class="ti ti-map-pin me-1"></i>Colombia</span>
    </div>
  </div>
</section>

<!-- Filtros -->
<div style="background:#fff;border-bottom:1.5px solid rgba(139,53,200,.1);position:sticky;top:62px;z-index:99;">
  <div class="container py-3 d-flex flex-wrap gap-2">
    <?php
    $tipos = [
      'todos'       => ['Todos los eventos', 'ti-layout-grid'],
      'matrimonio'  => ['Matrimonios',        'ti-heart'],
      'quinceanera' => ['Quinceañeras',        'ti-sparkles'],
      'corporativo' => ['Corporativo',         'ti-building'],
      'social'      => ['Social',              'ti-users'],
    ];
    foreach ($tipos as $key => [$label, $icon]): ?>
      <a href="?tipo=<?= $key ?>" class="chip <?= $filtroActivo===$key ? 'active':'' ?>">
        <i class="ti <?= $icon ?> me-1"></i><?= $label ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- Galería grid -->
<section class="py-4" style="background:#faf7ff;">
  <div class="container">

    <?php if (empty($filtrados)): ?>
      <div class="text-center py-5">
        <i class="ti ti-photo-off" style="font-size:2.5rem;color:rgba(139,53,200,.25);"></i>
        <p class="mt-3" style="color:#999;">No hay eventos en esta categoría aún.</p>
      </div>
    <?php else: ?>

    <div class="row g-3">
      <?php foreach ($filtrados as $i => $ev):
        // Distribución masonry: primero grande, resto normales
        if ($i === 0)      $col = 'col-12 col-md-8';
        elseif ($i === 3)  $col = 'col-12 col-md-4';
        else               $col = 'col-6 col-md-4';
        $altura = ($i === 0) ? '320px' : '200px';
      ?>
        <div class="<?= $col ?>">
          <div class="gallery-cell position-relative overflow-hidden rounded-3"
               style="height:<?= $altura ?>;cursor:pointer;background:#1a0a2e;">

            <!-- Foto de fondo -->
            <img src="<?= htmlspecialchars($ev[6]) ?>"
                 alt="<?= htmlspecialchars($ev[1]) ?>"
                 loading="lazy"
                 style="width:100%;height:100%;object-fit:cover;object-position:center;display:block;opacity:.75;transition:opacity .35s,transform .4s;">

            <!-- Badge tipo -->
            <span class="position-absolute top-0 start-0 m-2"
                  style="font-size:.65rem;letter-spacing:.5px;padding:3px 10px;border-radius:5px;font-weight:500;
                         background:<?= $ev[5] ? 'var(--oro)' : 'rgba(28,20,16,.65)' ?>;
                         color:<?= $ev[5] ? '#1a0a2e' : 'rgba(255,255,255,.8)' ?>;">
              <i class="ti <?= $ev[3] ?> me-1" style="font-size:.7rem;"></i><?= $ev[0] ?>
            </span>

            <!-- Overlay info -->
            <div class="gallery-overlay position-absolute bottom-0 start-0 end-0 p-3"
                 style="background:linear-gradient(transparent,rgba(26,10,46,.92));opacity:0;transition:opacity .3s;">
              <p class="font-display mb-0 text-white" style="font-size:.95rem;font-weight:600;"><?= $ev[1] ?></p>
              <p class="mb-0" style="font-size:.72rem;color:rgba(234,168,255,.6);">
                <i class="ti ti-users me-1"></i><?= $ev[2] ?>
              </p>
            </div>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php endif; ?>
  </div>
</section>

<!-- Estadísticas rápidas -->
<section style="background:linear-gradient(90deg,#1a0a2e,#2e1050);padding:36px 0;">
  <div class="container">
    <div class="row g-4 text-center">
      <?php
      $stats = [
        ['200+', 'Eventos realizados',    'ti-calendar-event'],
        ['12+',  'Años de experiencia',   'ti-award'],
        ['50K+', 'Comensales atendidos',  'ti-users'],
        ['4.9',  'Calificación promedio', 'ti-star'],
      ];
      foreach ($stats as $s): ?>
        <div class="col-6 col-md-3">
          <i class="ti <?= $s[2] ?>" style="font-size:1.6rem;color:var(--oro);margin-bottom:6px;display:block;"></i>
          <p class="font-display mb-0 text-white" style="font-size:2rem;font-weight:600;"><?= $s[0] ?></p>
          <p style="font-size:.72rem;color:rgba(234,168,255,.5);letter-spacing:1px;margin:0;"><?= $s[1] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Testimonios -->
<section class="py-5" style="background:#faf7ff;">
  <div class="container">
    <p class="eyebrow mb-1">Reseñas</p>
    <h2 class="font-display mb-4" style="font-size:1.9rem;font-weight:600;">Lo que dicen nuestros clientes</h2>
    <div class="row g-3">
      <?php foreach ($testimonios as $t): ?>
        <div class="col-md-4">
          <div class="section-card p-4 h-100">
            <div class="d-flex gap-1 mb-3">
              <?php for ($i=0;$i<5;$i++): ?>
                <i class="ti ti-star text-oro" style="font-size:.85rem;"></i>
              <?php endfor; ?>
            </div>
            <p class="mb-4" style="font-size:.83rem;color:#555;line-height:1.75;font-style:italic;">
              "<?= $t[3] ?>"
            </p>
            <div class="d-flex align-items-center gap-3 mt-auto">
              <div style="width:38px;height:38px;border-radius:50%;background:var(--oro-light);border:1.5px solid rgba(200,151,58,.3);
                          display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:500;color:var(--oro);flex-shrink:0;">
                <?= $t[0] ?>
              </div>
              <div>
                <p class="mb-0" style="font-size:.83rem;font-weight:500;color:#2a1a3e;"><?= $t[1] ?></p>
                <p class="mb-0" style="font-size:.72rem;color:#aaa;"><?= $t[2] ?></p>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:#1a0a2e;padding:52px 0;text-align:center;">
  <div class="container">
    <p class="eyebrow mb-2" style="color:var(--oro);">¿Tienes un evento?</p>
    <h2 class="font-display text-white mb-2" style="font-size:2rem;font-weight:600;">Tu celebración puede ser la próxima</h2>
    <p style="color:rgba(234,168,255,.5);font-size:.85rem;margin-bottom:2rem;max-width:480px;margin-left:auto;margin-right:auto;">
      Cuéntanos tu idea y construimos juntos la experiencia perfecta para ese momento especial.
    </p>
    <a href="Cotizar.php" class="btn-oro">
      <i class="ti ti-calendar-event"></i> Cotizar mi evento
    </a>
  </div>
</section>

<style>
.gallery-cell:hover img         { opacity: 1; transform: scale(1.04); }
.gallery-cell:hover .gallery-overlay { opacity: 1 !important; }
</style>

<?php require 'Footer.php'; ?>