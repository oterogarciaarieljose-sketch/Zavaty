<?php
$pagina = 'platos';
require 'Head.php';
require 'Navbar.php';

$categoriaActiva = $_GET['categoria'] ?? 'entradas';

$menu = [
    'entradas' => [
        'label' => 'Entradas',
        'icon' => 'ti-salad',
        'descripcion' => 'El inicio perfecto. Presentaciones frescas y elegantes que despiertan el apetito de tus invitados.',
        'platos' => [
            [
                'Carpaccio de Res',
                'Láminas finas de lomo, alcaparras, rúcula, parmesano y aceite de trufa.',
                'Premium',
                'https://images.unsplash.com/photo-1544025162-d76694265947?w=500&q=75',
                ['Sin gluten', 'Chef recomendado'],
            ],
            [
                'Ceviche de Camarón',
                'Camarones frescos, limón, cilantro, cebolla morada y ají al gusto.',
                'Clásico',
                'https://images.unsplash.com/photo-1535399831218-d5bd36d1a6b3?w=500&q=75',
                ['Sin gluten', 'Mar & Tierra'],
            ],
            [
                'Blinis con Salmón Ahumado',
                'Mini blinis de trigo, queso crema, salmón noruego y eneldo fresco.',
                'Premium',
                'https://images.unsplash.com/photo-1578020190125-f4f7c18bc9cb?w=500&q=75',
                ['Cocktail'],
            ],
            [
                'Bruschetta Tricolor',
                'Pan artesanal tostado con tomate cherry, albahaca y mozzarella di bufala.',
                'Vegetariano',
                'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?w=500&q=75',
                ['Vegetariano'],
            ],
            [
                'Tabla de Quesos y Charcutería',
                'Selección de quesos europeos, jamón serrano, uvas y miel de flores.',
                'Para compartir',
                'https://images.unsplash.com/photo-1452195100486-9cc805987862?w=500&q=75',
                ['Compartir', 'Popular'],
            ],
            [
                'Gazpacho Andaluz',
                'Sopa fría de tomate, pimiento rojo, pepino y pan; servida en shot elegante.',
                'Clásico',
                'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=500&q=75',
                ['Vegano', 'Sin gluten'],
            ],
        ],
    ],
    'fuertes' => [
        'label' => 'Platos Fuertes',
        'icon' => 'ti-tools-kitchen-2',
        'descripcion' => 'El corazón del banquete. Preparados por nuestros chefs con técnicas gourmet y productos seleccionados.',
        'platos' => [
            [
                'Medallón de Res al Merlot',
                'Lomo de res en salsa de vino tinto reducido, puré de papa trufado y espárragos grillados.',
                'Signature',
                'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=500&q=75',
                ['Chef recomendado', 'Sin gluten'],
            ],
            [
                'Salmón en Costra de Hierbas',
                'Filete de salmón atlántico, costra de hierbas provenzales, risotto de limón y alcaparras.',
                'Premium',
                'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=500&q=75',
                ['Mar & Tierra'],
            ],
            [
                'Pollo Relleno en Salsa de Champiñones',
                'Suprema de pollo rellena con espinaca y queso gouda, bañada en salsa cremosa de champiñones silvestres.',
                'Clásico',
                'https://images.unsplash.com/photo-1598103442097-8b74394b95c3?w=500&q=75',
                ['Popular', 'Buffet'],
            ],
            [
                'Cordero Braseado 8 Horas',
                'Pierna de cordero cocida a baja temperatura, puré de coliflor y romero fresco.',
                'Signature',
                'https://images.unsplash.com/photo-1544025162-d76694265947?w=500&q=75',
                ['Chef recomendado'],
            ],
            [
                'Pasta Fresca al Tartufo',
                'Pappardelle artesanal, mantequilla de trufa negra, parmesano añejo y nuez moscada.',
                'Vegetariano',
                'https://images.unsplash.com/photo-1473093226555-0b9e4ca62a48?w=500&q=75',
                ['Vegetariano'],
            ],
            [
                'Pulpo a la Brasa',
                'Pulpo gallego braseado, papas criollas al limón, pimentón ahumado y aceite de oliva.',
                'Premium',
                'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=500&q=75',
                ['Sin gluten', 'Del mar'],
            ],
        ],
    ],
    'postres' => [
        'label' => 'Postres',
        'icon' => 'ti-ice-cream',
        'descripcion' => 'El cierre perfecto. Creaciones dulces que dejan una última impresión que nadie olvidará.',
        'platos' => [
            [
                'Mousse de Maracuyá',
                'Mousse ligero con coulis de maracuyá fresco, crumble de galleta y flores comestibles.',
                'Signature',
                'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=500&q=75',
                ['Sin gluten', 'Popular'],
            ],
            [
                'Cheesecake de Frutos Rojos',
                'Base de galleta, crema de queso Philadelphia, compota de fresas y frambuesas frescas.',
                'Clásico',
                'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=500&q=75',
                ['Popular', 'Buffet'],
            ],
            [
                'Tiramisú Clásico',
                'Bizcochos savoiardi, mascarpone, espresso italiano y cacao belga premium en copa individual.',
                'Clásico',
                'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=500&q=75',
                ['Chef recomendado'],
            ],
            [
                'Crème Brûlée de Vainilla',
                'Crema suave de vainilla de Madagascar con caramelo quemado al momento frente al invitado.',
                'Premium',
                'https://images.unsplash.com/photo-1470124182917-cc6e71b22ecc?w=500&q=75',
                ['Sin gluten', 'Show cooking'],
            ],
            [
                'Tabla de Petit Fours',
                'Selección de bombones, macarons, trufas de chocolate y mini eclairs para la mesa.',
                'Para compartir',
                'https://images.unsplash.com/photo-1481391319762-47dff72954d9?w=500&q=75',
                ['Compartir', 'Popular'],
            ],
            [
                'Fondue de Chocolate Belga',
                'Chocolate negro 70% con frutas tropicales, marshmallows y bizcochos para dipear.',
                'Show cooking',
                'https://images.unsplash.com/photo-1511381939415-e44015466834?w=500&q=75',
                ['Show cooking', 'Compartir'],
            ],
        ],
    ],
];

