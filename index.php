<?php
session_start();

// Controlla se l'utente è autenticato
if (!isset($_SESSION['current_user_identity']) || empty($_SESSION['current_user_identity'])) {
    // Reindirizza alla pagina di login
    header('Location: /login.php');
    exit();
}

$autotag = isset($_POST['autotag']) ? $_POST['autotag'] : '';
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAD Ponteggi Pro - Editor 3D</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/TransformControls.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/exporters/STLExporter.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/exporters/OBJExporter.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/exporters/GLTFExporter.js"></script> -->

    <!-- PAKO - COMPRESSIONE DATI -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pako/2.1.0/pako.min.js"></script>

    <link rel="stylesheet" href="cad_editor.css">
</head>
<body>
    <div id="header">
        <div class="logo">
            <div class="logo-icon">🏗️</div>
            <h1>CAD Ponteggi Pro - <?= htmlspecialchars($autotag) ?></h1>
        </div>
        <div style="display: flex; gap: 12px;">
            <button class="btn-primary" onclick="app.saveProject()">💾 Salva Progetto</button>
            <button class="btn-primary" onclick="app.saveProject_to_file()">💾 Salva Progetto su File</button>
            <button class="btn-primary" onclick="app.exportToSTL()">📤 Esporta STL</button>
            <button class="btn-primary" onclick="app.exportToOBJ()">📤 Esporta OBJ (+MTL per colori)</button>
            <!-- <button class="btn-primary" onclick="app.exportToGLB()">📤 Esporta GLB (COLORI)</button> -->
            <button class="btn-primary" onclick="document.getElementById('fileInput').click()">📂 Carica</button>
            <input type="file" id="fileInput" style="display:none" accept=".json" onchange="app.loadProjectFromFile(event)">
        </div>
    </div>
    
    <div id="toolbar">
        <div class="toolbar-section">
            <span class="toolbar-label">📐 Viste Camera</span>
                <button class="view-btn active" onclick="app.setView('perspective')">
                    🎬 Prospettiva
                </button>
                <button class="view-btn" onclick="app.setView('top')">
                    🗺️ Dall'Alto
                </button>
                <button class="view-btn" onclick="app.setView('front')">
                    👁️ Frontale
                </button>
                <button class="view-btn" onclick="app.setView('back')">
                    👁️ Retro
                </button>
                <button class="view-btn" onclick="app.setView('left')">
                    ◀️ Sinistra
                </button>
                <button class="view-btn" onclick="app.setView('right')">
                    ▶️ Destra
                </button>
        </div>
        
        <div class="toolbar-section">
            <span class="toolbar-label">Modifica:</span>
            <button id="deleteBtn" onclick="app.deleteSelected()" disabled class="btn-danger">
                🗑️ Elimina
            </button>
            <button id="duplicateBtn" onclick="app.duplicateSelected()" disabled>
                📋 Duplica
            </button>
        </div>
        
        <div class="toolbar-section">
            <span class="toolbar-label">Strumenti:</span>
            <button id="snapBtn" class="active" onclick="app.toggleSnap()">
                🧲 Snap
            </button>
            <button id="snapToObjectBtn" class="active" onclick="app.toggleSnapToObject()">
                🔗 Snap Oggetti
            </button>
        </div>
        
        <div class="toolbar-section">
            <span class="toolbar-label">Livello<br>di partenza:</span>
            <button onclick="app.changeLevel(-1)">⬇️</button>
            <span id="currentLevel" style="color: #f59e0b; font-weight: 700; padding: 5px 12px;">0 (0.0m)</span>
            <button onclick="app.changeLevel(1)">⬆️</button>
        </div>
    </div>
    
    <div id="main-container">
        <div id="components-panel">
            <div class="panel-title">📦 Libreria Componenti</div>
            
            <div class="component-category">
                <div class="category-title">Strutture Base</div>
                <div class="component-item-dropdown">
                    <div class="component-name">🔦 Struttura</div>
                    <div class="custom-dropdown" id="structureDropdown">
                        <div class="dropdown-trigger">
                            <span id="dropdownText">Seleziona dimensione...</span>
                            <span class="dropdown-arrow">▼</span>
                        </div>
                        <div class="dropdown-menu">
                            <div class="dropdown-option" data-value="2,3,2">
                                <span class="dropdown-icon">📐</span>
                                <div class="dropdown-text">
                                    <div class="dropdown-option-title">Standard</div>
                                    <div class="dropdown-option-size">Dimensioni: 2×3×2 metri</div>
                                </div>
                            </div>
                            <div class="dropdown-option" data-value="3,4,3">
                                <span class="dropdown-icon">📐</span>
                                <div class="dropdown-text">
                                    <div class="dropdown-option-title">Media</div>
                                    <div class="dropdown-option-size">Dimensioni: 3×4×3 metri</div>
                                </div>
                            </div>
                            <div class="dropdown-option" data-value="4,5,4">
                                <span class="dropdown-icon">📐</span>
                                <div class="dropdown-text">
                                    <div class="dropdown-option-title">Grande</div>
                                    <div class="dropdown-option-size">Dimensioni: 4×5×4 metri</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="component-item-dropdown">
                <div class="component-name">📏 Montante</div>
                <div style="display: flex; flex-direction: column; align-items: center;">
                    <button id="poleInsertBtn" style="width: -webkit-fill-available;" onclick="app.togglePoleInsertMode()">
                        🔧 Modalità inserimento Montanti
                    </button>
                    <span id="poleInsertStatus" style="
                        font-size: 11px;
                        font-weight: 600;
                        color: #94a3b8;
                        margin-top: 4px;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    ">● Disattiva</span>
                </div>
            </div>
            
            <div class="component-category">
                <input type="checkbox" id="standaloneToggle" class="accordion-toggle">
                <label for="standaloneToggle" class="category-title accordion-title">
                    <span class="accordion-icon">▼</span>
                    ⚠️ Componenti Standalone
                </label>
                <div class="warning-box">
                    <strong>⚠️ Attenzione:</strong><br>
                    Le componenti in questa sezione sono elementi indipendenti, slegati dalle altre parti del disegno. Utilizzare adeguatamente.
                </div>
                
                <div class="accordion-content">
                    <div class="category-subtitle">Base</div>
                    <div class="component-item" onclick="app.addComponent('platform')">
                        <div class="component-name">🟦 Piano Calpestabile</div>
                        <div class="component-desc">Impalcato standalone</div>
                    </div>
                    <div class="component-item" onclick="app.addComponent('pole')">
                        <div class="component-name">📏 Montante Verticale</div>
                        <div class="component-desc">Supporto strutturale</div>
                    </div>
                    
                    <div class="category-subtitle">Accesso</div>
                    <div class="component-item" onclick="app.addComponent('stairs')">
                        <div class="component-name">🪜 Scala</div>
                        <div class="component-desc">Collegamento livelli</div>
                    </div>
                    
                    <div class="category-subtitle">Sicurezza</div>
                    <div class="component-item" onclick="app.addComponent('railing')">
                        <div class="component-name">🛡️ Parapetto</div>
                        <div class="component-desc">Protezione anticaduta</div>
                    </div>
                </div>
            </div>
            
            <div class="info-box">
                <strong>💡 Suggerimento:</strong><br>
                Crea una Struttura, selezionala e usa lo slider per aggiungere piani a diverse altezze.
            </div>

        </div>
        
        <div id="viewport-container">
            <div class="viewport" id="viewport-main">
                <div class="viewport-header">
                    <span class="viewport-title" id="viewportTitle">🎬 Vista 3D Prospettica</span>
                    <div class="viewport-controls">
                        <button class="viewport-btn" onclick="app.resetCurrentView()">🔄 Reset</button>
                    </div>
                </div>
                <div class="level-indicator">
                    <div class="level-label">Livello Corrente</div>
                    <div class="level-value" id="levelDisplay">Piano 0 (0.0m)</div>
                </div>
                
                <div class="collision-warning" id="collisionWarning">
                    ⚠️ COLLISIONE RILEVATA!<br>
                    <span style="font-size: 12px;">Rilascia per agganciare al bordo</span>
                </div>

                <div class="already-existing-stair" id="alreadyExistingStair">
                    ⚠️ SCALA GIA' PRESENTE NEL PIANO!<br>
                    <span style="font-size: 12px;">Elimina o modifica quella esistente</span>
                </div>

                <div class="save-notification success" id="saveSuccess">
                    ✅ SALVATAGGIO COMPLETATO!<br>
                    <span style="font-size: 12px;">Dati salvati correttamente</span>
                </div>

                <div class="save-notification error" id="saveError">
                    ❌ ERRORE DI SALVATAGGIO!<br>
                    <span style="font-size: 12px;" id="saveErrorMessage">Si è verificato un errore</span>
                </div>

                <div id="railingWarningDialog" class="railing-warning-dialog">
                    <div class="railing-warning-content">
                        <div class="railing-warning-icon">⚠️</div>
                        <div class="railing-warning-title">Attenzione: Altezza Insufficiente</div>
                        <div class="railing-warning-message">
                            Aggiungendo il parapetto (altezza 1.0m) il piano supererebbe l'altezza massima della struttura.
                            <br><br>
                            <strong>Il piano verrà abbassato automaticamente per mantenere l'altezza massima.</strong>
                        </div>
                        <div class="railing-warning-buttons">
                            <button class="railing-btn railing-btn-cancel" onclick="app.cancelRailingAdd()">
                                ❌ Annulla
                            </button>
                            <button class="railing-btn railing-btn-confirm" onclick="app.confirmRailingAdd()">
                                ✅ Conferma e Abbassa
                            </button>
                        </div>
                    </div>
                </div>
                
                <div id="heightSlider" class="height-slider-container">
                    <div class="slider-label">Altezza Piano</div>
                    <div class="slider-value" id="sliderValue">0.0m</div>
                    <input type="range" 
                        id="heightSliderInput" 
                        class="vertical-slider" 
                        min="0" 
                        max="10" 
                        step="0.1" 
                        value="0"
                        orient="vertical"
                        oninput="app.updateSliderHeight(this.value)">
                    <button class="slider-btn" onclick="app.createPlatformAtHeight()">
                        ✓ Crea Piano
                    </button>
                </div>
            </div>
        </div>
                
        <div id="properties-panel">
            <div class="panel-title">⚙️ Proprietà Componente</div>
            <div id="propertiesContent">
                <div class="no-selection">
                    <div style="font-size: 48px; margin-bottom: 12px;">📦</div>
                    <p>Seleziona un componente<br>per modificarne le proprietà</p>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="cad_editor.js"></script>
</body>
</html>