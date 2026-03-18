<!DOCTYPE html>
<html lang="es" data-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="language" content="es" />
    <title>Project Landing · Coming Soon</title>
    <meta name="description" content="Landing page estática y reutilizable para proyectos en desarrollo." />
    <meta name="author" content="Project Landing Template" />
    <meta name="robots" content="index, follow" />

    <!-- Favicon -->
    <link rel="icon" href="/img/logo.png" type="image/png" />
    <!-- Open Graph -->
    <meta property="og:title" content="Project Landing · Coming Soon" />
    <meta property="og:description" content="Proyecto en desarrollo. Vuelve pronto." />
    <meta property="og:image" content="/img/preview.png" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="es_ES" />
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Project Landing · Coming Soon" />
    <meta name="twitter:description" content="Proyecto en desarrollo. Vuelve pronto." />
    <meta name="twitter:image" content="/img/preview.png" />

    <!-- Styles -->
    <link rel="stylesheet" href="styles.css" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&display=swap"
        rel="stylesheet" />
</head>

<body>
    <!-- Theme toggle -->
    <button class="theme-toggle" aria-label="Cambiar tema">🌙</button>
    <div class="layout">
        <main class="card hero-card">
            <form class="card-content hero-content" method="POST" action="save.php">
                <img class="hero-logo" src="/img/logo.png" alt="Project logo" />

                <h1 class="hero-name">Deja tu Opinión</h1>

                <input type="text" name="client_name" placeholder="Tu nombre" required>
                <input type="text" name="client_position" placeholder="Tu cargo" required>
                <input type="text" name="client_company" placeholder="Tu empresa" required>

                <textarea name="testimonial_text" placeholder="Escribe tu experiencia..." required></textarea>

                <select name="rating">
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="1">⭐</option>
                </select>

                <button class="btn" type="submit">Enviar</button>
            </form>
        </main>
        <footer class="page-footer">
            &copy; 2024–<span id="year"></span> Alb3rtsonTL
        </footer>
    </div>

    <script src="/scripts.js"></script>
</body>

</html>