$cat = $menu[$categoriaActiva] ?? $menu['entradas'];

// Colores de badge según etiqueta
function badgeColor(string $tag): string {
    return match (true) {
        in_array($tag, ['Chef recomendado', 'Signature']) => 'background:#8B35C8;color:#fff;',
        in_array($tag, ['Popular', 'Buffet']) => 'background:#C8973A;color:#fff;',
        in_array($tag, ['Sin gluten', 'Vegano', 'Vegetariano']) => 'background:#2d7a4f;color:#fff;',
        in_array($tag, ['Show cooking']) => 'background:#c0392b;color:#fff;',
        default => 'background:rgba(139,53,200,.12);color:#8B35C8;',
    };
}
?>

<!-- Hero -->
<section style="background:linear-gradient(135deg,#1a0a2e 0%,#2e1050 100%);padding:52px 0 40px;">
    <div class="container d-flex flex-wrap align-items-end justify-content-between gap-4">
        <div>
            <p class="eyebrow mb-2" style="color:var(--oro);">Menú Zavaty</p>
            <h1 class="font-display text-white mb-2" style="font-size:2.6rem;font-weight:600;line-height:1.15;">
                Nuestra propuesta<br>gastronómica
            </h1>
            <p style="color:rgba(234,168,255,.6);font-size:.85rem;max-width:500px;">
                Cada plato es diseñado por nuestros chefs para sorprender. Selección de ingredientes premium, presentación impecable y sabor memorable.
            </p>
        </div>
       <a href="Cotizar.php?origen=menu"
               class="btn-oro">
            <i class="ti ti-file-description"></i>
            Solicitar Menú Completo
        </a>
    </div>
</section>

