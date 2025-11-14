const app = {
    scene: null,
    cameras: {},
    renderers: {},
    controls: {},
    transformControls: null,
    objects: [],
    selectedId: null,
    hoveredId: null,
    snapEnabled: true,
    snapToObjectEnabled: true,
    snapThreshold: 0.4,          // ✅ Distanza in metri per attivare lo snap
    snapPreviewLine: null,
    meshes: {},
    boundingBoxes: {},
    highlightBoxes: {},
    currentLevel: 0,
    levelHeight: 2.0,
    sliderPreview: null,
    currentStructureForSlider: null,
    currentView: 'perspective',
    history: [],
    historyIndex: -1,
    maxHistorySize: 50,
    axisLabels: [],
    lastLabelUpdate: 0,
    pendingRailingData: null,
    
    // 🔧 Sistema inserimento montanti
    poleInsertMode: false,
    poleInsertFirstPoint: null,
    poleInsertFirstStructure: null,
    poleInsertPreviewLine: null,
    poleInsertMarker: null,
    poleInsertFirstMarker: null,  // Marker per il punto A fisso
    hoveredPole: null,
    isSnappedTo45: false,
    
    componentTypes: {
        structure: { name: 'Struttura', color: '#94a3b8', defaultSize: [2, 3, 2] },
        platform: { name: 'Piano', color: '#94a3b8', defaultSize: [3, 0.05, 1.5] },
        stairs: { name: 'Scala', color: '#60a5fa', defaultSize: [1, 2, 0.3] },
        railing: { name: 'Parapetto', color: '#fbbf24', defaultSize: [3, 1, 0.05] },
        railings: { name: 'Set Parapetti', color: '#fbbf24', defaultSize: [3, 1, 3] },
        pole: { name: 'Montante', color: '#a78bfa', defaultSize: [0.1, 2, 0.1] },
        pulley: { name: 'Attacco Paranco', color: '#ef4444', defaultSize: [2, 1, 2] }
    },
    
    init() {
        this.scene = new THREE.Scene();
        //this.scene.scale.z = -1;
        this.scene.background = new THREE.Color(0x1e293b);
        
        this.cameras.main = new THREE.PerspectiveCamera(50, 1, 0.1, 1000);
        this.cameras.main.position.set(12, 10, 12);

        const container = document.getElementById('viewport-main');
        const aspect = container.clientWidth / container.clientHeight;
        const frustumSize = 20;

        // Camera ortografica - Vista dall'alto
        this.cameras.top = new THREE.OrthographicCamera(
            frustumSize * aspect / -2,
            frustumSize * aspect / 2,
            frustumSize / 2,
            frustumSize / -2,
            0.1,
            1000
        );
        this.cameras.top.position.set(0, 50, 0);
        this.cameras.top.lookAt(0, 0, 0);

        // Camera ortografica - Vista frontale
        this.cameras.front = new THREE.OrthographicCamera(
            frustumSize * aspect / -2,
            frustumSize * aspect / 2,
            frustumSize / 2,
            frustumSize / -2,
            0.1,
            1000
        );
        this.cameras.front.position.set(0, 5, 30);
        this.cameras.front.lookAt(0, 5, 0);

        // Camera ortografica - Vista retro
        this.cameras.back = new THREE.OrthographicCamera(
            frustumSize * aspect / -2,
            frustumSize * aspect / 2,
            frustumSize / 2,
            frustumSize / -2,
            0.1,
            1000
        );
        this.cameras.back.position.set(0, 5, -30);
        this.cameras.back.lookAt(0, 5, 0);

        // Camera ortografica - Vista sinistra
        this.cameras.left = new THREE.OrthographicCamera(
            frustumSize * aspect / -2,
            frustumSize * aspect / 2,
            frustumSize / 2,
            frustumSize / -2,
            0.1,
            1000
        );
        this.cameras.left.position.set(-30, 5, 0);
        this.cameras.left.lookAt(0, 5, 0);

        // Camera ortografica - Vista destra
        this.cameras.right = new THREE.OrthographicCamera(
            frustumSize * aspect / -2,
            frustumSize * aspect / 2,
            frustumSize / 2,
            frustumSize / -2,
            0.1,
            1000
        );
        this.cameras.right.position.set(30, 5, 0);
        this.cameras.right.lookAt(0, 5, 0);

        const renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.shadowMap.enabled = false;
        container.appendChild(renderer.domElement);
        this.renderers.main = renderer;

        const orbitControls = new THREE.OrbitControls(this.cameras.main, renderer.domElement);
        // Inerzia camera, se messo a true togliere il commento dalla riga sotto per controllarne l'intesità
        orbitControls.enableDamping = false;
        // orbitControls.dampingFactor = 0.05;
        this.controls.orbit = orbitControls;

        this.transformControls = new THREE.TransformControls(this.cameras.main, renderer.domElement);
        this.transformControls.setMode('translate');
        this.transformControls.setTranslationSnap(0.01);
        this.transformControls.space = 'local';
        this.scene.add(this.transformControls);

        this.transformControls.addEventListener('dragging-changed', (event) => {
            orbitControls.enabled = !event.value;
        });

        let lastPosition = null;

        this.transformControls.addEventListener('mouseDown', () => {
            if (this.selectedId) {
                const mesh = this.meshes[this.selectedId];
                if (mesh) {
                    lastPosition = mesh.position.clone();
                }
            }
            this.saveHistory();
        });

        this.transformControls.addEventListener('objectChange', () => {
            if (this.selectedId) {
                const obj = this.objects.find(o => o.id === this.selectedId);
                const mesh = this.meshes[this.selectedId];
                if (obj && mesh) {
                    const minY = obj.dimensions[1] / 2;
                    if (mesh.position.y < minY) {
                        mesh.position.y = minY;
                    }
                    
                    if (obj.type === 'platform' && obj.parentStructure) {
                        const parentStructure = this.objects.find(o => o.id === obj.parentStructure);
                        
                        if (parentStructure) {
                            const structureMaxY = parentStructure.position[1] + parentStructure.dimensions[1] / 2;
                            const hasRailings = this.objects.some(o => 
                                o.parentPlatform === obj.id && o.type === 'railings'
                            );
                            
                            let platformMaxY;
                            if (hasRailings) {
                                const railingHeight = 1.0;
                                platformMaxY = structureMaxY - railingHeight;
                            } else {
                                platformMaxY = structureMaxY;
                            }
                            
                            if (mesh.position.y > platformMaxY) {
                                mesh.position.y = platformMaxY;
                            }
                        }
                    }
                    
                    // ✅ Vincolo per scale e parapetti: non possono scendere sotto il piano padre
                    if ((obj.type === 'stairs' || obj.type === 'railings') && obj.parentPlatform) {
                        const parentPlatform = this.objects.find(o => o.id === obj.parentPlatform);
                        
                        if (parentPlatform) {
                            // Calcola la Y minima: superficie superiore del platform + metà altezza oggetto
                            const platformTopY = parentPlatform.position[1];
                            const objMinY = platformTopY + obj.dimensions[1] / 2;
                            
                            if (mesh.position.y < objMinY) {
                                mesh.position.y = objMinY;
                            }
                        }
                    }
                    
                    if (lastPosition) {
                        const delta = new THREE.Vector3().subVectors(mesh.position, lastPosition);
                        this.moveChildren(obj.id, delta);
                        lastPosition.copy(mesh.position);
                    }
                    
                    obj.position = [mesh.position.x, mesh.position.y, mesh.position.z];
                    
                    if (obj.type === 'structure' && mesh.userData.visibleWireframe) {
                        mesh.userData.visibleWireframe.position.copy(mesh.position);
                    }
                    
                    this.updateBoundingBox(obj.id);
                    this.updatePropertiesPanel();
                    
                    // ✅ Mostra preview dello snap per strutture
                    // ✅ Gestione colori e preview snap
                    if (obj.type === 'structure' && this.snapToObjectEnabled) {
                        const snapResult = this.findObjectSnapPosition(this.selectedId);
                        
                        // Rimuovi preview precedente
                        if (this.snapPreviewLine) {
                            this.scene.remove(this.snapPreviewLine);
                            this.snapPreviewLine = null;
                        }
                        
                        const hbox = this.highlightBoxes[this.selectedId];
                        
                        if (snapResult) {
                            // C'è snap disponibile - VERDE
                            const lineGeometry = new THREE.BufferGeometry().setFromPoints([
                                mesh.position.clone(),
                                snapResult.position
                            ]);
                            const lineMaterial = new THREE.LineBasicMaterial({
                                color: 0x00ff00,
                                linewidth: 3,
                                transparent: true,
                                opacity: 0.8
                            });
                            this.snapPreviewLine = new THREE.Line(lineGeometry, lineMaterial);
                            this.scene.add(this.snapPreviewLine);
                            
                            if (hbox) {
                                const boxes = Array.isArray(hbox) ? hbox : [hbox];
                                boxes.forEach(h => {
                                    h.material.color.setHex(0x00ff00);
                                    h.material.opacity = 1;
                                });
                            }
                        } else {
                            // NON c'è snap - colore normale arancione
                            if (hbox) {
                                const boxes = Array.isArray(hbox) ? hbox : [hbox];
                                boxes.forEach(h => {
                                    h.material.color.setHex(0xf59e0b);
                                    h.material.opacity = 1;
                                });
                            }
                        }
                    }

                    // Gestione collisioni (ROSSO se collide)
                    const hasCollision = this.hasCollision(this.selectedId);
                    const warningEl = document.getElementById('collisionWarning');
                    if (hasCollision) {
                        const hbox = this.highlightBoxes[this.selectedId];
                        if (hbox) {
                            const boxes = Array.isArray(hbox) ? hbox : [hbox];
                            boxes.forEach(h => {
                                h.material.color.setHex(0xff0000);
                                h.material.opacity = 1;
                            });
                        }
                        warningEl.classList.add('active');
                    } else {
                        warningEl.classList.remove('active');
                    }
                }
            }
        });
        
        // 🔴 SNAP AL BORDO quando rilascio
        this.transformControls.addEventListener('mouseUp', () => {
            document.getElementById('collisionWarning').classList.remove('active');
            
            // Rimuovi preview snap
            if (this.snapPreviewLine) {
                this.scene.remove(this.snapPreviewLine);
                this.snapPreviewLine = null;
            }
            
            if (this.selectedId) {
                const obj = this.objects.find(o => o.id === this.selectedId);
                const mesh = this.meshes[this.selectedId];
                
                // ✅ Applica snap a oggetto per strutture
                if (obj && obj.type === 'structure' && this.snapToObjectEnabled) {
                    const snapResult = this.findObjectSnapPosition(this.selectedId);
                    if (snapResult) {
                        const delta = new THREE.Vector3().subVectors(snapResult.position, mesh.position);
                        
                        mesh.position.copy(snapResult.position);
                        obj.position = [snapResult.position.x, snapResult.position.y, snapResult.position.z];
                        
                        if (mesh.userData.visibleWireframe) {
                            mesh.userData.visibleWireframe.position.copy(snapResult.position);
                        }
                        
                        this.updateBoundingBox(this.selectedId);
                        this.moveChildren(this.selectedId, delta);
                        
                        console.log(`✅ Snap applicato: ${snapResult.edge.direction} verso struttura ${snapResult.edge.structure.id}`);
                    }
                }
                
                // ✅ SNAP ANTI-COLLISIONE ITERATIVO - Risolve collisioni multiple
                let collisionIterations = 0;
                const maxIterations = 5; // Limite per evitare loop infiniti
                
                while (obj && this.hasCollision(this.selectedId) && collisionIterations < maxIterations) {
                    console.log(`🔧 Iterazione anti-collisione #${collisionIterations + 1}`);
                    
                    const snapPos = this.findSnapPosition(this.selectedId);
                    if (snapPos) {
                        const delta = new THREE.Vector3().subVectors(snapPos, mesh.position);
                        
                        mesh.position.copy(snapPos);
                        obj.position = [snapPos.x, snapPos.y, snapPos.z];
                        
                        if (mesh.userData.visibleWireframe) {
                            mesh.userData.visibleWireframe.position.copy(snapPos);
                        }
                        
                        this.updateBoundingBox(this.selectedId);
                        this.moveChildren(this.selectedId, delta);
                        
                        console.log(`✅ Snap ${collisionIterations + 1} applicato: X=${snapPos.x.toFixed(3)}, Y=${snapPos.y.toFixed(3)}, Z=${snapPos.z.toFixed(3)}`);
                    } else {
                        console.warn(`⚠️ Impossibile trovare posizione valida all'iterazione ${collisionIterations + 1}`);
                        break;
                    }
                    
                    collisionIterations++;
                }
                
                if (collisionIterations > 0) {
                    console.log(`✓ Risolte ${collisionIterations} collisioni`);
                }
                
                if (collisionIterations >= maxIterations) {
                    console.error(`❌ Limite iterazioni raggiunto, potrebbero rimanere collisioni`);
                }
                
                // ✅ VINCOLO TERRENO dopo tutte le correzioni
                if (obj && mesh) {
                    const minY = obj.dimensions[1] / 2;
                    if (mesh.position.y < minY) {
                        console.warn(`⚠️ Oggetto sotto il terreno, correzione finale applicata`);
                        
                        const oldY = mesh.position.y;
                        mesh.position.y = minY;
                        obj.position[1] = minY;
                        
                        const correctionDelta = new THREE.Vector3(0, minY - oldY, 0);
                        
                        if (mesh.userData.visibleWireframe) {
                            mesh.userData.visibleWireframe.position.copy(mesh.position);
                        }
                        
                        this.updateBoundingBox(this.selectedId);
                        this.moveChildren(this.selectedId, correctionDelta);
                        
                        // ✅ Verifica finale collisione dopo correzione terreno
                        if (this.hasCollision(this.selectedId)) {
                            console.warn(`⚠️ Collisione dopo correzione terreno, ultima iterazione`);
                            const finalSnapPos = this.findSnapPosition(this.selectedId);
                            if (finalSnapPos) {
                                const finalDelta = new THREE.Vector3().subVectors(finalSnapPos, mesh.position);
                                
                                mesh.position.copy(finalSnapPos);
                                obj.position = [finalSnapPos.x, finalSnapPos.y, finalSnapPos.z];
                                
                                if (mesh.userData.visibleWireframe) {
                                    mesh.userData.visibleWireframe.position.copy(finalSnapPos);
                                }
                                
                                this.updateBoundingBox(this.selectedId);
                                this.moveChildren(this.selectedId, finalDelta);
                            }
                        }
                    }
                }    

                // ✅ RESET COLORI - Ripristina sempre i colori normali dopo il rilascio
                this.updateVisualStates();

                // 🔧 Elimina montanti custom figli se la struttura è stata spostata
                if (obj && obj.type === 'structure') {
                    const customPolesToDelete = this.objects.filter(o => 
                        o.isCustomPole && o.parent === obj.id
                    );
                    
                    if (customPolesToDelete.length > 0) {
                        console.log(`🗑️ Eliminazione ${customPolesToDelete.length} montanti custom dalla struttura spostata`);
                        
                        customPolesToDelete.forEach(pole => {
                            // Rimuovi mesh dalla scena
                            if (this.meshes[pole.id]) {
                                this.scene.remove(this.meshes[pole.id]);
                                delete this.meshes[pole.id];
                            }
                            
                            // Rimuovi bounding box
                            if (this.boundingBoxes[pole.id]) {
                                this.scene.remove(this.boundingBoxes[pole.id]);
                                delete this.boundingBoxes[pole.id];
                            }
                            
                            // Rimuovi highlight box
                            if (this.highlightBoxes[pole.id]) {
                                this.scene.remove(this.highlightBoxes[pole.id]);
                                delete this.highlightBoxes[pole.id];
                            }
                            
                            // Rimuovi dall'array objects
                            const index = this.objects.findIndex(o => o.id === pole.id);
                            if (index !== -1) {
                                this.objects.splice(index, 1);
                            }
                        });
                        
                        // Deseleziona se avevi selezionato un montante eliminato
                        if (this.selectedId && customPolesToDelete.some(p => p.id === this.selectedId)) {
                            this.selectObject(null);
                        }
                    }
                }
            }
        });

        this.raycaster = new THREE.Raycaster();
        this.mouse = new THREE.Vector2();

        renderer.domElement.addEventListener('mousemove', (event) => {
            const rect = renderer.domElement.getBoundingClientRect();
            this.mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            this.mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
            
            // 🔧 Se siamo in modalità inserimento montanti, usa la logica specifica
            if (this.poleInsertMode) {
                this.updatePoleInsertHover();
                return;
            }
            
            // ✅ Usa la camera attiva corrente invece di sempre la main
            const activeCamera = this.controls.orbit.object;
            this.raycaster.setFromCamera(this.mouse, activeCamera);
            
            // Flatten dei bounding boxes
            const selectableMeshes = [];
            Object.entries(this.boundingBoxes).forEach(([id, bbox]) => {
                if (Array.isArray(bbox)) {
                    selectableMeshes.push(...bbox);
                } else {
                    selectableMeshes.push(bbox);
                }
            });
            
            const intersects = this.raycaster.intersectObjects(selectableMeshes, false);
            
            let newHoveredId = null;
            
            if (intersects.length > 0) {
                const bbox = intersects[0].object;
                newHoveredId = bbox.userData.objectId;
            }
            
            if (newHoveredId !== this.hoveredId) {
                this.setHover(newHoveredId);
            }
        });

        renderer.domElement.addEventListener('click', (event) => {
            // 🔧 Se siamo in modalità inserimento montanti, usa la logica specifica
            if (this.poleInsertMode) {
                this.handlePoleInsertClick();
                return;
            }
            
            const rect = renderer.domElement.getBoundingClientRect();
            this.mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            this.mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
            
            // ✅ Usa la camera attiva corrente invece di sempre la main
            const activeCamera = this.controls.orbit.object;
            this.raycaster.setFromCamera(this.mouse, activeCamera);
            
            // Flatten dei bounding boxes (gestisce sia array che singoli)
            const selectableMeshes = [];
            Object.entries(this.boundingBoxes).forEach(([id, bbox]) => {
                if (Array.isArray(bbox)) {
                    selectableMeshes.push(...bbox);
                } else {
                    selectableMeshes.push(bbox);
                }
            });
            
            const intersects = this.raycaster.intersectObjects(selectableMeshes, false);
            
            if (intersects.length > 0) {
                const bbox = intersects[0].object;
                const id = bbox.userData.objectId;
                this.selectObject(id);
                return;
            } else {
                this.selectObject(null);
            }
        });

        window.addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key === 'z') {
                event.preventDefault();
                this.undo();
            }
            if ((event.ctrlKey || event.metaKey) && event.key === 'y') {
                event.preventDefault();
                this.redo();
            }
        });
        
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
        this.scene.add(ambientLight);
        
        const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
        directionalLight.position.set(15, 25, 15);
        directionalLight.castShadow = true;
        this.scene.add(directionalLight);

        // Crea il piano terra
        const groundGeometry = new THREE.PlaneGeometry(100, 100);
        const groundMaterial = new THREE.MeshStandardMaterial({ 
            color: 0x334155,
            roughness: 0.8
        });
        const ground = new THREE.Mesh(groundGeometry, groundMaterial);
        ground.rotation.x = -Math.PI / 2;
        ground.receiveShadow = true;
        this.scene.add(ground);
        
        const gridHelper = new THREE.GridHelper(100, 200, 0x475569, 0x334155);
        gridHelper.position.y = 0.01;
        this.scene.add(gridHelper);

        // ✅ Piano orizzonte per separazione cielo/terra nelle viste ortogonali
        // Piano "cielo" - parte superiore (sopra Y=0)
        const horizonSkyGeometry = new THREE.PlaneGeometry(200, 100);
        const horizonSkyMaterial = new THREE.MeshBasicMaterial({ 
            color: 0x475569,  // Grigio più chiaro
            side: THREE.DoubleSide,
            transparent: false
        });
        this.horizonSky = new THREE.Mesh(horizonSkyGeometry, horizonSkyMaterial);
        this.horizonSky.position.set(0, 50, -100); // Lontano dietro
        this.horizonSky.visible = false; // Inizialmente nascosto (vista prospettica)
        this.scene.add(this.horizonSky);
        
        // Piano "terra" - parte inferiore (sotto Y=0)
        const horizonGroundGeometry = new THREE.PlaneGeometry(200, 100);
        const horizonGroundMaterial = new THREE.MeshBasicMaterial({ 
            color: 0x1e293b,  // Colore attuale dello sfondo
            side: THREE.DoubleSide,
            transparent: false
        });
        this.horizonGround = new THREE.Mesh(horizonGroundGeometry, horizonGroundMaterial);
        this.horizonGround.position.set(0, -50, -100); // Lontano dietro
        this.horizonGround.visible = false; // Inizialmente nascosto
        this.scene.add(this.horizonGround);
        
        this.createAxes();
        
        window.addEventListener('resize', () => this.onResize());
        this.animate();
    },
    
    createAxes() {
        const axisLength = 50;
        
        // Assi principali
        const xGeometry = new THREE.BufferGeometry().setFromPoints([
            new THREE.Vector3(0, 0, 0), new THREE.Vector3(axisLength, 0, 0)
        ]);
        this.scene.add(new THREE.Line(xGeometry, new THREE.LineBasicMaterial({ color: 0xff0000 })));
        
        const yGeometry = new THREE.BufferGeometry().setFromPoints([
            new THREE.Vector3(0, 0, 0), new THREE.Vector3(0, axisLength, 0)
        ]);
        this.scene.add(new THREE.Line(yGeometry, new THREE.LineBasicMaterial({ color: 0x00ff00 })));
        
        const zGeometry = new THREE.BufferGeometry().setFromPoints([
            new THREE.Vector3(0, 0, 0), new THREE.Vector3(0, 0, axisLength)
        ]);
        this.scene.add(new THREE.Line(zGeometry, new THREE.LineBasicMaterial({ color: 0x0000ff })));
        
        // Tacchette sugli assi
        for (let i = 0.5; i <= axisLength; i += 0.5) {
            const isFullMeter = i % 1 === 0;
            const tickSize = isFullMeter ? 0.1 : 0.05; // Tacchette grandi per i metri interi
            
            // Tacchette asse X (rosse)
            const xTickGeometry = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(i, -tickSize, 0),
                new THREE.Vector3(i, tickSize, 0)
            ]);
            this.scene.add(new THREE.Line(xTickGeometry, new THREE.LineBasicMaterial({ 
                color: 0xff0000,
                linewidth: isFullMeter ? 20 : 10
            })));
            
            // Tacchette asse Y (verdi)
            const yTickGeometry = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(-tickSize, i, 0),
                new THREE.Vector3(tickSize, i, 0)
            ]);
            this.scene.add(new THREE.Line(yTickGeometry, new THREE.LineBasicMaterial({ 
                color: 0x00ff00,
                linewidth: isFullMeter ? 20 : 10
            })));
            
            // Tacchette asse Z (blu)
            const zTickGeometry = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(0, -tickSize, i),
                new THREE.Vector3(0, tickSize, i)
            ]);
            this.scene.add(new THREE.Line(zTickGeometry, new THREE.LineBasicMaterial({ 
                color: 0x0000ff,
                linewidth: isFullMeter ? 20 : 10
            })));
        }
        
        // Label dinamici basati sulla distanza della camera
        this.updateAxisLabels = () => {
            if (this.axisLabels) {
                this.axisLabels.forEach(sprite => this.scene.remove(sprite));
            }
            this.axisLabels = [];
            
            const cameraDistance = this.cameras.main.position.length();
            let interval;
            
            if (cameraDistance < 15) {
                interval = 0.5;
            } else if (cameraDistance < 30) {
                interval = 1;
            } else if (cameraDistance < 60) {
                interval = 2;
            } else {
                interval = 5;
            }
            
            for (let i = interval; i <= axisLength; i += interval) {
                const labelText = i % 1 === 0 ? '  ' + i + 'm' : '  ' + i.toFixed(1) + 'm';
                const xLabel = this.createLabel(labelText, [i, 0, 0], '#ff0000', 'x');
                const yLabel = this.createLabel(labelText, [0, i, 0], '#00ff00', 'y');
                const zLabel = this.createLabel(labelText, [0, 0, i], '#0000ff', 'z');
                this.axisLabels.push(xLabel, yLabel, zLabel);
            }
        };

        this.updateAxisLabels();
    },
    
    createLabel(text, position, color, axis) {
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 256;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = color;
        ctx.font = 'bold 64px Arial';
        ctx.textBaseline = 'middle';
        ctx.scale(0.5, 0.5);
        switch (axis) {
            case 'x':
                ctx.textAlign = 'left';
                ctx.fillText(text, 500, 180);
                break;
            case 'y':
                ctx.textAlign = 'left';
                ctx.fillText(text, 300, 256);
                break;
            case 'z':
                ctx.textAlign = 'right';
                ctx.fillText(text, 512, 160);
                break;
        }
    
        // Abilita l'antialiasing per testo più pulito
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
            
        const texture = new THREE.CanvasTexture(canvas);
        texture.minFilter = THREE.LinearFilter;
        texture.magFilter = THREE.LinearFilter;

        const spriteMaterial = new THREE.SpriteMaterial({ 
            map: texture,
            depthTest: true,        // ✅ Mantieni il test di profondità
            depthWrite: false,      // ✅ NON scrivere nel depth buffer
            transparent: true       // ✅ Abilita trasparenza
        });

        const sprite = new THREE.Sprite(spriteMaterial);
        sprite.position.set(...position);
        sprite.scale.set(2, 1, 1);
        sprite.renderOrder = 999;  // ✅ Renderizza sempre per ultimo
        this.scene.add(sprite);
        return sprite; // ⬅️ AGGIUNGI QUESTO RETURN
    },
    
    addComponent(type) {
        this.saveHistory();
        
        const config = this.componentTypes[type];
        const levelY = this.currentLevel * this.levelHeight;
        
        const obj = {
            id: Date.now(),
            type: type,
            position: [0, levelY + config.defaultSize[1]/2, 0],
            dimensions: [...config.defaultSize],
            color: config.color,
            level: this.currentLevel
        };
        
        this.objects.push(obj);
        this.createMesh(obj);
        this.selectObject(obj.id);
        this.updatePropertiesPanel();
    },

    addStructureFromSelect(selectElement) {
        // Gestisci sia select che oggetto con valore
        const value = typeof selectElement === 'string' 
            ? selectElement 
            : (selectElement.value || selectElement);
        
        if (!value) return;
        
        this.saveHistory();
        
        // Parse dimensioni (formato: "2,3,2")
        const dimensions = value.split(',').map(Number);
        const levelY = this.currentLevel * this.levelHeight;
        
        const obj = {
            id: -Date.now(),
            type: 'structure',
            position: [0, levelY + dimensions[1]/2, 0],
            dimensions: dimensions,
            color: this.componentTypes['structure'].color,
            level: this.currentLevel
        };
        
        this.objects.push(obj);
        this.createMesh(obj);
        this.selectObject(obj.id);
        this.updatePropertiesPanel();
        
        // Reset select
        selectElement.value = '';
    },
    
    createMesh(obj) {
        if (obj.type === 'structure') {
            const group = new THREE.Group();
            group.position.set(...obj.position);
            
            const [width, height, depth] = obj.dimensions;
            
            // Crea i 4 montanti verticali blu agli angoli
            const poleRadius = 0.05;
            const poleGeometry = new THREE.CylinderGeometry(poleRadius, poleRadius, height, 16);
            const poleMaterial = new THREE.MeshStandardMaterial({ 
                color: 0x3b82f6,
                metalness: 0.5,
                roughness: 0.5
            });
            
            // Posizioni dei 4 angoli
            const corners = [
                [-width/2, 0, -depth/2],  // Anteriore sinistra
                [width/2, 0, -depth/2],   // Anteriore destra
                [-width/2, 0, depth/2],   // Posteriore sinistra
                [width/2, 0, depth/2]     // Posteriore destra
            ];
            
            corners.forEach(corner => {
                const pole = new THREE.Mesh(poleGeometry, poleMaterial);
                pole.position.set(...corner);
                pole.castShadow = true;
                pole.receiveShadow = true;
                group.add(pole);
            });
            
            // Wireframe orizzontale per i bordi superiore e inferiore
            const topBottomEdges = new THREE.Group();
            
            // Bordi orizzontali
            const edgeGeometry = new THREE.BoxGeometry(0.02, 0.02, depth);
            const edgeMaterial = new THREE.MeshStandardMaterial({ color: obj.color });
            
            // Bordi superiori
            const topEdges = [
                [-width/2, height/2, 0],
                [width/2, height/2, 0]
            ];
            
            topEdges.forEach(pos => {
                const edge = new THREE.Mesh(edgeGeometry, edgeMaterial);
                edge.position.set(...pos);
                topBottomEdges.add(edge);
            });
            
            // Bordi frontali e posteriori superiori
            const edgeGeometry2 = new THREE.BoxGeometry(width, 0.02, 0.02);
            
            const frontBackTop = [
                [0, height/2, -depth/2],
                [0, height/2, depth/2]
            ];
            
            frontBackTop.forEach(pos => {
                const edge = new THREE.Mesh(edgeGeometry2, edgeMaterial);
                edge.position.set(...pos);
                topBottomEdges.add(edge);
            });
            
            // Stessi bordi per il fondo
            const bottomEdges = [
                [-width/2, -height/2, 0],
                [width/2, -height/2, 0]
            ];
            
            bottomEdges.forEach(pos => {
                const edge = new THREE.Mesh(edgeGeometry, edgeMaterial);
                edge.position.set(...pos);
                topBottomEdges.add(edge);
            });
            
            const frontBackBottom = [
                [0, -height/2, -depth/2],
                [0, -height/2, depth/2]
            ];
            
            frontBackBottom.forEach(pos => {
                const edge = new THREE.Mesh(edgeGeometry2, edgeMaterial);
                edge.position.set(...pos);
                topBottomEdges.add(edge);
            });
            
            group.add(topBottomEdges);
            
            if (obj.rotation) {
                group.rotation.y = obj.rotation;
            }
            
            this.scene.add(group);
            this.meshes[obj.id] = group;
            
            // Crea bounding box per ogni montante
            this.createStructureBoundingBoxes(obj, corners);

        } else if (obj.type === 'stairs') {
            // ✅ CREA UN WRAPPER NON RUOTATO
            const wrapper = new THREE.Group();
            wrapper.position.set(...obj.position);
            
            const group = new THREE.Group();
            // ✅ group.position rimane (0,0,0) relativo al wrapper

            const montantGeometry = new THREE.BoxGeometry(0.05, obj.dimensions[1], 0.05);
            const montantMaterial = new THREE.MeshStandardMaterial({ color: obj.color });
            
            const leftMontant = new THREE.Mesh(montantGeometry, montantMaterial);
            leftMontant.position.x = -0.25;
            group.add(leftMontant);
            
            const rightMontant = new THREE.Mesh(montantGeometry, montantMaterial);
            rightMontant.position.x = 0.25;
            group.add(rightMontant);
            
            const pioloGeometry = new THREE.BoxGeometry(0.5, 0.03, 0.03);
            const pioloMaterial = new THREE.MeshStandardMaterial({ color: obj.color });
            
            const stepHeight = obj.dimensions[1] / 9;
            for (let i = 1; i <= 8; i++) {
                const piolo = new THREE.Mesh(pioloGeometry, pioloMaterial);
                piolo.position.y = -obj.dimensions[1]/2 + stepHeight * i;
                group.add(piolo);
            }

            // ✅ Imposta l'ordine delle rotazioni per le scale: prima Y (orizzontale), poi X (inclinazione)
            group.rotation.order = 'YXZ';
            
            if (obj.rotation) {
                group.rotation.y = obj.rotation;
            }
            
            if (obj.inclination) {
                group.rotation.x = obj.inclination;
            }
            
            wrapper.add(group);
            this.scene.add(wrapper);
            this.meshes[obj.id] = wrapper;  // ✅ Salva il wrapper, non il group
                    
            this.createBoundingBox(obj);
            
        } else if (obj.type === 'railing') {
            const group = new THREE.Group();
            group.position.set(...obj.position);
            
            const railGeometry = new THREE.BoxGeometry(obj.dimensions[0], 0.05, 0.05);
            const railMaterial = new THREE.MeshStandardMaterial({ color: obj.color });
            
            const lowerRail = new THREE.Mesh(railGeometry, railMaterial);
            lowerRail.position.y = 0;
            group.add(lowerRail);
            
            const upperRail = new THREE.Mesh(railGeometry, railMaterial);
            upperRail.position.y = 0.5;
            group.add(upperRail);
            
            const postGeometry = new THREE.BoxGeometry(0.05, 1, 0.05);
            const post1 = new THREE.Mesh(postGeometry, railMaterial);
            post1.position.x = -obj.dimensions[0]/2;
            post1.position.y = 0;
            group.add(post1);
            
            const post2 = new THREE.Mesh(postGeometry, railMaterial);
            post2.position.x = obj.dimensions[0]/2;
            post2.position.y = 0;
            group.add(post2);
            
            if (obj.rotation) {
                group.rotation.y = obj.rotation;
            }
            
            this.scene.add(group);
            this.meshes[obj.id] = group;
            
            this.createBoundingBox(obj);
            
        } else if (obj.type === 'railings') {
            const group = new THREE.Group();
            group.position.set(...obj.position);
            
            const pW = obj.dimensions[0];
            const pH = obj.dimensions[2];
            
            const railingsData = [
                { x: 0, y: 0, z: pH/2, width: pW, rotation: 0 },
                { x: 0, y: 0, z: -pH/2, width: pW, rotation: 0 },
                { x: -pW/2, y: 0, z: 0, width: pH, rotation: Math.PI/2 },
                { x: pW/2, y: 0, z: 0, width: pH, rotation: Math.PI/2 }
            ];
            
            railingsData.forEach(rail => {
                const railGroup = new THREE.Group();
                railGroup.position.set(rail.x, rail.y, rail.z);
                railGroup.rotation.y = rail.rotation;
                
                const railGeometry = new THREE.BoxGeometry(rail.width, 0.05, 0.05);
                const railMaterial = new THREE.MeshStandardMaterial({ color: obj.color });
                
                const lowerRail = new THREE.Mesh(railGeometry, railMaterial);
                lowerRail.position.y = 0;
                railGroup.add(lowerRail);
                
                const upperRail = new THREE.Mesh(railGeometry, railMaterial);
                upperRail.position.y = 0.5;
                railGroup.add(upperRail);
                
                const postGeometry = new THREE.BoxGeometry(0.05, 1, 0.05);
                const post1 = new THREE.Mesh(postGeometry, railMaterial);
                post1.position.x = -rail.width/2;
                post1.position.y = 0;
                railGroup.add(post1);
                
                const post2 = new THREE.Mesh(postGeometry, railMaterial);
                post2.position.x = rail.width/2;
                post2.position.y = 0;
                railGroup.add(post2);
                
                group.add(railGroup);
            });
            
            this.scene.add(group);
            this.meshes[obj.id] = group;
            
            this.createBoundingBox(obj);
            
        } else if (obj.type === 'pole' && obj.isCustomPole) {
            // Montante custom creato con il sistema di inserimento
            const poleRadius = obj.dimensions[0] / 2;
            const poleLength = obj.dimensions[1];
            
            // Crea gruppo per contenere cilindro + sfere
            const group = new THREE.Group();
            group.position.set(...obj.position);
            
            // Cilindro principale
            const geometry = new THREE.CylinderGeometry(poleRadius, poleRadius, poleLength, 16);
            const material = new THREE.MeshStandardMaterial({
                color: obj.color,
                metalness: 0.5,
                roughness: 0.5
            });
            
            const cylinder = new THREE.Mesh(geometry, material);
            cylinder.castShadow = true;
            cylinder.receiveShadow = true;
            group.add(cylinder);
            
            // 🔵 Sfera all'estremità inferiore
            const sphereGeometry = new THREE.SphereGeometry(poleRadius, 16, 16);
            const sphereMaterial = new THREE.MeshStandardMaterial({
                color: obj.color,
                metalness: 0.5,
                roughness: 0.5
            });
            
            const sphereBottom = new THREE.Mesh(sphereGeometry, sphereMaterial);
            sphereBottom.position.y = -poleLength / 2; // Base del cilindro
            sphereBottom.castShadow = true;
            sphereBottom.receiveShadow = true;
            group.add(sphereBottom);
            
            // 🔵 Sfera all'estremità superiore
            const sphereTop = new THREE.Mesh(sphereGeometry.clone(), sphereMaterial.clone());
            sphereTop.position.y = poleLength / 2; // Cima del cilindro
            sphereTop.castShadow = true;
            sphereTop.receiveShadow = true;
            group.add(sphereTop);
            
            // Usa quaternion per orientare il gruppo lungo la direzione custom
            if (obj.customDirection) {
                const targetDirection = new THREE.Vector3(...obj.customDirection);
                const cylinderAxis = new THREE.Vector3(0, 1, 0); // Asse Y (default del cilindro)
                
                // Calcola il quaternion che ruota l'asse Y verso la direzione target
                group.quaternion.setFromUnitVectors(cylinderAxis, targetDirection);
            }
            
            // NO WIREFRAME - cilindro liscio come richiesto
            
            this.scene.add(group);
            this.meshes[obj.id] = group;

            this.createBoundingBox(obj);

        } else if (obj.type === 'pulley') {
            // Attacco paranco - piramide con base pari al perimetro superiore della struttura parent
            const group = new THREE.Group();
            group.position.set(...obj.position);

            const [width, height, depth] = obj.dimensions;

            // Crea 4 facce triangolari per formare la piramide
            const pyramidHeight = 1.0; // Altezza fissa di 1m

            // Vertice superiore della piramide
            const apex = new THREE.Vector3(0, pyramidHeight, 0);

            // 4 vertici della base (corrispondenti al perimetro della base superiore della struttura)
            const baseVertices = [
                new THREE.Vector3(-width/2, 0, -depth/2),  // Anteriore sinistra
                new THREE.Vector3(width/2, 0, -depth/2),   // Anteriore destra
                new THREE.Vector3(width/2, 0, depth/2),    // Posteriore destra
                new THREE.Vector3(-width/2, 0, depth/2)    // Posteriore sinistra
            ];

            // Crea la geometria della piramide usando facce triangolari
            const geometry = new THREE.BufferGeometry();
            const vertices = [];
            const indices = [];

            // Aggiungi i vertici
            vertices.push(apex.x, apex.y, apex.z); // 0: apice
            baseVertices.forEach(v => {
                vertices.push(v.x, v.y, v.z);
            }); // 1-4: base

            // Crea le 4 facce laterali (triangoli)
            indices.push(0, 1, 2); // Faccia frontale
            indices.push(0, 2, 3); // Faccia destra
            indices.push(0, 3, 4); // Faccia posteriore
            indices.push(0, 4, 1); // Faccia sinistra

            // Crea la base (2 triangoli per il quadrato)
            indices.push(1, 4, 3);
            indices.push(1, 3, 2);

            geometry.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
            geometry.setIndex(indices);
            geometry.computeVertexNormals();

            const material = new THREE.MeshStandardMaterial({
                color: obj.color,
                side: THREE.DoubleSide,
                metalness: 0.3,
                roughness: 0.7
            });

            const pyramid = new THREE.Mesh(geometry, material);
            pyramid.castShadow = true;
            pyramid.receiveShadow = true;
            group.add(pyramid);

            // Aggiungi edges per evidenziare i bordi
            const edges = new THREE.EdgesGeometry(geometry);
            const line = new THREE.LineSegments(
                edges,
                new THREE.LineBasicMaterial({ color: 0x000000, linewidth: 2 })
            );
            pyramid.add(line);

            this.scene.add(group);
            this.meshes[obj.id] = group;

            this.createBoundingBox(obj);

        } else {
            const geometry = new THREE.BoxGeometry(...obj.dimensions);
            const material = new THREE.MeshStandardMaterial({
                color: obj.color,
                transparent: true,
                opacity: 0.7,
                roughness: 0.5
            });
            
            const mesh = new THREE.Mesh(geometry, material);
            mesh.position.set(...obj.position);
            mesh.castShadow = true;
            mesh.receiveShadow = true;
            
            const edges = new THREE.EdgesGeometry(geometry);
            const line = new THREE.LineSegments(
                edges,
                new THREE.LineBasicMaterial({ color: 0x000000, linewidth: 2 })
            );
            mesh.add(line);
            
            this.scene.add(mesh);
            this.meshes[obj.id] = mesh;
            
            this.createBoundingBox(obj);
        }
    },

    createStructureBoundingBoxes(obj, corners) {
        const mesh = this.meshes[obj.id];
        if (!mesh) return;
        
        const [width, height, depth] = obj.dimensions;
        const poleRadius = 0.05;
        const padding = 0.05;
        
        // Array per contenere i 4 bounding box
        this.boundingBoxes[obj.id] = [];
        this.highlightBoxes[obj.id] = [];
        
        corners.forEach((corner, index) => {
            // Bounding box cilindrico per ogni montante
            const bboxGeometry = new THREE.CylinderGeometry(
                poleRadius + padding,
                poleRadius + padding,
                height + padding * 2,
                16
            );
            const bboxMaterial = new THREE.MeshBasicMaterial({
                transparent: true,
                opacity: 0,
                depthWrite: false
            });
            
            const bbox = new THREE.Mesh(bboxGeometry, bboxMaterial);
            bbox.position.set(
                obj.position[0] + corner[0],
                obj.position[1],
                obj.position[2] + corner[2]
            );
            bbox.userData.objectId = obj.id;
            bbox.userData.poleIndex = index;
            
            this.scene.add(bbox);
            this.boundingBoxes[obj.id].push(bbox);
            
            // Highlight box per ogni montante
            const highlightGeometry = new THREE.CylinderGeometry(
                poleRadius + padding * 2,
                poleRadius + padding * 2,
                height + padding * 4,
                24
            );
            const highlightEdges = new THREE.EdgesGeometry(highlightGeometry);
            const highlightBox = new THREE.LineSegments(
                highlightEdges,
                new THREE.LineBasicMaterial({ 
                    color: 0xfbbf24,
                    linewidth: 3,
                    transparent: true,
                    opacity: 0,
                    depthWrite: false
                })
            );
            highlightBox.position.copy(bbox.position);
            
            this.scene.add(highlightBox);
            this.highlightBoxes[obj.id].push(highlightBox);
        });
    },
    
    createBoundingBox(obj) {
        const mesh = this.meshes[obj.id];
        if (!mesh) return;
        
        const box = new THREE.Box3().setFromObject(mesh);
        const size = new THREE.Vector3();
        box.getSize(size);
        const center = new THREE.Vector3();
        box.getCenter(center);

        // ✅ Riduzione bounding box per railings: -0.3m dal basso
        if (obj.type === 'railings' || obj.type === 'railing') {
            size.y -= 0.3;           // Riduce l'altezza di 0.3m
            center.y += 0.15;        // Sposta il centro verso l'alto di 0.15m
        }
        
        const padding = 0.1;
        const bboxGeometry = new THREE.BoxGeometry(
            size.x + padding,
            size.y + padding,
            size.z + padding
        );
        const bboxMaterial = new THREE.MeshBasicMaterial({
            transparent: true,
            opacity: 0,
            depthWrite: false
        });
        
        const bbox = new THREE.Mesh(bboxGeometry, bboxMaterial);
        bbox.position.copy(center);
        //bbox.position.set(center.x, center.y, -center.z);  // ✅ Inverti Z
        bbox.userData.objectId = obj.id;
        
        this.scene.add(bbox);
        this.boundingBoxes[obj.id] = bbox;
        
        const highlightGeometry = new THREE.BoxGeometry(
            size.x + padding * 2,
            size.y + padding * 2,
            size.z + padding * 2
        );
        const highlightEdges = new THREE.EdgesGeometry(highlightGeometry);
        const highlightBox = new THREE.LineSegments(
            highlightEdges,
            new THREE.LineBasicMaterial({ 
                color: 0xfbbf24,
                linewidth: 3,
                transparent: true,
                opacity: 0
            })
        );
        highlightBox.position.copy(center);
        //highlightBox.position.set(center.x, center.y, -center.z);  // ✅ Inverti Z

        this.scene.add(highlightBox);
        this.highlightBoxes[obj.id] = highlightBox;
    },
    
    updateBoundingBox(id) {
        const bbox = this.boundingBoxes[id];
        const highlightBox = this.highlightBoxes[id];
        const mesh = this.meshes[id];
        const obj = this.objects.find(o => o.id === id);
        
        if (!bbox || !highlightBox || !mesh || !obj) return;
        
        // ✅ Gestione speciale per strutture (hanno array di bounding box)
        if (obj.type === 'structure') {
            const [width, height, depth] = obj.dimensions;
            
            // Posizioni relative dei 4 angoli
            const corners = [
                [-width/2, 0, -depth/2],
                [width/2, 0, -depth/2],
                [-width/2, 0, depth/2],
                [width/2, 0, depth/2]
            ];
            
            // Applica rotazione alle posizioni dei corner
            const rotation = obj.rotation || 0;
            const cos = Math.cos(rotation);
            const sin = Math.sin(rotation);
            
            corners.forEach((corner, index) => {
                const bboxItem = bbox[index];
                const hboxItem = highlightBox[index];
                
                if (bboxItem && hboxItem) {
                    // Ruota il corner attorno all'origine
                    const rotatedX = corner[0] * cos - corner[2] * sin;
                    const rotatedZ = corner[0] * sin + corner[2] * cos;
                    
                    // Applica la posizione globale della struttura
                    bboxItem.position.set(
                        obj.position[0] + rotatedX,
                        obj.position[1],
                        obj.position[2] + rotatedZ
                    );
                    
                    hboxItem.position.copy(bboxItem.position);
                }
            });
            
            return;
        }

        // ✅ GESTIONE CORRETTA PER SCALE E RAILINGS CON ROTAZIONE
        if (obj.type === 'stairs' || obj.type === 'railing' || obj.type === 'railings') {
            // Salva la rotazione corrente del mesh
            const currentRotation = mesh.rotation.clone();
            
            // Temporaneamente resetta la rotazione per calcolare il box non ruotato
            mesh.rotation.set(0, 0, 0);
            mesh.updateMatrixWorld(true);
            
            // Calcola il box senza rotazione
            const box = new THREE.Box3().setFromObject(mesh);
            const size = new THREE.Vector3();
            box.getSize(size);
            const center = new THREE.Vector3();
            box.getCenter(center);
            
            // Ripristina la rotazione
            mesh.rotation.copy(currentRotation);
            mesh.updateMatrixWorld(true);
            
            // ✅ Riduzione bounding box per railings: -0.3m dal basso
            if (obj.type === 'railing' || obj.type === 'railings') {
                size.y -= 0.3;           
                center.y += 0.15;        
            }
            
            const padding = 0.1;
            
            // Posiziona i bounding box sul centro dell'oggetto
            bbox.position.copy(center);
            highlightBox.position.copy(center);
            
            // ✅ APPLICA LA ROTAZIONE CORRETTA AL BOUNDING BOX
            const rotation = obj.rotation || 0;
            bbox.rotation.set(0, rotation, 0);
            highlightBox.rotation.set(0, rotation, 0);
            
            // ✅ Scala il geometry del bounding box per adattarlo alle dimensioni
            const bboxGeom = bbox.geometry.parameters;
            bbox.scale.set(
                (size.x + padding) / (bboxGeom.width || 1),
                (size.y + padding) / (bboxGeom.height || 1),
                (size.z + padding) / (bboxGeom.depth || 1)
            );
            
            const hboxSize = size.clone().addScalar(padding * 2);
            const hboxGeom = new THREE.BoxGeometry(hboxSize.x, hboxSize.y, hboxSize.z);
            const hboxEdges = new THREE.EdgesGeometry(hboxGeom);
            
            // Rimuovi vecchia geometry
            if (highlightBox.geometry) {
                highlightBox.geometry.dispose();
            }
            
            // Aggiorna la geometry dell'highlight box
            highlightBox.geometry = hboxEdges;
            
            // ✅ Mantiene consistenza anche se l'oggetto è ruotato in scena
            bbox.updateMatrixWorld(true);
            highlightBox.updateMatrixWorld(true);
            
            return;
        }

        // ✅ Gestione normale per altri oggetti (non array, non stairs/railing)
        const box = new THREE.Box3().setFromObject(mesh);
        const size = new THREE.Vector3();
        box.getSize(size);
        const center = new THREE.Vector3();
        box.getCenter(center);

        // Posiziona i bounding box sul centro dell'oggetto
        bbox.position.copy(center);
        highlightBox.position.copy(center);

        // Allinea anche la rotazione del bounding box al mesh (se applicabile)
        if (obj.rotation) {
            bbox.rotation.set(0, obj.rotation, 0);
            highlightBox.rotation.set(0, obj.rotation, 0);
        }

        // ✅ Mantiene consistenza anche se l'oggetto è ruotato in scena
        bbox.updateMatrixWorld(true);
        highlightBox.updateMatrixWorld(true);
    },
        
    moveChildren(parentId, delta) {
        const parent = this.objects.find(o => o.id === parentId);
        if (!parent) return;
        
        let childrenIds = [];
        
        if (parent.type === 'structure') {
            // 🔧 FIX: Trova solo figli DIRETTI - esclude quelli che hanno un parentPlatform
            childrenIds = this.objects
                .filter(o => o.parentStructure === parentId && !o.parentPlatform)
                .map(o => o.id);
        } else if (parent.type === 'platform') {
            childrenIds = this.objects
                .filter(o => o.parentPlatform === parentId)
                .map(o => o.id);
        }
        
        childrenIds.forEach(childId => {
            const child = this.objects.find(o => o.id === childId);
            const childMesh = this.meshes[childId];
            const childBbox = this.boundingBoxes[childId];
            const childHighlight = this.highlightBoxes[childId];
            
            if (child && childMesh) {
                childMesh.position.add(delta);
                child.position = [childMesh.position.x, childMesh.position.y, childMesh.position.z];

                if (childMesh.userData.visibleWireframe) {
                    childMesh.userData.visibleWireframe.position.copy(childMesh.position);
                }

                // Gestisce sia singoli bbox che array (per le strutture)
                if (childBbox) {
                    if (Array.isArray(childBbox)) {
                        childBbox.forEach(b => b.position.add(delta));
                    } else {
                        childBbox.position.add(delta);
                    }
                }

                // Gestisce sia singoli highlight che array (per le strutture)
                if (childHighlight) {
                    if (Array.isArray(childHighlight)) {
                        childHighlight.forEach(h => h.position.add(delta));
                    } else {
                        childHighlight.position.add(delta);
                    }
                }

                this.moveChildren(childId, delta);
            }
        });
    },

    hasCollision(objectId) {
        const obj = this.objects.find(o => o.id === objectId);
        if (!obj) return false;
        
        // ✅ Calcola dimensioni effettive considerando la rotazione (come in findObjectSnapPosition)
        const size1 = new THREE.Vector3(...obj.dimensions);
        const rotation1 = obj.rotation || 0;
        
        const cos1 = Math.abs(Math.cos(rotation1));
        const sin1 = Math.abs(Math.sin(rotation1));
        const effectiveWidth1 = size1.x * cos1 + size1.z * sin1;
        const effectiveDepth1 = size1.x * sin1 + size1.z * cos1;
        
        // ✅ Crea box logico con dimensioni ruotate
        const box1 = new THREE.Box3().setFromCenterAndSize(
            new THREE.Vector3(...obj.position),
            new THREE.Vector3(effectiveWidth1, size1.y, effectiveDepth1)
        );
        
        for (let otherObj of this.objects) {
            if (otherObj.id === objectId) continue;
            
            // Ignora collisioni tra componenti della stessa struttura
            if (obj.parentStructure && otherObj.parentStructure === obj.parentStructure) continue;
            if (obj.parentStructure === otherObj.id) continue;
            if (otherObj.parentStructure === obj.id) continue;

            // Ignora collisioni tra componenti dello stesso piano (inclusi i railings)
            if (obj.parentPlatform && otherObj.parentPlatform === obj.parentPlatform) continue;
            if (obj.parentPlatform === otherObj.id) continue;
            if (otherObj.parentPlatform === obj.id) continue;
            
            // Controlla solo strutture e platform "radice"
            if (otherObj.type !== 'structure' && otherObj.type !== 'platform') continue;
            if (otherObj.parentStructure || otherObj.parentPlatform) continue;
            
            // ✅ Calcola dimensioni effettive dell'altro oggetto considerando la rotazione
            const size2 = new THREE.Vector3(...otherObj.dimensions);
            const rotation2 = otherObj.rotation || 0;
            
            const cos2 = Math.abs(Math.cos(rotation2));
            const sin2 = Math.abs(Math.sin(rotation2));
            const effectiveWidth2 = size2.x * cos2 + size2.z * sin2;
            const effectiveDepth2 = size2.x * sin2 + size2.z * cos2;
            
            // ✅ Crea box logico per l'altro oggetto con dimensioni ruotate
            const box2 = new THREE.Box3().setFromCenterAndSize(
                new THREE.Vector3(...otherObj.position),
                new THREE.Vector3(effectiveWidth2, size2.y, effectiveDepth2)
            );
            
            // ✅ Controlla sovrapposizione REALE con tolleranza
            const tolerance = 0.01; // 1cm di tolleranza
            
            const overlapX = Math.min(box1.max.x, box2.max.x) - Math.max(box1.min.x, box2.min.x);
            const overlapY = Math.min(box1.max.y, box2.max.y) - Math.max(box1.min.y, box2.min.y);
            const overlapZ = Math.min(box1.max.z, box2.max.z) - Math.max(box1.min.z, box2.min.z);
            
            // C'è collisione REALE solo se c'è sovrapposizione significativa su tutti e 3 gli assi
            if (overlapX > tolerance && overlapY > tolerance && overlapZ > tolerance) {
                return true;
            }
        }
        
        return false;
    },

    findSnapPosition(objectId) {
        const obj = this.objects.find(o => o.id === objectId);
        if (!obj) return null;
        
        const mesh = this.meshes[objectId];
        if (!mesh) return null;
        
        // ✅ Calcola dimensioni effettive considerando la rotazione (come in findObjectSnapPosition)
        const size1 = new THREE.Vector3(...obj.dimensions);
        const rotation1 = obj.rotation || 0;
        
        const cos1 = Math.abs(Math.cos(rotation1));
        const sin1 = Math.abs(Math.sin(rotation1));
        const effectiveWidth1 = size1.x * cos1 + size1.z * sin1;
        const effectiveDepth1 = size1.x * sin1 + size1.z * cos1;
        
        // ✅ Usa il volume LOGICO con dimensioni ruotate
        const box1Logical = new THREE.Box3().setFromCenterAndSize(
            new THREE.Vector3(...obj.position),
            new THREE.Vector3(effectiveWidth1, size1.y, effectiveDepth1)
        );
        
        let minMovement = Infinity;
        let bestPosition = null;
        
        // Trova tutte le strutture/platform con cui c'è collisione
        for (let otherObj of this.objects) {
            if (otherObj.id === objectId) continue;
            if (otherObj.type !== 'structure' && otherObj.type !== 'platform') continue;
            
            // ✅ Calcola dimensioni effettive dell'altro oggetto considerando la rotazione
            const size2 = new THREE.Vector3(...otherObj.dimensions);
            const rotation2 = otherObj.rotation || 0;
            
            const cos2 = Math.abs(Math.cos(rotation2));
            const sin2 = Math.abs(Math.sin(rotation2));
            const effectiveWidth2 = size2.x * cos2 + size2.z * sin2;
            const effectiveDepth2 = size2.x * sin2 + size2.z * cos2;
            
            // ✅ Usa il volume LOGICO dell'altro oggetto con dimensioni ruotate
            const box2Logical = new THREE.Box3().setFromCenterAndSize(
                new THREE.Vector3(...otherObj.position),
                new THREE.Vector3(effectiveWidth2, size2.y, effectiveDepth2)
            );
            
            if (!box1Logical.intersectsBox(box2Logical)) continue;
            
            // ✅ Calcola quanto l'oggetto si sovrappone su ogni asse
            const overlapX = Math.min(box1Logical.max.x, box2Logical.max.x) - Math.max(box1Logical.min.x, box2Logical.min.x);
            const overlapY = Math.min(box1Logical.max.y, box2Logical.max.y) - Math.max(box1Logical.min.y, box2Logical.min.y);
            const overlapZ = Math.min(box1Logical.max.z, box2Logical.max.z) - Math.max(box1Logical.min.z, box2Logical.min.z);
            
            // ✅ NUOVA LOGICA: Calcola il movimento minimo necessario per uscire su ogni asse
            // Se l'oggetto è a destra del centro dell'altro → esci verso +X
            // Se l'oggetto è a sinistra del centro dell'altro → esci verso -X
            
            const currentPos = new THREE.Vector3(...obj.position);
            const otherPos = new THREE.Vector3(...otherObj.position);
            
            // Array di possibili movimenti con la distanza necessaria per uscire
            const movements = [];
            const safetyMargin = 0.0; // ✅ Margine di sicurezza 0cm
            
            // Movimento su X (usa dimensioni ruotate)
            if (overlapX > 0.01) {
                const toRight = box2Logical.max.x + effectiveWidth1 / 2 - currentPos.x;
                const toLeft = box2Logical.min.x - effectiveWidth1 / 2 - currentPos.x;
                
                if (Math.abs(toRight) < Math.abs(toLeft)) {
                    movements.push({
                        pos: new THREE.Vector3(box2Logical.max.x + effectiveWidth1 / 2 + safetyMargin, currentPos.y, currentPos.z),
                        distance: Math.abs(toRight) + safetyMargin,
                        axis: 'X',
                        direction: '+X'
                    });
                } else {
                    movements.push({
                        pos: new THREE.Vector3(box2Logical.min.x - effectiveWidth1 / 2 - safetyMargin, currentPos.y, currentPos.z),
                        distance: Math.abs(toLeft) + safetyMargin,
                        axis: 'X',
                        direction: '-X'
                    });
                }
            }
            
            // Movimento su Y
            if (overlapY > 0.01) {
                const toTop = box2Logical.max.y + size1.y / 2 - currentPos.y;
                const toBottom = box2Logical.min.y - size1.y / 2 - currentPos.y;
                const minGroundY = size1.y / 2; // Vincolo terreno
                
                if (Math.abs(toTop) < Math.abs(toBottom)) {
                    movements.push({
                        pos: new THREE.Vector3(currentPos.x, box2Logical.max.y + size1.y / 2 + safetyMargin, currentPos.z),
                        distance: Math.abs(toTop) + safetyMargin,
                        axis: 'Y',
                        direction: '+Y'
                    });
                } else {
                    const bottomPos = box2Logical.min.y - size1.y / 2 - safetyMargin;
                    // ✅ Non andare sotto il terreno
                    if (bottomPos >= minGroundY) {
                        movements.push({
                            pos: new THREE.Vector3(currentPos.x, bottomPos, currentPos.z),
                            distance: Math.abs(toBottom) + safetyMargin,
                            axis: 'Y',
                            direction: '-Y'
                        });
                    }
                }
            }
            
            // Movimento su Z (usa dimensioni ruotate)
            if (overlapZ > 0.01) {
                const toBack = box2Logical.max.z + effectiveDepth1 / 2 - currentPos.z;
                const toFront = box2Logical.min.z - effectiveDepth1 / 2 - currentPos.z;
                
                if (Math.abs(toBack) < Math.abs(toFront)) {
                    movements.push({
                        pos: new THREE.Vector3(currentPos.x, currentPos.y, box2Logical.max.z + effectiveDepth1 / 2 + safetyMargin),
                        distance: Math.abs(toBack) + safetyMargin,
                        axis: 'Z',
                        direction: '+Z'
                    });
                } else {
                    movements.push({
                        pos: new THREE.Vector3(currentPos.x, currentPos.y, box2Logical.min.z - effectiveDepth1 / 2 - safetyMargin),
                        distance: Math.abs(toFront) + safetyMargin,
                        axis: 'Z',
                        direction: '-Z'
                    });
                }
            }
            
            // ✅ Ordina con priorità: se c'è overlap Y, privilegia X e Z
            movements.sort((a, b) => {
                // Se c'è overlap verticale (Y), privilegia spostamenti orizzontali (X, Z)
                if (overlapY > 0.01) {
                    // Se a è orizzontale e b è verticale, a ha priorità
                    if ((a.axis === 'X' || a.axis === 'Z') && b.axis === 'Y') {
                        return -1;
                    }
                    // Se a è verticale e b è orizzontale, b ha priorità
                    if (a.axis === 'Y' && (b.axis === 'X' || b.axis === 'Z')) {
                        return 1;
                    }
                }
                // Altrimenti ordina per distanza minima
                return a.distance - b.distance;
            });
            
            // ✅ Prendi il movimento che richiede meno spostamento (con priorità orizzontale se c'è overlap Y)
            if (movements.length > 0 && movements[0].distance < minMovement) {
                minMovement = movements[0].distance;
                bestPosition = movements[0].pos;
                
                const priorityNote = (overlapY > 0.01 && (movements[0].axis === 'X' || movements[0].axis === 'Z')) 
                    ? ' (priorità orizzontale)' 
                    : '';
                console.log(`🔧 Snap anti-collisione: movimento ${movements[0].direction} di ${movements[0].distance.toFixed(3)}m${priorityNote}`);
            }
        }
        
        return bestPosition;
    },

    findObjectSnapPosition(structureId) {
        const structure = this.objects.find(o => o.id === structureId);
        if (!structure || structure.type !== 'structure') return null;
        
        // ✅ Usa dimensioni logiche (senza montanti)
        const size1 = new THREE.Vector3(...structure.dimensions);
        const rotation1 = structure.rotation || 0;
        
        // ✅ Calcola le dimensioni effettive dopo la rotazione
        const cos1 = Math.abs(Math.cos(rotation1));
        const sin1 = Math.abs(Math.sin(rotation1));
        const effectiveWidth1 = size1.x * cos1 + size1.z * sin1;
        const effectiveDepth1 = size1.x * sin1 + size1.z * cos1;
        
        let closestDistance = Infinity;
        let bestPosition = null;
        let snapEdge = null;
        
        for (let otherObj of this.objects) {
            if (otherObj.id === structureId) continue;
            if (otherObj.type !== 'structure') continue;
            if (otherObj.parentStructure || structure.parentStructure) continue;
            
            const size2 = new THREE.Vector3(...otherObj.dimensions);
            const rotation2 = otherObj.rotation || 0;
            
            // ✅ Dimensioni effettive dell'altra struttura dopo rotazione
            const cos2 = Math.abs(Math.cos(rotation2));
            const sin2 = Math.abs(Math.sin(rotation2));
            const effectiveWidth2 = size2.x * cos2 + size2.z * sin2;
            const effectiveDepth2 = size2.x * sin2 + size2.z * cos2;
            
            const currentPos = new THREE.Vector3(...structure.position);
            
            // ✅ CORREZIONE: Calcola la distanza su ogni asse considerando le dimensioni
            const distX = Math.abs(currentPos.x - otherObj.position[0]) - (effectiveWidth1 + effectiveWidth2) / 2;
            const distY = Math.abs(currentPos.y - otherObj.position[1]) - (size1.y + size2.y) / 2;
            const distZ = Math.abs(currentPos.z - otherObj.position[2]) - (effectiveDepth1 + effectiveDepth2) / 2;
            
            // ✅ La distanza massima su qualsiasi asse deve essere entro la threshold
            // Se la distanza è negativa, significa che c'è overlap (va bene per lo snap)
            const maxAxisDistance = Math.max(distX, distY, distZ);
            
            // ✅ Se troppo lontano su qualsiasi asse, salta questo oggetto
            if (maxAxisDistance > this.snapThreshold) {
                continue;
            }
            
            // ✅ Se siamo qui, l'oggetto è abbastanza vicino - calcola le posizioni di snap
            const testPositions = [
                // Snap +X (destra)
                {
                    pos: new THREE.Vector3(
                        otherObj.position[0] + (effectiveWidth2 + effectiveWidth1) / 2,
                        structure.position[1],
                        structure.position[2]
                    ),
                    edge: 'right',
                    direction: '+X'
                },
                // Snap -X (sinistra)
                {
                    pos: new THREE.Vector3(
                        otherObj.position[0] - (effectiveWidth2 + effectiveWidth1) / 2,
                        structure.position[1],
                        structure.position[2]
                    ),
                    edge: 'left',
                    direction: '-X'
                },
                // Snap +Z (dietro)
                {
                    pos: new THREE.Vector3(
                        structure.position[0],
                        structure.position[1],
                        otherObj.position[2] + (effectiveDepth2 + effectiveDepth1) / 2
                    ),
                    edge: 'back',
                    direction: '+Z'
                },
                // Snap -Z (davanti)
                {
                    pos: new THREE.Vector3(
                        structure.position[0],
                        structure.position[1],
                        otherObj.position[2] - (effectiveDepth2 + effectiveDepth1) / 2
                    ),
                    edge: 'front',
                    direction: '-Z'
                },
                // Snap +Y (sopra)
                {
                    pos: new THREE.Vector3(
                        structure.position[0],
                        otherObj.position[1] + (size2.y + size1.y) / 2,
                        structure.position[2]
                    ),
                    edge: 'top',
                    direction: '+Y'
                },
                // Snap -Y (sotto)
                {
                    pos: new THREE.Vector3(
                        structure.position[0],
                        otherObj.position[1] - (size2.y + size1.y) / 2,
                        structure.position[2]
                    ),
                    edge: 'bottom',
                    direction: '-Y'
                }
            ];
            
            for (let test of testPositions) {
                const distance = test.pos.distanceTo(currentPos);
                
                // ✅ La posizione di snap deve essere entro la threshold
                if (distance <= this.snapThreshold && distance < closestDistance) {
                    closestDistance = distance;
                    bestPosition = test.pos;
                    snapEdge = {
                        structure: otherObj,
                        edge: test.edge,
                        direction: test.direction
                    };
                }
            }
        }
        
        return bestPosition ? { position: bestPosition, edge: snapEdge } : null;
    },
    
    selectObject(id) {
        this.selectedId = id;
        
        this.updateVisualStates();
        
        if (id !== null && this.meshes[id]) {
            const obj = this.objects.find(o => o.id === id);
            
            // Non attaccare transform controls ai montanti custom SOLO se siamo in modalità inserimento
            if (obj && obj.isCustomPole && this.poleInsertMode) {
                this.transformControls.detach();
                document.getElementById('heightSlider').classList.remove('active');
                this.currentStructureForSlider = null;
                if (this.sliderPreview) {
                    this.scene.remove(this.sliderPreview);
                    this.sliderPreview = null;
                }
            } else {
                this.transformControls.attach(this.meshes[id]);
                
                if (obj && obj.type === 'structure') {
                    this.currentStructureForSlider = obj;
                    document.getElementById('heightSlider').classList.add('active');
                    document.getElementById('heightSliderInput').max = obj.dimensions[1];
                    document.getElementById('heightSliderInput').value = 0;
                    this.updateSliderHeight(0);
                } else {
                    document.getElementById('heightSlider').classList.remove('active');
                    this.currentStructureForSlider = null;
                    if (this.sliderPreview) {
                        this.scene.remove(this.sliderPreview);
                        this.sliderPreview = null;
                    }
                }
            }
        } else {
            this.transformControls.detach();
            document.getElementById('heightSlider').classList.remove('active');
            this.currentStructureForSlider = null;
            if (this.sliderPreview) {
                this.scene.remove(this.sliderPreview);
                this.sliderPreview = null;
            }
        }
        
        this.updatePropertiesPanel();
        document.getElementById('deleteBtn').disabled = id === null;
        document.getElementById('duplicateBtn').disabled = id === null;
    },
    
    setHover(id) {
        this.hoveredId = id;
        this.updateVisualStates();
    },
    
    updateVisualStates() {
        // 🔧 In modalità inserimento montanti, non mostrare highlight
        if (this.poleInsertMode) {
            Object.entries(this.highlightBoxes).forEach(([id, highlightBoxArray]) => {
                const boxes = Array.isArray(highlightBoxArray) ? highlightBoxArray : [highlightBoxArray];
                boxes.forEach(highlightBox => {
                    highlightBox.material.opacity = 0;
                });
            });
            return;
        }
        
        Object.entries(this.meshes).forEach(([meshId, mesh]) => {
            const obj = this.objects.find(o => o.id === parseInt(meshId));
            const id = parseInt(meshId);
            const isSelected = id === this.selectedId;
            const isHovered = id === this.hoveredId && id !== this.selectedId;
            
            const highlightBoxArray = this.highlightBoxes[id];
            
            if (highlightBoxArray) {
                const boxes = Array.isArray(highlightBoxArray) ? highlightBoxArray : [highlightBoxArray];
                
                boxes.forEach(highlightBox => {
                    if (isSelected) {
                        highlightBox.material.color.setHex(0xf59e0b);
                        highlightBox.material.opacity = 1;
                    } else if (isHovered) {
                        if (obj.type === 'structure') {
                            highlightBox.material.color.setHex(0xfbbf24);
                            highlightBox.material.opacity = 0.4;
                        } else {
                            highlightBox.material.color.setHex(0xfbbf24);
                            highlightBox.material.opacity = 0.6;
                        }
                    } else {
                        highlightBox.material.opacity = 0;
                    }
                });
            }
            
            if (obj && obj.type === 'structure') {
                // Le strutture non hanno più wireframe da aggiornare
            } else {
                this.applyEmissiveRecursive(mesh, isSelected, isHovered);
            }
        });
    },
    
    applyEmissiveRecursive(object, isSelected, isHovered) {
        if (object.material && object.material.emissive) {
            if (isSelected) {
                object.material.emissive.setHex(0x555555);
            } else if (isHovered) {
                object.material.emissive.setHex(0x333333);
            } else {
                object.material.emissive.setHex(0x000000);
            }
        }
        
        if (object.children) {
            object.children.forEach(child => {
                this.applyEmissiveRecursive(child, isSelected, isHovered);
            });
        }
    },
    
    saveHistory() {
        if (this.historyIndex < this.history.length - 1) {
            this.history = this.history.slice(0, this.historyIndex + 1);
        }
        
        const state = JSON.parse(JSON.stringify(this.objects));
        this.history.push(state);
        
        if (this.history.length > this.maxHistorySize) {
            this.history.shift();
        } else {
            this.historyIndex++;
        }
    },
    
    undo() {
        if (this.historyIndex > 0) {
            this.historyIndex--;
            this.restoreHistoryState(this.history[this.historyIndex]);
        }
    },

    redo() {
        if (this.historyIndex < this.history.length - 1) {
            this.historyIndex++;
            this.restoreHistoryState(this.history[this.historyIndex]);
        }
    },
    
    restoreHistoryState(state) {
        // ✅ PRIMA: Detach transform controls e rimuovi selezione
        this.transformControls.detach();
        const wasSelected = this.selectedId;
        this.selectedId = null;
    
        // ✅ Rimuovi il piano preview dello slider se presente
        if (this.sliderPreview) {
            this.scene.remove(this.sliderPreview);
            if (this.sliderPreview.geometry) this.sliderPreview.geometry.dispose();
            if (this.sliderPreview.material) this.sliderPreview.material.dispose();
            this.sliderPreview = null;
        }
        this.currentStructureForSlider = null;
        
        // ✅ Rimuovi anche la linea di preview dello snap se presente
        if (this.snapPreviewLine) {
            this.scene.remove(this.snapPreviewLine);
            if (this.snapPreviewLine.geometry) this.snapPreviewLine.geometry.dispose();
            if (this.snapPreviewLine.material) this.snapPreviewLine.material.dispose();
            this.snapPreviewLine = null;
        }
        
        // ✅ Nascondi tutti gli highlight box prima di rimuoverli
        Object.values(this.highlightBoxes).forEach(hbox => {
            if (Array.isArray(hbox)) {
                hbox.forEach(h => {
                    if (h.material) h.material.opacity = 0;
                });
            } else {
                if (hbox.material) hbox.material.opacity = 0;
            }
        });
        
        // Rimuovi meshes
        Object.values(this.meshes).forEach(mesh => {
            this.scene.remove(mesh);
            if (mesh.geometry) mesh.geometry.dispose();
            if (mesh.material) {
                if (Array.isArray(mesh.material)) {
                    mesh.material.forEach(m => m.dispose());
                } else {
                    mesh.material.dispose();
                }
            }
            if (mesh.userData.visibleWireframe) {
                this.scene.remove(mesh.userData.visibleWireframe);
                if (mesh.userData.visibleWireframe.geometry) mesh.userData.visibleWireframe.geometry.dispose();
                if (mesh.userData.visibleWireframe.material) mesh.userData.visibleWireframe.material.dispose();
            }
            if (mesh.children) {
                this.disposeChildrenRecursive(mesh);
            }
        });
        
        // Rimuovi bounding boxes
        Object.values(this.boundingBoxes).forEach(bbox => {
            if (Array.isArray(bbox)) {
                bbox.forEach(b => {
                    this.scene.remove(b);
                    if (b.geometry) b.geometry.dispose();
                    if (b.material) b.material.dispose();
                });
            } else {
                this.scene.remove(bbox);
                if (bbox.geometry) bbox.geometry.dispose();
                if (bbox.material) bbox.material.dispose();
            }
        });
        
        // Rimuovi highlight boxes
        Object.values(this.highlightBoxes).forEach(hbox => {
            if (Array.isArray(hbox)) {
                hbox.forEach(h => {
                    this.scene.remove(h);
                    if (h.geometry) h.geometry.dispose();
                    if (h.material) h.material.dispose();
                });
            } else {
                this.scene.remove(hbox);
                if (hbox.geometry) hbox.geometry.dispose();
                if (hbox.material) hbox.material.dispose();
            }
        });
        
        // Reset
        this.meshes = {};
        this.boundingBoxes = {};
        this.highlightBoxes = {};
        this.objects = JSON.parse(JSON.stringify(state));
        
        // Ricrea tutto
        this.objects.forEach(obj => this.createMesh(obj));
        
        // ✅ Aggiorna tutti i bounding box dopo il restore
        this.objects.forEach(obj => {
            if (this.meshes[obj.id]) {
                this.updateBoundingBox(obj.id);
            }
        });
        
        this.updatePropertiesPanel();
    },
    
    disposeChildrenRecursive(object) {
        object.children.forEach(child => {
            if (child.geometry) child.geometry.dispose();
            if (child.material) child.material.dispose();
            if (child.children && child.children.length > 0) {
                this.disposeChildrenRecursive(child);
            }
        });
    },
    
    updateSliderHeight(value) {
        document.getElementById('sliderValue').textContent = parseFloat(value).toFixed(1) + 'm';
        
        if (this.sliderPreview) {
            this.scene.remove(this.sliderPreview);
            if (this.sliderPreview.geometry) this.sliderPreview.geometry.dispose();
            if (this.sliderPreview.material) this.sliderPreview.material.dispose();
            this.sliderPreview = null;
        }
        
        if (this.currentStructureForSlider) {
            // ✅ Calcola dalla base della struttura
            const structureBase = this.currentStructureForSlider.position[1] - this.currentStructureForSlider.dimensions[1]/2;
            let previewY = structureBase + parseFloat(value);
            
            // Evita z-fighting quando è al livello del terreno
            if (previewY <= 0.001) {
                previewY = 0.01;
            }
            
            const geometry = new THREE.PlaneGeometry(
                this.currentStructureForSlider.dimensions[0],
                this.currentStructureForSlider.dimensions[2]
            );
            const material = new THREE.MeshBasicMaterial({
                color: 0xf59e0b,
                transparent: true,
                opacity: 0.5,
                side: THREE.DoubleSide,
                depthTest: true,
                depthWrite: false
            });
            
            this.sliderPreview = new THREE.Mesh(geometry, material);
            this.sliderPreview.rotation.x = -Math.PI / 2;
            
            // Applica la rotazione della struttura al preview
            const structRotation = this.currentStructureForSlider.rotation || 0;
            this.sliderPreview.rotation.z = structRotation;
            
            this.sliderPreview.position.set(
                this.currentStructureForSlider.position[0],
                previewY,
                this.currentStructureForSlider.position[2]
            );
            
            this.scene.add(this.sliderPreview);
        }
    },
    
    createPlatformAtHeight() {
        if (!this.currentStructureForSlider) return;
        
        this.saveHistory();
        
        const height = parseFloat(document.getElementById('heightSliderInput').value);
        
        // ✅ Calcola la base della struttura (bordo inferiore)
        const structureBase = this.currentStructureForSlider.position[1] - this.currentStructureForSlider.dimensions[1]/2;
        
        // ✅ Il piano va posizionato a: base + altezza slider + metà spessore piano
        const platformThickness = 0.05;
        const platformY = structureBase + height;
        
        // ✅ NUOVO CONTROLLO: Verifica se esiste già un piano alla stessa altezza (con tolleranza di 5cm)
        const tolerance = 0.05;
        const existingPlatformAtHeight = this.objects.find(o => 
            o.type === 'platform' && 
            o.parentStructure === this.currentStructureForSlider.id &&
            Math.abs(o.position[1] - platformY) < tolerance
        );
        
        if (existingPlatformAtHeight) {
            console.log('⚠️ Esiste già un piano a questa altezza');
            alert('⚠️ Esiste già un piano a questa altezza!');
            return;
        }
        
        const platform = {
            id: Date.now(),
            type: 'platform',
            position: [
                this.currentStructureForSlider.position[0],
                platformY,
                this.currentStructureForSlider.position[2]
            ],
            dimensions: [
                this.currentStructureForSlider.dimensions[0],
                platformThickness,
                this.currentStructureForSlider.dimensions[2]
            ],
            color: '#94a3b8',
            level: this.currentLevel,
            parentStructure: this.currentStructureForSlider.id
        };
        
        this.objects.push(platform);
        this.createMesh(platform);
        
        if (this.sliderPreview) {
            this.scene.remove(this.sliderPreview);
            this.sliderPreview = null;
        }
        
        // ✅ Reset dello slider dopo la creazione
        document.getElementById('heightSliderInput').value = 0;
        document.getElementById('sliderValue').textContent = '0.0m';
        
        this.selectObject(platform.id);
        
        console.log(`✅ Piano creato a Y=${platformY.toFixed(3)}m (base struttura: ${structureBase.toFixed(3)}m + altezza: ${height}m)`);
    },
    
    addRailingToPlatform() {
        if (!this.selectedId) return;
        
        const platform = this.objects.find(o => o.id === this.selectedId);
        if (!platform || platform.type !== 'platform') return;
        
        // Controlla se esistono già parapetti (cerca oggetti 'railing' figli)
        const existingRailings = this.objects.filter(o => 
            o.parentPlatform === platform.id && o.type === 'railing'
        );
        
        if (existingRailings.length > 0) {
            alert('⚠️ Questo piano ha già dei parapetti!');
            return;
        }
        
        // ✅ Controlla se c'è spazio per i parapetti
        if (platform.parentStructure) {
            const parentStructure = this.objects.find(o => o.id === platform.parentStructure);
            
            if (parentStructure) {
                const railingHeight = 1.0;
                const structureMaxY = parentStructure.position[1] + parentStructure.dimensions[1] / 2;
                const currentPlatformTop = platform.position[1];
                const railingTop = currentPlatformTop + railingHeight;
                
                // Se i parapetti supererebbero l'altezza della struttura
                if (railingTop > structureMaxY) {
                    // Calcola quanto deve essere abbassato il piano
                    const newPlatformY = structureMaxY - railingHeight;
                    
                    // Salva i dati per la conferma
                    this.pendingRailingData = {
                        platform: platform,
                        newPlatformY: newPlatformY,
                        structureMaxY: structureMaxY
                    };
                    
                    // Mostra il dialog di conferma
                    document.getElementById('railingWarningDialog').classList.add('active');
                    return;
                }
            }
        }
        
        // Se c'è spazio, crea direttamente i 4 parapetti
        this.createFourRailings(platform);
    },

    createFourRailings(platform) {
        this.saveHistory();

        const pW = platform.dimensions[0];
        const pH = platform.dimensions[2];
        const pX = platform.position[0];
        const pY = platform.position[1] + 0.5; // Altezza sopra il piano
        const pZ = platform.position[2];

        // Definisci i 4 parapetti
        const railingsData = [
            { x: pX, y: pY, z: pZ + pH/2, width: pW, rotation: 0, desc: 'back' },       // Retro
            { x: pX, y: pY, z: pZ - pH/2, width: pW, rotation: 0, desc: 'front' },       // Fronte
            { x: pX - pW/2, y: pY, z: pZ, width: pH, rotation: Math.PI/2, desc: 'left' }, // Sinistra
            { x: pX + pW/2, y: pY, z: pZ, width: pH, rotation: Math.PI/2, desc: 'right' }  // Destra
        ];

        railingsData.forEach((rail, index) => {
            const railing = {
                id: Date.now() + index, // Incrementa per ID unici
                type: 'railing',
                position: [rail.x, rail.y, rail.z],
                dimensions: [rail.width, 1.0, 0.05],
                rotation: rail.rotation,
                color: '#fbbf24',
                level: platform.level,
                parentPlatform: platform.id,
                parentStructure: platform.parentStructure,
                desc: rail.desc
            };
            
            this.objects.push(railing);
            this.createMesh(railing);
        });

        this.updatePropertiesPanel();
    },

    confirmRailingAdd() {
        if (!this.pendingRailingData) return;
        
        const { platform, newPlatformY } = this.pendingRailingData;
        
        this.saveHistory();
        
        // Abbassa il piano
        const oldY = platform.position[1];
        const delta = new THREE.Vector3(0, newPlatformY - oldY, 0);
        
        platform.position[1] = newPlatformY;
        const mesh = this.meshes[platform.id];
        mesh.position.y = newPlatformY;
        
        // Aggiorna bounding boxes
        const bbox = this.boundingBoxes[platform.id];
        if (bbox) {
            if (Array.isArray(bbox)) {
                bbox.forEach(b => b.position.add(delta));
            } else {
                bbox.position.add(delta);
            }
        }
        
        const hbox = this.highlightBoxes[platform.id];
        if (hbox) {
            if (Array.isArray(hbox)) {
                hbox.forEach(h => h.position.add(delta));
            } else {
                hbox.position.add(delta);
            }
        }
        
        // Muovi anche i figli esistenti (scale)
        this.moveChildren(platform.id, delta);
        
        // Crea i 4 parapetti
        this.createFourRailings(platform);
        
        // ✅ Reset dello slider
        if (this.sliderPreview) {
            this.scene.remove(this.sliderPreview);
            this.sliderPreview = null;
        }
        
        const sliderInput = document.getElementById('heightSliderInput');
        if (sliderInput) {
            sliderInput.value = 0;
            document.getElementById('sliderValue').textContent = '0.0m';
        }
        
        // Mantieni il piano selezionato
        this.selectObject(platform.id);
        
        // Chiudi il dialog
        document.getElementById('railingWarningDialog').classList.remove('active');
        this.pendingRailingData = null;
        
        this.updatePropertiesPanel();
        
        console.log(`✅ Piano abbassato a Y=${newPlatformY.toFixed(3)}m e 4 parapetti aggiunti`);
    },

    cancelRailingAdd() {
        document.getElementById('railingWarningDialog').classList.remove('active');
        this.pendingRailingData = null;
    },

    createRailings(platform) {
        this.saveHistory();
        
        const pW = platform.dimensions[0];
        const pH = platform.dimensions[2];
        const pX = platform.position[0];
        const pY = platform.position[1] + 0.5; // 0.55 = metà altezza parapetto
        const pZ = platform.position[2];
        
        const railings = {
            id: Date.now(),
            type: 'railings',
            position: [pX, pY, pZ],
            dimensions: [pW, 1.0, pH],
            color: '#fbbf24',
            level: platform.level,
            parentPlatform: platform.id,
            parentStructure: platform.parentStructure
        };
        
        this.objects.push(railings);
        this.createMesh(railings);
        
        this.updatePropertiesPanel();
    },
    
    addStairsToPlatform() {
        if (!this.selectedId) return;

        const platform = this.objects.find(o => o.id === this.selectedId);
        if (!platform || platform.type !== 'platform') return;

        // ✅ Verifica se esiste già una scala per questo piano
        const existingStairs = this.objects.find(o => 
            o.parentPlatform === platform.id && o.type === 'stairs'
        );

        const warningEl = document.getElementById('alreadyExistingStair');

        if (existingStairs) {
            warningEl.classList.add('active');

            setTimeout(() => {
                warningEl.classList.remove('active');
            }, 2500);

            return;
        }
        
        this.saveHistory();
        
        const stairHeight = 2;
        
        const stairs = {
            id: Date.now(),
            type: 'stairs',
            position: [
                //platform.position[0] + platform.dimensions[0]/2 + 0.3,
                platform.position[0],
                platform.position[1] + stairHeight/2,
                platform.position[2]
            ],
            dimensions: [0.5, stairHeight, 0.3],
            rotation: 0,
            inclination: 0,
            color: '#60a5fa',
            level: platform.level,
            parentPlatform: platform.id,
            parentStructure: platform.parentStructure
        };
        
        this.objects.push(stairs);
        this.createMesh(stairs);
        this.selectObject(stairs.id);
    },

    addPulleyToStructure() {
        if (!this.selectedId) return;

        const structure = this.objects.find(o => o.id === this.selectedId);
        if (!structure || structure.type !== 'structure') return;

        // Verifica se esiste già un attacco paranco per questa struttura
        const existingPulley = this.objects.find(o =>
            o.parentStructure === structure.id && o.type === 'pulley'
        );

        if (existingPulley) {
            alert('⚠️ Questa struttura ha già un attacco paranco!');
            return;
        }

        this.saveHistory();

        const [width, height, depth] = structure.dimensions;
        const [sX, sY, sZ] = structure.position;

        // Calcola la posizione della piramide: sopra la struttura
        // La base della piramide coincide con la base superiore della struttura
        const pyramidY = sY + height/2; // Base della piramide alla sommità della struttura

        const pulley = {
            id: Date.now(),
            type: 'pulley',
            position: [sX, pyramidY, sZ],
            dimensions: [width, 1.0, depth], // width e depth = dimensioni base struttura, height = 1m
            color: '#ef4444',
            level: structure.level,
            parentStructure: structure.id
        };

        this.objects.push(pulley);
        this.createMesh(pulley);
        this.updatePropertiesPanel();

        console.log(`✅ Attacco paranco aggiunto alla struttura ID ${structure.id}`);
    },

    rotateSelected(angle) {
        if (!this.selectedId) return;
        
        this.saveHistory();
        
        const obj = this.objects.find(o => o.id === this.selectedId);
        const mesh = this.meshes[this.selectedId];
        
        if (obj && mesh) {
             // ✅ Per le scale: rotazione a step di 90° (0, 90, 180, 270, poi torna a 0)
            if (obj.type === 'stairs' || obj.type === 'railing' || obj.type === 'structure') {
                const currentRotation = obj.rotation || 0;
                // Converti in gradi per lavorare più facilmente
                let currentDegrees = Math.round((currentRotation * 180 / Math.PI) / 90) * 90;
                const angleDegrees = Math.round((angle * 180 / Math.PI));
                
                // Aggiungi l'angolo e normalizza tra 0 e 360
                currentDegrees = (currentDegrees + angleDegrees) % 360;
                if (currentDegrees < 0) currentDegrees += 360;
                
                // Converti di nuovo in radianti
                obj.rotation = currentDegrees * Math.PI / 180;
            } else {
                // Per gli altri oggetti: comportamento normale (somma)
                obj.rotation = (obj.rotation || 0) + angle;
            }

            // ✅ Per le scale, assicurati che l'ordine di rotazione sia corretto
            if (obj.type === 'stairs') {
                mesh.rotation.order = 'YXZ';
            }
            
            mesh.rotation.y = obj.rotation;
            
            if (mesh.userData.visibleWireframe) {
                mesh.userData.visibleWireframe.rotation.y = obj.rotation;
            }
            
            this.updateBoundingBox(obj.id);
            
            if (obj.type === 'structure') {
                this.rotateChildren(obj.id, angle, obj.position);
                
                // ✅ Aggiorna lo slider preview se è attivo
                if (this.currentStructureForSlider && this.currentStructureForSlider.id === obj.id) {
                    const currentValue = document.getElementById('heightSliderInput').value;
                    this.updateSliderHeight(currentValue);
                }
            }
            
            this.updatePropertiesPanel();
        }
    },

    rotateChildren(structureId, angle, pivotPoint) {
        const children = this.objects.filter(o => o.parentStructure === structureId);
        
        children.forEach(child => {
            const childMesh = this.meshes[child.id];
            if (!childMesh) return;
            
            // Calcola la nuova posizione ruotata attorno al pivot
            const relativeX = child.position[0] - pivotPoint[0];
            const relativeZ = child.position[2] - pivotPoint[2];
            
            const cos = Math.cos(angle);
            const sin = Math.sin(angle);
            
            const newX = relativeX * cos - relativeZ * sin;
            const newZ = relativeX * sin + relativeZ * cos;
            
            child.position[0] = pivotPoint[0] + newX;
            child.position[2] = pivotPoint[2] + newZ;
            
            childMesh.position.set(child.position[0], child.position[1], child.position[2]);
            
            // Ruota anche il figlio stesso
            child.rotation = (child.rotation || 0) + angle;
            childMesh.rotation.y = child.rotation;
            
            if (childMesh.userData.visibleWireframe) {
                childMesh.userData.visibleWireframe.position.copy(childMesh.position);
                childMesh.userData.visibleWireframe.rotation.y = child.rotation;
            }
            
            this.updateBoundingBox(child.id); // ✅ Aggiorna anche il bounding box del figlio
            
            // Ruota ricorsivamente i figli del figlio
            if (child.type === 'platform') {
                this.rotateChildren(child.id, angle, pivotPoint);
            }
        });
        
        // ✅ IMPORTANTE: Aggiorna i bounding box della struttura stessa
        this.updateBoundingBox(structureId);
    },
    
    updateInclination(id, degrees) {
        const obj = this.objects.find(o => o.id === id);
        const mesh = this.meshes[id];
        
        if (obj && mesh && obj.type === 'stairs') {
            this.saveHistory();
            
            const radians = parseFloat(degrees) * Math.PI / 180;
            
            // Salva l'altezza base la prima volta
            if (!obj.baseHeight) {
                obj.baseHeight = obj.dimensions[1];
            }
            
            // Calcola nuova lunghezza: altezza / cos(angolo)
            const coseno = Math.cos(radians);
            const newLength = Math.abs(coseno) > 0.01 
                ? obj.baseHeight / coseno 
                : obj.baseHeight;
            
            obj.inclination = radians;
            obj.dimensions[1] = newLength;
            
            // Devi ricreare il mesh per applicare le nuove dimensioni!
            const oldRotationY = obj.rotation || 0;
            const oldPosition = [...obj.position];
            
            this.scene.remove(mesh);
            if (mesh.children) {
                this.disposeChildrenRecursive(mesh);
            }
            
            const bbox = this.boundingBoxes[id];
            if (bbox) {
                this.scene.remove(bbox);
                if (bbox.geometry) bbox.geometry.dispose();
                if (bbox.material) bbox.material.dispose();
                delete this.boundingBoxes[id];
            }
            
            const hbox = this.highlightBoxes[id];
            if (hbox) {
                this.scene.remove(hbox);
                if (hbox.geometry) hbox.geometry.dispose();
                if (hbox.material) hbox.material.dispose();
                delete this.highlightBoxes[id];
            }
            
            delete this.meshes[id];
            
            this.createMesh(obj);
            
            const newMesh = this.meshes[id];
            if (newMesh) {
                newMesh.rotation.y = oldRotationY;
                newMesh.rotation.x = radians;
                newMesh.position.set(...oldPosition);
            }
            
            if (this.selectedId === id) {
                this.transformControls.attach(this.meshes[id]);
            }
            
            this.updatePropertiesPanel();
        }
    },
    
    deleteSelected() {
        if (!this.selectedId) return;
        
        this.saveHistory();
        
        const toDelete = [this.selectedId];
        this.collectChildrenIds(this.selectedId, toDelete);
        
        toDelete.reverse().forEach(id => {
            const mesh = this.meshes[id];
            const bbox = this.boundingBoxes[id];
            const hbox = this.highlightBoxes[id];
            
            if (mesh) {
                this.scene.remove(mesh);
                
                if (mesh.geometry) mesh.geometry.dispose();
                if (mesh.material) mesh.material.dispose();
                
                if (mesh.userData.visibleWireframe) {
                    this.scene.remove(mesh.userData.visibleWireframe);
                }
                
                if (mesh.children) {
                    this.disposeChildrenRecursive(mesh);
                }
                
                delete this.meshes[id];
            }
            
        if (bbox) {
                const boxes = Array.isArray(bbox) ? bbox : [bbox];
                boxes.forEach(b => {
                    this.scene.remove(b);
                    if (b.geometry) b.geometry.dispose();
                    if (b.material) b.material.dispose();
                });
                delete this.boundingBoxes[id];
            }

            if (hbox) {
                const boxes = Array.isArray(hbox) ? hbox : [hbox];
                boxes.forEach(h => {
                    this.scene.remove(h);
                    if (h.geometry) h.geometry.dispose();
                    if (h.material) h.material.dispose();
                });
                delete this.highlightBoxes[id];
            }
            
            this.objects = this.objects.filter(o => o.id !== id);
        });
        
        this.selectedId = null;
        this.transformControls.detach();
        this.updatePropertiesPanel();
    },
    
    collectChildrenIds(parentId, idsArray) {
        const parent = this.objects.find(o => o.id === parentId);
        if (!parent) return;
        
        let children = [];
        
        if (parent.type === 'structure') {
            children = this.objects.filter(o => o.parentStructure === parentId);
        } else if (parent.type === 'platform') {
            children = this.objects.filter(o => o.parentPlatform === parentId);
        }
        
        children.forEach(child => {
            idsArray.push(child.id);
            this.collectChildrenIds(child.id, idsArray);
        });
    },
    
    duplicateSelected() {
        if (!this.selectedId) return;
        
        this.saveHistory();
        
        const original = this.objects.find(o => o.id === this.selectedId);
        if (original) {
            const duplicate = {
                ...original,
                id: Date.now(),
                position: [
                    original.position[0] + 1,
                    original.position[1],
                    original.position[2] + 1
                ]
            };
            
            this.objects.push(duplicate);
            this.createMesh(duplicate);
            this.selectObject(duplicate.id);
        }
    },
    
    toggleSnap() {
        this.snapEnabled = !this.snapEnabled;
        this.transformControls.setTranslationSnap(this.snapEnabled ? 0.01 : null);
        document.getElementById('snapBtn').classList.toggle('active');
    },
    
    changeLevel(direction) {
        this.currentLevel += direction;
        if (this.currentLevel < 0) this.currentLevel = 0;
        
        document.getElementById('currentLevel').textContent = this.currentLevel + ` (${(this.currentLevel * this.levelHeight).toFixed(1)}m)`;
        document.getElementById('levelDisplay').textContent = 
            `Piano ${this.currentLevel} (${(this.currentLevel * this.levelHeight).toFixed(1)}m)`;
    },
    
    updatePropertiesPanel() {
        const content = document.getElementById('propertiesContent');
        const obj = this.objects.find(o => o.id === this.selectedId);
        
        if (!obj) {
            content.innerHTML = `
                <div class="no-selection">
                    <div style="font-size: 48px; margin-bottom: 12px;">📦</div>
                    <p>Seleziona un componente<br>per modificarne le proprietà</p>
                </div>
            `;
            return;
        }
        
        const config = this.componentTypes[obj.type];
        
        let html = `
            <div class="property-group">
                <div class="property-group-title">📋 Info Componente</div>
                <div class="property-row">
                    <span class="property-label">Tipo</span>
                    <input type="text" value="${config.name}" disabled>
                </div>
                <div class="property-row">
                    <span class="property-label">ID</span>
                    <input type="text" value="${obj.id}" disabled>
                </div>
                <div class="property-row">
                    <span class="property-label">Livello</span>
                    <input type="number" value="${obj.level}" disabled>
                </div>
            </div>
            
            <div class="property-group">
                <div class="property-group-title">📐 Dimensioni (metri)</div>
                <div class="input-grid">
                    <div>
                        <span class="property-label">Larghezza</span>
                        <input type="number" step="0.01" value="${obj.dimensions[0].toFixed(3)}" 
                                onchange="app.updateDimension(${obj.id}, 0, this.value)">
                    </div>
                    <div>
                        <span class="property-label">Altezza</span>
                        <input type="number" step="0.01" value="${obj.dimensions[1].toFixed(3)}" 
                                onchange="app.updateDimension(${obj.id}, 1, this.value)">
                    </div>
                    <div>
                        <span class="property-label">Profondità</span>
                        <input type="number" step="0.01" value="${obj.dimensions[2].toFixed(3)}" 
                                onchange="app.updateDimension(${obj.id}, 2, this.value)">
                    </div>
                </div>
            </div>
            
            <div class="property-group">
                <div class="property-group-title">📍 Posizione (metri)</div>
                <div class="input-grid">
                    <div>
                        <span class="property-label">X</span>
                        <input type="number" step="0.01" value="${obj.position[0].toFixed(3)}" 
                                onchange="app.updatePosition(${obj.id}, 0, this.value)">
                    </div>
                    <div>
                        <span class="property-label">Y</span>
                        <input type="number" step="0.01" value="${obj.position[1].toFixed(3)}" 
                                onchange="app.updatePosition(${obj.id}, 1, this.value)">
                    </div>
                    <div>
                        <span class="property-label">Z</span>
                        <input type="number" step="0.01" value="${obj.position[2].toFixed(3)}" 
                                onchange="app.updatePosition(${obj.id}, 2, this.value)">
                    </div>
                </div>
            </div>
        `;

        if (obj.type === 'stairs') {
            html += `
                <div class="property-group">
                    <div class="property-group-title">📐 Inclinazione</div>
                    <div class="property-row">
                        <span class="property-label">Inclinazione (gradi)</span>
                        <input type="number" step="5" min="-90" max="90" 
                                value="${((obj.inclination || 0) * 180 / Math.PI).toFixed(0)}" 
                                onchange="app.updateInclination(${obj.id}, this.value)">
                    </div>
                </div>
            `;
        }

        if (obj.type === 'structure' || obj.type === 'stairs' || obj.type === 'railing' || obj.type === 'railings') {
            html += `
                <div class="property-group">
                    <div class="property-group-title">🔄 Rotazione</div>
                    <div class="action-buttons">
                        <button class="action-btn" onclick="app.rotateSelected(Math.PI/2)">
                            ↺ Ruota 90° Sinistra
                        </button>
                        <button class="action-btn" onclick="app.rotateSelected(-Math.PI/2)">
                            ↻ Ruota 90° Destra
                        </button>
                        <!--<button class="action-btn" onclick="app.rotateSelected(Math.PI/4)">
                            ↺ Ruota 45° Sinistra
                        </button>
                        <button class="action-btn" onclick="app.rotateSelected(-Math.PI/4)">
                            ↻ Ruota 45° Destra
                        </button>-->
                    </div>
                </div>
            `;
        }

        // In updatePropertiesPanel(), dopo il blocco di rotazione per strutture: //OPZIONALE
        // if (obj.type === 'structure') {
        //     html += `
        //         <div class="property-group">
        //             <div class="property-group-title">🔗 Snap a Oggetti</div>
        //             <div class="property-row">
        //                 <span class="property-label">Soglia Snap (metri)</span>
        //                 <input type="number" step="0.1" min="0.1" max="2"
        //                         value="${this.snapThreshold.toFixed(1)}"
        //                         onchange="app.snapThreshold = parseFloat(this.value)">
        //             </div>
        //             <div style="font-size: 10px; color: #94a3b8; margin-top: 4px;">
        //                 Distanza massima per attivare lo snap automatico
        //             </div>
        //         </div>
        //     `;
        // }

        if (obj.type === 'structure') {
            html += `
                <div class="property-group">
                    <div class="property-group-title">🏗️ Azioni Struttura</div>
                    <div class="action-buttons">
                        <button class="action-btn" onclick="app.addPulleyToStructure()">
                            🔺 Aggiungi Attacco Paranco
                        </button>
                    </div>
                </div>
            `;
        }

        if (obj.type === 'platform') {
            html += `
                <div class="property-group">
                    <div class="property-group-title">🛠️ Azioni Piano</div>
                    <div class="action-buttons">
                        <button class="action-btn" onclick="app.addRailingToPlatform()">
                            🛡️ Aggiungi Parapetti (4 lati)
                        </button>
                        <button class="action-btn" onclick="app.addStairsToPlatform()">
                            🪜 Aggiungi Scala (8 pioli)
                        </button>
                    </div>
                </div>
            `;
        }
        
        html += `
            <div class="property-group">
                <div class="property-group-title">📊 Elenco Componenti</div>
        `;
        
        const structures = this.objects.filter(o => o.type === 'structure');
        
        structures.forEach(struct => {
            const cfg = this.componentTypes[struct.type];
            html += `
                <div class="object-list-item ${struct.id === this.selectedId ? 'selected' : ''}" 
                        onclick="app.selectObject(${struct.id})">
                    <div class="object-type">${cfg.name}</div>
                    <div class="object-name">ID: ${struct.id}</div>
                    <div class="object-info">
                        ${struct.dimensions[0].toFixed(1)}×${struct.dimensions[1].toFixed(1)}×${struct.dimensions[2].toFixed(1)}m
                    </div>
                </div>
            `;

            // Mostra i figli diretti della struttura (es. pulley) che non sono platform
            const directChildren = this.objects.filter(o =>
                o.parentStructure === struct.id && o.type !== 'platform' && !o.parentPlatform
            );
            directChildren.forEach(child => {
                const childCfg = this.componentTypes[child.type];
                html += `
                    <div class="object-list-item child ${child.id === this.selectedId ? 'selected' : ''}"
                            onclick="app.selectObject(${child.id})">
                        <div class="object-type">${childCfg.name}</div>
                        <div class="object-name">ID: ${child.id}</div>
                        <div class="object-info">
                            ${child.dimensions[0].toFixed(1)}×${child.dimensions[1].toFixed(1)}×${child.dimensions[2].toFixed(1)}m
                        </div>
                    </div>
                `;
            });

            const platforms = this.objects.filter(o => o.parentStructure === struct.id && o.type === 'platform');
            platforms.forEach(plat => {
                const platCfg = this.componentTypes[plat.type];
                html += `
                    <div class="object-list-item child ${plat.id === this.selectedId ? 'selected' : ''}" 
                            onclick="app.selectObject(${plat.id})">
                        <div class="object-type">${platCfg.name}</div>
                        <div class="object-name">ID: ${plat.id}</div>
                        <div class="object-info">
                            ${plat.dimensions[0].toFixed(1)}×${plat.dimensions[1].toFixed(1)}×${plat.dimensions[2].toFixed(1)}m
                        </div>
                    </div>
                `;
                
                const children = this.objects.filter(o => o.parentPlatform === plat.id);
                children.forEach(child => {
                    const childCfg = this.componentTypes[child.type];
                    const childName = child.type === 'railings' ? 'Set Parapetti (4 lati)' : childCfg.name;
                    html += `
                        <div class="object-list-item child ${child.id === this.selectedId ? 'selected' : ''}" 
                                onclick="app.selectObject(${child.id})" style="margin-left: 32px;">
                            <div class="object-type">${childName}</div>
                            <div class="object-name">ID: ${child.id}</div>
                            <div class="object-info">
                                ${child.dimensions[0].toFixed(1)}×${child.dimensions[1].toFixed(1)}×${child.dimensions[2].toFixed(1)}m
                            </div>
                        </div>
                    `;
                });
            });
        });
        
        const standalone = this.objects.filter(o => o.type !== 'structure' && !o.parentStructure);
        standalone.forEach(o => {
            const cfg = this.componentTypes[o.type];
            html += `
                <div class="object-list-item ${o.id === this.selectedId ? 'selected' : ''}" 
                        onclick="app.selectObject(${o.id})">
                    <div class="object-type">${cfg.name}</div>
                    <div class="object-name">ID: ${o.id}</div>
                    <div class="object-info">
                        ${o.dimensions[0].toFixed(1)}×${o.dimensions[1].toFixed(1)}×${o.dimensions[2].toFixed(1)}m
                    </div>
                </div>
            `;
        });
        
        html += `</div>`;
        
        content.innerHTML = html;
    },
    
    updateDimension(id, axis, value) {
        this.saveHistory();
        
        const obj = this.objects.find(o => o.id === id);
        const mesh = this.meshes[id];
        if (!obj || !mesh) return;
        
        const oldDimensions = [...obj.dimensions];
        obj.dimensions[axis] = Math.max(0.05, parseFloat(value) || 0.05);
        
        if (axis === 1) {
            const heightDiff = obj.dimensions[1] - oldDimensions[1];
            obj.position[1] += heightDiff / 2;
        }
        
        const oldRotation = obj.rotation;
        const oldInclination = obj.inclination;
        
        // ✅ Se è una struttura e stai modificando larghezza o profondità, aggiorna i piani figli
        if (obj.type === 'structure' && (axis === 0 || axis === 2)) {
            const platforms = this.objects.filter(o => o.parentStructure === obj.id && o.type === 'platform');
            
            platforms.forEach(platform => {
                // Aggiorna le dimensioni del piano
                platform.dimensions[axis] = obj.dimensions[axis];
                
                // Rimuovi e ricrea il mesh del piano
                const platformMesh = this.meshes[platform.id];
                if (platformMesh) {
                    this.scene.remove(platformMesh);
                    if (platformMesh.geometry) platformMesh.geometry.dispose();
                    if (platformMesh.material) platformMesh.material.dispose();
                    
                    const platformBbox = this.boundingBoxes[platform.id];
                    if (platformBbox) {
                        const boxes = Array.isArray(platformBbox) ? platformBbox : [platformBbox];
                        boxes.forEach(b => {
                            this.scene.remove(b);
                            if (b.geometry) b.geometry.dispose();
                            if (b.material) b.material.dispose();
                        });
                        delete this.boundingBoxes[platform.id];
                    }
                    
                    const platformHbox = this.highlightBoxes[platform.id];
                    if (platformHbox) {
                        const boxes = Array.isArray(platformHbox) ? platformHbox : [platformHbox];
                        boxes.forEach(h => {
                            this.scene.remove(h);
                            if (h.geometry) h.geometry.dispose();
                            if (h.material) h.material.dispose();
                        });
                        delete this.highlightBoxes[platform.id];
                    }
                    
                    delete this.meshes[platform.id];
                }
                
                // Ricrea il mesh del piano
                this.createMesh(platform);
                
                // ✅ Aggiorna anche i railings figli del piano
                const railings = this.objects.filter(o => o.parentPlatform === platform.id && o.type === 'railing');
                railings.forEach(railing => {
                    // Determina se questo railing è lungo X o Z basandoti sulla rotazione
                    const isRotated = railing.rotation && Math.abs(railing.rotation % Math.PI) > 0.1;
                    
                    if (axis === 0 && !isRotated) {
                        // Cambio larghezza struttura → aggiorna railings frontale/retro
                        railing.dimensions[0] = obj.dimensions[axis];
                    } else if (axis === 2 && isRotated) {
                        // Cambio profondità struttura → aggiorna railings laterali
                        railing.dimensions[0] = obj.dimensions[axis];
                    }
                    
                    // Aggiorna posizione X o Z se necessario
                    if (axis === 0) {
                        if (isRotated) {
                            // Railing laterale - aggiorna posizione X
                            const isRight = railing.position[0] > platform.position[0];
                            railing.position[0] = platform.position[0] + (isRight ? 1 : -1) * obj.dimensions[0] / 2;
                        }
                    } else if (axis === 2) {
                        if (!isRotated) {
                            // Railing frontale/retro - aggiorna posizione Z
                            const isBack = railing.position[2] > platform.position[2];
                            railing.position[2] = platform.position[2] + (isBack ? 1 : -1) * obj.dimensions[2] / 2;
                        }
                    }
                    
                    // Rimuovi e ricrea il mesh del railing
                    const railingMesh = this.meshes[railing.id];
                    if (railingMesh) {
                        this.scene.remove(railingMesh);
                        if (railingMesh.children) {
                            this.disposeChildrenRecursive(railingMesh);
                        }
                        
                        const railingBbox = this.boundingBoxes[railing.id];
                        if (railingBbox) {
                            const boxes = Array.isArray(railingBbox) ? railingBbox : [railingBbox];
                            boxes.forEach(b => {
                                this.scene.remove(b);
                                if (b.geometry) b.geometry.dispose();
                                if (b.material) b.material.dispose();
                            });
                            delete this.boundingBoxes[railing.id];
                        }
                        
                        const railingHbox = this.highlightBoxes[railing.id];
                        if (railingHbox) {
                            const boxes = Array.isArray(railingHbox) ? railingHbox : [railingHbox];
                            boxes.forEach(h => {
                                this.scene.remove(h);
                                if (h.geometry) h.geometry.dispose();
                                if (h.material) h.material.dispose();
                            });
                            delete this.highlightBoxes[railing.id];
                        }
                        
                        delete this.meshes[railing.id];
                    }
                    
                    // Ricrea il mesh del railing
                    this.createMesh(railing);
                });
            });
        }
        
        // Rimuovi e ricrea il mesh della struttura/oggetto principale
        this.scene.remove(mesh);
        if (mesh.geometry) mesh.geometry.dispose();
        if (mesh.material) mesh.material.dispose();
        if (mesh.userData.visibleWireframe) {
            this.scene.remove(mesh.userData.visibleWireframe);
        }
        
        if (mesh.children) {
            this.disposeChildrenRecursive(mesh);
        }
        
        const bbox = this.boundingBoxes[id];
        if (bbox) {
            const boxes = Array.isArray(bbox) ? bbox : [bbox];
            boxes.forEach(b => {
                this.scene.remove(b);
                if (b.geometry) b.geometry.dispose();
                if (b.material) b.material.dispose();
            });
            delete this.boundingBoxes[id];
        }
        
        const hbox = this.highlightBoxes[id];
        if (hbox) {
            const boxes = Array.isArray(hbox) ? hbox : [hbox];
            boxes.forEach(h => {
                this.scene.remove(h);
                if (h.geometry) h.geometry.dispose();
                if (h.material) h.material.dispose();
            });
            delete this.highlightBoxes[id];
        }
        
        delete this.meshes[id];
        
        obj.rotation = oldRotation;
        obj.inclination = oldInclination;
        
        this.createMesh(obj);
        
        if (axis === 1 && oldDimensions[1] !== obj.dimensions[1]) {
            const heightDiff = obj.dimensions[1] - oldDimensions[1];
            const delta = new THREE.Vector3(0, heightDiff / 2, 0);
            this.moveChildren(id, delta);
        }
        
        if (this.selectedId === id) {
            this.transformControls.attach(this.meshes[id]);
        }
        
        this.updatePropertiesPanel();
        
        console.log(`✅ Dimensioni aggiornate per struttura ${id}${obj.type === 'structure' ? ' e tutti i suoi piani figli' : ''}`);
    },
    
    updatePosition(id, axis, value) {
        this.saveHistory();
        
        const obj = this.objects.find(o => o.id === id);
        const mesh = this.meshes[id];
        if (!obj || !mesh) return;
        
        let newValue = parseFloat(value) || 0;
        
        if (axis === 1) {
            newValue = Math.max(obj.dimensions[1] / 2, newValue);
            
            if (obj.type === 'platform' && obj.parentStructure) {
                const parentStructure = this.objects.find(o => o.id === obj.parentStructure);
                
                if (parentStructure) {
                    const structureMaxY = parentStructure.position[1] + parentStructure.dimensions[1] / 2;
                    
                    // ✅ Controlla se ha parapetti figli
                    const hasRailings = this.objects.some(o => 
                        o.parentPlatform === obj.id && o.type === 'railing'
                    );
                    
                    let platformMaxY = 0;
                    console.log(hasRailings);
                    if (hasRailings) {
                        // Se ha parapetti, considera anche la loro altezza (1.0m)
                        const railingHeight = 1.0;
                        platformMaxY = structureMaxY - obj.dimensions[1] / 2 - railingHeight;
                    } else {
                        platformMaxY = structureMaxY - obj.dimensions[1] / 2;
                    }
                    
                    if (newValue > platformMaxY) {
                        newValue = platformMaxY;
                    }
                }
            }
        }
        
        const oldValue = obj.position[axis];
        const delta = new THREE.Vector3();
        delta.setComponent(axis, newValue - oldValue);
        
        obj.position[axis] = newValue;
        mesh.position.setComponent(axis, newValue);
        
        if (mesh.userData.visibleWireframe) {
            mesh.userData.visibleWireframe.position.setComponent(axis, newValue);
        }
        
        const bbox = this.boundingBoxes[id];
        if (bbox) {
            if (Array.isArray(bbox)) {
                bbox.forEach(b => b.position.add(delta));
            } else {
                bbox.position.add(delta);
            }
        }
        
        const hbox = this.highlightBoxes[id];
        if (hbox) {
            if (Array.isArray(hbox)) {
                hbox.forEach(h => h.position.add(delta));
            } else {
                hbox.position.add(delta);
            }
        }
        
        if (delta.length() > 0.001) {
            this.moveChildren(id, delta);
        }
        
        this.updatePropertiesPanel();
    },

    setView(viewType) {
            this.currentView = viewType;
            
            // Aggiorna bottoni attivi
            document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
            // ✅ Trova e attiva il bottone corretto invece di usare event.target
            const viewButtons = {
                'perspective': 0,
                'top': 1,
                'front': 2,
                'back': 3,
                'left': 4,
                'right': 5
            };
            const buttonIndex = viewButtons[viewType];
            if (buttonIndex !== undefined) {
                const buttons = document.querySelectorAll('.view-btn');
                if (buttons[buttonIndex]) {
                    buttons[buttonIndex].classList.add('active');
                }
            }
            
            const controls = this.controls.orbit;
            let newCamera;
            
            switch(viewType) {
                case 'perspective':
                    newCamera = this.cameras.main;
                    newCamera.position.set(12, 10, 12);
                    newCamera.lookAt(0, 5, 0);
                    controls.target.set(0, 5, 0);
                    document.getElementById('viewportTitle').textContent = '🎬 Vista 3D Prospettica';
                    break;
                    
                case 'top':
                    newCamera = this.cameras.top;
                    // ✅ Resetta posizione camera ortografica
                    newCamera.position.set(0, 50, 0);
                    newCamera.lookAt(0, 0, 0);
                    controls.target.set(0, 0, 0);
                    // ✅ Resetta zoom ortografico
                    newCamera.zoom = 1;
                    newCamera.updateProjectionMatrix();
                    document.getElementById('viewportTitle').textContent = '🗺️ Vista Dall\'Alto';
                    break;
                    
                case 'front':
                    newCamera = this.cameras.front;
                    // ✅ Resetta posizione camera ortografica
                    newCamera.position.set(0, 5, 30);
                    newCamera.lookAt(0, 5, 0);
                    controls.target.set(0, 5, 0);
                    // ✅ Resetta zoom ortografico
                    newCamera.zoom = 1;
                    newCamera.updateProjectionMatrix();
                    document.getElementById('viewportTitle').textContent = '👁️ Vista Frontale';
                    break;
                    
                case 'back':
                    newCamera = this.cameras.back;
                    // ✅ Resetta posizione camera ortografica
                    newCamera.position.set(0, 5, -30);
                    newCamera.lookAt(0, 5, 0);
                    controls.target.set(0, 5, 0);
                    // ✅ Resetta zoom ortografico
                    newCamera.zoom = 1;
                    newCamera.updateProjectionMatrix();
                    document.getElementById('viewportTitle').textContent = '👁️ Vista Retro';
                    break;
                    
                case 'left':
                    newCamera = this.cameras.left;
                    // ✅ Resetta posizione camera ortografica
                    newCamera.position.set(-30, 5, 0);
                    newCamera.lookAt(0, 5, 0);
                    controls.target.set(0, 5, 0);
                    // ✅ Resetta zoom ortografico
                    newCamera.zoom = 1;
                    newCamera.updateProjectionMatrix();
                    document.getElementById('viewportTitle').textContent = '◀️ Vista Sinistra';
                    break;
                    
                case 'right':
                    newCamera = this.cameras.right;
                    // ✅ Resetta posizione camera ortografica
                    newCamera.position.set(30, 5, 0);
                    newCamera.lookAt(0, 5, 0);
                    controls.target.set(0, 5, 0);
                    // ✅ Resetta zoom ortografico
                    newCamera.zoom = 1;
                    newCamera.updateProjectionMatrix();
                    document.getElementById('viewportTitle').textContent = '▶️ Vista Destra';
                    break;
            }
            
            // Cambia la camera attiva per controls e transformControls
            controls.object = newCamera;
            this.transformControls.camera = newCamera;
            
            // ✅ Mostra/nascondi piano orizzonte in base alla vista
            if (this.horizonSky && this.horizonGround) {
                if (viewType === 'perspective') {
                    // Vista prospettica: nascondi i piani orizzonte
                    this.horizonSky.visible = false;
                    this.horizonGround.visible = false;
                } else {
                    // Viste ortogonali: mostra i piani orizzonte
                    this.horizonSky.visible = true;
                    this.horizonGround.visible = true;
                    
                    // Orienta i piani in base alla vista
                    if (viewType === 'top') {
                        // Vista dall'alto: non servono (vista orizzontale)
                        this.horizonSky.visible = false;
                        this.horizonGround.visible = false;
                    } else if (viewType === 'front' || viewType === 'back') {
                        // Vista frontale/retro: piani verticali perpendicolari a Z
                        this.horizonSky.rotation.set(0, 0, 0);
                        this.horizonGround.rotation.set(0, 0, 0);
                        const distance = viewType === 'front' ? -100 : 100;
                        this.horizonSky.position.set(0, 50, distance);
                        this.horizonGround.position.set(0, -50, distance);
                    } else if (viewType === 'left' || viewType === 'right') {
                        // Vista sinistra/destra: piani verticali perpendicolari a X
                        this.horizonSky.rotation.set(0, Math.PI/2, 0);
                        this.horizonGround.rotation.set(0, Math.PI/2, 0);
                        // ✅ Inverti: left guarda da X negativo verso 0, quindi piano deve essere lontano in X positivo
                        const distance = viewType === 'left' ? 100 : -100;
                        this.horizonSky.position.set(distance, 50, 0);
                        this.horizonGround.position.set(distance, -50, 0);
                    }
                }
            }
            
            controls.enabled = true;
            controls.update();
    },

    toggleSnapToObject() {
        this.snapToObjectEnabled = !this.snapToObjectEnabled;
        document.getElementById('snapToObjectBtn').classList.toggle('active');
    },

    showSaveSuccess() {
        const notification = document.getElementById('saveSuccess');
        notification.classList.add('active');
        setTimeout(() => {
            notification.classList.remove('active');
        }, 2500); // Nasconde dopo 2,5 secondi
    },

    showSaveError(message = 'Si è verificato un errore') {
        const notification = document.getElementById('saveError');
        const messageEl = document.getElementById('saveErrorMessage');
        messageEl.textContent = message;
        notification.classList.add('active');
        setTimeout(() => {
            notification.classList.remove('active');
        }, 10000); // Nasconde dopo 10 secondi
    },

    resetCurrentView() {
        this.setView(this.currentView);
    },
    
    resetCamera(viewName) {
        if (viewName === 'main') {
            this.cameras.main.position.set(12, 10, 12);
            this.cameras.main.lookAt(0, 0, 0);
            this.controls.orbit.target.set(0, 0, 0);
            this.controls.orbit.update();
        }
    },
    
    saveProject_to_file() {
        const data = {
            version: '1.0',
            date: new Date().toISOString(),
            currentLevel: this.currentLevel,
            objects: this.objects
        };
        
        const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `ponteggio-${Date.now()}.json`;
        a.click();
        URL.revokeObjectURL(url);
    },

    exportToSTL() {
        const exportGroup = new THREE.Group();
        
        this.objects.forEach(obj => {
            const mesh = this.meshes[obj.id];
            if (!mesh) return;
            
            mesh.traverse((child) => {
                if (child.isMesh && child.type !== 'LineSegments') {
                    // ESCLUDI i bounding boxes tramite userData
                    if (child.userData && child.userData.objectId) {
                        return; // Questo è un bounding box
                    }
                    
                    // ESCLUDI mesh completamente trasparenti (opacity = 0)
                    if (child.material && child.material.opacity === 0) {
                        return;
                    }
                    
                    const geometry = child.geometry.clone();
                    
                    if (!geometry.attributes.normal) {
                        geometry.computeVertexNormals();
                    }
                    
                    child.updateMatrixWorld(true);
                    geometry.applyMatrix4(child.matrixWorld);
                    
                    const clonedMesh = new THREE.Mesh(geometry, new THREE.MeshBasicMaterial());
                    exportGroup.add(clonedMesh);
                }
            });
        });
        
        console.log('Mesh esportate:', exportGroup.children.length);
        
        exportGroup.scale.set(1, 1, 1);
        exportGroup.updateMatrixWorld(true);
        
        const exporter = new THREE.STLExporter();
        const stlString = exporter.parse(exportGroup, { binary: true });
        
        console.log('Dimensione file STL:', stlString.byteLength, 'bytes');
        
        const blob = new Blob([stlString], { type: 'application/octet-stream' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'ponteggio_' + new Date().getTime() + '.stl';
        link.click();
    },

    exportToOBJ() {
        const exportGroup = new THREE.Group();
        const materials = {}; // Dizionario materiali
        
        this.objects.forEach(obj => {
            const mesh = this.meshes[obj.id];
            if (!mesh) return;
            
            // Determina il colore
            let color, materialName;
            if (obj.type === 'platform') {
                color = { r: 0.25, g: 0.25, b: 0.25 }; // Grigio
                materialName = 'material_platform';
            } else if (obj.type === 'stairs' || obj.type === 'railing' || obj.type === 'railings') {
                color = { r: 0.984, g: 0.749, b: 0.141 }; // Giallo #fbbf24
                materialName = 'material_yellow';
            } else {
                color = { r: 0.231, g: 0.510, b: 0.965 }; // Blu #3b82f6
                materialName = 'material_blue';
            }
            
            // Salva materiale
            materials[materialName] = color;
            
            mesh.traverse((child) => {
                if (child.isMesh && child.type !== 'LineSegments') {
                    if (child.userData && child.userData.objectId) return;
                    if (child.material && child.material.opacity === 0) return;
                    
                    const geometry = child.geometry.clone();
                    if (!geometry.attributes.normal) {
                        geometry.computeVertexNormals();
                    }
                    
                    child.updateMatrixWorld(true);
                    geometry.applyMatrix4(child.matrixWorld);
                    
                    // Materiale con nome
                    const material = new THREE.MeshPhongMaterial({ 
                        color: new THREE.Color(color.r, color.g, color.b),
                        name: materialName
                    });
                    
                    const clonedMesh = new THREE.Mesh(geometry, material);
                    clonedMesh.name = materialName;
                    exportGroup.add(clonedMesh);
                }
            });
        });
        
        // Scala a millimetri
        exportGroup.scale.set(1, 1, 1);
        exportGroup.updateMatrixWorld(true);
        
        // Esporta OBJ
        const exporter = new THREE.OBJExporter();
        const objString = exporter.parse(exportGroup);
        
        // Crea file MTL
        let mtlString = '# Material file\n';
        for (const [name, color] of Object.entries(materials)) {
            mtlString += `\nnewmtl ${name}\n`;
            mtlString += `Ka ${color.r} ${color.g} ${color.b}\n`;  // Ambient
            mtlString += `Kd ${color.r} ${color.g} ${color.b}\n`;  // Diffuse
            mtlString += `Ks 0.5 0.5 0.5\n`;  // Specular
            mtlString += `Ns 32\n`;  // Shininess
            mtlString += `d 1.0\n`;  // Dissolve (opacity)
            mtlString += `illum 2\n`; // Illumination model
        }
        
        const timestamp = Date.now();
        const baseName = `ponteggio_${timestamp}`;
        
        // Modifica OBJ per includere riferimento a MTL
        const objWithMtl = `mtllib ${baseName}.mtl\n${objString}`;
        
        // Scarica OBJ
        const objBlob = new Blob([objWithMtl], { type: 'text/plain' });
        const objLink = document.createElement('a');
        objLink.href = URL.createObjectURL(objBlob);
        objLink.download = `${baseName}.obj`;
        objLink.click();
        
        // Scarica MTL
        setTimeout(() => {
            const mtlBlob = new Blob([mtlString], { type: 'text/plain' });
            const mtlLink = document.createElement('a');
            mtlLink.href = URL.createObjectURL(mtlBlob);
            mtlLink.download = `${baseName}.mtl`;
            mtlLink.click();
        }, 100);
        
        console.log('Export OBJ+MTL completato');
    },

    // exportToGLB() {
    //     const exportGroup = new THREE.Group();
        
    //     this.objects.forEach(obj => {
    //         const mesh = this.meshes[obj.id];
    //         if (!mesh) return;
            
    //         let color;
    //         if (obj.type === 'platform') {
    //             color = new THREE.Color(0x303030);
    //         } else if (obj.type === 'stairs' || obj.type === 'railing' || obj.type === 'railings') {
    //             color = new THREE.Color(0xfbbf24);
    //         } else {
    //             color = new THREE.Color(0x3b82f6);
    //         }
            
    //         mesh.traverse((child) => {
    //             if (child.isMesh && child.type !== 'LineSegments') {
    //                 if (child.userData && child.userData.objectId) return;
    //                 if (child.material && child.material.opacity === 0) return;
                    
    //                 const geometry = child.geometry.clone();
    //                 if (!geometry.attributes.normal) {
    //                     geometry.computeVertexNormals();
    //                 }
                    
    //                 child.updateMatrixWorld(true);
    //                 geometry.applyMatrix4(child.matrixWorld);
                    
    //                 const material = new THREE.MeshStandardMaterial({ color: color });
    //                 const clonedMesh = new THREE.Mesh(geometry, material);
    //                 exportGroup.add(clonedMesh);
    //             }
    //         });
    //     });
        
    //     exportGroup.scale.set(1000, 1000, 1000);
    //     exportGroup.updateMatrixWorld(true);
        
    //     const exporter = new THREE.GLTFExporter();
    //     exporter.parse(exportGroup, (result) => {
    //         const blob = new Blob([result], { type: 'application/octet-stream' });
    //         const link = document.createElement('a');
    //         link.href = URL.createObjectURL(blob);
    //         link.download = 'ponteggio_' + Date.now() + '.glb';
    //         link.click();
    //     }, { binary: true });
    // },

    saveProject() {
        // Previeni esecuzioni multiple
        if (this._isSaving) {
            console.log("Salvataggio già in corso");
            return;
        }
        
        this._isSaving = true;
        
        // Ottieni l'ID dall'URL
        const urlParams = new URLSearchParams(window.location.search);
        const scaffoldingId = urlParams.get('id');
        
        if (!scaffoldingId) {
            this.showSaveError('ID non trovato nell\'URL');
            this._isSaving = false;
            return;
        }
        
        // Valida che ci siano dati da salvare
        if (!this.objects || !Array.isArray(this.objects) || this.objects.length === 0) {
            this.showSaveError('Nessun dato da salvare');
            this._isSaving = false;
            return;
        }
        
        // Prepara i dati da salvare
        const data = {
            //version: '1.0',
            date: new Date().toISOString(),
            //currentLevel: this.currentLevel,
            objects: this.objects
        };
        
        const drawJson = JSON.stringify(data);
        
        // Crea la richiesta XMLHttpRequest
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'scfst_update.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = () => {
            this._isSaving = false;
            
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status === 'success') {
                        this.showSaveSuccess();
                    } else {
                        this.showSaveError(response.message || 'Errore durante il salvataggio');
                    }
                } catch (e) {
                    this.showSaveError('Risposta non valida dal server');
                }
            } else {
                this.showSaveError('Errore del server: ' + xhr.status);
            }
        };
        
       xhr.onerror = () => {
            this._isSaving = false;
            this.showSaveError('Errore di connessione');
        };
        
        const postData = 
            'action=update' + 
            '&scaffolding_state=' + encodeURIComponent(scaffoldingId) +
            '&draw_json=' + encodeURIComponent(drawJson);
                
        // Invia la richiesta
        xhr.send(postData);
    },

    // Converti JSON vecchio formato (2D) in nuovo formato (3D)
    convertOldFormatToNew(oldData) {
        const PIXEL_TO_METER = 20; // 20 pixel = 1 metro (verifica con i tuoi dati reali)
        const PLATFORM_THICKNESS = 0.05;
        const RAILING_HEIGHT = 1.0;
        
        const newObjects = [];
        let idCounter = Date.now();
        
        oldData.forEach(rect => {
            // MAPPATURA CORRETTA ASSI:
            // vecchio x → nuovo z (position[2])
            // vecchio y → nuovo x (position[0])
            // vecchio width → nuovo depth (dimensions[2])
            // vecchio height → nuovo width (dimensions[0])
            
            // Calcola dimensioni in metri
            const widthMeters = rect.height / PIXEL_TO_METER;  // height → width
            const depthMeters = rect.width / PIXEL_TO_METER;   // width → depth
            const totalHeightMeters = rect.totalHeight || 0;
            
            // Calcola posizione centrale in metri
            const xMeters = 30 - (rect.y + rect.height / 2) / PIXEL_TO_METER;  // y → x
            const zMeters = (rect.x + rect.width / 2) / PIXEL_TO_METER;   // x → z
            
            // 1. CREA STRUCTURE (il rettangolo base)
            const structureId = rect.id ? rect.id : idCounter++;
            const structureYCenter = rect.startingHeight + totalHeightMeters / 2;
            
            const structure = {
                id: structureId,
                type: 'structure',
                position: [xMeters, structureYCenter, zMeters],
                dimensions: [widthMeters, totalHeightMeters, depthMeters],
                color: '#94a3b8',
                level: 0
            };
            
            // Aggiungi hid se presente
            if (rect.hid) {
                structure.hid = rect.hid;
            }
            
            newObjects.push(structure);
            
            // 2. CREA PLATFORM per ogni layer
            if (rect.layers) {
                Object.entries(rect.layers).forEach(([layerKey, layerData]) => {
                    const platformId = idCounter++;
                    
                    // Calcola altezza assoluta del platform
                    const platformY = rect.startingHeight + layerData.height;
                    
                    const platform = {
                        id: platformId,
                        type: 'platform',
                        position: [xMeters, platformY, zMeters],
                        dimensions: [widthMeters, PLATFORM_THICKNESS, depthMeters],
                        color: '#94a3b8',
                        level: 0,
                        parentStructure: structureId
                    };
                    
                    newObjects.push(platform);
                    
                    // 3. CREA 4 RAILINGS se parapet è true
                    if (layerData.parapet) {
                        const railingsData = [
                            { x: xMeters, y: platformY + 0.5, z: zMeters + depthMeters/2, width: widthMeters, rotation: 0, desc: 'back' },
                            { x: xMeters, y: platformY + 0.5, z: zMeters - depthMeters/2, width: widthMeters, rotation: 0, desc: 'front' },
                            { x: xMeters - widthMeters/2, y: platformY + 0.5, z: zMeters, width: depthMeters, rotation: Math.PI/2, desc: 'left' },
                            { x: xMeters + widthMeters/2, y: platformY + 0.5, z: zMeters, width: depthMeters, rotation: Math.PI/2, desc: 'right' }
                        ];
                        
                        railingsData.forEach((rail, railIndex) => {
                            const railingId = idCounter++;
                            const railing = {
                                id: railingId,
                                type: 'railing',
                                position: [rail.x, rail.y, rail.z],
                                dimensions: [rail.width, RAILING_HEIGHT, 0.05],
                                rotation: rail.rotation,
                                color: '#fbbf24',
                                level: 0,
                                parentPlatform: platformId,
                                parentStructure: structureId,
                                desc: rail.desc
                            };
                            
                            newObjects.push(railing);
                        });
                    }
                    
                    // 4. CREA STAIRS se presente
                    if (layerData.stairs && typeof layerData.stairs === 'object') {
                        const stairsId = idCounter++;
                        const stairs = layerData.stairs;
                        
                        // MAPPATURA CORRETTA per posizione scale:
                        // stairs.xPosition (vecchio x) → nuovo z
                        // stairs.yPosition (vecchio y) → nuovo x
                        const stairsXMeters = stairs.yPosition 
                            ? (stairs.yPosition + stairs.width * PIXEL_TO_METER / 2) / PIXEL_TO_METER 
                            : xMeters;
                        const stairsZMeters = stairs.xPosition 
                            ? (stairs.xPosition + stairs.depth * PIXEL_TO_METER / 2) / PIXEL_TO_METER 
                            : zMeters;
                        
                        const stairsWidth = stairs.width || 0.5;
                        const stairsDepth = stairs.depth || 1;
                        const stairsHeight = stairs.height || 2;
                        
                        // Calcola inclinazione (radianti)
                        const inclination = Math.atan(stairsHeight / stairsDepth);
                        const diagonalLength = Math.sqrt(stairsHeight * stairsHeight + stairsDepth * stairsDepth);
                        
                        // Y centrale delle scale (metà dell'altezza di salita dal platform)
                        const stairsY = platformY + stairsHeight / 2;
                        
                        // Calcola rotation in base alla direzione
                        let rotation = 0;
                        if (stairs.direction === 'left') {
                            rotation = Math.PI; // 180 gradi
                        } else if (stairs.direction === 'up') {
                            rotation = Math.PI / 2; // 90 gradi
                        } else if (stairs.direction === 'down') {
                            rotation = -Math.PI / 2; // -90 gradi
                        }
                        // 'right' rimane 0
                        
                        const stair = {
                            id: stairsId,
                            type: 'stairs',
                            position: [stairsXMeters, stairsY, stairsZMeters],
                            dimensions: [stairsWidth, diagonalLength, 0.3],
                            rotation: rotation,
                            inclination: inclination,
                            color: '#60a5fa',
                            level: 0,
                            parentPlatform: platformId,
                            parentStructure: structureId,
                            baseHeight: stairsHeight
                        };
                        
                        newObjects.push(stair);
                    }
                });
            }
        });
        
        return {
            version: '1.0',
            date: new Date().toISOString(),
            currentLevel: 0,
            objects: newObjects
        };
    },

    loadProjectData(data) {
        console.log('=== loadProjectData chiamata ===');
        console.log('Data ricevuta:', data);
        console.log('Tipo data:', typeof data, Array.isArray(data) ? '(Array)' : '(Object)');
        
        // Rileva se è vecchio formato (array) o nuovo (oggetto con objects)
        let objectsToLoad;
        
        if (Array.isArray(data)) {
            // VECCHIO FORMATO 2D → Converti
            console.log('→ Rilevato VECCHIO formato 2D (Array)');
            console.log('Numero rettangoli:', data.length);
            
            try {
                const converted = this.convertOldFormatToNew(data);
                console.log('Conversione completata:', converted);
                objectsToLoad = converted.objects;
                this.currentLevel = converted.currentLevel;
                console.log('Oggetti 3D generati:', objectsToLoad.length);
            } catch (error) {
                console.error('❌ ERRORE durante conversione:', error);
                console.error('Stack:', error.stack);
                alert('Errore durante la conversione 2D→3D: ' + error.message);
                return;
            }
        } else if (data.objects && Array.isArray(data.objects)) {
            // NUOVO FORMATO 3D
            console.log('→ Rilevato NUOVO formato 3D');
            objectsToLoad = data.objects;
            this.currentLevel = data.currentLevel || 0;
            console.log('Numero oggetti:', objectsToLoad.length);
        } else {
            console.error('❌ Formato JSON NON riconosciuto:', data);
            alert('Formato JSON non valido');
            return;
        }
        
        console.log('Inizio pulizia scena...');
        
        // Pulisci la scena
        Object.values(this.meshes).forEach(mesh => {
            this.scene.remove(mesh);
            if (mesh.geometry) mesh.geometry.dispose();
            if (mesh.material) mesh.material.dispose();
            if (mesh.userData.visibleWireframe) {
                this.scene.remove(mesh.userData.visibleWireframe);
            }
        });
        
        Object.values(this.boundingBoxes).forEach(bbox => {
            if (Array.isArray(bbox)) {
                bbox.forEach(b => {
                    this.scene.remove(b);
                    if (b.geometry) b.geometry.dispose();
                    if (b.material) b.material.dispose();
                });
            } else {
                this.scene.remove(bbox);
                if (bbox.geometry) bbox.geometry.dispose();
                if (bbox.material) bbox.material.dispose();
            }
        });
        
        Object.values(this.highlightBoxes).forEach(hbox => {
            if (Array.isArray(hbox)) {
                hbox.forEach(h => {
                    this.scene.remove(h);
                    if (h.geometry) h.geometry.dispose();
                    if (h.material) h.material.dispose();
                });
            } else {
                this.scene.remove(hbox);
                if (hbox.geometry) hbox.geometry.dispose();
                if (hbox.material) hbox.material.dispose();
            }
        });
        
        console.log('Pulizia completata');
        
        // Carica i nuovi dati
        this.objects = objectsToLoad;
        this.meshes = {};
        this.boundingBoxes = {};
        this.highlightBoxes = {};
        this.selectedId = null;
        this.transformControls.detach();
        
        console.log('Inizio creazione mesh...');
        this.objects.forEach((obj, index) => {
            try {
                console.log(`Creazione mesh ${index + 1}/${this.objects.length}:`, obj.type, obj.id);
                this.createMesh(obj);
            } catch (error) {
                console.error(`❌ ERRORE creazione mesh ${index}:`, error, obj);
            }
        });
        
        console.log('Mesh create, cambio livello...');
        this.changeLevel(0);
        
        console.log('Aggiornamento pannello proprietà...');
        this.updatePropertiesPanel();
        
        console.log('✓✓✓ CARICAMENTO COMPLETATO CON SUCCESSO ✓✓✓');
        console.log('Totale oggetti caricati:', this.objects.length);
        console.log('Totale mesh create:', Object.keys(this.meshes).length);
    },

    onResize() {
        const container = document.getElementById('viewport-main');
        const aspect = container.clientWidth / container.clientHeight;
        const frustumSize = 20;
        
        // Aggiorna camera prospettica
        const camera = this.cameras.main;
        camera.aspect = aspect;
        camera.updateProjectionMatrix();
        
        // Aggiorna tutte le camere ortografiche
        const orthoCameras = ['top', 'front', 'back', 'left', 'right'];
        orthoCameras.forEach(camName => {
            const cam = this.cameras[camName];
            if (cam) {
                cam.left = frustumSize * aspect / -2;
                cam.right = frustumSize * aspect / 2;
                cam.top = frustumSize / 2;
                cam.bottom = frustumSize / -2;
                cam.updateProjectionMatrix();
            }
        });
        
        this.renderers.main.setSize(container.clientWidth, container.clientHeight);
    },

    loadProjectFromFile(event) {  // RINOMINA
        const file = event.target.files[0];
        if (!file) return;
        
        const reader = new FileReader();
        reader.onload = (e) => {
            try {
                const data = JSON.parse(e.target.result);
                this.loadProjectData(data);  // USA LA NUOVA FUNZIONE
            } catch (err) {
                alert('Errore caricamento: ' + err.message);
            }
        };
        reader.readAsText(file);
        event.target.value = '';
    },
    
    // ===================================
    // 🔧 SISTEMA INSERIMENTO MONTANTI
    // ===================================
    
    togglePoleInsertMode() {
        this.poleInsertMode = !this.poleInsertMode;
        
        const btn = document.getElementById('poleInsertBtn');
        const status = document.getElementById('poleInsertStatus');
        
        if (this.poleInsertMode) {
            btn.classList.add('active');
            status.textContent = '● Attiva';
            status.style.color = '#10b981'; // Verde
            console.log('✅ Modalità inserimento montanti ATTIVATA');
            
            // Deseleziona oggetti
            if (this.selectedId) {
                this.selectObject(null);
            }
            
            // Reset variabili
            this.resetPoleInsert();
        } else {
            btn.classList.remove('active');
            status.textContent = '● Disattiva';
            status.style.color = '#94a3b8'; // Grigio
            console.log('❌ Modalità inserimento montanti DISATTIVATA');
            this.resetPoleInsert();
        }
    },
    
    resetPoleInsert() {
        // Reset primo punto
        this.poleInsertFirstPoint = null;
        this.poleInsertFirstStructure = null;

        // Reset stato snap 45°
        this.isSnappedTo45 = false;
        
        // Rimuovi linea preview
        if (this.poleInsertPreviewLine) {
            this.scene.remove(this.poleInsertPreviewLine);
            this.poleInsertPreviewLine = null;
        }
        
        // Rimuovi marker hover
        if (this.poleInsertMarker) {
            this.scene.remove(this.poleInsertMarker);
            this.poleInsertMarker = null;
        }
        
        // Rimuovi marker primo punto
        if (this.poleInsertFirstMarker) {
            this.scene.remove(this.poleInsertFirstMarker);
            this.poleInsertFirstMarker = null;
        }
        
        this.hoveredPole = null;
    
        // Rimuovi indicatore 45°
        const indicator = document.getElementById('pole45Indicator');
        if (indicator) {
            indicator.style.display = 'none';
        }
    },
    
    updatePoleInsertHover() {
        if (!this.poleInsertMode) return;
        
        const activeCamera = this.controls.orbit ? this.controls.orbit.object : this.cameras.main;
        this.raycaster.setFromCamera(this.mouse, activeCamera);
        
        // Trova tutte le strutture e raccogli i loro montanti
        const structures = this.objects.filter(obj => obj.type === 'structure');
        const poleMeshes = [];
        
        // DEBUG: Log numero strutture trovate (solo ogni 60 frame per non intasare)
        if (!this._debugFrameCount) this._debugFrameCount = 0;
        this._debugFrameCount++;
        if (this._debugFrameCount % 60 === 0) {
            console.log(`🔍 Debug: ${structures.length} strutture trovate`);
        }
        
        structures.forEach(structure => {
            const groupMesh = this.meshes[structure.id];
            if (!groupMesh || !groupMesh.children) return;
            
            // I primi 4 children sono i montanti verticali
            const poles = groupMesh.children.slice(0, 4);
            poles.forEach((pole, index) => {
                if (pole.geometry && pole.geometry.type === 'CylinderGeometry') {
                    poleMeshes.push({
                        mesh: pole,
                        structure: structure,
                        poleIndex: index,
                        groupMesh: groupMesh
                    });
                }
            });
        });
        
        // DEBUG: Log numero montanti trovati
        if (this._debugFrameCount % 60 === 0) {
            console.log(`🔍 Debug: ${poleMeshes.length} montanti trovati`);
        }
        
        // Fai raycasting su tutti i montanti
        const allPoles = poleMeshes.map(p => p.mesh);
        const intersects = this.raycaster.intersectObjects(allPoles, false);
        
        // DEBUG: Log intersezioni
        if (intersects.length > 0 && this._debugFrameCount % 60 === 0) {
            console.log(`🎯 Debug: ${intersects.length} intersezioni trovate`);
        }
        
        if (intersects.length > 0) {
            // Trova il montante più vicino
            const firstIntersect = intersects[0];
            const intersectedMesh = firstIntersect.object;
            
            // Trova le informazioni complete del montante
            const poleInfo = poleMeshes.find(p => p.mesh === intersectedMesh);
            
            if (poleInfo) {
                this.hoveredPole = poleInfo;
                
                // Il punto di intersezione è già in world coordinates
                const intersectPoint = firstIntersect.point;
                
                // Ottieni la posizione mondiale del montante
                const poleWorldPos = new THREE.Vector3();
                poleInfo.mesh.getWorldPosition(poleWorldPos);
                
                // Vincola il punto sull'asse Y del montante
                const height = poleInfo.structure.dimensions[1];
                const minY = poleWorldPos.y - height/2;
                const maxY = poleWorldPos.y + height/2;
                const clampedY = Math.max(minY, Math.min(intersectPoint.y, maxY));

                // 🎯 Snap agli estremi se siamo vicini
                const snapThresholdEnds = 0.15; // metri di tolleranza per snap estremi
                let finalY = clampedY;

                // Distanza dall'estremo inferiore
                const distanceFromBottom = Math.abs(clampedY - minY);
                if (distanceFromBottom < snapThresholdEnds) {
                    finalY = minY; // Snap all'inizio del montante
                }

                // Distanza dall'estremo superiore
                const distanceFromTop = Math.abs(clampedY - maxY);
                if (distanceFromTop < snapThresholdEnds) {
                    finalY = maxY; // Snap alla fine del montante
                }

                const snapPoint = new THREE.Vector3(
                    poleWorldPos.x,
                    finalY,
                    poleWorldPos.z
                );
                
                // Crea o aggiorna marker
                if (!this.poleInsertMarker) {
                    // Toroide (ciambella) che circonda il montante
                    // radius: raggio del toroide (distanza dal centro alla ciambella)
                    // tube: raggio del tubo della ciambella
                    // Aumentati i segmenti per renderlo più 3D e smooth: (32, 64) invece di (16, 32)
                    const markerGeometry = new THREE.TorusGeometry(0.08, 0.025, 32, 64);
                    // Usa MeshStandardMaterial per un aspetto più 3D con luci e ombre
                    const markerMaterial = new THREE.MeshStandardMaterial({
                        color: 0x00ff00,
                        transparent: true,
                        opacity: 0.8,
                        emissive: 0x00ff00,
                        emissiveIntensity: 0.3,
                        roughness: 0.3,
                        metalness: 0.6
                    });
                    this.poleInsertMarker = new THREE.Mesh(markerGeometry, markerMaterial);
                    // Ruota il toroide di 90° sull'asse X per renderlo orizzontale
                    // Il buco è orientato lungo l'asse Y (verticale) quindi il montante ci passa attraverso
                    this.poleInsertMarker.rotation.x = Math.PI / 2;
                    this.poleInsertMarker.renderOrder = 999;
                    this.scene.add(this.poleInsertMarker);
                    console.log('✅ Marker toroide verde 3D creato');
                }
                
                // 🎯 NON aggiornare marker se siamo snappati a 45°
                if (!this.isSnappedTo45) {
                    this.poleInsertMarker.position.copy(snapPoint);
                    this.poleInsertMarker.visible = true;
                }
                
                // Se abbiamo già il primo punto, mostra linea preview
                if (this.poleInsertFirstPoint) {
                    this.updatePoleInsertPreviewLine(snapPoint);
                }
            }
        } else {
            this.hoveredPole = null;
            if (this.poleInsertMarker) {
                this.poleInsertMarker.visible = false;
            }
            
            // Mantieni la linea preview se abbiamo il primo punto, ma aggiorna con posizione mouse
            if (this.poleInsertFirstPoint) {
                // Calcola un punto nello spazio dove punta il mouse
                const intersectsGround = this.raycaster.intersectObject(this.scene.children.find(c => c.type === 'Mesh' && c.geometry.type === 'PlaneGeometry'));
                if (intersectsGround.length > 0) {
                    this.updatePoleInsertPreviewLine(intersectsGround[0].point);
                } else {
                    // Se non c'è nemmeno il ground, nascondi badge
                    this.isSnappedTo45 = false;
                    this.update45DegreeIndicator(false);
                }
            } else {
                // Rimuovi linea preview se non c'è primo punto
                if (this.poleInsertPreviewLine) {
                    this.scene.remove(this.poleInsertPreviewLine);
                    this.poleInsertPreviewLine = null;
                }
                // Nascondi badge 45°
                this.isSnappedTo45 = false;
                this.update45DegreeIndicator(false);
            }
        }
    },
    
    updatePoleInsertPreviewLine(endPoint) {
        if (!this.poleInsertFirstPoint) return;
        
        let finalEndPoint = endPoint.clone();
        let isSnapped45 = false;
        
        // 🎯 Calcola angolo con piano XZ
        const direction = new THREE.Vector3().subVectors(finalEndPoint, this.poleInsertFirstPoint);
        const projectionXZ = Math.sqrt(direction.x * direction.x + direction.z * direction.z);
        const verticalAngle = Math.atan2(direction.y, projectionXZ);
        const verticalAngleDeg = verticalAngle * 180 / Math.PI;
        
        // 🎯 SNAP CON HYSTERESIS (appiccicoso)
        const snapThresholdEnter = 3;  // Gradi per ENTRARE nello snap (facile)
        const snapThresholdExit = 5;   // Gradi per USCIRE dallo snap (difficile)
        
        // Usa soglia diversa se siamo già in snap (hysteresis)
        const currentThreshold = this.isSnappedTo45 ? snapThresholdExit : snapThresholdEnter;
        
        // 🎯 Trova il montante più vicino per calcolare l'asse centrale
        if (this.hoveredPole && Math.abs(verticalAngleDeg - 45) < currentThreshold) {
            // Ottieni posizione asse centrale del montante
            const poleWorldPos = new THREE.Vector3();
            this.hoveredPole.mesh.getWorldPosition(poleWorldPos);
            
            // Calcola distanza orizzontale tra punto A e asse montante
            const horizontalDist = Math.sqrt(
                Math.pow(poleWorldPos.x - this.poleInsertFirstPoint.x, 2) +
                Math.pow(poleWorldPos.z - this.poleInsertFirstPoint.z, 2)
            );
            
            // Con 45°: deltaY = distanza orizzontale (tan(45°) = 1)
            const deltaY = horizontalDist;
            
            // Punto ESATTO sull'asse del montante a 45° da punto A
            finalEndPoint = new THREE.Vector3(
                poleWorldPos.x,  // X dell'asse montante
                this.poleInsertFirstPoint.y + deltaY,  // Y calcolato per 45°
                poleWorldPos.z   // Z dell'asse montante
            );
            
            // Verifica che il punto sia entro i limiti del montante
            const height = this.hoveredPole.structure.dimensions[1];
            const minY = poleWorldPos.y - height/2;
            const maxY = poleWorldPos.y + height/2;
            
            // Se il punto calcolato è dentro il montante, usa lo snap
            if (finalEndPoint.y >= minY && finalEndPoint.y <= maxY) {
                isSnapped45 = true;
            }
        }
        // Controlla snap a -45°
        else if (this.hoveredPole && Math.abs(verticalAngleDeg + 45) < currentThreshold) {
            // Ottieni posizione asse centrale del montante
            const poleWorldPos = new THREE.Vector3();
            this.hoveredPole.mesh.getWorldPosition(poleWorldPos);
            
            // Calcola distanza orizzontale tra punto A e asse montante
            const horizontalDist = Math.sqrt(
                Math.pow(poleWorldPos.x - this.poleInsertFirstPoint.x, 2) +
                Math.pow(poleWorldPos.z - this.poleInsertFirstPoint.z, 2)
            );
            
            // Con -45°: deltaY = -distanza orizzontale
            const deltaY = -horizontalDist;
            
            // Punto ESATTO sull'asse del montante a -45° da punto A
            finalEndPoint = new THREE.Vector3(
                poleWorldPos.x,  // X dell'asse montante
                this.poleInsertFirstPoint.y + deltaY,  // Y calcolato per -45°
                poleWorldPos.z   // Z dell'asse montante
            );
            
            // Verifica che il punto sia entro i limiti del montante
            const height = this.hoveredPole.structure.dimensions[1];
            const minY = poleWorldPos.y - height/2;
            const maxY = poleWorldPos.y + height/2;
            
            // Se il punto calcolato è dentro il montante, usa lo snap
            if (finalEndPoint.y >= minY && finalEndPoint.y <= maxY) {
                isSnapped45 = true;
            }
        }
        
        // Rimuovi linea precedente
        if (this.poleInsertPreviewLine) {
            this.scene.remove(this.poleInsertPreviewLine);
            this.poleInsertPreviewLine = null;
        }
        
        // Crea linea tratteggiata
        const points = [this.poleInsertFirstPoint.clone(), finalEndPoint];
        const geometry = new THREE.BufferGeometry().setFromPoints(points);
        
        // Cambia colore se snappato a 45°
        const lineColor = isSnapped45 ? 0x00ff00 : 0xffff00;
        const material = new THREE.LineDashedMaterial({
            color: lineColor,
            linewidth: 3,
            dashSize: 0.3,
            gapSize: 0.15,
            transparent: true,
            opacity: 0.9,
            depthTest: false
        });
        
        this.poleInsertPreviewLine = new THREE.Line(geometry, material);
        this.poleInsertPreviewLine.computeLineDistances();
        this.poleInsertPreviewLine.renderOrder = 998;
        this.scene.add(this.poleInsertPreviewLine);

        // Salva stato snap
        this.isSnappedTo45 = isSnapped45;
        
        // Aggiorna marker finale con posizione snappata
        if (this.poleInsertMarker && isSnapped45) {
            this.poleInsertMarker.position.copy(finalEndPoint);
        }
        
        // Mostra/nascondi indicatore 45°
        this.update45DegreeIndicator(isSnapped45);
    },

    update45DegreeIndicator(isActive) {
        const indicatorId = 'pole45Indicator';
        let indicator = document.getElementById(indicatorId);
        
        if (!indicator) {
            // Crea indicatore se non esiste
            indicator = document.createElement('div');
            indicator.id = indicatorId;
            indicator.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(0, 255, 0, 0.9);
                color: white;
                padding: 12px 24px;
                border-radius: 8px;
                font-size: 16px;
                font-weight: bold;
                pointer-events: none;
                z-index: 10000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                display: none;
                animation: pulse 0.5s ease-in-out;
            `;
            indicator.innerHTML = '📐 SNAP 45° ATTIVO';
            document.body.appendChild(indicator);
            
            // Aggiungi animazione pulse
            const style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    0%, 100% { transform: translate(-50%, -50%) scale(1); }
                    50% { transform: translate(-50%, -50%) scale(1.1); }
                }
            `;
            document.head.appendChild(style);
        }
        
        // Mostra/nascondi indicatore
        indicator.style.display = isActive ? 'block' : 'none';
    },
    
    handlePoleInsertClick() {
        if (!this.poleInsertMode || !this.hoveredPole || !this.poleInsertMarker || !this.poleInsertMarker.visible) return;
        
        const clickPoint = this.poleInsertMarker.position.clone();
        
        if (!this.poleInsertFirstPoint) {
            // Primo click - salva punto A
            this.poleInsertFirstPoint = clickPoint.clone();
            this.poleInsertFirstStructure = this.hoveredPole.structure;
            
            // Crea marker fisso per il primo punto (rosso)
            if (!this.poleInsertFirstMarker) {
                const markerGeometry = new THREE.SphereGeometry(0.15, 16, 16);
                const markerMaterial = new THREE.MeshBasicMaterial({
                    color: 0xff0000,
                    transparent: true,
                    opacity: 0.9,
                    depthTest: false
                });
                this.poleInsertFirstMarker = new THREE.Mesh(markerGeometry, markerMaterial);
                this.poleInsertFirstMarker.renderOrder = 1000;
                this.scene.add(this.poleInsertFirstMarker);
            }
            this.poleInsertFirstMarker.position.copy(clickPoint);
            this.poleInsertFirstMarker.visible = true;
            
            console.log('✅ Primo punto fissato:', this.poleInsertFirstPoint);
            console.log('   Struttura:', this.poleInsertFirstStructure.id);
        } else {
            // Secondo click - crea montante
            console.log('✅ Secondo punto fissato:', clickPoint);
            console.log('   Struttura:', this.hoveredPole.structure.id);

            // Reset stato snap
            this.isSnappedTo45 = false;
            
            this.createPoleFromPoints(
                this.poleInsertFirstPoint,
                clickPoint,
                this.poleInsertFirstStructure,
                this.hoveredPole.structure
            );
            
            // Reset per il prossimo montante
            this.poleInsertFirstPoint = null;
            this.poleInsertFirstStructure = null;
            
            // Rimuovi marker primo punto
            if (this.poleInsertFirstMarker) {
                this.poleInsertFirstMarker.visible = false;
            }
            
            if (this.poleInsertPreviewLine) {
                this.scene.remove(this.poleInsertPreviewLine);
                this.poleInsertPreviewLine = null;
            }
        }
    },
    
    createPoleFromPoints(pointA, pointB, structureA, structureB) {
        this.saveHistory();
        
        // Calcola direzione e lunghezza
        const direction = new THREE.Vector3().subVectors(pointB, pointA);
        const length = direction.length();
        
        // Calcola punto medio
        const midPoint = new THREE.Vector3().addVectors(pointA, pointB).multiplyScalar(0.5);
        
        // Normalizza la direzione per usarla nell'orientamento
        const normalizedDirection = direction.clone().normalize();
        
        // Usa sempre tipo 'pole' con colore blu come i montanti delle strutture
        const poleType = 'pole';
        const poleRadius = 0.05;  // Stesso raggio dei montanti delle strutture
        const poleColor = 0x3b82f6;  // Stesso colore blu dei montanti delle strutture
        
        // Crea oggetto montante
        const obj = {
            id: Date.now(),
            type: poleType,
            position: [midPoint.x, midPoint.y, midPoint.z],
            dimensions: [poleRadius * 2, length, poleRadius * 2],
            color: poleColor,
            parent: structureA.id,
            // Salva la direzione normalizzata per l'orientamento
            customDirection: [normalizedDirection.x, normalizedDirection.y, normalizedDirection.z],
            isCustomPole: true  // Flag per distinguerlo dai montanti normali
        };
        
        console.log('✅ Creato montante custom:', {
            type: poleType,
            length: length.toFixed(2) + 'm',
            position: obj.position,
            direction: normalizedDirection,
            parent: structureA.id
        });
        
        this.objects.push(obj);
        this.createMesh(obj);
        this.selectObject(obj.id);
        this.updatePropertiesPanel();
    },
    
    animate() {

        requestAnimationFrame(() => this.animate());
        
        if (this.controls.orbit) {
            this.controls.orbit.update();
            
            if (!this.lastLabelUpdate || Date.now() - this.lastLabelUpdate > 500) {
                this.updateAxisLabels();
                this.lastLabelUpdate = Date.now();
            }
        }
        
        // Usa la camera attiva dai controls (che può essere perspective o ortho)
        const activeCamera = this.controls.orbit.object;
        this.renderers.main.render(this.scene, activeCamera);
    }
};

