<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    // Mostrar formulario de login/registro
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $usuario = $_POST['usuario'] ?? '';
        $password = $_POST['password'] ?? '';
        $accion = $_POST['accion'] ?? '';
        
        $usuarios_predefinidos = [
            'mirnaQR' => 'elbebe',
            'lider' => 'JCLider',
            'anthony' => 'aline',
            'grecia' => 'pame27'
        ];
        
        if (isset($usuarios_predefinidos[$usuario]) && $usuarios_predefinidos[$usuario] === $password) {
            $_SESSION['usuario'] = $usuario;
            header('Location: index.php');
            exit;
        } else {
            $error = "Usuario o clave incorrectos";
        }
    }
    
    include_once 'extend/header.php';
    ?>
    
    <div class="login-container">
        <h2>Acceso al Sistema</h2>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="form-group">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            
            <div class="form-group">
                <label for="password">Clave:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-buttons">
                <button type="submit" name="accion" value="login">Iniciar Sesión</button>
            </div>
        </form>
    </div>
    
    <?php
    include_once 'extend/footer.php';
    exit;
}

// Usuario logueado - mostrar mapa
include_once 'extend/header.php';
?>

<div class="mapa-container">
    <div class="control-buttons">
        <button id="btn-territorial-01" class="control-btn territorial-btn" style="background-color: #dc3545; color: white;">
            ⭐ Territorial 01 - Morelos
        </button>
        <button id="btn-territorial-02" class="control-btn territorial-btn" style="background-color: #007bff; color: white;">
            ⭐ Territorial 02 - Balbuena
        </button>
        <button id="btn-territorial-03" class="control-btn territorial-btn" style="background-color: #28a745; color: white;">
            ⭐ Territorial 03 - Moctezuma
        </button>
        <button id="btn-territorial-04" class="control-btn territorial-btn" style="background-color: #ffc107; color: black;">
            ⭐ Territorial 04 - Arenal
        </button>
        <button id="btn-territorial-05" class="control-btn territorial-btn" style="background-color: #17a2b8; color: white;">
            ⭐ Territorial 05 - 7 de Julio
        </button>
        <button id="btn-todas" class="control-btn" style="background-color: #6c757d; color: white;">
            Ver Todas las Colonias
        </button>
    </div>
    
    <div class="mapa-wrapper">
        <div id="map"></div>
    </div>
</div>

<style>
.mapa-container {
    padding: 20px;
}

.control-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    justify-content: center;
}

.mapa-wrapper {
    height: 700px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    border: 3px solid #28a745;
}

.control-btn {
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: transform 0.2s;
}

.control-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

#map {
    height: 100%;
    width: 100%;
}

