<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $problematicas = [];
    if (file_exists('problematicas.json')) {
        $problematicas = json_decode(file_get_contents('problematicas.json'), true);
    }
    
    if (isset($_POST['accion'])) {
        $accion = $_POST['accion'];
        
        if ($accion == 'agregar') {
            // Configurar zona horaria de Ciudad de México para el registro
            date_default_timezone_set('America/Mexico_City');
            $nueva = [
                'id' => uniqid(),
                'titulo' => $_POST['titulo'],
                'descripcion' => $_POST['descripcion'],
                'ubicacion' => $_POST['ubicacion'],
                'estado' => 'pendiente',
                'fecha' => date('d/m/Y H:i:s'),
                'usuario' => $_SESSION['usuario']
            ];
            $problematicas[] = $nueva;
        } elseif ($accion == 'editar') {
            $id = $_POST['id'];
            foreach ($problematicas as &$problema) {
                if ($problema['id'] == $id) {
                    $problema['titulo'] = $_POST['titulo'];
                    $problema['descripcion'] = $_POST['descripcion'];
                    $problema['ubicacion'] = $_POST['ubicacion'];
                    $problema['estado'] = $_POST['estado'];
                    break;
                }
            }
        } elseif ($accion == 'eliminar') {
            $id = $_POST['id'];
            $problematicas = array_filter($problematicas, function($p) use ($id) {
                return $p['id'] != $id;
            });
            $problematicas = array_values($problematicas);
        }
        
        file_put_contents('problematicas.json', json_encode($problematicas, JSON_PRETTY_PRINT));
        header('Location: problematicas.php');
        exit;
    }
}

// Cargar problemáticas existentes
$problematicas = [];
if (file_exists('problematicas.json')) {
    $problematicas = json_decode(file_get_contents('problematicas.json'), true);
}

// Obtener la hora actual de la Ciudad de México
date_default_timezone_set('America/Mexico_City');
$horaActual = date('H:i:s');
$fechaActual = date('d/m/Y');
$diaSemana = date('l');

// Traducir día de la semana al español
$diasEspanol = [
    'Monday' => 'Lunes',
    'Tuesday' => 'Martes', 
    'Wednesday' => 'Miércoles',
    'Thursday' => 'Jueves',
    'Friday' => 'Viernes',
    'Saturday' => 'Sábado',
    'Sunday' => 'Domingo'
];

$diaEspanol = $diasEspanol[$diaSemana];

include_once 'extend/header.php';
?>