window.addEventListener('load', function() {
    app.init();

    console.log('✓ App completamente pronta!');
    console.log('=== INIZIO CARICAMENTO DATI ===');
    
    const urlParams = new URLSearchParams(window.location.search);
    const scaffoldingId = urlParams.get('id');
    const drawJsonParam = urlParams.get('draw_json');
    
    console.log('ID trovato:', scaffoldingId);
    console.log('draw_json parameter:', drawJsonParam ? 'Presente' : 'Assente');
    
    if (!scaffoldingId) {
        console.warn('Nessun ID trovato nell\'URL, caricamento annullato');
        return;
    }
    
    const loadData = () => {
        // CASO 1: draw_json passato nell'URL
        if (drawJsonParam) {
            console.log('--- CARICAMENTO DA URL PARAMETER ---');
            try {
                console.log('Decodifica base64 e decompressione Pako...');
                
                // =========================================================
                // 🆕 NUOVA DECOMPRESSIONE CON PAKO
                // =========================================================
                // Decodifica Base64
                const binaryString = atob(drawJsonParam);
                const bytes = new Uint8Array(binaryString.length);
                for (let i = 0; i < binaryString.length; i++) {
                    bytes[i] = binaryString.charCodeAt(i);
                }
                
                // Decomprimi con Pako (gzip)
                const decodedJson = pako.inflate(bytes, { to: 'string' });
                // =========================================================
                
                console.log('JSON decodificato (primi 200 caratteri):', decodedJson.substring(0, 200));
                
                console.log('Parsing JSON...');
                const parsedJson = JSON.parse(decodedJson);
                console.log('JSON parsato:', parsedJson);
                console.log('Tipo:', Array.isArray(parsedJson) ? 'Array (2D)' : 'Object (3D?)');
                
                if (Array.isArray(parsedJson)) {
                    console.log('Numero elementi:', parsedJson.length);
                } else if (parsedJson.objects) {
                    console.log('Numero oggetti:', parsedJson.objects.length);
                }
                
                console.log('Chiamata app.loadProjectData...');
                app.loadProjectData(parsedJson);
                
                console.log('✓ Caricamento da URL completato!');
            } catch (error) {
                console.error('❌ ERRORE decodifica/parsing URL:', error);
                console.error('Stack:', error.stack);
                alert('Errore nel caricamento dei dati dall\'URL: ' + error.message);
            }
            return;
        }
        
        // CASO 2: Carica dal database
        console.log('--- CARICAMENTO DAL DATABASE ---');
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'scfst_update.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = () => {
            console.log('Risposta ricevuta, status:', xhr.status);
            console.log('Response text (primi 500 caratteri):', xhr.responseText.substring(0, 500));
            
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    console.log('Response parsata:', response);
                    
                    if (response.status === 'success' && response.data) {
                        console.log('Dati ricevuti:', response.data);
                        console.log('Tipo:', Array.isArray(response.data) ? 'Array (2D)' : 'Object (3D?)');
                        
                        if (Array.isArray(response.data)) {
                            console.log('Numero elementi:', response.data.length);
                        } else if (response.data.objects) {
                            console.log('Numero oggetti:', response.data.objects.length);
                        }
                        
                        console.log('Chiamata app.loadProjectData...');
                        app.loadProjectData(response.data);
                        
                        console.log('✓ Caricamento dal database completato!');
                    } else {
                        console.warn('⚠ Nessun dato trovato o errore:', response.message || response);
                    }
                } catch (e) {
                    console.error('❌ ERRORE parsing risposta database:', e);
                    console.error('Response text:', xhr.responseText);
                }
            } else {
                console.error('❌ Errore HTTP:', xhr.status);
            }
        };
        
        xhr.onerror = () => {
            console.error('❌ Errore di connessione al server');
        };
        
        const postData = 
            'action=get_json' + 
            '&scaffolding_state=' + encodeURIComponent(scaffoldingId);
        
        console.log('Invio richiesta con:', postData);
        xhr.send(postData);
    };
    
    // Dai più tempo per inizializzare Three.js
    setTimeout(loadData, 1000);  // AUMENTATO DA 500ms A 1000ms
});

