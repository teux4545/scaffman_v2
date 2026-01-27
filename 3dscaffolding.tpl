<script src="../../../libs/p5/p5.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pako/2.1.0/pako.min.js"></script>

{literal}
<style>        
	#jscad {
		width: 90%;
		height: 600px;
		margin: 50px auto;
		outline: 1px solid white;
		position: relative;
		background: linear-gradient(135deg, #2d3dab 0%, #92c5ff 100%);
	}
	
	.viewer-controls {
		position: absolute;
		top: 10px;
		right: 10px;
		padding: 10px;
		background: rgba(0, 0, 0, 0.8);
		border-radius: 8px;
		z-index: 1000;
		display: flex;
		gap: 8px;
	}
	
	.viewer-controls button {
		padding: 8px 12px;
		font-size: 12px;
		background: #667eea;
		color: white;
		border: none;
		border-radius: 6px;
		cursor: pointer;
	}
	
	.viewer-controls button:hover {
		background: #5a67d8;
	}
	
	/* Reset View Button Style - From Uiverse.io by absoluteSTrange */
	.viewer-controls .reset-btn {
		padding: 0;
		width: 60px;
		height: 49px;
		border-radius: 10px;
		border: 0;
		background-color: #6b9bd1;
		letter-spacing: 1.5px;
		font-size: 11px;
		transition: all 0.3s ease;
		box-shadow: #5a8abd 0px 10px 0px 0px;
		color: hsl(0, 0%, 100%);
		cursor: pointer;
		margin-bottom: 5px;
	}
	.viewer-controls .reset-btn:hover {
		box-shadow: #5a8abd 0px 7px 0px 0px;
		background-color: #6b9bd1;
	}
	.viewer-controls .reset-btn:active {
		background-color: #6b9bd1;
		box-shadow: #5a8abd 0px 0px 0px 0px;
		transform: translateY(5px);
		transition: 200ms;
	}
	
	.viewer-controls button.active {
		background: #4CAF50;
	}
	
	.viewer-controls button.inactive {
		background: #666666;
		opacity: 0.7;
	}
	
	/* Switch toggle styles - From Uiverse.io by r7chardgh */
	/* The switch - the box around the slider */
	.switch {
		font-size: 12px;
		position: relative;
		display: inline-block;
		width: 5em;
		height: 2.5em;
		user-select: none;
	}
	/* Hide default HTML checkbox */
	.switch .cb {
		opacity: 0;
		width: 0;
		height: 0;
	}
	/* The slider */
	.toggle {
		position: absolute;
		cursor: pointer;
		width: 100%;
		height: 100%;
		background-color: #373737;
		border-radius: 0.1em;
		transition: 0.4s;
		text-transform: uppercase;
		font-weight: 700;
		overflow: hidden;
		box-shadow: -0.3em 0 0 0 #373737, -0.3em 0.3em 0 0 #373737,
			0.3em 0 0 0 #373737, 0.3em 0.3em 0 0 #373737, 0 0.3em 0 0 #373737;
	}
	.toggle > .left {
		position: absolute;
		display: flex;
		width: 50%;
		height: 88%;
		background-color: #f3f3f3;
		color: #373737;
		left: 0;
		bottom: 0;
		align-items: center;
		justify-content: center;
		transform-origin: right;
		transform: rotateX(10deg);
		transform-style: preserve-3d;
		transition: all 150ms;
	}
	.left::before {
		position: absolute;
		content: "";
		width: 100%;
		height: 100%;
		background-color: rgb(206, 206, 206);
		transform-origin: center left;
		transform: rotateY(90deg);
	}
	.left::after {
		position: absolute;
		content: "";
		width: 100%;
		height: 100%;
		background-color: rgb(112, 112, 112);
		transform-origin: center bottom;
		transform: rotateX(90deg);
	}
	.toggle > .right {
		position: absolute;
		display: flex;
		width: 50%;
		height: 88%;
		background-color: #f3f3f3;
		color: rgb(206, 206, 206);
		right: 1px;
		bottom: 0;
		align-items: center;
		justify-content: center;
		transform-origin: left;
		transform: rotateX(10deg) rotateY(-45deg);
		transform-style: preserve-3d;
		transition: all 150ms;
	}
	.right::before {
		position: absolute;
		content: "";
		width: 100%;
		height: 100%;
		background-color: rgb(206, 206, 206);
		transform-origin: center right;
		transform: rotateY(-90deg);
	}
	.right::after {
		position: absolute;
		content: "";
		width: 100%;
		height: 100%;
		background-color: rgb(112, 112, 112);
		transform-origin: center bottom;
		transform: rotateX(90deg);
	}
	.switch input:checked + .toggle > .left {
		transform: rotateX(10deg) rotateY(45deg);
		color: rgb(206, 206, 206);
	}
	.switch input:checked + .toggle > .right {
		transform: rotateX(10deg) rotateY(0deg);
		color: #487bdb;
	}
	
	.viewer-controls {
		display: flex;
		align-items: center;
	}
	
	.switch-container {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 5px;
	}
	
	.switch-label {
		color: white;
		font-size: 11px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		text-shadow: 0 1px 2px rgba(0,0,0,0.5);
	}
	
	#accountingPanel {
		position: absolute;
		top: 95px;
		right: 10px;
		width: 380px;
		max-height: calc(100% - 70px);
		background: rgba(255, 255, 255, 0.95);
		border-radius: 8px;
		padding: 15px;
		overflow-y: auto;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		display: none;
		z-index: 999;
	}
	
	#accountingPanel h3 {
		margin: 0 0 15px 0;
		color: #333;
		font-size: 16px;
		font-weight: bold;
		border-bottom: 2px solid #667eea;
		padding-bottom: 8px;
	}
	
	.accounting-item {
		background: #f8f9fa;
		padding: 10px;
		margin-bottom: 8px;
		border-radius: 6px;
		border-left: 3px solid #667eea;
	}
	
	.accounting-item-type {
		font-weight: bold;
		color: #667eea;
		margin-bottom: 5px;
		font-size: 13px;
	}
	
	.accounting-dimensions {
		color: #333;
		font-size: 12px;
		line-height: 1.6;
	}
	
	.accounting-summary {
		background: #667eea;
		color: white;
		padding: 10px;
		border-radius: 6px;
		margin-top: 15px;
		font-size: 13px;
	}
	
	.loading-container {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		color: white;
		font-family: Arial, sans-serif;
		text-align: center;
	}
	
	.spinner {
		border: 4px solid #f3f3f3;
		border-top: 4px solid #667eea;
		border-radius: 50%;
		width: 40px;
		height: 40px;
		animation: spin 1s linear infinite;
		margin: 0 auto 15px auto;
	}
	
	@keyframes spin {
		0% { transform: rotate(0deg); }
		100% { transform: rotate(360deg); }
	}