<div class="problematicas-container">
    <!-- Sección del reloj de Ciudad de México -->
    <div class="horario-cdmx">
        <div class="reloj-container">
            <h3>🕒 Horario Ciudad de México</h3>
            <div class="reloj-display">
                <div class="fecha-info">
                    <span class="dia"><?php echo $diaEspanol; ?></span>
                    <span class="fecha"><?php echo $fechaActual; ?></span>
                </div>
                <div class="hora-digital" id="horaDigital">
                    <?php echo $horaActual; ?>
                </div>
                <small class="zona-horaria">Zona Horaria: GMT-6 (CST)</small>
            </div>
        </div>
    </div>

    <h2>Gestión de Problemáticas</h2>
    
    <!-- Formulario para agregar nueva problemática -->
    <div class="form-section">
        <h3>Registrar Nueva Problemática</h3>
        <form method="POST" class="problema-form">
            <input type="hidden" name="accion" value="agregar">
            
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="ubicacion">Ubicación:</label>
                <input type="text" id="ubicacion" name="ubicacion" placeholder="Ej: Colonia Doctores, Calle X" required>
            </div>
            
            <button type="submit" class="btn-primary">Registrar Problemática</button>
        </form>
    </div>
    
    <!-- Lista de problemáticas existentes -->
    <div class="problemas-list">
        <h3>Problemáticas Registradas</h3>
        
        <?php if (empty($problematicas)): ?>
            <p class="no-problems">No hay problemáticas registradas.</p>
        <?php else: ?>
            <?php foreach ($problematicas as $problema): ?>
                <div class="problema-item <?php echo $problema['estado']; ?>">
                    <div class="problema-header">
                        <h4><?php echo htmlspecialchars($problema['titulo']); ?></h4>
                        <span class="estado estado-<?php echo $problema['estado']; ?>">
                            <?php echo ucfirst($problema['estado']); ?>
                        </span>
                    </div>
                    
                    <div class="problema-content">
                        <p><strong>Descripción:</strong> <?php echo htmlspecialchars($problema['descripcion']); ?></p>
                        <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($problema['ubicacion']); ?></p>
                        <p><strong>Fecha de registro:</strong> <?php echo $problema['fecha']; ?></p>
                        <p><strong>Registrado por:</strong> <?php echo htmlspecialchars($problema['usuario']); ?></p>
                    </div>
                    
                    <div class="problema-actions">
                        <button onclick="editarProblema('<?php echo $problema['id']; ?>')" class="btn-edit">Editar</button>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar esta problemática?')">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?php echo $problema['id']; ?>">
                            <button type="submit" class="btn-delete">Eliminar</button>
                        </form>
                    </div>
                    
                    <!-- Formulario de edición (oculto por defecto) -->
                    <div id="edit-form-<?php echo $problema['id']; ?>" class="edit-form" style="display: none;">
                        <h4>Editar Problemática</h4>
                        <form method="POST">
                            <input type="hidden" name="accion" value="editar">
                            <input type="hidden" name="id" value="<?php echo $problema['id']; ?>">
                            
                            <div class="form-group">
                                <label>Título:</label>
                                <input type="text" name="titulo" value="<?php echo htmlspecialchars($problema['titulo']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Descripción:</label>
                                <textarea name="descripcion" rows="3" required><?php echo htmlspecialchars($problema['descripcion']); ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Ubicación:</label>
                                <input type="text" name="ubicacion" value="<?php echo htmlspecialchars($problema['ubicacion']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Estado:</label>
                                <select name="estado">
                                    <option value="pendiente" <?php echo $problema['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                    <option value="en_proceso" <?php echo $problema['estado'] == 'en_proceso' ? 'selected' : ''; ?>>En Proceso</option>
                                    <option value="finalizada" <?php echo $problema['estado'] == 'finalizada' ? 'selected' : ''; ?>>Finalizada</option>
                                </select>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn-primary">Guardar Cambios</button>
                                <button type="button" onclick="cancelarEdicion('<?php echo $problema['id']; ?>')" class="btn-cancel">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
/* Estilos para el reloj de CDMX */
.horario-cdmx {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    color: white;
}

.reloj-container {
    text-align: center;
}

.reloj-container h3 {
    margin: 0 0 15px 0;
    font-size: 1.4em;
    font-weight: 600;
}

.reloj-display {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.fecha-info {
    display: flex;
    gap: 20px;
    font-size: 1.1em;
    margin-bottom: 10px;
}

.dia {
    font-weight: bold;
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 20px;
}

.fecha {
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 20px;
}

.hora-digital {
    font-size: 3em;
    font-weight: bold;
    font-family: 'Courier New', monospace;
    background: rgba(255,255,255,0.1);
    padding: 10px 30px;
    border-radius: 10px;
    border: 2px solid rgba(255,255,255,0.3);
    text-shadow: 0 0 10px rgba(255,255,255,0.5);
}

.zona-horaria {
    opacity: 0.8;
    font-size: 0.9em;
    margin-top: 10px;
}

/* Animación para el reloj */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.hora-digital.tick {
    animation: pulse 0.3s ease-in-out;
}

/* Responsive */
@media (max-width: 768px) {
    .horario-cdmx {
        margin: 10px;
        padding: 15px;
    }
    
    .hora-digital {
        font-size: 2.2em;
        padding: 8px 20px;
    }
    
    .fecha-info {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<script>
// Función para actualizar el reloj en tiempo real
function actualizarReloj() {
    const ahora = new Date();
    
    // Configurar para zona horaria de Ciudad de México
    const opciones = {
        timeZone: 'America/Mexico_City',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit', 
        second: '2-digit'
    };
    
    const horaFormateada = ahora.toLocaleTimeString('es-MX', opciones);
    
    // Actualizar reloj principal
    const relojElement = document.getElementById('horaDigital');
    if (relojElement) {
        relojElement.textContent = horaFormateada;
        
        // Añadir efecto de pulso cada segundo
        relojElement.classList.add('tick');
        setTimeout(() => {
            relojElement.classList.remove('tick');
        }, 300);
    }
    
    // Actualizar hora actual en cada problemática
    const horasActuales = document.querySelectorAll('.hora-actual');
    horasActuales.forEach(hora => {
        hora.textContent = horaFormateada;
    });
}

// Actualizar el reloj cada segundo
setInterval(actualizarReloj, 1000);

// Inicializar el reloj al cargar la página
document.addEventListener('DOMContentLoaded', actualizarReloj);

function editarProblema(id) {
    var editForm = document.getElementById('edit-form-' + id);
    editForm.style.display = editForm.style.display === 'none' ? 'block' : 'none';
}

function cancelarEdicion(id) {
    document.getElementById('edit-form-' + id).style.display = 'none';
}
</script>

<?php include_once 'extend/footer.php'; ?>