// ===================================
// DROPDOWN CUSTOM - INIZIALIZZAZIONE
// ===================================

function initStructureDropdown() {
    const dropdown = document.getElementById('structureDropdown');
    if (!dropdown) return;
    
    const trigger = dropdown.querySelector('.dropdown-trigger');
    const dropdownText = document.getElementById('dropdownText');
    const options = dropdown.querySelectorAll('.dropdown-option');
    
    // Toggle dropdown al click sul trigger
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        this.classList.toggle('active');
    });
    
    // Chiudi dropdown al click fuori
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) {
            trigger.classList.remove('active');
        }
    });
    
    // Gestisci selezione opzioni
    options.forEach(option => {
        option.addEventListener('click', function() {
            const value = this.dataset.value;
            const title = this.querySelector('.dropdown-option-title').textContent;
            const size = this.querySelector('.dropdown-option-size').textContent.replace('Dimensioni: ', '');
            
            // Aggiorna testo trigger
            dropdownText.textContent = `📦 ${title} (${size})`;
            
            // Rimuovi selezione precedente
            options.forEach(opt => opt.classList.remove('selected'));
            
            // Aggiungi selezione corrente
            this.classList.add('selected');
            
            // Chiudi dropdown
            trigger.classList.remove('active');
            
            // Chiama la funzione esistente
            app.addStructureFromSelect({value: value});
        });
    });
}

// Chiama l'inizializzazione quando il DOM è pronto
// Se hai già un init(), aggiungilo lì, altrimenti:
document.addEventListener('DOMContentLoaded', function() {
    initStructureDropdown();
});