<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión - Venustiano Carranza</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.min.css" />
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <h1>Subdirección de Unidades Habitacionales - Venustiano Carranza</h1>
            
            <?php if (isset($_SESSION['usuario'])): ?>
                <nav class="main-nav">
                    <ul>
                        <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Mapa</a></li>
                        <li><a href="problematicas.php" <?php echo basename($_SERVER['PHP_SELF']) == 'problematicas.php' ? 'class="active"' : ''; ?>>Problemáticas</a></li>
                        <li><a href="archivo.php" <?php echo basename($_SERVER['PHP_SELF']) == 'archivo.php' ? 'class="active"' : ''; ?>>Archivo</a></li>
                    </ul>
                </nav>
                
                <div class="user-info">
                    <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
                    <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </header>
    
    <main class="main-content">