</style>
{/literal}

<div id="pgui-view-grid">
	{include file="page_header.tpl" pageTitle=$Grid.Title}
	<div class="row">
		{literal}                
		<div id="jscad">
			<div id="loadingSpinner" class="loading-container">
				<div class="spinner"></div>
				<p>Caricamento modello 3D...</p>
			</div>
			<div class="viewer-controls" style="display: none;">
				<button class="reset-btn" onclick="resetView()">Reset View</button>
				
				<div class="switch-container">
					<span class="switch-label">Labels</span>
					<label class="switch" title="Toggle Labels">
						<input class="cb" type="checkbox" id="toggleLabelsCheckbox" checked onchange="toggleLabels()" />
						<span class="toggle">
							<span class="left">off</span>
							<span class="right">on</span>
						</span>
					</label>
				</div>
				
				<div class="switch-container">
					<span class="switch-label">Arrows</span>
					<label class="switch" title="Toggle Arrows">
						<input class="cb" type="checkbox" id="toggleArrowsCheckbox" checked onchange="toggleDimensionArrows()" />
						<span class="toggle">
							<span class="left">off</span>
							<span class="right">on</span>
						</span>
					</label>
				</div>
				
				<div class="switch-container">
					<span class="switch-label">Wireframe</span>
					<label class="switch" title="Toggle Wireframe">
						<input class="cb" type="checkbox" id="toggleWireframeCheckbox" onchange="toggleWireframe()" />
						<span class="toggle">
							<span class="left">off</span>
							<span class="right">on</span>
						</span>
					</label>
				</div>
				
				<div class="switch-container">
					<span class="switch-label">Contabile</span>
					<label class="switch" title="Vista Contabile">
						<input class="cb" type="checkbox" id="accountingViewCheckbox" onchange="toggleAccountingView()" />
						<span class="toggle">
							<span class="left">off</span>
							<span class="right">on</span>
						</span>
					</label>
				</div>
			</div>
			<div id="accountingPanel"></div>
		</div>

		<script language="javascript">
			// ********************
			// Data from server - CARICAMENTO ASINCRONO
			// ********************
			const st_pk = {/literal}{$st_pk}{literal};
			let scaffoldingData = null;

			// ********************
			// Three.js variables
			// ********************
			let scene, camera, renderer, controls;
			let scaffoldingGroup, labelsGroup, dimensionArrowsGroup;
			let showLabels = true;
			let showDimensionArrows = true;
			let wireframeMode = false;
			let accountingViewActive = false;

			// ********************
			// CARICA I DATI VIA AJAX
			// ********************
			function loadScaffoldingData() {
				const loadingSpinner = document.getElementById('loadingSpinner');
				
				// Aggiorna il messaggio di caricamento
				loadingSpinner.innerHTML = `
					<div class="spinner"></div>
					<p>Generazione del disegno in corso...</p>
					<p style="font-size: 14px; color: #ccc; margin-top: 10px;">
						Questo potrebbe richiedere alcuni secondi
					</p>
				`;
				
				// Chiama run_draw_json.php
				fetch("run_draw_json.php?id=" + st_pk)
					.then(response => response.json())
					.then(data => {
						if (data.success) {
							// Decodifica e decomprimi il JSON (base64 + gzip)
							try {
								// 1. Decodifica base64
								const binaryString = atob(data.encodedJson);
								
								// 2. Converti in Uint8Array
								const bytes = new Uint8Array(binaryString.length);
								for (let i = 0; i < binaryString.length; i++) {
									bytes[i] = binaryString.charCodeAt(i);
								}
								
								// 3. Decomprimi con pako (gzip)
								const decompressed = pako.inflate(bytes, { to: 'string' });
								
								// 4. Parse JSON
								scaffoldingData = JSON.parse(decompressed);
								console.log('Scaffolding data loaded:', scaffoldingData);
								
								// Aggiorna il messaggio
								loadingSpinner.innerHTML = `
									<div style="font-size: 24px; margin-bottom: 10px; color: #4CAF50;">✓</div>
									<p>Disegno generato con successo!</p>
									<p style="font-size: 14px; color: #4CAF50; margin-top: 10px;">
										Inizializzazione della vista 3D...
									</p>
								`;
								
								// Inizializza la scena 3D dopo un breve delay
								setTimeout(() => {
									init();
								}, 500);
								
							} catch (e) {
								console.error('Error decompressing/parsing JSON:', e);
								loadingSpinner.innerHTML = `
									<div style="font-size: 24px; margin-bottom: 10px; color: #f44336;">✗</div>
									<p>Errore nella decodifica/decompressione del JSON</p>
									<p style="font-size: 14px; color: #f44336; margin-top: 10px;">
										${e.message}
									</p>
								`;
							}
						} else {
							console.error('Error from server:', data.error);
							loadingSpinner.innerHTML = `
								<div style="font-size: 24px; margin-bottom: 10px; color: #f44336;">✗</div>
								<p>Errore dal server</p>
								<p style="font-size: 14px; color: #f44336; margin-top: 10px;">
									${data.error}
								</p>
							`;
						}
					})
					.catch(error => {
						console.error('Error loading scaffolding data:', error);
						loadingSpinner.innerHTML = `
							<div style="font-size: 24px; margin-bottom: 10px; color: #f44336;">✗</div>
							<p>Errore nel caricamento dei dati</p>
							<p style="font-size: 14px; color: #f44336; margin-top: 10px;">
								${error.message}
							</p>
						`;
					});
			}

			// ********************
			// Initialize Three.js
			// ********************
			function init() {
				if (!scaffoldingData) {
					console.error('No scaffolding data available');
					return;
				}

				const container = document.getElementById('jscad');
				const containerRect = container.getBoundingClientRect();
				const width = containerRect.width;
				const height = containerRect.height;

				// Scene
				scene = new THREE.Scene();
				scene.background = new THREE.Color(0xf0f4f8);

				// Camera
				camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
				camera.position.set(15, 15, 15);

				// Renderer
				renderer = new THREE.WebGLRenderer({ antialias: true });
				renderer.setSize(width, height);
				renderer.shadowMap.enabled = true;
				renderer.shadowMap.type = THREE.PCFSoftShadowMap;
				container.appendChild(renderer.domElement);

				// Orbit Controls
				controls = new THREE.OrbitControls(camera, renderer.domElement);
				controls.enableDamping = true;
				controls.dampingFactor = 0.05;
				controls.minDistance = 5;
				controls.maxDistance = 100;

				// Lights
				const ambientLight = new THREE.AmbientLight(0xffffff, 0.7);
				scene.add(ambientLight);

				const directionalLight = new THREE.DirectionalLight(0xffffff, 0.6);
				directionalLight.position.set(10, 20, 10);
				directionalLight.castShadow = true;
				directionalLight.shadow.mapSize.width = 2048;
				directionalLight.shadow.mapSize.height = 2048;
				scene.add(directionalLight);

				// Ground grid
				const gridHelper = new THREE.GridHelper(50, 50, 0xcccccc, 0xeeeeee);
				scene.add(gridHelper);

				// Groups
				scaffoldingGroup = new THREE.Group();
				labelsGroup = new THREE.Group();
				dimensionArrowsGroup = new THREE.Group();
				scene.add(scaffoldingGroup);
				scene.add(labelsGroup);
				scene.add(dimensionArrowsGroup);

				// Create 3D scaffolding
				create3DScaffolding();

				// Hide loading spinner
				document.getElementById('loadingSpinner').style.display = 'none';
				
				// Show controls
				document.querySelector('.viewer-controls').style.display = 'flex';

				// Start animation
				animate();
			}

			// ********************
			// Helper: Create text label
			// ********************
			function createTextLabel(text, position, color = 0x000000, scale = 0.15, fontSize = 48, fontWeight = 'normal') {
				const canvas = document.createElement('canvas');
				const context = canvas.getContext('2d');
				canvas.width = 512;
				canvas.height = 128;
				
				context.fillStyle = 'rgba(255, 255, 255, 0.9)';
				context.fillRect(0, 0, canvas.width, canvas.height);
				
				context.font = `${fontWeight} ${fontSize}px Arial`;
				context.fillStyle = '#' + color.toString(16).padStart(6, '0');
				context.textAlign = 'center';
				context.textBaseline = 'middle';
				context.fillText(text, canvas.width / 2, canvas.height / 2);
				
				const texture = new THREE.CanvasTexture(canvas);
				const material = new THREE.SpriteMaterial({ map: texture });
				const sprite = new THREE.Sprite(material);
				sprite.position.copy(position);
				sprite.scale.set(scale * 4, scale, 1);
				sprite.userData.isLabel = true;
				
				return sprite;
			}

			// ********************
			// Helper: Create dimension arrow
			// ********************
			function createDimensionArrow(start, end, color = 0xff0000, arrowSize = 0.1) {
				const group = new THREE.Group();
				
				// Main line
				const direction = new THREE.Vector3().subVectors(end, start);
				const length = direction.length();
				const lineGeometry = new THREE.BufferGeometry().setFromPoints([start, end]);
				const lineMaterial = new THREE.LineBasicMaterial({ color: color, linewidth: 2 });
				const line = new THREE.Line(lineGeometry, lineMaterial);
				group.add(line);
				
				// Arrow at start
				const arrowHelper1 = new THREE.ArrowHelper(
					direction.clone().normalize().negate(),
					start,
					arrowSize,
					color,
					arrowSize * 0.5,
					arrowSize * 0.3
				);
				group.add(arrowHelper1);
				
				// Arrow at end
				const arrowHelper2 = new THREE.ArrowHelper(
					direction.clone().normalize(),
					end,
					arrowSize,
					color,
					arrowSize * 0.5,
					arrowSize * 0.3
				);
				group.add(arrowHelper2);
				
				return group;
			}

			// ********************
			// Create 3D scaffolding from new JSON format
			// ********************
			function create3DScaffolding() {
				if (!scaffoldingData || !scaffoldingData.objects) {
					console.error('Invalid scaffolding data');
					return;
				}

				const objects = scaffoldingData.objects;
				console.log(`Creating ${objects.length} objects`);

				// Create a map to store created objects by ID for parent-child relationships
				const objectMap = new Map();

				// First pass: create all objects
				objects.forEach(obj => {
					let mesh = null;

					switch(obj.type) {
						case 'structure':
							mesh = createStructure(obj);
							// Add dimensions for structures
							addStructureDimensions(obj);
							break;
						case 'platform':
							mesh = createPlatform(obj);
							// Add dimensions for platforms
							addPlatformDimensions(obj);
							break;
						case 'railing':
							mesh = createRailing(obj);
							// Add dimensions for railings
							addRailingDimensions(obj);
							break;
						case 'stairs':
							mesh = createStairs(obj);
							// Add dimensions for stairs
							addStairsDimensions(obj);
							break;
						case 'pulley':
							mesh = createPulley(obj);
							// Add dimensions for pulley
							addPulleyDimensions(obj);
							break;
						case 'pole':
							// Solo montanti custom (isCustomPole = true)
							if (obj.isCustomPole) {
								mesh = createCustomPole(obj);
								// Add dimensions for custom pole
								addCustomPoleDimensions(obj);
							}
							break;
						default:
							console.warn(`Unknown object type: ${obj.type}`);
					}

					if (mesh) {
						mesh.userData.objectData = obj;
						objectMap.set(obj.id, mesh);
						scaffoldingGroup.add(mesh);

						// Add ID label if object has hid (human id)
						if (obj.hid) {
							const labelPos = new THREE.Vector3(
								obj.position[0],
								obj.position[1] + (obj.dimensions ? obj.dimensions[1] / 2 + 0.5 : 0.5),
								obj.position[2]
							);
							const label = createTextLabel(`ID: ${obj.hid}`, labelPos, 0x000000, 0.25, 42, 'bold');
							label.userData.isIDLabel = true; // Mark as ID label to keep visible in accounting view
							labelsGroup.add(label);
						}
					}
				});

				console.log('3D Scaffolding created successfully');
				centerCamera();
			}

			// ********************
			// Add dimensions for structure
			// ********************
			function addStructureDimensions(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				
				// Convert to mm
				const widthMM = (width * 1000).toFixed(0);
				const heightMM = (height * 1000).toFixed(0);
				const depthMM = (depth * 1000).toFixed(0);
				
				// Check if structure is suspended (base is above ground)
				const baseY = y - height / 2;
				const isSuspended = baseY > 0.1; // 10cm tolerance
				
				if (isSuspended) {
					// Height from ground - PURPLE/MAGENTA
					const baseHeightMM = (baseY * 1000).toFixed(0);
					
					const groundStart = new THREE.Vector3(x - width/2 - 0.5, 0, z);
					const groundEnd = new THREE.Vector3(x - width/2 - 0.5, baseY, z);
					const groundArrow = createDimensionArrow(groundStart, groundEnd, 0xff00ff, 0.15);
					dimensionArrowsGroup.add(groundArrow);
					
					// Ground height label
					const groundLabelPos = new THREE.Vector3(x - width/2 - 0.8, baseY / 2, z);
					const groundLabel = createTextLabel(`Ground: ${baseHeightMM}mm`, groundLabelPos, 0xaa00aa, 0.2);
					labelsGroup.add(groundLabel);
				}
				
				// Width dimension (along X axis) - GREEN
				const widthStart = new THREE.Vector3(x - width/2, y - height/2 - 0.3, z + depth/2 + 0.3);
				const widthEnd = new THREE.Vector3(x + width/2, y - height/2 - 0.3, z + depth/2 + 0.3);
				const widthArrow = createDimensionArrow(widthStart, widthEnd, 0x00ff00, 0.15);
				dimensionArrowsGroup.add(widthArrow);
				
				// Width label
				const widthLabelPos = new THREE.Vector3(x, y - height/2 - 0.2, z + depth/2 + 0.6);
				const widthLabel = createTextLabel(`W: ${widthMM}mm`, widthLabelPos, 0x00aa00, 0.2);
				labelsGroup.add(widthLabel);
				
				// Depth dimension (along Z axis) - BLUE
				const depthStart = new THREE.Vector3(x - width/2 - 0.3, y - height/2 - 0.3, z - depth/2);
				const depthEnd = new THREE.Vector3(x - width/2 - 0.3, y - height/2 - 0.3, z + depth/2);
				const depthArrow = createDimensionArrow(depthStart, depthEnd, 0x0066ff, 0.15);
				dimensionArrowsGroup.add(depthArrow);
				
				// Depth label
				const depthLabelPos = new THREE.Vector3(x - width/2 - 0.6, y - height/2 - 0.2, z);
				const depthLabel = createTextLabel(`D: ${depthMM}mm`, depthLabelPos, 0x0044aa, 0.2);
				labelsGroup.add(depthLabel);
				
				// Height dimension (along Y axis) - RED
				const heightStart = new THREE.Vector3(x + width/2 + 0.3, y - height/2, z + depth/2);
				const heightEnd = new THREE.Vector3(x + width/2 + 0.3, y + height/2, z + depth/2);
				const heightArrow = createDimensionArrow(heightStart, heightEnd, 0xff0000, 0.15);
				dimensionArrowsGroup.add(heightArrow);
				
				// Height label
				const heightLabelPos = new THREE.Vector3(x + width/2 + 0.6, y, z + depth/2);
				const heightLabel = createTextLabel(`H: ${heightMM}mm`, heightLabelPos, 0xaa0000, 0.2);
				labelsGroup.add(heightLabel);
			}

			// ********************
			// Add dimensions for platform
			// ********************
			function addPlatformDimensions(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				
				// Convert to mm
				const widthMM = (width * 1000).toFixed(0);
				const depthMM = (depth * 1000).toFixed(0);
				
				// Check if platform is suspended (base is above ground)
				const baseY = y - height / 2;
				const isSuspended = baseY > 0.1; // 10cm tolerance
				
				if (isSuspended) {
					// Height from ground - PURPLE/MAGENTA
					const baseHeightMM = (baseY * 1000).toFixed(0);
					
					const groundStart = new THREE.Vector3(x - width/2 - 0.3, 0, z);
					const groundEnd = new THREE.Vector3(x - width/2 - 0.3, baseY, z);
					const groundArrow = createDimensionArrow(groundStart, groundEnd, 0xff00ff, 0.12);
					dimensionArrowsGroup.add(groundArrow);
					
					// Ground height label
					const groundLabelPos = new THREE.Vector3(x - width/2 - 0.5, baseY / 2, z);
					const groundLabel = createTextLabel(`Ground: ${baseHeightMM}mm`, groundLabelPos, 0xaa00aa, 0.18);
					labelsGroup.add(groundLabel);
				}
				
				// Width dimension - GREEN
				const widthStart = new THREE.Vector3(x - width/2, y + height/2 + 0.1, z + depth/2 + 0.2);
				const widthEnd = new THREE.Vector3(x + width/2, y + height/2 + 0.1, z + depth/2 + 0.2);
				const widthArrow = createDimensionArrow(widthStart, widthEnd, 0x00ff00, 0.1);
				dimensionArrowsGroup.add(widthArrow);
				
				// Width label
				const widthLabelPos = new THREE.Vector3(x, y + height/2 + 0.15, z + depth/2 + 0.4);
				const widthLabel = createTextLabel(`${widthMM}mm`, widthLabelPos, 0x00aa00, 0.15);
				labelsGroup.add(widthLabel);
				
				// Depth dimension - BLUE
				const depthStart = new THREE.Vector3(x - width/2 - 0.2, y + height/2 + 0.1, z - depth/2);
				const depthEnd = new THREE.Vector3(x - width/2 - 0.2, y + height/2 + 0.1, z + depth/2);
				const depthArrow = createDimensionArrow(depthStart, depthEnd, 0x0066ff, 0.1);
				dimensionArrowsGroup.add(depthArrow);
				
				// Depth label
				const depthLabelPos = new THREE.Vector3(x - width/2 - 0.4, y + height/2 + 0.15, z);
				const depthLabel = createTextLabel(`${depthMM}mm`, depthLabelPos, 0x0044aa, 0.15);
				labelsGroup.add(depthLabel);
			}

			// ********************
			// Add dimensions for railing
			// ********************
			function addRailingDimensions(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				const rotation = obj.rotation || 0;
				
				// Calculate actual length based on rotation
				let length, lengthMM;
				if (Math.abs(rotation) < 0.1) {
					// Horizontal (along X)
					length = width;
				} else {
					// Vertical (along Z)
					length = width; // width contains the actual length
				}
				lengthMM = (length * 1000).toFixed(0);
				
				// Check if railing is suspended (base is above ground)
				const baseY = y - height / 2;
				const isSuspended = baseY > 0.1; // 10cm tolerance
				
				if (isSuspended) {
					// Height from ground - ORANGE
					const baseHeightMM = (baseY * 1000).toFixed(0);
					
					const groundStart = new THREE.Vector3(x, 0, z);
					const groundEnd = new THREE.Vector3(x, baseY, z);
					const groundArrow = createDimensionArrow(groundStart, groundEnd, 0xff8800, 0.1);
					dimensionArrowsGroup.add(groundArrow);
					
					// Ground height label
					const groundLabelPos = new THREE.Vector3(x + 0.2, baseY / 2, z);
					const groundLabel = createTextLabel(`Base: ${baseHeightMM}mm`, groundLabelPos, 0xcc6600, 0.15);
					labelsGroup.add(groundLabel);
				}
				
				// Railing length label
				const labelPos = new THREE.Vector3(x, y + height/2 + 0.2, z);
				const label = createTextLabel(`Railing: ${lengthMM}mm`, labelPos, 0xff6600, 0.15);
				labelsGroup.add(label);
			}

			// ********************
			// Add dimensions for stairs
			// ********************
			function addStairsDimensions(obj) {
				const [x, y, z] = obj.position;
				const [width, length, depth] = obj.dimensions;
				const baseHeight = obj.baseHeight || 0;
				
				const lengthMM = (length * 1000).toFixed(0);
				const baseHeightMM = (baseHeight * 1000).toFixed(0);
				
				// Check if stairs start above ground
				const startY = y - length / 2;
				const isSuspended = startY > 0.1; // 10cm tolerance
				
				if (isSuspended) {
					// Height from ground to start of stairs - CYAN
					const groundHeightMM = (startY * 1000).toFixed(0);
					
					const groundStart = new THREE.Vector3(x + width/2 + 0.2, 0, z);
					const groundEnd = new THREE.Vector3(x + width/2 + 0.2, startY, z);
					const groundArrow = createDimensionArrow(groundStart, groundEnd, 0x00ffff, 0.12);
					dimensionArrowsGroup.add(groundArrow);
					
					// Ground height label
					const groundLabelPos = new THREE.Vector3(x + width/2 + 0.4, startY / 2, z);
					const groundLabel = createTextLabel(`Base: ${groundHeightMM}mm`, groundLabelPos, 0x00aaaa, 0.18);
					labelsGroup.add(groundLabel);
				}
				
				// Stairs length label - BLUE
				const labelPos = new THREE.Vector3(x + width/2 + 0.3, y, z + 0.2);
				const label = createTextLabel(`Ladder: ${lengthMM}mm`, labelPos, 0x6666ff, 0.18);
				labelsGroup.add(label);
				
				// Base height info if provided
				if (baseHeight > 0) {
					const baseInfoPos = new THREE.Vector3(x, y + length/2 + 0.3, z);
					const baseInfoLabel = createTextLabel(`Base H: ${baseHeightMM}mm`, baseInfoPos, 0x6666ff, 0.15);
					labelsGroup.add(baseInfoLabel);
				}
			}

			// ********************
			// Create structure (main vertical frame) - with vertical posts
			// ********************
			function createStructure(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				
				const group = new THREE.Group();
				
				// Post parameters (montanti) - più spessi e blu chiaro
				const postRadius = 0.04; // 40mm radius for vertical posts (più spessi)
				const postColor = 0x4488ff; // Light blue color (più chiaro)
				
				const postMaterial = new THREE.MeshStandardMaterial({
					color: postColor,
					metalness: 0.7,
					roughness: 0.3
				});
				
				// Create 4 vertical posts at corners
				const postGeometry = new THREE.CylinderGeometry(postRadius, postRadius, height, 12);
				
				// Define the 4 corner positions
				const corners = [
					{ x: -width/2, z: -depth/2 }, // Back-left
					{ x: width/2, z: -depth/2 },  // Back-right
					{ x: -width/2, z: depth/2 },  // Front-left
					{ x: width/2, z: depth/2 }    // Front-right
				];
				
				corners.forEach(corner => {
					const post = new THREE.Mesh(postGeometry, postMaterial);
					post.position.set(corner.x, 0, corner.z);
					post.castShadow = true;
					group.add(post);
				});
				
				// Semi-transparent box to show volume
				const boxGeometry = new THREE.BoxGeometry(width, height, depth);
				const boxMaterial = new THREE.MeshStandardMaterial({
					color: 0x4488ff,
					transparent: true,
					opacity: 0.08,
					metalness: 0.3,
					roughness: 0.7
				});
				const box = new THREE.Mesh(boxGeometry, boxMaterial);
				box.receiveShadow = true;
				group.add(box);
				
				// Check if structure is suspended (add base grid)
				const baseY = y - height / 2;
				const isSuspended = baseY > 0.1; // 10cm tolerance
				
				if (isSuspended) {
					// Add grid pattern at base
					const gridHelper = createBaseGrid(width, depth, baseY - y);
					group.add(gridHelper);
				}
				
				// Position the group
				group.position.set(x, y, z);
				
				return group;
			}
			
			// ********************
			// Create base grid for suspended structures - MOLTO PIÙ VISIBILE
			// ********************
			function createBaseGrid(width, depth, offsetY) {
				const group = new THREE.Group();
				const gridColor = 0x333333; // Grigio scuro
				const tubeRadius = 0.008; // 8mm radius tubes - sottili ma visibili
				const spacing = 0.25; // 25cm spacing
				
				const material = new THREE.MeshStandardMaterial({ 
					color: gridColor, 
					metalness: 0.5,
					roughness: 0.5
				});
				
				// Calculate number of divisions based on spacing
				const divisionsW = Math.ceil(width / spacing);
				const divisionsD = Math.ceil(depth / spacing);
				
				// Create grid tubes along width (parallel to X axis)
				for (let i = 0; i <= divisionsD; i++) {
					const z = -depth/2 + (depth / divisionsD) * i;
					const tubeGeometry = new THREE.CylinderGeometry(tubeRadius, tubeRadius, width, 6);
					const tube = new THREE.Mesh(tubeGeometry, material);
					tube.rotation.z = Math.PI / 2; // Rotate to horizontal
					tube.position.set(0, offsetY, z);
					tube.castShadow = true;
					group.add(tube);
				}
				
				// Create grid tubes along depth (parallel to Z axis)
				for (let i = 0; i <= divisionsW; i++) {
					const x = -width/2 + (width / divisionsW) * i;
					const tubeGeometry = new THREE.CylinderGeometry(tubeRadius, tubeRadius, depth, 6);
					const tube = new THREE.Mesh(tubeGeometry, material);
					tube.rotation.x = Math.PI / 2; // Rotate to horizontal
					tube.position.set(x, offsetY, 0);
					tube.castShadow = true;
					group.add(tube);
				}
				
				// Add a semi-transparent plane underneath for better visibility
				const planeGeometry = new THREE.PlaneGeometry(width, depth);
				const planeMaterial = new THREE.MeshStandardMaterial({
					color: 0x888888,
					transparent: true,
					opacity: 0.15,
					side: THREE.DoubleSide
				});
				const plane = new THREE.Mesh(planeGeometry, planeMaterial);
				plane.rotation.x = Math.PI / 2;
				plane.position.y = offsetY - 0.005; // Slightly below grid
				plane.receiveShadow = true;
				group.add(plane);
				
				return group;
			}

			// ********************
			// Create platform (horizontal working surface)
			// ********************
			function createPlatform(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				
				const group = new THREE.Group();
				
				const geometry = new THREE.BoxGeometry(width, height, depth);
				const material = new THREE.MeshStandardMaterial({
					color: 0x4CAF50, // Nice green color for platforms
					metalness: 0.4,
					roughness: 0.6
				});
				const mesh = new THREE.Mesh(geometry, material);
				mesh.castShadow = true;
				mesh.receiveShadow = true;
				group.add(mesh);
				
				// Check if platform is suspended (add base grid)
				const baseY = y - height / 2;
				const isSuspended = baseY > 0.1; // 10cm tolerance
				
				if (isSuspended) {
					// Add grid pattern at bottom
					const gridHelper = createBaseGrid(width, depth, -height / 2 - 0.001); // Slightly below platform
					group.add(gridHelper);
				}
				
				// Position the group
				group.position.set(x, y, z);
				
				return group;
			}

			// ********************
			// Create railing (safety barriers) - as tubes/bars
			// ********************
			function createRailing(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				const rotation = obj.rotation || 0;
				
				const group = new THREE.Group();
				
				// Create cylindrical tubes instead of boxes
				const tubeRadius = 0.02; // 20mm radius tubes
				const tubeColor = 0xfbbf24; // Yellow/orange color for railings
				
				// Top rail
				const topGeometry = new THREE.CylinderGeometry(tubeRadius, tubeRadius, width, 8);
				const tubeMaterial = new THREE.MeshStandardMaterial({
					color: tubeColor,
					metalness: 0.7,
					roughness: 0.3
				});
				const topRail = new THREE.Mesh(topGeometry, tubeMaterial);
				topRail.rotation.z = Math.PI / 2;
				topRail.position.y = height / 2;
				topRail.castShadow = true;
				group.add(topRail);
				
				// Middle rail
				const middleRail = new THREE.Mesh(topGeometry, tubeMaterial);
				middleRail.rotation.z = Math.PI / 2;
				middleRail.position.y = 0;
				middleRail.castShadow = true;
				group.add(middleRail);
				
				// Bottom rail
				const bottomRail = new THREE.Mesh(topGeometry, tubeMaterial);
				bottomRail.rotation.z = Math.PI / 2;
				bottomRail.position.y = -height / 2;
				bottomRail.castShadow = true;
				group.add(bottomRail);
				
				// Vertical posts at ends
				const postGeometry = new THREE.CylinderGeometry(tubeRadius * 1.2, tubeRadius * 1.2, height, 8);
				const postMaterial = new THREE.MeshStandardMaterial({
					color: tubeColor,
					metalness: 0.7,
					roughness: 0.3
				});
				
				const leftPost = new THREE.Mesh(postGeometry, postMaterial);
				leftPost.position.x = -width / 2;
				leftPost.castShadow = true;
				group.add(leftPost);
				
				const rightPost = new THREE.Mesh(postGeometry, postMaterial);
				rightPost.position.x = width / 2;
				rightPost.castShadow = true;
				group.add(rightPost);
				
				// Position the group
				group.position.set(x, y, z);
				
				// Apply rotation in YXZ order for consistency
				group.rotation.order = 'YXZ';
				group.rotation.y = rotation;

				return group;
			}

			// ********************
			// Create stairs (access between levels) - as ladder with rungs
			// ********************
			function createStairs(obj) {
				const [x, y, z] = obj.position;
				const [width, length, depth] = obj.dimensions;
				const rotation = obj.rotation || 0;
				const inclination = obj.inclination || 0;
				
				const group = new THREE.Group();
				
				// Ladder parameters
				const railRadius = 0.025; // 25mm radius for side rails
				const rungRadius = 0.015; // 15mm radius for rungs
				const railColor = 0x60a5fa;
				const rungSpacing = 0.3; // 30cm between rungs
				
				const material = new THREE.MeshStandardMaterial({
					color: railColor,
					metalness: 0.6,
					roughness: 0.4
				});
				
				// Left rail (montante sinistro)
				const leftRailGeometry = new THREE.CylinderGeometry(railRadius, railRadius, length, 8);
				const leftRail = new THREE.Mesh(leftRailGeometry, material);
				leftRail.position.x = -width / 2;
				leftRail.castShadow = true;
				group.add(leftRail);
				
				// Right rail (montante destro)
				const rightRailGeometry = new THREE.CylinderGeometry(railRadius, railRadius, length, 8);
				const rightRail = new THREE.Mesh(rightRailGeometry, material);
				rightRail.position.x = width / 2;
				rightRail.castShadow = true;
				group.add(rightRail);
				
				// Rungs (pioli)
				const numRungs = Math.floor(length / rungSpacing);
				const rungGeometry = new THREE.CylinderGeometry(rungRadius, rungRadius, width, 8);
				
				for (let i = 0; i <= numRungs; i++) {
					const rung = new THREE.Mesh(rungGeometry, material);
					rung.rotation.z = Math.PI / 2; // Rotate to horizontal
					rung.position.y = -length / 2 + (i * rungSpacing);
					rung.castShadow = true;
					group.add(rung);
				}
				
				// Position the group
				group.position.set(x, y, z);
				
				// Apply rotations in YXZ order (important!)
				group.rotation.order = 'YXZ';
				group.rotation.y = rotation;
				group.rotation.x = inclination;
				
				return group;
			}

			function createPulley(obj) {
				const [x, y, z] = obj.position;
				const rotation = obj.rotation || 0;
				
				const group = new THREE.Group();
				
				// Parametri
				const armLength = 1.2;
				const armRadius = 0.025;
				const plateSize = 0.15;
				const sheaveRadius = 0.12;
				const sheaveThickness = 0.08;
				const hookLength = 0.4;
				const hookRadius = 0.015;
				const ropeLength = 2.0;
				
				// Colori (versione colorata per 3dscaffolding)
				const steelColor = 0x999999;  // Grigio chiaro
				const hookColor = 0xffcc00;   // Giallo per il gancio
				
				const steelMaterial = new THREE.MeshStandardMaterial({
					color: steelColor,
					metalness: 0.7,
					roughness: 0.3
				});
				
				const hookMaterial = new THREE.MeshStandardMaterial({
					color: hookColor,
					metalness: 0.6,
					roughness: 0.4
				});
				
				// 1. BRACCIO ORIZZONTALE
				const armGeometry = new THREE.CylinderGeometry(armRadius, armRadius, armLength, 12);
				const arm = new THREE.Mesh(armGeometry, steelMaterial);
				arm.rotation.z = Math.PI / 2;
				arm.position.x = armLength / 2;
				arm.castShadow = true;
				group.add(arm);
				
				// 2. PIASTRA DI MONTAGGIO - attaccata al palo (a x=0)
				const plateGeometry = new THREE.BoxGeometry(plateSize / 2, plateSize * 1.5, plateSize);
				const plate = new THREE.Mesh(plateGeometry, steelMaterial);
				plate.position.x = 0; // Posizione al palo
				plate.castShadow = true;
				group.add(plate);
				
				// 3. RINFORZO DIAGONALE - dalla BASE della piastra alla FINE del braccio
				const braceStartX = 0;
				const braceStartY = -(plateSize * 1.5) / 2; // Base della piastra
				const braceEndX = armLength;  // FINE del braccio
				const braceEndY = 0;
				
				const dx = braceEndX - braceStartX;
				const dy = braceEndY - braceStartY;
				const braceLength = Math.sqrt(dx * dx + dy * dy);
				const braceAngle = Math.atan2(dy, dx) * 4;
				
				const braceGeometry = new THREE.CylinderGeometry(armRadius * 0.7, armRadius * 0.7, braceLength * 0.7, 8);
				const brace = new THREE.Mesh(braceGeometry, steelMaterial);
				brace.rotation.z = Math.PI / 2 - braceAngle;
				brace.rotation.y = Math.PI;
				brace.position.set(((braceStartX + braceEndX) / 2) * 0.7, ((braceStartY + braceEndY) / 2) * 2.6, 0);
				brace.castShadow = true;
				group.add(brace);
				
				// 4. CARRUCOLA (sheave) - alla fine del braccio
				const sheaveGeometry = new THREE.CylinderGeometry(sheaveRadius, sheaveRadius, sheaveThickness, 16);
				const sheave = new THREE.Mesh(sheaveGeometry, steelMaterial);
				sheave.rotation.z = Math.PI / 2;
				sheave.position.x = armLength; // Alla fine del braccio
				sheave.castShadow = true;
				group.add(sheave);
				
				// 5. GANCIO - gruppo separato
				const hookGroup = new THREE.Group();
				
				// Asta verticale del gancio
				const hookShaftGeometry = new THREE.CylinderGeometry(hookRadius, hookRadius, hookLength, 8);
				const hookShaft = new THREE.Mesh(hookShaftGeometry, hookMaterial);
				hookShaft.position.y = -hookLength / 2;
				hookShaft.castShadow = true;
				hookGroup.add(hookShaft);
				
				// Gancio (torus)
				const hookTorusGeometry = new THREE.TorusGeometry(hookRadius * 3, hookRadius, 8, 16, Math.PI);
				const hookTorus = new THREE.Mesh(hookTorusGeometry, hookMaterial);
				hookTorus.rotation.x = Math.PI / 2;
				hookTorus.position.y = -hookLength;
				hookTorus.castShadow = true;
				hookGroup.add(hookTorus);
				
				hookGroup.position.set(armLength, -sheaveRadius - 0.05, 0);
				group.add(hookGroup);
				
				// 6. CORDA (linea tratteggiata)
				const ropePoints = [
					new THREE.Vector3(armLength, 0, 0),
					new THREE.Vector3(armLength, -ropeLength, 0)
				];
				const ropeGeometry = new THREE.BufferGeometry().setFromPoints(ropePoints);
				const ropeMaterial = new THREE.LineDashedMaterial({
					color: 0x333333,
					linewidth: 2,
					dashSize: 0.05,
					gapSize: 0.03
				});
				const rope = new THREE.Line(ropeGeometry, ropeMaterial);
				rope.computeLineDistances();
				group.add(rope);
				
				// Posiziona e ruota il gruppo
				group.position.set(x, y, z);
				group.rotation.order = 'YXZ';
				group.rotation.y = rotation - Math.PI / 2; // Compensazione 90° antiorario
				
				return group;
			}

			function createCustomPole(obj) {
				const [x, y, z] = obj.position;
				const [width, height, depth] = obj.dimensions;
				const customDirection = obj.customDirection || [0, 1, 0];
				
				const group = new THREE.Group();
				
				// Colore arancione per distinguerlo dai montanti standard
				const poleColor = 0xff6600;
				
				const poleMaterial = new THREE.MeshStandardMaterial({
					color: poleColor,
					metalness: 0.7,
					roughness: 0.3
				});
				
				// Crea cilindro
				const radius = width / 2;
				const poleGeometry = new THREE.CylinderGeometry(radius, radius, height, 12);
				const pole = new THREE.Mesh(poleGeometry, poleMaterial);
				pole.castShadow = true;
				
				// Applica la rotazione custom basata sulla direzione
				const direction = new THREE.Vector3(customDirection[0], customDirection[1], customDirection[2]);
				const up = new THREE.Vector3(0, 1, 0);
				
				// Se la direzione non è verticale, calcola la rotazione
				if (!direction.equals(up)) {
					const quaternion = new THREE.Quaternion();
					quaternion.setFromUnitVectors(up, direction.normalize());
					pole.quaternion.copy(quaternion);
				}
				
				group.add(pole);
				
				// Posiziona il gruppo
				group.position.set(x, y, z);
				
				return group;
			}

			function addPulleyDimensions(obj) {
				// Label opzionale per pulley - può essere esteso
			}

			function addCustomPoleDimensions(obj) {
				// Label opzionale per custom poles - può essere esteso
			}

			// ********************
			// Center camera on scaffolding
			// ********************
			function centerCamera() {
				if (!scaffoldingGroup) return;

				const box = new THREE.Box3().setFromObject(scaffoldingGroup);
				const center = box.getCenter(new THREE.Vector3());
				const size = box.getSize(new THREE.Vector3());
				
				const distance = Math.max(size.x, size.y, size.z) * 1.5 + 5;
				camera.position.set(
					center.x + distance * 0.7,
					center.y + distance * 0.5,
					center.z + distance * 0.7
				);
				
				controls.target.copy(center);
				controls.update();
				
				console.log('Camera positioned:', {
					center: center,
					bounds: { size },
					cameraPos: camera.position
				});
			}

			// ********************
			// Animation loop
			// ********************
			function animate() {
				requestAnimationFrame(animate);
				controls.update();
				
				// Update label orientations to always face camera
				scene.traverse((object) => {
					if (object.userData.isLabel) {
						object.lookAt(camera.position);
					}
				});
				
				renderer.render(scene, camera);
			}

			// ********************
			// Control functions
			// ********************
			function resetView() {
				centerCamera();
			}

			function toggleLabels() {
				const checkbox = document.getElementById('toggleLabelsCheckbox');
				showLabels = checkbox.checked;
				
				if (labelsGroup) {
					if (accountingViewActive) {
						// In accounting view, only toggle dimension labels, keep ID labels visible
						labelsGroup.children.forEach(label => {
							if (label.userData.isIDLabel) {
								// Always keep ID labels visible in accounting view
								label.visible = true;
							} else {
								// Toggle dimension labels based on showLabels
								label.visible = showLabels;
							}
						});
					} else {
						// Normal mode: toggle all labels
						labelsGroup.children.forEach(label => {
							label.visible = showLabels;
						});
					}
				}
			}
			
			function toggleDimensionArrows() {
				const checkbox = document.getElementById('toggleArrowsCheckbox');
				showDimensionArrows = checkbox.checked;
				
				if (dimensionArrowsGroup) {
					dimensionArrowsGroup.visible = showDimensionArrows;
				}
			}
			
			function toggleWireframe() {
				const checkbox = document.getElementById('toggleWireframeCheckbox');
				wireframeMode = checkbox.checked;
				
				scaffoldingGroup.traverse((object) => {
					if (object.isMesh && object.material) {
						object.material.wireframe = wireframeMode;
					}
				});
			}
			
			function toggleAccountingView() {
				const checkbox = document.getElementById('accountingViewCheckbox');
				accountingViewActive = checkbox.checked;
				const panel = document.getElementById('accountingPanel');
				
				if (accountingViewActive) {
					// Show accounting panel
					panel.style.display = 'block';
					
					// Generate accounting view content
					generateAccountingContent();
					
					// Force ID labels visible, hide dimension labels and arrows
					if (labelsGroup) {
						labelsGroup.children.forEach(label => {
							if (label.userData.isIDLabel) {
								// Always show ID labels in accounting view
								label.visible = true;
							} else {
								// Hide dimension labels
								label.visible = false;
							}
						});
					}
					if (dimensionArrowsGroup) dimensionArrowsGroup.visible = false;
				} else {
					// Hide accounting panel
					panel.style.display = 'none';
					
					// Restore labels visibility based on showLabels state
					if (labelsGroup) {
						labelsGroup.children.forEach(label => {
							label.visible = showLabels;
						});
					}
					// Restore dimension arrows visibility based on showDimensionArrows state
					if (dimensionArrowsGroup) {
						dimensionArrowsGroup.visible = showDimensionArrows;
					}
				}
			}
			
			function generateAccountingContent() {
				if (!scaffoldingData || !scaffoldingData.objects) {
					document.getElementById('accountingPanel').innerHTML = `
						<h3>📊 Vista Contabile</h3>
						<p style="color: #666;">Nessun dato disponibile</p>
					`;
					return;
				}
				
				const allObjects = scaffoldingData.objects;
				// Filtra solo le structures (escludi platforms, stairs, railings, pole, pulley) - case insensitive
				const structures = allObjects.filter(obj => {
					const type = (obj.type || '').toLowerCase();
					return type !== 'platform' && type !== 'stairs' && type !== 'railing' && type !== 'pole' && type !== 'pulley';
				});
				
				// Filtra i platform per contare quelli di ogni struttura
				const platforms = allObjects.filter(obj => {
					const type = (obj.type || '').toLowerCase();
					return type === 'platform';
				});
				
				let html = '<h3>📊 Vista Contabile</h3>';
				
				// Raggruppa strutture per prime due cifre dell'HID (es. "2.2")
				const groupedStructures = {};
				
				structures.forEach((obj, index) => {
					const hid = obj.hid || 'N/A';
					const hidParts = hid.toString().split('.');
					const groupKey = hidParts.length >= 2 ? `${hidParts[0]}.${hidParts[1]}` : hid;
					
					if (!groupedStructures[groupKey]) {
						groupedStructures[groupKey] = [];
					}
					
					groupedStructures[groupKey].push({
						...obj,
						originalIndex: index
					});
				});
				
				// Analizza ogni gruppo di strutture
				let groupIndex = 1;
				for (const [groupKey, groupStructures] of Object.entries(groupedStructures)) {
					const isMultiple = groupStructures.length > 1;
					
					// Calcola volume totale e calpestabile del gruppo
					let totalVolume = 0;
					let totalWalkable = 0;
					
					groupStructures.forEach(obj => {
						const [w, h, d] = obj.dimensions || [0, 0, 0];
						const volume = w * h * d;
						totalVolume += volume;
						
						// Conta i platform associati a questa struttura
						const structurePlatforms = platforms.filter(p => p.parentStructure === obj.id);
						const numPlatforms = structurePlatforms.length;
						
						// Calcola calpestabile: numero platform * W * D
						const walkable = numPlatforms * w * d;
						totalWalkable += walkable;
					});
					
					const firstObj = groupStructures[0];
					const type = firstObj.type || 'Unknown';
					const [x, y, z] = firstObj.position || [0, 0, 0];
					const id = firstObj.id || 'N/A';
					
					// Calcola l'altezza della base da terra
					const [w, h, d] = firstObj.dimensions || [0, 0, 0];
					const baseHeight = y - (h / 2);
					const isElevated = baseHeight > 0.01;
					
					// Aggiungi item del gruppo
					html += `
						<div class="accounting-item">
							<div class="accounting-item-type">${type} #${groupIndex}</div>
							<div class="accounting-dimensions">
								<strong>HID:</strong> ${groupKey}${isMultiple ? ' (gruppo)' : ''} | <strong>ID:</strong> ${id}<br>`;
					
					if (isMultiple) {
						// Mostra dimensioni come sottocategorie
						html += `<strong>Dimensioni:</strong><br>`;
						groupStructures.forEach((obj, idx) => {
							const [w, h, d] = obj.dimensions || [0, 0, 0];
							const hid = obj.hid || 'N/A';
							html += `&nbsp;&nbsp;└─ ${hid}: W: ${w.toFixed(2)} m | H: ${h.toFixed(2)} m | D: ${d.toFixed(2)} m<br>`;
						});
					} else {
						// Mostra dimensioni normalmente
						html += `<strong>W:</strong> ${w.toFixed(2)} m | 
								<strong>H:</strong> ${h.toFixed(2)} m | 
								<strong>D:</strong> ${d.toFixed(2)} m<br>`;
					}
					
					// Mostra volume totale e calpestabile
					html += `<strong>Volume totale:</strong> ${totalVolume.toFixed(2)} m³<br>`;
					html += `<strong>Calpestabile totale:</strong> ${totalWalkable.toFixed(2)} m²`;
					
					if (isElevated) {
						html += `<br><strong>Base da terra:</strong> ${baseHeight.toFixed(2)} m`;
					}
					
					html += `
							</div>
						</div>
					`;
					
					groupIndex++;
				}
				
				document.getElementById('accountingPanel').innerHTML = html;
			}

			// ********************
			// Resize handler
			// ********************
			window.addEventListener('resize', () => {
				const container = document.getElementById('jscad');
				const containerRect = container.getBoundingClientRect();
				const width = containerRect.width;
				const height = containerRect.height;
				
				camera.aspect = width / height;
				camera.updateProjectionMatrix();
				renderer.setSize(width, height);
			});

			// ********************
			// Initialize when page loads
			// ********************
			document.addEventListener('DOMContentLoaded', () => {
				loadScaffoldingData();
			});

			// Make functions globally accessible
			window.resetView = resetView;
			window.toggleLabels = toggleLabels;
			window.toggleDimensionArrows = toggleDimensionArrows;
			window.toggleWireframe = toggleWireframe;
			window.toggleAccountingView = toggleAccountingView;
		</script>
		{/literal}
			
		<div class="btn-toolbar pull-right">
			<button class="btn btn-default js-cancel" onclick="window.history.back();">
				{$Captions->GetMessageString('Close')}
			</button>    
		</div>
	</div>
</div>
