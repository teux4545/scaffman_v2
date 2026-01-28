{literal}
<style>
    /* Nascondi titolo phpgenerator */
    body > h1:first-of-type {
        display: none !important;
    }
    
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }
    
    body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        color: #000;
        background: #fff;
    }
    
    .container {
        width: 210mm;
        margin: 0 auto;
        padding: 15mm;
        background: #fff;
    }
    
    .header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
        font-size: 9pt;
    }
    
    .header-table td {
        border: 1px solid #000;
        padding: 5px;
    }
    
    .header-title {
        font-weight: bold;
        text-align: center;
        background: #e0e0e0;
    }
    
    .section {
        margin-bottom: 15px;
    }
    
    .section-title {
        font-weight: bold;
        font-size: 11pt;
        margin-bottom: 8px;
        padding: 5px 8px;
        background: #e0e0e0;
        border-left: 4px solid #000;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
        font-size: 9pt;
    }
    
    .data-table th {
        background: #d0d0d0;
        border: 1px solid #000;
        padding: 5px;
        text-align: left;
        font-weight: bold;
    }
    
    .data-table td {
        border: 1px solid #000;
        padding: 5px;
    }
    
    .numeric {
        text-align: right;
        font-family: 'Courier New', monospace;
    }
    
    .page-break {
        page-break-before: always;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid #000;
    }
    
    .view-container {
        border: 2px solid #000;
        min-height: 400px;
        position: relative;
        background: #fff;
        margin-bottom: 20px;
        padding-bottom: 40px;
    }
    
    .view-label {
        position: absolute;
        top: 5px;
        left: 5px;
        background: #000;
        color: #fff;
        padding: 3px 8px;
        font-weight: bold;
        z-index: 10;
        font-size: 10pt;
    }
    
    /* Cartiglio tecnico */
    .drawing-cartouche {
        position: absolute;
        bottom: 5px;
        right: 5px;
        border: 2px solid #000;
        background: #fff;
        font-size: 7pt;
        z-index: 10;
    }
    
    .drawing-cartouche table {
        border-collapse: collapse;
    }
    
    .drawing-cartouche td {
        border: 1px solid #000;
        padding: 2px 5px;
    }
    
    .drawing-cartouche .label {
        font-weight: bold;
        background: #f0f0f0;
    }
    
    /* Simbolo Nord */
    .north-symbol {
        position: absolute;
        top: 50px;
        right: 15px;
        width: 40px;
        height: 40px;
        z-index: 10;
    }
    
    @media print {
        body > h1:first-of-type {
            display: none !important;
        }
        
        body {
            margin: 0;
            padding: 0;
        }
        
        .container {
            width: 100%;
            padding: 10mm;
        }
        
        .page-break {
            border-top: none;
        }
        
        .section {
            page-break-inside: avoid;
        }
        
        .view-container {
            min-height: 350px;
            page-break-inside: avoid;
        }
        
        @page {
            margin: 10mm;
            size: A4 portrait;
        }
    }
</style>
{/literal}