@media (max-width: 768px) {
    .control-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .mapa-wrapper {
        height: 500px;
    }
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.min.js"></script>

<script>
// Inicializar mapa centrado en Venustiano Carranza con límites restringidos
var map = L.map('map', {
    center: [19.4326, -99.1200],
    zoom: 13,
    minZoom: 12,
    maxZoom: 16,
    maxBounds: [
        [19.400, -99.160], // Southwest corner
        [19.465, -99.080]  // Northeast corner
    ],
    maxBoundsViscosity: 1.0
});

// Agregar capa base de OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Agregar polígono de límites de Venustiano Carranza
var venustianoCarranzaBounds = L.polygon([
    [19.401, -99.155],
    [19.405, -99.145],
    [19.420, -99.140],
    [19.435, -99.135],
    [19.450, -99.125],
    [19.460, -99.115],
    [19.465, -99.100],
    [19.462, -99.085],
    [19.455, -99.082],
    [19.445, -99.080],
    [19.430, -99.085],
    [19.420, -99.090],
    [19.410, -99.095],
    [19.405, -99.105],
    [19.402, -99.120],
    [19.401, -99.135],
    [19.401, -99.155]
], {
    color: '#28a745',
    weight: 4,
    opacity: 1,
    fillColor: '#28a745',
    fillOpacity: 0.1
}).addTo(map).bindPopup('<b>Alcaldía Venustiano Carranza</b><br>Ciudad de México');

// Ajustar vista a los límites de la alcaldía
map.fitBounds(venustianoCarranzaBounds.getBounds(), {padding: [20, 20]});

// Datos de colonias organizados por territorial según el mapa
var territorialesData = {
    "01": {
        name: "Territorial 01 - Morelos",
        color: "#dc3545",
        colonias: [
            {name: "01 - Tránsito", lat: 19.4250, lng: -99.1300},
            {name: "02 - Felipe Ángeles", lat: 19.4280, lng: -99.1350},
            {name: "03 - Ampliación Michoacana", lat: 19.4320, lng: -99.1380},
            {name: "04 - Michoacana", lat: 19.4300, lng: -99.1400},
            {name: "05 - Nicolás Bravo", lat: 19.4350, lng: -99.1420},
            {name: "06 - Morelos", lat: 19.4380, lng: -99.1450},
            {name: "07 - 10 de Mayo", lat: 19.4400, lng: -99.1380},
            {name: "08 - 7 de Julio", lat: 19.4420, lng: -99.1350},
            {name: "09 - Caracol", lat: 19.4450, lng: -99.1320},
            {name: "10 - Aviación Civil", lat: 19.4480, lng: -99.1300},
            {name: "11 - Centro II", lat: 19.4500, lng: -99.1280},
            {name: "12 - Ampliación Caracol", lat: 19.4520, lng: -99.1250},
            {name: "13 - Emilio Carranza", lat: 19.4550, lng: -99.1230},
            {name: "14 - Ex-Ejido San Francisco Culhuacán", lat: 19.4580, lng: -99.1200},
            {name: "15 - Pensil Norte", lat: 19.4600, lng: -99.1180},
            {name: "16 - Penitenciaría", lat: 19.4620, lng: -99.1160},
            {name: "17 - Progresista", lat: 19.4640, lng: -99.1140},
            {name: "18 - Ampliación Progresista", lat: 19.4660, lng: -99.1120},
            {name: "19 - Peñón de los Baños", lat: 19.4100, lng: -99.1100},
            {name: "20 - Valle Gómez", lat: 19.4680, lng: -99.1100},
            {name: "21 - Ampliación Valle Gómez", lat: 19.4700, lng: -99.1080},
            {name: "22 - Ampliación Caracol", lat: 19.4720, lng: -99.1060}
        ]
    },
    "02": {
        name: "Territorial 02 - Balbuena",
        color: "#007bff",
        colonias: [
            {name: "01 - Jardín Balbuena", lat: 19.4220, lng: -99.1050},
            {name: "02 - Federal", lat: 19.4200, lng: -99.1080},
            {name: "03 - 20 de Noviembre", lat: 19.4180, lng: -99.1110},
            {name: "04 - Aviación Civil", lat: 19.4160, lng: -99.1140},
            {name: "05 - Ignacio Zaragoza", lat: 19.4140, lng: -99.1170},
            {name: "06 - Industrial Puerto Aéreo (Frec.)", lat: 19.4120, lng: -99.1200},
            {name: "07 - Puebla", lat: 19.4100, lng: -99.1230},
            {name: "08 - Plan de Iguala", lat: 19.4080, lng: -99.1260},
            {name: "09 - Aeronáutica Militar (Hect.)", lat: 19.4180, lng: -99.1020},
            {name: "10 - Aviación Civil (Hect.)", lat: 19.4060, lng: -99.1290},
            {name: "11 - Ampliación Aviación Civil (Hect.)", lat: 19.4040, lng: -99.1320}
        ]
    },
    "03": {
        name: "Territorial 03 - Moctezuma",
        color: "#28a745",
        colonias: [
            {name: "01 - 20 de Noviembre", lat: 19.4360, lng: -99.1180},
            {name: "02 - Aquiles Serdán", lat: 19.4340, lng: -99.1160},
            {name: "03 - Cuchilla Pantitlán", lat: 19.4320, lng: -99.1140},
            {name: "04 - Janitzio", lat: 19.4300, lng: -99.1120},
            {name: "05 - Revolución", lat: 19.4280, lng: -99.1100},
            {name: "06 - Moctezuma 1a Sección", lat: 19.4280, lng: -99.1180},
            {name: "07 - Moctezuma 2a Sección", lat: 19.4260, lng: -99.1150},
            {name: "08 - Peñón de los Baños", lat: 19.4240, lng: -99.1080},
            {name: "09 - Vicente Villada (Aéreo)", lat: 19.4220, lng: -99.1060},
            {name: "10 - Revolución IMSS", lat: 19.4200, lng: -99.1040},
            {name: "11 - Pabellón de las Artes", lat: 19.4180, lng: -99.1020},
            {name: "12 - El Arenal 1a Sección", lat: 19.4160, lng: -99.1000},
            {name: "13 - El Arenal 2a Sección", lat: 19.4140, lng: -99.0980},
            {name: "14 - El Arenal 3a Sección", lat: 19.4120, lng: -99.0960},
            {name: "15 - El Arenal 4a Sección", lat: 19.4100, lng: -99.0940},
            {name: "16 - Moctezuma 2a Sección II", lat: 19.4080, lng: -99.0920},
            {name: "17 - Moctezuma 2a Sección III", lat: 19.4060, lng: -99.0900},
            {name: "18 - Moctezuma 2a Sección IV", lat: 19.4040, lng: -99.0880},
            {name: "19 - Venustiano Carranza (Aéreo)", lat: 19.4020, lng: -99.0860}
        ]
    },
    "04": {
        name: "Territorial 04 - Arenal",
        color: "#ffc107",
        colonias: [
            {name: "01 - Palma", lat: 19.4500, lng: -99.1400},
            {name: "02 - El Vigía", lat: 19.4480, lng: -99.1380},
            {name: "03 - El Arenal 1a Sección", lat: 19.4460, lng: -99.1360},
            {name: "04 - El Arenal 2a Sección", lat: 19.4440, lng: -99.1340},
            {name: "05 - El Arenal 3a Sección", lat: 19.4420, lng: -99.1320},
            {name: "06 - El Arenal 4a Sección", lat: 19.4400, lng: -99.1300},
            {name: "07 - Pantitlán", lat: 19.4380, lng: -99.1280},
            {name: "08 - Cuchilla Pantitlán", lat: 19.4360, lng: -99.1260},
            {name: "09 - Caracol (Ampl.)", lat: 19.4340, lng: -99.1240},
            {name: "10 - Janitzio", lat: 19.4320, lng: -99.1220},
            {name: "11 - Revolución", lat: 19.4300, lng: -99.1200},
            {name: "12 - Peñón de los Baños (Ampl.)", lat: 19.4280, lng: -99.1180}
        ]
    },
    "05": {
        name: "Territorial 05 - 7 de Julio",
        color: "#17a2b8",
        colonias: [
            {name: "01 - 7 de Julio", lat: 19.4600, lng: -99.1500},
            {name: "02 - El Mirador", lat: 19.4580, lng: -99.1480},
            {name: "03 - La Magdalena Mixiuhca", lat: 19.4560, lng: -99.1460},
            {name: "04 - Ampliación La Magdalena", lat: 19.4540, lng: -99.1440},
            {name: "05 - Santa Cruz Atlampa", lat: 19.4520, lng: -99.1420},
            {name: "06 - San Andrés Tomatlán", lat: 19.4500, lng: -99.1400},
            {name: "07 - El Parque", lat: 19.4480, lng: -99.1380},
            {name: "08 - Ampliación El Parque", lat: 19.4460, lng: -99.1360},
            {name: "09 - Ampliación Simón Bolívar", lat: 19.4440, lng: -99.1340},
            {name: "10 - Simón Bolívar", lat: 19.4420, lng: -99.1320},
            {name: "11 - Felipe Ángeles (Hect.)", lat: 19.4400, lng: -99.1300},
            {name: "12 - Zaragoza", lat: 19.4380, lng: -99.1280},
            {name: "13 - Ampliación Zaragoza", lat: 19.4360, lng: -99.1260},
            {name: "14 - Esperanza", lat: 19.4340, lng: -99.1240},
            {name: "15 - Romero Rubio", lat: 19.4320, lng: -99.1220},
            {name: "16 - Peñón de los Baños", lat: 19.4300, lng: -99.1200},
            {name: "17 - Santa Cruz Aviación", lat: 19.4280, lng: -99.1180},
            {name: "18 - Ampliación Santa Cruz", lat: 19.4260, lng: -99.1160}
        ]
    }
};

var currentMarkers = [];
var currentCircles = [];

function clearMap() {
    currentMarkers.forEach(marker => map.removeLayer(marker));
    currentCircles.forEach(circle => map.removeLayer(circle));
    currentMarkers = [];
    currentCircles = [];
}

function showTerritorial(territorialId) {
    clearMap();
    const territorial = territorialesData[territorialId];
    
    if (!territorial) return;
    
    territorial.colonias.forEach(function(colonia) {
        // Crear marcador con color del territorial
        var marker = L.marker([colonia.lat, colonia.lng])
            .addTo(map)
            .bindPopup(`<b>${colonia.name}</b><br><i>${territorial.name}</i>`);
        currentMarkers.push(marker);
        
        // Crear círculo de color para identificar el territorial
        var circle = L.circle([colonia.lat, colonia.lng], {
            color: territorial.color,
            fillColor: territorial.color,
            fillOpacity: 0.3,
            radius: 200
        }).addTo(map);
        currentCircles.push(circle);
    });
}

function showTodasLasColonias() {
    clearMap();
    
    Object.keys(territorialesData).forEach(territorialId => {
        const territorial = territorialesData[territorialId];
        
        territorial.colonias.forEach(function(colonia) {
            var marker = L.marker([colonia.lat, colonia.lng])
                .addTo(map)
                .bindPopup(`<b>${colonia.name}</b><br><i>${territorial.name}</i>`);
            currentMarkers.push(marker);
            
            var circle = L.circle([colonia.lat, colonia.lng], {
                color: territorial.color,
                fillColor: territorial.color,
                fillOpacity: 0.2,
                radius: 150
            }).addTo(map);
            currentCircles.push(circle);
        });
    });
}

// Event listeners para los botones
document.getElementById('btn-territorial-01').addEventListener('click', () => showTerritorial('01'));
document.getElementById('btn-territorial-02').addEventListener('click', () => showTerritorial('02'));
document.getElementById('btn-territorial-03').addEventListener('click', () => showTerritorial('03'));
document.getElementById('btn-territorial-04').addEventListener('click', () => showTerritorial('04'));
document.getElementById('btn-territorial-05').addEventListener('click', () => showTerritorial('05'));
document.getElementById('btn-todas').addEventListener('click', showTodasLasColonias);

// Mostrar todas las colonias por defecto
showTodasLasColonias();
</script>

<?php include_once 'extend/footer.php'; ?>