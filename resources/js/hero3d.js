import {
    AmbientLight, BoxGeometry, BufferGeometry, DirectionalLight, EdgesGeometry, Float32BufferAttribute, Group,
    CanvasTexture, IcosahedronGeometry, LineBasicMaterial, LineSegments, MathUtils, Mesh, MeshBasicMaterial, MeshStandardMaterial,
    OctahedronGeometry, PerspectiveCamera, PointLight, Points, PointsMaterial, Scene, Sprite, SpriteMaterial, SRGBColorSpace, TetrahedronGeometry,
    TorusGeometry, WebGLRenderer,
} from 'three';

const PETROL = 0x1f5a63; const PETROL_DARK = 0x12353b; const OLIVE = 0x8a9b45; const LIME = 0xc9dd72;

/**
 * Objet 3D abstrait (noyau facetté, anneaux, fragments flottants, particules) avec parallaxe souris.
 * Performances : DPR plafonné, rendu suspendu hors écran / onglet masqué, moins d'objets sur mobile.
 */
export function initHero3D(container) {
    const small = window.matchMedia('(max-width: 767px)').matches;
    let renderer;
    try {
        renderer = new WebGLRenderer({ antialias: !small, alpha: true, powerPreference: 'low-power' });
    } catch (e) {
        return null; // pas de WebGL : le dégradé CSS du hero suffit
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, small ? 1.25 : 1.75));
    renderer.setClearColor(0x000000, 0);
    renderer.domElement.style.cssText = 'width:100%;height:100%;display:block';
    container.appendChild(renderer.domElement);

    const scene = new Scene();
    const camera = new PerspectiveCamera(45, 1, 0.1, 50);
    camera.position.set(0, 0, 8);

    scene.add(new AmbientLight(0xffffff, 0.55));
    const key = new DirectionalLight(LIME, 2.2); key.position.set(4, 5, 5); scene.add(key);
    const fill = new PointLight(0x6fc3cf, 18, 20); fill.position.set(-4, -2, 3); scene.add(fill);

    const stage = new Group(); scene.add(stage); // apparition + défilement
    const world = new Group(); stage.add(world);
    const disposables = [];
    const track = (o) => { disposables.push(o); return o; };

    // Noyau facetté + arêtes dorées
    const coreGeo = track(new IcosahedronGeometry(1.25, 1));
    const core = new Mesh(coreGeo, track(new MeshStandardMaterial({ color: 0xf6f5ef, emissive: OLIVE, emissiveIntensity: 0.35, metalness: 0.1, roughness: 0.3, flatShading: true, transparent: true, opacity: 0.16, depthWrite: false })));
    const edges = new LineSegments(track(new EdgesGeometry(new IcosahedronGeometry(1.3, 1))), track(new LineBasicMaterial({ color: LIME, transparent: true, opacity: 0.6 })));
    const hero = new Group(); hero.add(core, edges); world.add(hero);

    // Logo fondu dans la sphère : halo sans bord, arêtes dessinées par-dessus.
    const canvas = document.createElement('canvas'); canvas.width = canvas.height = 1024;
    const logoMap = track(new CanvasTexture(canvas)); logoMap.colorSpace = SRGBColorSpace;
    const logo = new Sprite(track(new SpriteMaterial({ map: logoMap, transparent: true, depthWrite: false, depthTest: false })));
    logo.scale.setScalar(2.55); logo.renderOrder = -1; logo.visible = false; hero.add(logo);
    const img = new Image();
    img.onload = () => {
        const ctx = canvas.getContext('2d');
        const halo = ctx.createRadialGradient(512, 512, 0, 512, 512, 512);
        [[0, 1], [0.5, 0.96], [0.68, 0.72], [0.84, 0.28], [1, 0]].forEach(([at, a]) => halo.addColorStop(at, `rgba(246,245,239,${a})`));
        ctx.fillStyle = halo; ctx.fillRect(0, 0, 1024, 1024);
        ctx.drawImage(img, 212, 214, 600, 596);
        logoMap.needsUpdate = true; logo.visible = true;
        container.dataset.ready = 'true'; // masque le logo de repli
    };
    img.src = container.dataset.logo;

    // Anneaux
    const ringA = new Mesh(track(new TorusGeometry(2.1, 0.014, 8, 160)), track(new MeshBasicMaterial({ color: LIME, transparent: true, opacity: 0.8 })));
    const ringB = new Mesh(track(new TorusGeometry(2.7, 0.01, 8, 160)), track(new MeshBasicMaterial({ color: 0x8fd0d8, transparent: true, opacity: 0.45 })));
    ringA.rotation.x = Math.PI / 2.3; ringB.rotation.set(Math.PI / 3, 0.6, 0);
    world.add(ringA, ringB);

    // Fragments flottants (couches de profondeur différentes)
    const shapes = [() => new OctahedronGeometry(1), () => new TetrahedronGeometry(1), () => new BoxGeometry(1.2, 1.2, 1.2)].map((f) => track(f()));
    const mats = [track(new MeshStandardMaterial({ color: LIME, metalness: 0.5, roughness: 0.3, flatShading: true })),
                  track(new MeshStandardMaterial({ color: PETROL, metalness: 0.3, roughness: 0.4, flatShading: true }))];
    const floaters = [];
    const count = small ? 7 : 14;
    for (let i = 0; i < count; i++) {
        const m = new Mesh(shapes[i % shapes.length], mats[i % 2]);
        const radius = MathUtils.randFloat(2.9, 5.2); const a = Math.random() * Math.PI * 2; const b = MathUtils.randFloat(-0.8, 0.8);
        m.position.set(Math.cos(a) * radius, Math.sin(b) * radius * 0.7, Math.sin(a) * radius * 0.6 - 1);
        m.scale.setScalar(MathUtils.randFloat(0.08, 0.26));
        world.add(m);
        floaters.push({ m, base: m.position.clone(), speed: MathUtils.randFloat(0.3, 0.9), phase: Math.random() * 6.28 });
    }

    // Particules
    const n = small ? 120 : 380; const pos = new Float32Array(n * 3);
    for (let i = 0; i < n; i++) { pos[i * 3] = MathUtils.randFloatSpread(16); pos[i * 3 + 1] = MathUtils.randFloatSpread(10); pos[i * 3 + 2] = MathUtils.randFloatSpread(8) - 1; }
    const pGeo = track(new BufferGeometry()); pGeo.setAttribute('position', new Float32BufferAttribute(pos, 3));
    const dust = new Points(pGeo, track(new PointsMaterial({ color: LIME, size: 0.035, transparent: true, opacity: 0.6, depthWrite: false })));
    scene.add(dust);

    // Taille + composition responsive (objet à droite sur grand écran, derrière le texte sur mobile)
    const resize = () => {
        const w = container.clientWidth || 1; const h = container.clientHeight || 1;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        const wide = w >= 1024;
        // Mobile / tablette : l'objet reste au-dessus du titre pour ne pas gêner la lecture.
        world.position.set(wide ? 2.6 : w < 520 ? 0.5 : 1.3, wide ? 0 : 2.25, 0);
        world.scale.setScalar(wide ? 1 : w < 520 ? 0.42 : 0.55);
        camera.updateProjectionMatrix();
    };
    const ro = new ResizeObserver(resize); ro.observe(container); resize();

    // Parallaxe souris (lissée)
    const pointer = { x: 0, y: 0 }; const eased = { x: 0, y: 0 };
    const onMove = (e) => { pointer.x = (e.clientX / window.innerWidth) * 2 - 1; pointer.y = (e.clientY / window.innerHeight) * 2 - 1; };
    window.addEventListener('pointermove', onMove, { passive: true });

    let raf = 0; let visible = true; let t0 = performance.now();
    const loop = (now) => {
        raf = requestAnimationFrame(loop);
        const t = (now - t0) / 1000;
        eased.x += (pointer.x - eased.x) * 0.05; eased.y += (pointer.y - eased.y) * 0.05;

        hero.rotation.y = t * 0.25 + eased.x * 0.6; hero.rotation.x = Math.sin(t * 0.4) * 0.15 + eased.y * 0.35;
        hero.position.y = Math.sin(t * 0.8) * 0.12;
        ringA.rotation.z = t * 0.2; ringB.rotation.z = -t * 0.12;
        floaters.forEach((f, i) => {
            f.m.position.y = f.base.y + Math.sin(t * f.speed + f.phase) * 0.25;
            f.m.rotation.x += 0.004 + i * 0.0001; f.m.rotation.y += 0.006;
        });
        dust.rotation.y = t * 0.02;
        // Profondeur : la caméra se décale avec la souris, chaque couche bouge différemment.
        camera.position.x = eased.x * 0.7; camera.position.y = -eased.y * 0.45; camera.lookAt(0, 0, 0);
        const intro = 1 - Math.pow(1 - Math.min(t / 1.6, 1), 3); // apparition douce
        stage.scale.setScalar(0.6 + 0.4 * intro);
        stage.rotation.y = (1 - intro) * -1.2;
        const scrolled = Math.min(window.scrollY / (container.clientHeight || 1), 1);
        stage.rotation.z = scrolled * 0.35;
        camera.position.z = 8 + scrolled * 2;
        renderer.render(scene, camera);
    };
    const start = () => { if (!raf && visible && !document.hidden) { raf = requestAnimationFrame(loop); } };
    const stop = () => { cancelAnimationFrame(raf); raf = 0; };

    const io = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; visible ? start() : stop(); }, { threshold: 0.01 });
    io.observe(container);
    const onVis = () => (document.hidden ? stop() : start());
    document.addEventListener('visibilitychange', onVis);
    start();

    const dispose = () => {
        stop(); io.disconnect(); ro.disconnect();
        window.removeEventListener('pointermove', onMove); document.removeEventListener('visibilitychange', onVis);
        disposables.forEach((d) => d.dispose && d.dispose());
        renderer.dispose(); renderer.domElement.remove();
    };
    window.addEventListener('pagehide', dispose, { once: true });

    return { dispose };
}