<div class="container">
    
    <h1 style="text-align: center; margin-bottom: 20px;">PIMUS CONTABILE</h1>
    
    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td colspan="3" class="header-title">PONTEGGIO {$scaf.auto_tag}</td>
            <td rowspan="3" style="text-align: center; width: 17%;">
                {if $scaf.logo_url}
                <img src="https://pont.maint-data.dev/{$scaf.logo_url}" alt="Logo" style="max-width: 100%; max-height: 60px;">
                {/if}
            </td>
        </tr>
        <tr>
            <td><strong>Codice:</strong> {$scaf.auto_tag}</td>
            <td><strong>Targa:</strong> {$scaf.scf_label}</td>
            <td><strong>Data:</strong> {$ss.dte_status}</td>
        </tr>
        <tr>
            <td><strong>Fornitore:</strong> {$scaf.contractor}</td>
            <td><strong>Impianto:</strong> {$scaf.eq_section}</td>
            <td><strong>Preposto:</strong> {$scaf.prep}</td>
        </tr>
    </table>

    {if $report}
    <div style="padding: 8px; background: #f5f5f5; border: 1px solid #999; margin-bottom: 15px; font-size: 9pt;">
        <strong>Report:</strong> #{$report.id} | <strong>Periodo:</strong> {$report.date_start} - {$report.date_end}
        {if $report.odc} | <strong>ODC:</strong> {$report.odc}{/if}
    </div>
    {/if}

    <!-- DATI TECNICI -->
    <div class="section">
        <div class="section-title">DATI TECNICI</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Descrizione</th>
                    <th style="width: 130px;">Valore</th>
                    <th style="width: 60px;">U.M.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Volume Montato (questo stato)</td>
                    <td class="numeric">{$pricelist.mont_vol|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                <tr>
                    <td>Volume Totale Installato</td>
                    <td class="numeric">{$pricelist.tot_vol|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                <tr>
                    <td>Volume Supporti/Sbalzi</td>
                    <td class="numeric">{$pricelist.support_vol|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                <tr>
                    <td>Altezza Massima</td>
                    <td class="numeric">{$pricelist.max_h|string_format:"%.2f"}</td>
                    <td class="numeric">m</td>
                </tr>
                <tr>
                    <td>Ancoraggi Montati</td>
                    <td class="numeric">{$pricelist.ancoraggi_mont}</td>
                    <td class="numeric">n.</td>
                </tr>
                <tr>
                    <td>Tipo Operazione</td>
                    <td class="numeric" colspan="2">{$ss.montsmont_desc}</td>
                </tr>
                <tr>
                    <td>Agibilità</td>
                    <td class="numeric" colspan="2">{if $ss.is_usable == 't'}AGIBILE{else}NON AGIBILE{/if}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- COMPUTO METRICO -->
    <div class="section">
        <div class="section-title">COMPUTO METRICO</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Codice</th>
                    <th>Descrizione</th>
                    <th style="width: 110px;">Quantità</th>
                    <th style="width: 60px;">U.M.</th>
                </tr>
            </thead>
            <tbody>
                {if $pricelist.PO2_UN_ML_01_01 > 0}
                <tr>
                    <td>PO2.UN.ML.01.01</td>
                    <td>Ponteggio < 150m³, altezza < 10m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_01|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_02 > 0}
                <tr>
                    <td>PO2.UN.ML.01.02</td>
                    <td>Ponteggio < 150m³, altezza 10-20m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_02|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_03 > 0}
                <tr>
                    <td>PO2.UN.ML.01.03</td>
                    <td>Ponteggio < 150m³, altezza 20-40m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_03|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_04 > 0}
                <tr>
                    <td>PO2.UN.ML.01.04</td>
                    <td>Ponteggio < 150m³, altezza ≥ 40m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_04|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_05 > 0}
                <tr>
                    <td>PO2.UN.ML.01.05</td>
                    <td>Ponteggio ≥ 150m³, altezza < 10m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_05|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_06 > 0}
                <tr>
                    <td>PO2.UN.ML.01.06</td>
                    <td>Ponteggio ≥ 150m³, altezza 10-20m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_06|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_07 > 0}
                <tr>
                    <td>PO2.UN.ML.01.07</td>
                    <td>Ponteggio ≥ 150m³, altezza 20-40m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_07|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_01_08 > 0}
                <tr>
                    <td>PO2.UN.ML.01.08</td>
                    <td>Ponteggio ≥ 150m³, altezza ≥ 40m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_01_08|string_format:"%.2f"}</td>
                    <td class="numeric">m³</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_02_01 > 0}
                <tr>
                    <td>PO2.UN.ML.02.01</td>
                    <td>Piano calpestabile, altezza < 10m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_02_01|string_format:"%.2f"}</td>
                    <td class="numeric">m²</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_02_02 > 0}
                <tr>
                    <td>PO2.UN.ML.02.02</td>
                    <td>Piano calpestabile, altezza 10-20m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_02_02|string_format:"%.2f"}</td>
                    <td class="numeric">m²</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_02_03 > 0}
                <tr>
                    <td>PO2.UN.ML.02.03</td>
                    <td>Piano calpestabile, altezza 20-40m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_02_03|string_format:"%.2f"}</td>
                    <td class="numeric">m²</td>
                </tr>
                {/if}
                
                {if $pricelist.PO2_UN_ML_02_04 > 0}
                <tr>
                    <td>PO2.UN.ML.02.04</td>
                    <td>Piano calpestabile, altezza ≥ 40m</td>
                    <td class="numeric">{$pricelist.PO2_UN_ML_02_04|string_format:"%.2f"}</td>
                    <td class="numeric">m²</td>
                </tr>
                {/if}
                
                {if $pricelist.PO_010102A > 0}
                <tr>
                    <td>PO.010102A</td>
                    <td>Ancoraggio standard</td>
                    <td class="numeric">{$pricelist.PO_010102A}</td>
                    <td class="numeric">n.</td>
                </tr>
                {/if}
                
                {if $pricelist.PO_010102B > 0}
                <tr>
                    <td>PO.010102B</td>
                    <td>Ancoraggio spazio confinato/bacino</td>
                    <td class="numeric">{$pricelist.PO_010102B}</td>
                    <td class="numeric">n.</td>
                </tr>
                {/if}
            </tbody>
        </table>
    </div>

    {if $report_rows}
    <div class="section">
        <div class="section-title">VOCI AGGIUNTIVE</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Targa</th>
                    <th>Voci Prezziario e Note aggiuntive</th>
                    <th style="width: 110px;">Quantità</th>
                    <th style="width: 60px;">U.M.</th>
                    <th style="width: 130px;">Note</th>
                </tr>
            </thead>
            <tbody>
                {foreach from=$report_rows item=row}
                <tr>
                    <td>{$row.tag}</td>
                    <td>{$row.row_key}</td>
                    <td class="numeric">{$row.row_value}</td>
                    <td class="numeric">{$row.uom}</td>
                    <td>{$row.note}</td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {/if}

    <!-- FIRME -->
    <div class="section" style="margin-top: 30px;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; padding: 10px; vertical-align: top;">
                    <strong>Preposto:</strong> {$scaf.prep}<br><br>
                    Firma: _____________________<br><br>
                    Data: _____________________
                </td>
                <td style="width: 50%; padding: 10px; vertical-align: top;">
                    <strong>Responsabile Tecnico:</strong><br><br>
                    Firma: _____________________<br><br>
                    Data: _____________________
                </td>
            </tr>
        </table>
    </div>

    <!-- VISTE ORTOGONALI -->
    <div class="page-break">
        <div class="section-title">ALLEGATO - DISEGNI TECNICI</div>
        <p style="margin-bottom: 15px; font-size: 9pt;">
            <strong>Ponteggio:</strong> {$scaf.auto_tag} | 
            <strong>Impianto:</strong> {$scaf.eq_section} | 
            <strong>Data:</strong> {$ss.dte_status}
        </p>
        
        <div class="view-container" id="viewFront">
            <div class="view-label">VISTA FRONTALE - PROSPETTO</div>
            <div class="drawing-cartouche">
                <table>
                    <tr>
                        <td class="label">Scala:</td>
                        <td>1:100</td>
                    </tr>
                    <tr>
                        <td class="label">Cod.:</td>
                        <td>{$scaf.auto_tag}-01</td>
                    </tr>
                    <tr>
                        <td class="label">Rev.:</td>
                        <td>00</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="view-container" id="viewSide">
            <div class="view-label">VISTA LATERALE - SEZIONE</div>
            <div class="drawing-cartouche">
                <table>
                    <tr>
                        <td class="label">Scala:</td>
                        <td>1:100</td>
                    </tr>
                    <tr>
                        <td class="label">Cod.:</td>
                        <td>{$scaf.auto_tag}-02</td>
                    </tr>
                    <tr>
                        <td class="label">Rev.:</td>
                        <td>00</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="view-container" id="viewTop">
            <div class="view-label">PIANTA - VISTA DALL'ALTO</div>
            
            <!-- Simbolo Nord -->
            <svg class="north-symbol" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="48" fill="none" stroke="black" stroke-width="2"/>
                <polygon points="50,10 60,45 50,40 40,45" fill="black"/>
                <text x="50" y="20" text-anchor="middle" font-size="16" font-weight="bold">N</text>
                <text x="50" y="90" text-anchor="middle" font-size="12">S</text>
                <text x="10" y="55" text-anchor="middle" font-size="12">W</text>
                <text x="90" y="55" text-anchor="middle" font-size="12">E</text>
            </svg>
            
            <div class="drawing-cartouche">
                <table>
                    <tr>
                        <td class="label">Scala:</td>
                        <td>1:100</td>
                    </tr>
                    <tr>
                        <td class="label">Cod.:</td>
                        <td>{$scaf.auto_tag}-03</td>
                    </tr>
                    <tr>
                        <td class="label">Rev.:</td>
                        <td>00</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Legenda -->
        <div style="margin-top: 20px; padding: 10px; border: 2px solid #000; background: #f9f9f9;">
            <div style="font-weight: bold; margin-bottom: 8px; font-size: 10pt;">LEGENDA SIMBOLI</div>
            <table style="width: 100%; font-size: 8pt;">
                <tr>
                    <td style="width: 50%; padding: 3px;">
                        <span style="display: inline-block; width: 15px; height: 3px; background: #333; vertical-align: middle; margin-right: 5px;"></span>
                        Struttura portante (montanti)
                    </td>
                    <td style="width: 50%; padding: 3px;">
                        <span style="display: inline-block; width: 15px; height: 8px; background: #555; vertical-align: middle; margin-right: 5px;"></span>
                        Piano di calpestio
                    </td>
                </tr>
                <tr>
                    <td style="padding: 3px;">
                        <span style="display: inline-block; width: 15px; height: 2px; border-top: 2px dashed #666; vertical-align: middle; margin-right: 5px;"></span>
                        Linea di estensione quotatura
                    </td>
                    <td style="padding: 3px;">
                        <span style="display: inline-block; width: 15px; height: 2px; background: #000; vertical-align: middle; margin-right: 5px;"></span>
                        Linea di quotatura
                    </td>
                </tr>
            </table>
            <div style="margin-top: 8px; font-size: 7pt; font-style: italic;">
                Nota: Tutte le misure sono espresse in millimetri (mm) salvo diversa indicazione. Livello di riferimento: piano terra +0.00m
            </div>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pako/2.1.0/pako.min.js"></script>

