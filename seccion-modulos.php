<!-- Módulos / Funciones (pestañas interactivas, responsive) -->
<style>
    /* Oculta la barra de scroll horizontal de las pestañas en móvil */
    .modulos-scroll { scrollbar-width: none; -ms-overflow-style: none; }
    .modulos-scroll::-webkit-scrollbar { display: none; }

    /* Difuminado en los bordes para indicar que hay más pestañas (solo móvil) */
    @media (max-width: 639px) {
        .modulos-fade {
            -webkit-mask-image: linear-gradient(to right, transparent 0, #000 16px, #000 calc(100% - 32px), transparent 100%);
                    mask-image: linear-gradient(to right, transparent 0, #000 16px, #000 calc(100% - 32px), transparent 100%);
        }
    }
</style>

<section id="funciones" class="py-14 sm:py-20 lg:py-28 bg-white scroll-mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-2xl mb-8 sm:mb-12">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-brand-dark tracking-tight mb-3 sm:mb-4">
                Todo lo que pasa en tu negocio, en un solo lugar
            </h2>
            <p class="text-base sm:text-lg text-slate-600">
                Elige un módulo para ver cómo te ayuda en el día a día.
            </p>
        </div>

        <div class="grid lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-12 items-start" id="modulos-tabs">

            <!-- Lista de pestañas -->
            <!--
                Móvil:   fila con scroll horizontal
                Tablet:  cuadrícula de 3 columnas (sin scroll)
                Desktop: lista vertical a la izquierda
            -->
            <div class="lg:col-span-2 min-w-0">
                <div class="modulos-fade -mx-4 sm:mx-0">
                    <div role="tablist"
                         aria-label="Módulos de Pikero"
                         class="modulos-scroll flex gap-2 overflow-x-auto snap-x px-4 py-1
                                sm:grid sm:grid-cols-3 sm:overflow-visible sm:px-0
                                lg:flex lg:flex-col lg:grid-cols-none">

                        <?php
                        // Edita aquí tus módulos. 'icon' es el path de un SVG (Heroicons outline, viewBox 24x24)
                        $modulos = [
                            [
                                'id'    => 'ventas',
                                'title' => 'Punto de venta',
                                'desc'  => 'Cobra en segundos desde el mostrador. Busca productos por nombre o código, aplica descuentos y emite el ticket sin filas ni errores de captura.',
                                'img'   => 'img/modulos/punto_venta.webp',
                                'icon'  => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3c-.6.6-.2 1.7.7 1.7H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z',
                            ],
                            [
                                'id'    => 'inventario',
                                'title' => 'Inventario',
                                'desc'  => 'Sabe qué tienes, cuánto y dónde. El stock se actualiza con cada venta y compra, y recibes avisos cuando un producto está por agotarse.',
                                'img'   => 'img/modulos/inventario.webp',
                                'icon'  => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                            ],
                           /*  [
                                'id'    => 'sucursales',
                                'title' => 'Sucursales',
                                'desc'  => 'Administra varias sucursales desde una sola cuenta. Consulta existencias y ventas de cada una, y traspasa mercancía entre ellas.',
                                'img'   => 'img/modulos/sucursales.png',
                                'icon'  => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                            ], */
                            [
                                'id'    => 'compras',
                                'title' => 'Compras y proveedores',
                                'desc'  => 'Registra tus compras, controla lo que debes a cada proveedor y mantén actualizados tus costos para no vender por debajo de tu margen.',
                                'img'   => 'img/modulos/compras.webp',
                                'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                            ],
                            [
                                'id'    => 'clientes',
                                'title' => 'Gestión de clientes',
                                'desc'  => 'Registra y administra tu base de datos de clientes, mantén un historial de compras y establece niveles de fidelización.',
                                'img'   => 'img/modulos/clientes.webp',
                                'icon'  => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M20 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
                            ],
                            [
                                'id'    => 'reportes',
                                'title' => 'Reportes',
                                'desc'  => 'Mira tus ventas, utilidades y productos más vendidos por día, mes o sucursal. Decide con números, no con corazonadas.',
                                'img'   => 'img/modulos/panel.webp',
                                'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                            ],
                            [
                                'id'    => 'facturacion',
                                'title' => 'Facturación CFDI 4.0',
                                'desc'  => 'Genera facturas electrónicas, controla los pagos y mantén un registro detallado de todas tus operaciones comerciales.',
                                'img'   => 'img/modulos/facturacion.webp',
                                'icon'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                            ],
                        ];

                        foreach ($modulos as $i => $m):
                            $activo = $i === 0;
                        ?>
                        <button type="button"
                                role="tab"
                                id="tab-<?= $m['id'] ?>"
                                aria-selected="<?= $activo ? 'true' : 'false' ?>"
                                aria-controls="panel-modulo"
                                tabindex="<?= $activo ? '0' : '-1' ?>"
                                data-title="<?= htmlspecialchars($m['title'], ENT_QUOTES) ?>"
                                data-desc="<?= htmlspecialchars($m['desc'], ENT_QUOTES) ?>"
                                data-img="<?= htmlspecialchars($m['img'], ENT_QUOTES) ?>"
                                class="modulo-tab snap-start shrink-0 sm:shrink
                                       flex items-center gap-2 sm:gap-3 text-left
                                       px-3 py-2.5 sm:px-4 sm:py-3.5 lg:py-4
                                       rounded-xl border-2 text-sm sm:text-base font-semibold transition-all focus-ring
                                       bg-white border-slate-200 text-slate-700 hover:border-brand-blue hover:text-brand-blue
                                       aria-selected:bg-brand-blue aria-selected:border-brand-blue aria-selected:text-white aria-selected:shadow-lg">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="<?= $m['icon'] ?>"></path>
                            </svg>
                            <span class="whitespace-nowrap sm:whitespace-normal leading-snug"><?= htmlspecialchars($m['title']) ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contenido dinámico -->
            <div class="lg:col-span-10 min-w-0">
                <div id="panel-modulo" role="tabpanel" aria-live="polite" tabindex="0"
                     aria-labelledby="tab-<?= $modulos[0]['id'] ?>"
                     class="rounded-2xl bg-brand-gray border border-slate-200 p-4 sm:p-6 lg:p-8">

                    <div id="modulo-contenido" class="transition-all duration-300 ease-out">
                        <h3 id="modulo-titulo" class="text-xl sm:text-2xl font-bold text-brand-dark mb-2">
                            <?= htmlspecialchars($modulos[0]['title']) ?>
                        </h3>
                        <p id="modulo-desc" class="text-base sm:text-lg text-slate-600 leading-relaxed mb-5 sm:mb-6 max-w-2xl">
                            <?= htmlspecialchars($modulos[0]['desc']) ?>
                        </p>

                        <!-- En móvil se muestra la captura completa; desde sm se recorta a 16:9 -->
                        <div class="rounded-lg sm:rounded-xl overflow-hidden bg-white border border-slate-200 shadow-md">
                            <!-- En móvil se muestra la captura completa; desde sm se recorta a 16:9 -->
                            <div id="zoom-container" class="relative rounded-lg sm:rounded-xl overflow-hidden bg-white border border-slate-200 shadow-md cursor-crosshair">
                                <img id="modulo-img"
                                    src="<?= htmlspecialchars($modulos[0]['img']) ?>"
                                    alt="Captura del módulo <?= htmlspecialchars($modulos[0]['title']) ?>"
                                    width="1899"
                                    class="w-full h-auto block">
                                 <!-- Lupa (inicialmente oculta) -->
                                <div id="zoom-lens" class="absolute hidden w-40 h-40 rounded-full border-2 border-white shadow-2xl pointer-events-none bg-no-repeat z-20"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Modal / Lightbox para ver la imagen en pantalla completa -->
<div id="image-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 sm:p-8 transition-opacity duration-300">
    <!-- Botón para cerrar -->
    <button id="close-modal-btn" aria-label="Cerrar vista ampliada" class="absolute top-4 right-4 text-white hover:text-slate-300 bg-black/40 hover:bg-black/60 rounded-full p-2.5 transition-colors focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Imagen ampliada -->
    <img id="modal-img" src="" alt="" class="max-w-full max-h-[90vh] object-contain rounded-xl shadow-2xl transition-transform duration-300 scale-95 opacity-0">
</div>

<script>
(function () {
    const root    = document.getElementById('modulos-tabs');
    if (!root) return;

    const tabs    = Array.from(root.querySelectorAll('.modulo-tab'));
    const lista   = root.querySelector('[role="tablist"]');
    const panel   = document.getElementById('panel-modulo');
    const content = document.getElementById('modulo-contenido');
    const titulo  = document.getElementById('modulo-titulo');
    const desc    = document.getElementById('modulo-desc');
    const img     = document.getElementById('modulo-img');
    const reduce  = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Precarga las imágenes para que el cambio sea instantáneo
    tabs.forEach(t => { const i = new Image(); i.src = t.dataset.img; });

    // Centra la pestaña activa dentro del scroll horizontal (solo si hay overflow, sin mover la página)
    function centrar(tab) {
        if (lista.scrollWidth <= lista.clientWidth) return;
        const left = tab.offsetLeft - (lista.clientWidth - tab.offsetWidth) / 2;
        lista.scrollTo({ left, behavior: reduce ? 'auto' : 'smooth' });
    }

    let token = 0;

    function activar(tab, enfocar) {
        if (tab.getAttribute('aria-selected') === 'true') return;
        const mine = ++token;

        tabs.forEach(t => {
            const on = t === tab;
            t.setAttribute('aria-selected', on);
            t.tabIndex = on ? 0 : -1;
        });
        panel.setAttribute('aria-labelledby', tab.id);
        if (enfocar) tab.focus({ preventScroll: true });
        centrar(tab);

        const aplicar = () => {
            titulo.textContent = tab.dataset.title;
            desc.textContent   = tab.dataset.desc;
            img.src            = tab.dataset.img;
            img.alt            = 'Captura del módulo ' + tab.dataset.title;
        };

        if (reduce) { aplicar(); return; }

        // Fade out -> cambiar contenido -> fade in
        content.style.opacity   = '0';
        content.style.transform = 'translateY(8px)';
        setTimeout(() => {
            if (mine !== token) return; // se hizo otro clic mientras tanto
            aplicar();
            content.style.opacity   = '1';
            content.style.transform = 'translateY(0)';
        }, 180);
    }

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => activar(tab, false));

        // Navegación con teclado (flechas, Home, End)
        tab.addEventListener('keydown', e => {
            let n = null;
            if (e.key === 'ArrowDown' || e.key === 'ArrowRight') n = (i + 1) % tabs.length;
            if (e.key === 'ArrowUp'   || e.key === 'ArrowLeft')  n = (i - 1 + tabs.length) % tabs.length;
            if (e.key === 'Home') n = 0;
            if (e.key === 'End')  n = tabs.length - 1;
            if (n !== null) { e.preventDefault(); activar(tabs[n], true); }
        });
    });

    
})();

const container = document.getElementById('zoom-container');
const img = document.getElementById('modulo-img');
const lens = document.getElementById('zoom-lens');

// Factor de zoom (ej. 2.5 significa que se ve 2.5 veces más grande)
const zoomFactor = 2.5; 

// Configuramos el fondo de la lupa para que use la misma imagen
function setupZoom() {
    lens.style.backgroundImage = `url('${img.src}')`;
    // Calculamos el tamaño que debe tener la imagen dentro de la lupa
    lens.style.backgroundSize = `${img.width * zoomFactor}px ${img.height * zoomFactor}px`;
}

// Llamamos a setup cuando la imagen cargue
if (img.complete) {
    setupZoom();
} else {
    img.onload = setupZoom;
}

container.addEventListener('mouseenter', () => {
    lens.classList.remove('hidden');
});

container.addEventListener('mouseleave', () => {
    lens.classList.add('hidden');
});

container.addEventListener('mousemove', (e) => {
    const rect = container.getBoundingClientRect();
    
    // Posición del mouse relativa al contenedor
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    // Verificar si está dentro de los límites
    if (x < 0 || x > rect.width || y < 0 || y > rect.height) {
        lens.classList.add('hidden');
        return;
    }

    // Coordenadas de la lupa centrada en el cursor
    const lensWidth = lens.offsetWidth;
    const lensHeight = lens.offsetHeight;
    
    let leftPos = x - (lensWidth / 2);
    let topPos = y - (lensHeight / 2);

    lens.style.left = `${leftPos}px`;
    lens.style.top = `${topPos}px`;

    // Posicionar el background de la lupa de forma inversa para el efecto de zoom
    const bgX = (x / rect.width) * (img.width * zoomFactor) - (lensWidth / 2);
    const bgY = (y / rect.height) * (img.height * zoomFactor) - (lensHeight / 2);

    lens.style.backgroundPosition = `-${bgX}px -${bgY}px`;
});


const modal = document.getElementById('image-modal');
const modalImg = document.getElementById('modal-img');
const closeModalBtn = document.getElementById('close-modal-btn');
const mainImg = document.getElementById('modulo-img');

// Abrir imagen en pantalla completa
function openImageModal() {
    modalImg.src = mainImg.src;
    modalImg.alt = mainImg.alt;

    modal.classList.remove('hidden');
    
    // Animación suave de entrada
    requestAnimationFrame(() => {
        modalImg.classList.remove('scale-95', 'opacity-0');
        modalImg.classList.add('scale-100', 'opacity-100');
    });

    // Desactivar scroll del fondo
    document.body.style.overflow = 'hidden';
}

// Cerrar el modal
function closeImageModal() {
    modalImg.classList.remove('scale-100', 'opacity-100');
    modalImg.classList.add('scale-95', 'opacity-0');

    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }, 200);
}

// Event Listeners
mainImg.addEventListener('click', openImageModal);
closeModalBtn.addEventListener('click', closeImageModal);

// Cerrar haciendo clic en el fondo oscuro
modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        closeImageModal();
    }
});

// Cerrar con la tecla Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeImageModal();
    }
});
</script>