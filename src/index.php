<?php
$allowedStatus = ['success', 'error'];

$status = $_GET['status'] ?? null;

// Validar status
if (!in_array($status, $allowedStatus)) {
    $status = null;
}

// Mensaje por defecto
$message = "Tu opinión importa 💬";

// Cambiar mensaje según estado válido
if ($status === "success") {
    $message = "Opinión enviada correctamente ✅";
} elseif ($status === "error") {
    $message = "Error al enviar ❌";
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="language" content="es" />

    <title>DevOps-Practice 07 · Web App con Docker</title>

    <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>" />
    <meta name="keywords" content="formulario, opiniones, php, mysql, docker, web app">
    <meta name="author" content="Albertson Terrero López" />
    <meta name="robots" content="index, follow" />

    <!-- Favicon -->
    <link rel="icon" href="/assets/img/logo.png" type="image/png" />

    <!-- Open Graph -->
    <meta property="og:title" content="DevOps-Practica 07 · Web App Dockerizada" />
    <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>" />
    <meta property="og:image" content="/assets/img/preview.png" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="es_ES" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="DevOps-Practica 07 · Web App Dockerizada" />
    <meta name="twitter:description" content="<?= htmlspecialchars($metaDescription) ?>" />
    <meta name="twitter:image" content="/assets/img/preview.png" />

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

    <main class="card">
        <div class="card-inner"></div>

        <div class="card-content">

            <!-- BADGE ALERT -->
            <?php if ($status): ?>
                <span class="badge alert <?= htmlspecialchars($status ?? '') ?>">
                    <span class="status-dot"></span>
                    <?= htmlspecialchars($message ?? '') ?>
                </span>
            <?php else: ?>
                <span class="badge">
                    <span class="status-dot"></span>
                    Tu testimonio nos importa 💬
                </span>
            <?php endif; ?>
            
            <h1 class="hero-name">Deja tu Opinión</h1>

            <!-- FORM -->
            <form method="POST" action="save.php">

                <input type="text" name="client_name" placeholder="Tu nombre" required>
                <input type="text" name="client_position" placeholder="Tu cargo" required>
                <input type="text" name="client_company" placeholder="Tu empresa" required>

                <textarea name="testimonial_text" placeholder="Tu experiencia..." required></textarea>

                <select name="rating">
                    <option value="5">(Excelente) ⭐⭐⭐⭐⭐</option>
                    <option value="4">(Muy bueno) ⭐⭐⭐⭐</option>
                    <option value="3">(Bueno) ⭐⭐⭐</option>
                    <option value="2">(Regular)⭐⭐</option>
                    <option value="1">(Se puede mejorar) ⭐</option>
                </select>

                <button class="primary">Enviar</button>

            </form>

        </div>
    </main>
    <footer class="page-footer">
        &copy; <span id="year"></span> Alb3rtsonTL
    </footer>

    <script src="scripts.js"></script>
</body>

</html>