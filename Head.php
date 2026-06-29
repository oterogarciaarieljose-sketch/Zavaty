<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Zavaty Recepciones y Eventos. Catering, logística, decoración y organización de eventos sociales y empresariales en Colombia.">
    <meta name="author" content="Zavaty Recepciones">

    <title>Zavaty Recepciones · <?= ucfirst($pagina ?? 'Inicio') ?></title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Tabler Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/tabler-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;700&display=swap"
          rel="stylesheet">

    <style>

        /* ==========================
           VARIABLES GLOBALES
        ========================== */

        :root{
            --espresso:#1a0a2e;
            --violeta:#8B35C8;
            --violeta-light:#EAA8FF;
            --oro:#C8973A;
            --oro-dark:#b0842e;
            --oro-light:rgba(200,151,58,.12);
            --marfil:#FFF8F0;
            --gris:#F5F0FA;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            font-family:'DM Sans',sans-serif;
            background:#faf7ff;
            color:#2a1a3e;
            font-size:.95rem;
            line-height:1.6;
            overflow-x:hidden;
        }

        .font-display{
            font-family:'Cormorant Garamond',serif;
        }

        /* ==========================
           TITULOS
        ========================== */

        h1,h2,h3,h4,h5{
            font-family:'Cormorant Garamond',serif;
            font-weight:600;
        }

        .eyebrow{
            font-size:.70rem;
            letter-spacing:3px;
            text-transform:uppercase;
            color:var(--violeta);
            font-weight:600;
        }

        /* ==========================
           CHIPS
        ========================== */

        .chip{
            display:inline-flex;
            align-items:center;
            padding:6px 15px;
            border-radius:30px;
            font-size:.75rem;
            border:1px solid rgba(139,53,200,.25);
            color:#5a3a7e;
            background:#fff;
            text-decoration:none;
            transition:.25s ease;
        }

        .chip:hover{
            background:rgba(139,53,200,.08);
            color:var(--violeta);
        }

        .chip.active{
            background:var(--violeta);
            color:#fff;
            border-color:var(--violeta);
        }

        /* ==========================
           TARJETAS
        ========================== */

        .section-card{
            background:#fff;
            border-radius:16px;
            border:1px solid rgba(139,53,200,.10);
            transition:.3s ease;
        }

        .section-card:hover{
            transform:translateY(-4px);
            box-shadow:0 12px 30px rgba(139,53,200,.12);
        }

        /* ==========================
           BOTONES
        ========================== */

        .btn-oro{
            background:var(--oro);
            color:white;
            border:none;
            border-radius:8px;
            padding:12px 24px;
            font-size:.85rem;
            letter-spacing:1px;
            display:inline-flex;
            align-items:center;
            gap:8px;
            text-decoration:none;
            transition:.3s ease;
        }

        .btn-oro:hover{
            background:var(--oro-dark);
            color:white;
            transform:translateY(-2px);
        }

        /* ==========================
           UTILIDADES
        ========================== */

        .bg-espresso{
            background:var(--espresso);
        }

        .text-oro{
            color:var(--oro)!important;
        }

        .text-violeta{
            color:var(--violeta)!important;
        }

        /* ==========================
           WHATSAPP FLOTANTE
        ========================== */

        .whatsapp-float{
            position:fixed;
            width:65px;
            height:65px;
            bottom:25px;
            right:25px;
            border-radius:50%;
            background:#25D366;
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:34px;
            text-decoration:none;
            box-shadow:0 5px 18px rgba(0,0,0,.25);
            z-index:9999;
            transition:.3s ease;
            animation:pulse 2s infinite;
        }

        .whatsapp-float:hover{
            color:white;
            transform:scale(1.12);
        }

        @keyframes pulse{
            0%{
                box-shadow:0 0 0 0 rgba(37,211,102,.6);
            }
            70%{
                box-shadow:0 0 0 18px rgba(37,211,102,0);
            }
            100%{
                box-shadow:0 0 0 0 rgba(37,211,102,0);
            }
        }

        /* ==========================
           RESPONSIVE
        ========================== */

        @media(max-width:768px){

            body{
                font-size:.9rem;
            }

            .whatsapp-float{
                width:58px;
                height:58px;
                font-size:30px;
                right:15px;
                bottom:15px;
            }

            h1{
                font-size:2rem;
            }
        }

    </style>

</head>
<body>