<!-- Tabs de categoría -->
<div style="background:#fff;border-bottom:1.5px solid rgba(139,53,200,.1);position:sticky;top:62px;z-index:99;">
    <div class="container">
        <div class="d-flex" style="gap:0;">
            <?php foreach ($menu as $key => $data): ?>
                <a href="?categoria=<?= $key ?>"
                   style="display:flex;align-items:center;gap:7px;padding:14px 22px;font-size:.8rem;
                   letter-spacing:.5px;text-decoration:none;border-bottom:2.5px solid transparent;
                   transition:all .2s;
                   <?=
                   $categoriaActiva === $key ? 'color:var(--violeta);border-bottom-color:var(--violeta);font-weight:500;' : 'color:#888;border-bottom-color:transparent;'
                   ?>">
                    <i class="ti <?= $data['icon'] ?>" style="font-size:1rem;"></i>
                    <?= $data['label'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Descripción de categoría -->
<div style="background:#faf7ff;border-bottom:1px solid rgba(139,53,200,.07);padding:18px 0;">
    <div class="container d-flex align-items-center gap-3">
        <i class="ti <?= $cat['icon'] ?>" style="font-size:1.6rem;color:var(--violeta);opacity:.5;flex-shrink:0;"></i>
        <p style="margin:0;font-size:.83rem;color:#666;max-width:600px;"><?= $cat['descripcion'] ?></p>
    </div>
</div>

<!-- Grid de platos -->
<section class="py-4" style="background:#faf7ff;">
    <div class="container">
        <div class="row g-3">
            <?php
            foreach ($cat['platos'] as $i => $plato):
                // Primer plato: tarjeta grande horizontal
                $grande = ($i === 0);
                ?>
                <div class="<?= $grande ? 'col-12 col-md-8' : 'col-12 col-sm-6 col-md-4' ?>">
                    <div class="section-card overflow-hidden h-100"
                         style="<?= $grande ? 'display:flex;flex-direction:row;' : '' ?>">

                        <!-- Foto -->
                        <div style="
                        <?= $grande ? 'width:48%;flex-shrink:0;' : '' ?>
                             height:<?= $grande ? '100%' : '175px' ?>;
                             min-height:<?= $grande ? '220px' : '0' ?>;
                             overflow:hidden;position:relative;background:#1a0a2e;">
                            <img src="<?= htmlspecialchars($plato[3]) ?>"
                                 alt="<?= htmlspecialchars($plato[0]) ?>"
                                 loading="lazy"
                                 style="width:100%;height:100%;object-fit:cover;opacity:.88;transition:opacity .3s,transform .4s;">
                            <!-- Badge categoría -->
                            <span style="position:absolute;top:10px;left:10px;font-size:.62rem;letter-spacing:.5px;
                                  padding:3px 9px;border-radius:5px;font-weight:500;
                                  background:rgba(26,10,46,.75);color:rgba(234,168,255,.85);">
                                  <?= htmlspecialchars($plato[2]) ?>
                            </span>
                        </div>

                        <!-- Info -->
                        <div class="p-4 d-flex flex-column justify-content-between"
                             style="<?= $grande ? 'flex:1;' : '' ?>">
                            <div>
                                <h3 class="font-display mb-2"
                                    style="font-size:<?= $grande ? '1.35rem' : '1.05rem' ?>;font-weight:600;color:#2a1a3e;line-height:1.2;">
                                        <?= htmlspecialchars($plato[0]) ?>
                                </h3>
                                <p style="font-size:.8rem;color:#666;line-height:1.65;margin-bottom:14px;">
                                    <?= htmlspecialchars($plato[1]) ?>
                                </p>
                            </div>
                            <!-- Tags -->
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($plato[4] as $tag): ?>
                                    <span style="font-size:.62rem;letter-spacing:.4px;padding:3px 9px;border-radius:20px;font-weight:500;
                                          <?= badgeColor($tag) ?>">
                                              <?= htmlspecialchars($tag) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Navegación entre secciones -->
<section style="background:#fff;border-top:1.5px solid rgba(139,53,200,.1);padding:32px 0;">
    <div class="container">
        <p class="eyebrow mb-3">Explorar otras secciones del menú</p>
        <div class="row g-3">
            <?php
            foreach ($menu as $key => $data):
                if ($key === $categoriaActiva)
                    continue;
                ?>
                <div class="col-12 col-md-4">
                    <a href="?categoria=<?= $key ?>" class="section-card p-4 d-flex align-items-center gap-3 text-decoration-none">
                        <i class="ti <?= $data['icon'] ?>"
                           style="font-size:1.8rem;color:var(--violeta);opacity:.6;flex-shrink:0;"></i>
                        <div>
                            <p class="mb-0 font-display" style="font-size:1rem;font-weight:600;color:#2a1a3e;"><?= $data['label'] ?></p>
                            <p class="mb-0" style="font-size:.75rem;color:#aaa;">Ver platos →</p>
                        </div>
                    </a>
                </div>
<?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background:#1a0a2e;padding:52px 0;text-align:center;">
    <div class="container">
        <p class="eyebrow mb-2" style="color:var(--oro);">¿Te gustó el menú?</p>
        <h2 class="font-display text-white mb-2" style="font-size:2rem;font-weight:600;">
            Construimos el menú ideal para tu evento
        </h2>
        <p style="color:rgba(234,168,255,.5);font-size:.85rem;margin-bottom:2rem;max-width:480px;margin-left:auto;margin-right:auto;">
            Nuestros chefs personalizan cada propuesta gastronómica según el tipo de evento, número de invitados y presupuesto.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="cotizacion.php" class="btn-oro">
                <i class="ti ti-calendar-event"></i> Cotizar menú
            </a>
            <a href="https://wa.me/573000000000" target="_blank"
               style="border:1.5px solid rgba(234,168,255,.3);color:#EAA8FF;border-radius:8px;padding:10px 24px;
               font-size:.8rem;letter-spacing:1.5px;text-decoration:none;display:inline-flex;align-items:center;gap:7px;
               transition:background .2s;"
               onmouseover="this.style.background = 'rgba(139,53,200,.2)'"
               onmouseout="this.style.background = 'transparent'">
                <i class="ti ti-brand-whatsapp"></i> Consultar por WhatsApp
            </a>
        </div>
    </div>
</section>

<style>
    .section-card img {
        transition: opacity .3s, transform .4s;
    }
    .section-card:hover img {
        opacity: 1;
        transform: scale(1.04);
    }
</style>

<?php require 'Footer.php'; ?>