{literal}
<script>
(function() {
    'use strict';
    
    const scaffoldingStateId = {/literal}{$ss.id}{literal};
    
    function initViews() {
        fetch("run_draw_json.php?id=" + scaffoldingStateId)
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    console.error('Server error:', data);
                    return;
                }
                
                const binaryString = atob(data.encodedJson);
                const bytes = new Uint8Array(binaryString.length);
                for (let i = 0; i < binaryString.length; i++) {
                    bytes[i] = binaryString.charCodeAt(i);
                }
                const decompressed = pako.inflate(bytes, { to: 'string' });
                const scaffoldingData = JSON.parse(decompressed);
                
                if (!scaffoldingData.objects || scaffoldingData.objects.length === 0) {
                    console.warn('No objects in data');
                    return;
                }
                
                createView('viewFront', scaffoldingData, 'front');
                createView('viewSide', scaffoldingData, 'side');
                createView('viewTop', scaffoldingData, 'top');
            })
            .catch(error => console.error('Error:', error));
    }
    
    // Crea una griglia di riferimento
    function createReferenceGrid(scene, minX, maxX, minY, maxY, minZ, maxZ, viewType) {
        const gridColor = 0xcccccc;
        const material = new THREE.LineBasicMaterial({ color: gridColor, linewidth: 0.5, opacity: 0.3, transparent: true });
        
        if (viewType === 'front') {
            // Griglia verticale
            for (let x = Math.floor(minX); x <= Math.ceil(maxX); x += 0.5) {
                const geometry = new THREE.BufferGeometry().setFromPoints([
                    new THREE.Vector3(x, minY, maxZ + 0.01),
                    new THREE.Vector3(x, maxY, maxZ + 0.01)
                ]);
                scene.add(new THREE.Line(geometry, material));
            }
            
            // Linea terra (livello 0)
            const groundMaterial = new THREE.LineBasicMaterial({ color: 0x8B4513, linewidth: 3 });
            const groundGeometry = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(minX - 0.5, 0, maxZ + 0.01),
                new THREE.Vector3(maxX + 0.5, 0, maxZ + 0.01)
            ]);
            const groundLine = new THREE.Line(groundGeometry, groundMaterial);
            scene.add(groundLine);
            
        } else if (viewType === 'side') {
            // Griglia laterale
            for (let z = Math.floor(minZ); z <= Math.ceil(maxZ); z += 0.5) {
                const geometry = new THREE.BufferGeometry().setFromPoints([
                    new THREE.Vector3(maxX + 0.01, minY, z),
                    new THREE.Vector3(maxX + 0.01, maxY, z)
                ]);
                scene.add(new THREE.Line(geometry, material));
            }
            
            // Linea terra (livello 0)
            const groundMaterial = new THREE.LineBasicMaterial({ color: 0x8B4513, linewidth: 3 });
            const groundGeometry = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(maxX + 0.01, 0, minZ - 0.5),
                new THREE.Vector3(maxX + 0.01, 0, maxZ + 0.5)
            ]);
            const groundLine = new THREE.Line(groundGeometry, groundMaterial);
            scene.add(groundLine);
            
        } else if (viewType === 'top') {
            // Griglia orizzontale
            const gridSize = Math.max(maxX - minX, maxZ - minZ);
            const gridStep = 0.5;
            
            for (let x = Math.floor(minX - gridSize/4); x <= Math.ceil(maxX + gridSize/4); x += gridStep) {
                const geometry = new THREE.BufferGeometry().setFromPoints([
                    new THREE.Vector3(x, maxY + 0.01, minZ - gridSize/4),
                    new THREE.Vector3(x, maxY + 0.01, maxZ + gridSize/4)
                ]);
                scene.add(new THREE.Line(geometry, material));
            }
            
            for (let z = Math.floor(minZ - gridSize/4); z <= Math.ceil(maxZ + gridSize/4); z += gridStep) {
                const geometry = new THREE.BufferGeometry().setFromPoints([
                    new THREE.Vector3(minX - gridSize/4, maxY + 0.01, z),
                    new THREE.Vector3(maxX + gridSize/4, maxY + 0.01, z)
                ]);
                scene.add(new THREE.Line(geometry, material));
            }
            
            // Assi principali più marcati
            const axisMaterial = new THREE.LineBasicMaterial({ color: 0x666666, linewidth: 2 });
            const xAxisGeom = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(minX - gridSize/4, maxY + 0.01, 0),
                new THREE.Vector3(maxX + gridSize/4, maxY + 0.01, 0)
            ]);
            scene.add(new THREE.Line(xAxisGeom, axisMaterial));
            
            const zAxisGeom = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(0, maxY + 0.01, minZ - gridSize/4),
                new THREE.Vector3(0, maxY + 0.01, maxZ + gridSize/4)
            ]);
            scene.add(new THREE.Line(zAxisGeom, axisMaterial));
        }
    }
    
    // Aggiungi quote di livello
    function addElevationMarkers(scene, minX, maxX, minY, maxY, minZ, maxZ, viewType) {
        if (viewType === 'front' || viewType === 'side') {
            const levels = [0, minY, maxY];
            const xPos = viewType === 'front' ? minX - 1.2 : maxX + 1.2;
            const centerZ = (minZ + maxZ) / 2;
            const zPos = viewType === 'front' ? maxZ + 0.01 : centerZ;
            
            levels.forEach(level => {
                // Linea orizzontale livello
                const lineMaterial = new THREE.LineBasicMaterial({ color: 0x000000, linewidth: 1 });
                const lineGeometry = new THREE.BufferGeometry().setFromPoints([
                    new THREE.Vector3(xPos - 0.2, level, zPos),
                    new THREE.Vector3(xPos + 0.2, level, zPos)
                ]);
                scene.add(new THREE.Line(lineGeometry, lineMaterial));
                
                // Label elevazione
                const elevMM = (level * 1000).toFixed(0);
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.width = 128;
                canvas.height = 48;
                
                context.fillStyle = 'rgba(255, 255, 255, 0.95)';
                context.fillRect(0, 0, canvas.width, canvas.height);
                
                context.font = 'bold 24px Arial';
                context.fillStyle = '#000000';
                context.textAlign = 'center';
                context.textBaseline = 'middle';
                context.fillText(`+${elevMM}`, canvas.width / 2, canvas.height / 2);
                
                const texture = new THREE.CanvasTexture(canvas);
                const spriteMaterial = new THREE.SpriteMaterial({ map: texture });
                const sprite = new THREE.Sprite(spriteMaterial);
                
                sprite.position.set(xPos - 0.6, level, zPos);
                sprite.scale.set(0.8, 0.3, 1);
                scene.add(sprite);
            });
        }
    }
    
    function createDimensionArrow(scene, start, end, offset, label, orientation = 'horizontal') {
        const color = 0x000000;
        const group = new THREE.Group();
        
        const lineGeometry = new THREE.BufferGeometry().setFromPoints([start, end]);
        const lineMaterial = new THREE.LineBasicMaterial({ color: color, linewidth: 2 });
        const line = new THREE.Line(lineGeometry, lineMaterial);
        group.add(line);
        
        const arrowSize = 0.15;
        const arrowGeometry = new THREE.ConeGeometry(arrowSize * 0.4, arrowSize * 0.8, 8);
        const arrowMaterial = new THREE.MeshBasicMaterial({ color: color });
        
        const arrow1 = new THREE.Mesh(arrowGeometry, arrowMaterial);
        arrow1.position.copy(start);
        
        if (orientation === 'horizontal') {
            arrow1.rotation.z = -Math.PI / 2;
        } else {
            arrow1.rotation.z = 0;
        }
        group.add(arrow1);
        
        const arrow2 = new THREE.Mesh(arrowGeometry, arrowMaterial);
        arrow2.position.copy(end);
        
        if (orientation === 'horizontal') {
            arrow2.rotation.z = Math.PI / 2;
        } else {
            arrow2.rotation.z = Math.PI;
        }
        group.add(arrow2);
        
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
        canvas.width = 256;
        canvas.height = 64;
        
        context.fillStyle = 'rgba(255, 255, 255, 0.95)';
        context.fillRect(0, 0, canvas.width, canvas.height);
        
        context.strokeStyle = '#000000';
        context.lineWidth = 2;
        context.strokeRect(2, 2, canvas.width - 4, canvas.height - 4);
        
        context.font = 'bold 36px Arial';
        context.fillStyle = '#000000';
        context.textAlign = 'center';
        context.textBaseline = 'middle';
        context.fillText(label, canvas.width / 2, canvas.height / 2);
        
        const texture = new THREE.CanvasTexture(canvas);
        const spriteMaterial = new THREE.SpriteMaterial({ map: texture });
        const sprite = new THREE.Sprite(spriteMaterial);
        
        const midPoint = new THREE.Vector3().addVectors(start, end).multiplyScalar(0.5);
        sprite.position.copy(midPoint);
        sprite.position.add(offset);
        sprite.scale.set(1.5, 0.4, 1);
        
        group.add(sprite);
        scene.add(group);
        return group;
    }
    
    function createExtensionLine(scene, from, to) {
        const geometry = new THREE.BufferGeometry().setFromPoints([from, to]);
        const material = new THREE.LineDashedMaterial({
            color: 0x666666,
            linewidth: 1,
            dashSize: 0.1,
            gapSize: 0.05
        });
        const line = new THREE.Line(geometry, material);
        line.computeLineDistances();
        scene.add(line);
        return line;
    }
    
    function createView(containerId, data, viewType) {
        try {
            const container = document.getElementById(containerId);
            if (!container) {
                console.error('Container not found:', containerId);
                return;
            }
            
            const rect = container.getBoundingClientRect();
            if (rect.width === 0 || rect.height === 0) {
                console.error('Container has zero dimensions');
                return;
            }
            
            const scene = new THREE.Scene();
            scene.background = new THREE.Color(0xffffff);
            
            let minX = Infinity, maxX = -Infinity;
            let minY = Infinity, maxY = -Infinity;
            let minZ = Infinity, maxZ = -Infinity;
            
            data.objects.forEach(obj => {
                const [x, y, z] = obj.position;
                const [w, h, d] = obj.dimensions;
                minX = Math.min(minX, x - w/2);
                maxX = Math.max(maxX, x + w/2);
                minY = Math.min(minY, y - h/2);
                maxY = Math.max(maxY, y + h/2);
                minZ = Math.min(minZ, z - d/2);
                maxZ = Math.max(maxZ, z + d/2);
            });
            
            const sizeX = maxX - minX;
            const sizeY = maxY - minY;
            const sizeZ = maxZ - minZ;
            const centerX = (minX + maxX) / 2;
            const centerY = (minY + maxY) / 2;
            const centerZ = (minZ + maxZ) / 2;
            
            const paddingX = sizeX * 0.4;
            const paddingY = sizeY * 0.4;
            const paddingZ = sizeZ * 0.4;
            
            let camera;
            const aspect = rect.width / (rect.height - 70);
            
            if (viewType === 'front') {
                const viewSize = Math.max(sizeX + paddingX, sizeY + paddingY);
                camera = new THREE.OrthographicCamera(
                    -viewSize * aspect / 2, viewSize * aspect / 2,
                    viewSize / 2, -viewSize / 2, 0.1, 1000
                );
                camera.position.set(centerX, centerY, maxZ + 10);
                camera.lookAt(centerX, centerY, centerZ);
            } else if (viewType === 'side') {
                const viewSize = Math.max(sizeZ + paddingZ, sizeY + paddingY);
                camera = new THREE.OrthographicCamera(
                    -viewSize * aspect / 2, viewSize * aspect / 2,
                    viewSize / 2, -viewSize / 2, 0.1, 1000
                );
                camera.position.set(maxX + 10, centerY, centerZ);
                camera.lookAt(centerX, centerY, centerZ);
            } else {
                const viewSize = Math.max(sizeX + paddingX, sizeZ + paddingZ);
                camera = new THREE.OrthographicCamera(
                    -viewSize * aspect / 2, viewSize * aspect / 2,
                    viewSize / 2, -viewSize / 2, 0.1, 1000
                );
                camera.position.set(centerX, maxY + 10, centerZ);
                camera.lookAt(centerX, centerY, centerZ);
            }
            
            const renderer = new THREE.WebGLRenderer({ 
                antialias: true,
                alpha: false
            });
            renderer.setSize(rect.width, rect.height - 70);
            renderer.setClearColor(0xffffff, 1);
            container.appendChild(renderer.domElement);
            
            // Luci
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.8);
            scene.add(ambientLight);
            
            const directionalLight = new THREE.DirectionalLight(0xffffff, 0.5);
            directionalLight.position.set(10, 20, 10);
            scene.add(directionalLight);
            
            // Aggiungi griglia di riferimento
            createReferenceGrid(scene, minX, maxX, minY, maxY, minZ, maxZ, viewType);
            
            // Aggiungi quote di livello
            addElevationMarkers(scene, minX, maxX, minY, maxY, minZ, maxZ, viewType);
            
            // Crea oggetti
            data.objects.forEach(obj => {
                const [x, y, z] = obj.position;
                const [w, h, d] = obj.dimensions;
                
                if (obj.type === 'structure') {
                    const group = new THREE.Group();
                    const postGeom = new THREE.CylinderGeometry(0.04, 0.04, h, 12);
                    const postMat = new THREE.MeshStandardMaterial({ color: 0x333333 });
                    
                    [[-w/2, -d/2], [w/2, -d/2], [-w/2, d/2], [w/2, d/2]].forEach(([px, pz]) => {
                        const post = new THREE.Mesh(postGeom, postMat);
                        post.position.set(px, 0, pz);
                        group.add(post);
                    });
                    
                    group.position.set(x, y, z);
                    scene.add(group);
                } else if (obj.type === 'platform') {
                    const geom = new THREE.BoxGeometry(w, h, d);
                    const mat = new THREE.MeshStandardMaterial({ color: 0x555555 });
                    const mesh = new THREE.Mesh(geom, mat);
                    mesh.position.set(x, y, z);
                    scene.add(mesh);
                }
            });
            
            // Quotature
            if (viewType === 'front') {
                const dimOffset = 1.0;
                
                createExtensionLine(scene,
                    new THREE.Vector3(minX, minY, maxZ + 0.1),
                    new THREE.Vector3(minX, minY - dimOffset, maxZ + 0.1)
                );
                createExtensionLine(scene,
                    new THREE.Vector3(maxX, minY, maxZ + 0.1),
                    new THREE.Vector3(maxX, minY - dimOffset, maxZ + 0.1)
                );
                
                const widthMM = (sizeX * 1000).toFixed(0);
                createDimensionArrow(scene,
                    new THREE.Vector3(minX, minY - dimOffset + 0.2, maxZ + 0.1),
                    new THREE.Vector3(maxX, minY - dimOffset + 0.2, maxZ + 0.1),
                    new THREE.Vector3(0, -0.35, 0),
                    `${widthMM} mm`,
                    'horizontal'
                );
                
                createExtensionLine(scene,
                    new THREE.Vector3(maxX, minY, maxZ + 0.1),
                    new THREE.Vector3(maxX + dimOffset, minY, maxZ + 0.1)
                );
                createExtensionLine(scene,
                    new THREE.Vector3(maxX, maxY, maxZ + 0.1),
                    new THREE.Vector3(maxX + dimOffset, maxY, maxZ + 0.1)
                );
                
                const heightMM = (sizeY * 1000).toFixed(0);
                createDimensionArrow(scene,
                    new THREE.Vector3(maxX + dimOffset - 0.2, minY, maxZ + 0.1),
                    new THREE.Vector3(maxX + dimOffset - 0.2, maxY, maxZ + 0.1),
                    new THREE.Vector3(0.35, 0, 0),
                    `${heightMM} mm`,
                    'vertical'
                );
                
            } else if (viewType === 'side') {
                const dimOffset = 1.0;
                
                createExtensionLine(scene,
                    new THREE.Vector3(maxX + 0.1, minY, minZ),
                    new THREE.Vector3(maxX + 0.1, minY - dimOffset, minZ)
                );
                createExtensionLine(scene,
                    new THREE.Vector3(maxX + 0.1, minY, maxZ),
                    new THREE.Vector3(maxX + 0.1, minY - dimOffset, maxZ)
                );
                
                const depthMM = (sizeZ * 1000).toFixed(0);
                createDimensionArrow(scene,
                    new THREE.Vector3(maxX + 0.1, minY - dimOffset + 0.2, minZ),
                    new THREE.Vector3(maxX + 0.1, minY - dimOffset + 0.2, maxZ),
                    new THREE.Vector3(0, -0.35, 0),
                    `${depthMM} mm`,
                    'horizontal'
                );
                
                createExtensionLine(scene,
                    new THREE.Vector3(maxX + 0.1, minY, centerZ),
                    new THREE.Vector3(maxX + dimOffset, minY, centerZ)
                );
                createExtensionLine(scene,
                    new THREE.Vector3(maxX + 0.1, maxY, centerZ),
                    new THREE.Vector3(maxX + dimOffset, maxY, centerZ)
                );
                
                const heightMM = (sizeY * 1000).toFixed(0);
                createDimensionArrow(scene,
                    new THREE.Vector3(maxX + dimOffset - 0.2, minY, centerZ),
                    new THREE.Vector3(maxX + dimOffset - 0.2, maxY, centerZ),
                    new THREE.Vector3(0.35, 0, 0),
                    `${heightMM} mm`,
                    'vertical'
                );
                
            } else if (viewType === 'top') {
                const dimOffset = 1.0;
                
                createExtensionLine(scene,
                    new THREE.Vector3(minX, maxY + 0.1, maxZ),
                    new THREE.Vector3(minX, maxY + 0.1, maxZ + dimOffset)
                );
                createExtensionLine(scene,
                    new THREE.Vector3(maxX, maxY + 0.1, maxZ),
                    new THREE.Vector3(maxX, maxY + 0.1, maxZ + dimOffset)
                );
                
                const widthMM = (sizeX * 1000).toFixed(0);
                createDimensionArrow(scene,
                    new THREE.Vector3(minX, maxY + 0.1, maxZ + dimOffset - 0.2),
                    new THREE.Vector3(maxX, maxY + 0.1, maxZ + dimOffset - 0.2),
                    new THREE.Vector3(0, 0, 0.35),
                    `${widthMM} mm`,
                    'horizontal'
                );
                
                createExtensionLine(scene,
                    new THREE.Vector3(maxX, maxY + 0.1, minZ),
                    new THREE.Vector3(maxX + dimOffset, maxY + 0.1, minZ)
                );
                createExtensionLine(scene,
                    new THREE.Vector3(maxX, maxY + 0.1, maxZ),
                    new THREE.Vector3(maxX + dimOffset, maxY + 0.1, maxZ)
                );
                
                const depthMM = (sizeZ * 1000).toFixed(0);
                createDimensionArrow(scene,
                    new THREE.Vector3(maxX + dimOffset - 0.2, maxY + 0.1, minZ),
                    new THREE.Vector3(maxX + dimOffset - 0.2, maxY + 0.1, maxZ),
                    new THREE.Vector3(0.35, 0, 0),
                    `${depthMM} mm`,
                    'horizontal'
                );
            }
            
            renderer.render(scene, camera);
            console.log('View', viewType, 'rendered successfully');
            
        } catch (error) {
            console.error('Error in view ' + viewType + ':', error);
        }
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initViews);
    } else {
        initViews();
    }
})();
</script>
{/literal}