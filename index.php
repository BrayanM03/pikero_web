<!DOCTYPE html>
<html lang="es-MX" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pikero - Software de gestión para ferreterías</title>
    <meta name="description" content="Controla las ventas, el inventario, la caja y las sucursales de tu ferretería con Pikero, el sistema de gestión diseñado para tu negocio.">
    
    <link rel="shortcut icon" href="img/icon-48x48.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            green: '#16a34a', // Acción principal
                            greenHover: '#15803d',
                            blue: '#1e40af', // Información
                            blueHover: '#1e3a8a',
                            orange: '#ea580c', // Acento cálido
                            dark: '#1e293b', // Texto principal
                            gray: '#f8fafc', // Fondos neutros
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Estilos personalizados para accesibilidad y detalles específicos */
        body { color: #1e293b; }
        .focus-ring:focus-visible {
            outline: 2px solid #ea580c;
            outline-offset: 2px;
        }
        .accordion-content {
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }
        .accordion-content.open {
            max-height: 500px; /* Suficiente para el contenido */
            opacity: 1;
        }
        .accordion-icon {
            transition: transform 0.3s ease;
        }
        .accordion-icon.rotate {
            transform: rotate(180deg);
        }
        /* Modal de mensaje de éxito custom (reemplaza alert) */
        #success-toast {
            transition: transform 0.3s ease, opacity 0.3s ease;
            transform: translateY(100%);
            opacity: 0;
        }
        #success-toast.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-white font-sans antialiased flex flex-col min-h-screen">

    <!-- 1. Nav -->
    <header class="fixed w-full top-0 z-50 bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="focus-ring rounded-md">
                        <img class="h-20 w-auto" src="logo.png" alt="Pikero - Logo">
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-8 items-center">
                    <a href="#producto" class="text-slate-600 hover:text-brand-orange font-medium focus-ring rounded-sm transition-colors">Producto</a>
                    <a href="#funciones" class="text-slate-600 hover:text-brand-orange font-medium focus-ring rounded-sm transition-colors">Funciones</a>
                    <a href="#para-quien" class="text-slate-600 hover:text-brand-orange font-medium focus-ring rounded-sm transition-colors">Para quién es</a>
                    <a href="#contacto" class="text-slate-600 hover:text-brand-orange font-medium focus-ring rounded-sm transition-colors">Contacto</a>
                    <a href="#contacto" class="bg-brand-green hover:bg-brand-greenHover text-white px-5 py-2.5 rounded-lg font-semibold shadow-sm focus-ring transition-all transform hover:-translate-y-0.5">
                        Solicitar una demo
                    </a>
                </nav>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-slate-500 hover:text-slate-700 focus-ring p-2 rounded-md">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 shadow-lg absolute w-full">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="#producto" class="block px-3 py-2 text-slate-700 font-medium hover:bg-slate-50 rounded-md">Producto</a>
                <a href="#funciones" class="block px-3 py-2 text-slate-700 font-medium hover:bg-slate-50 rounded-md">Funciones</a>
                <a href="#para-quien" class="block px-3 py-2 text-slate-700 font-medium hover:bg-slate-50 rounded-md">Para quién es</a>
                <a href="#contacto" class="block px-3 py-2 text-slate-700 font-medium hover:bg-slate-50 rounded-md">Contacto</a>
                <a href="#contacto" class="block mt-4 text-center bg-brand-green text-white px-4 py-3 rounded-lg font-semibold shadow-sm">
                    Solicitar una demo
                </a>
            </div>
        </div>
    </header>

    <!-- 2. Hero -->
    <section id="producto" class="pt-32 pb-20 lg:pt-40 lg:pb-28 bg-brand-gray overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                
                <div class="lg:w-1/2 flex flex-col items-start text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 text-brand-orange font-semibold text-sm mb-6">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-orange opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-orange"></span>
                        </span>
                        Sistema de Gestión Comercial
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-brand-dark tracking-tight leading-tight mb-6">
                        Controla las ventas y el inventario de tu
                        <span id="type-business" class="inline-block transition-all duration-500 ease-in-out transform opacity-100 translate-y-0 text-brand-blue">
                            ferretería
                        </span>
                        desde un <span class="text-brand-blue">solo sistema</span>.
                    </h1>
                    <p class="text-lg sm:text-xl text-slate-600 mb-8 max-w-2xl leading-relaxed">
                        Pikero centraliza tu operación diaria. Olvídate de los cuadernos y las hojas de cálculo: agiliza tu mostrador, organiza tu almacén y administra tus sucursales con precisión.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                        <a href="#contacto" class="bg-brand-green hover:bg-brand-greenHover text-white px-8 py-4 rounded-xl font-semibold shadow-lg shadow-green-200 focus-ring text-center transition-all transform hover:-translate-y-1 text-lg">
                            Solicitar una demo
                        </a>
                        <a href="#funciones" class="bg-white border-2 border-brand-blue text-brand-blue hover:bg-blue-50 px-8 py-4 rounded-xl font-semibold focus-ring text-center transition-all text-lg">
                            Ver funciones
                        </a>
                    </div>
                </div>

                <div class="lg:w-1/2 w-full mt-10 lg:mt-0">
                    <!-- Placeholder Visual -->
                    <img src="img/isometrico.png" class="max-w-full h-auto rounded-lg" alt="Interfaz de Pikero">
                  <!--   <div class="relative w-full aspect-video bg-gradient-to-br from-slate-200 to-slate-100 rounded-2xl shadow-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                        <div class="absolute inset-0 bg-white [url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNlNTRlNzEiIGZpbGwtb3BhY2l0eT0iMC4xIi8+PC9zdmc+')] opacity-50"></div>
                        <div class="z-10 text-center bg-white/80 backdrop-blur-sm rounded-xl border border-white/50 shadow-sm mx-4">
                             <svg class="w-12 h-12 text-brand-blue mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <p class="text-brand-dark font-semibold text-lg">Visual Conceptual</p>
                            <p class="text-slate-500 text-sm">Mostrador en operación o Interfaz de inventario de Pikero</p>
                        </div>
                    </div> -->
                </div>

            </div>
        </div>
    </section>

    <?php include 'seccion-modulos.php'; ?>

    <!-- 3. Problema / Solución -->
    <section class="py-16 bg-white border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-brand-dark mb-6">Ponle fin al caos operativo</h2>
            <p class="text-lg text-slate-600 leading-relaxed">
                Administrar una negocio implica manejar cientos de artículos/servicios, clientes constantes y múltiples movimientos de caja. <strong class="text-brand-dark">Pikero pone el orden que necesitas.</strong> Registra ventas en segundos, cuadra tu caja sin faltantes misteriosos, controla las compras a proveedores y conoce exactamente qué tienes en el inventario en todo momento.
            </p>
        </div>
    </section>

    <!-- 4. Funciones -->
    <section id="funciones" class="py-24 bg-brand-gray">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-base text-brand-orange font-bold tracking-wide uppercase">Funcionalidades</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-brand-dark sm:text-4xl">
                    Todo lo que necesitas para tu día a día
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Tarjeta 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-6 text-brand-green">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Vende y cobra</h3>
                    <ul class="text-slate-600 space-y-2 text-sm">
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Punto de venta ágil con búsqueda.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Historial detallado por ticket.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Ventas a crédito para clientes.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Registro de abonos y saldo pendiente.</li>
                    </ul>
                </div>

                <!-- Tarjeta 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-6 text-brand-blue">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Controla tu operación</h3>
                    <ul class="text-slate-600 space-y-2 text-sm">
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Inventario exacto por sucursal.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Ajustes y movimientos de mercancía.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Gestión de compras a proveedores.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Apertura, movimientos y cierre de caja.</li>
                    </ul>
                </div>

                <!-- Tarjeta 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-6 text-brand-orange">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Administra tu negocio</h3>
                    <ul class="text-slate-600 space-y-2 text-sm">
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Catálogo de clientes y proveedores.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Operación de múltiples sucursales.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Gestión de usuarios en el sistema.</li>
                    </ul>
                </div>

                <!-- Tarjeta 4 -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-6 text-slate-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Revisa resultados</h3>
                    <ul class="text-slate-600 space-y-2 text-sm">
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Panel con indicadores del día.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Gráfica de ventas con filtros.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Reportes filtrables de operación.</li>
                        <li class="flex items-start"><span class="text-brand-green mr-2">✓</span> Exportación a Excel (hasta 6 meses).</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Enfoque y 6. Multi-sucursal -->
    <section id="para-quien" class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
            
            <!-- Bloque Enfoque -->
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2">
                    <img src="img/logo.jpg" alt="Icono Pikero" class="w-64 h-64 object-contain opacity-90">
                    <h2 class="text-3xl font-extrabold text-brand-dark mb-4">Pikero es adaptable a tu comercio</h2>
                    <p class="text-lg text-slate-600 mb-6">
                        Pikero nació entendiendo la complejidad de un negocio: ventas por pieza, caja, productos en catálogo y gestión rápida de mostrador. 
                    </p>
                    <p class="text-lg text-slate-600">
                        Esta robustez lo hace una excelente herramienta adaptable a otros comercios similares que requieran un control estricto de inventario, registro de ventas al cliente y administración de compras a proveedores.
                    </p>
                </div>
                <div class="lg:w-1/2">
                    <div class="bg-brand-gray p-8 rounded-2xl border border-slate-100">
                         <h3 class="text-xl font-bold text-brand-dark mb-4">Ideal para comercios con:</h3>
                         <ul class="space-y-4">
                             <li class="flex items-center text-slate-700 bg-white p-4 rounded-lg shadow-sm border border-slate-50"><svg class="w-5 h-5 text-brand-orange mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Catálogos extensos de productos.</li>
                             <li class="flex items-center text-slate-700 bg-white p-4 rounded-lg shadow-sm border border-slate-50"><svg class="w-5 h-5 text-brand-orange mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Necesidad de control de caja y crédito.</li>
                             <li class="flex items-center text-slate-700 bg-white p-4 rounded-lg shadow-sm border border-slate-50"><svg class="w-5 h-5 text-brand-orange mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Manejo de inventarios que requieren ajustes constantes.</li>
                         </ul>
                    </div>
                </div>
            </div>

            <!-- Bloque Multi-sucursal -->
           <!--  <div class="flex flex-col-reverse lg:flex-row items-center gap-12">
                <div class="lg:w-1/2 w-full">
                    <div class="relative w-full aspect-video bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700 flex items-center justify-center">
                        <div class="text-center p-6 bg-slate-900/80 rounded-xl mx-4">
                           
                            <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            <p class="text-white font-semibold text-lg">Visual Conceptual</p>
                            <p class="text-slate-400 text-sm">Panel de administración de sucursales y permisos</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <h2 class="text-3xl font-extrabold text-brand-dark mb-4">Crece y administra múltiples sucursales</h2>
                    <p class="text-lg text-slate-600 mb-6">
                        Si tu negocio se expande, Pikero crece contigo. Administra el inventario, las ventas y las cajas de varias sucursales desde una sola cuenta principal.
                    </p>
                    <p class="text-lg text-slate-600">
                        Mantén la seguridad de tu información gracias a la gestión de usuarios. Crea roles específicos y otorga permisos únicamente a las secciones que cada empleado necesita para operar, protegiendo tus datos sensibles e historiales financieros.
                    </p>
                </div>
            </div> -->

        </div>
    </section>

    <!-- 7. Facturación -->
    <section class="py-16 bg-brand-blue text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <svg class="w-16 h-16 mx-auto mb-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <h2 class="text-3xl font-bold mb-4">Facturación integrada con ©Facturama</h2>
            <p class="text-lg text-blue-100 max-w-3xl mx-auto mb-8">
                Agiliza el cobro en mostrador. Pikero cuenta con funciones de facturación a través de nuestra integración directa con <strong>©Facturama</strong>. Genera el documento fiscal para tus clientes en el momento de la venta sin tener que saltar entre diferentes plataformas.
            </p>
        </div>
    </section>

    <!-- 8. FAQ -->
    <section class="py-24 bg-brand-gray">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-center text-brand-dark mb-12">Preguntas Frecuentes</h2>
            
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus-ring hover:bg-slate-50 transition-colors js-accordion-btn">
                        <span class="font-semibold text-brand-dark">¿Puedo solicitar una demostración antes de decidir?</span>
                        <svg class="w-5 h-5 text-slate-500 accordion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content bg-white px-6">
                        <p class="text-slate-600 pb-4 pt-2">Sí, absolutamente. Te invitamos a utilizar el formulario de contacto para solicitar una demo guiada. Nuestro equipo te mostrará cómo Pikero puede adaptarse a las necesidades específicas de tu ferretería o comercio.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus-ring hover:bg-slate-50 transition-colors js-accordion-btn">
                        <span class="font-semibold text-brand-dark">¿Cuántas sucursales puedo registrar en el sistema?</span>
                        <svg class="w-5 h-5 text-slate-500 accordion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content bg-white px-6">
                        <p class="text-slate-600 pb-4 pt-2">Pikero soporta la gestión de múltiples sucursales. La cantidad disponible y las configuraciones específicas dependen del plan o esquema que contrates. Te sugerimos consultar estos detalles durante tu demostración.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus-ring hover:bg-slate-50 transition-colors js-accordion-btn">
                        <span class="font-semibold text-brand-dark">¿Por cuánto tiempo puedo exportar el historial y los reportes?</span>
                        <svg class="w-5 h-5 text-slate-500 accordion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content bg-white px-6">
                        <p class="text-slate-600 pb-4 pt-2">Puedes filtrar, revisar y exportar a Excel tus gráficas de ventas, reportes y operaciones por periodos máximos de hasta seis meses de antigüedad directamente desde tu panel de control.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left flex justify-between items-center focus-ring hover:bg-slate-50 transition-colors js-accordion-btn">
                        <span class="font-semibold text-brand-dark">¿Cómo funciona la integración de facturación?</span>
                        <svg class="w-5 h-5 text-slate-500 accordion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="accordion-content bg-white px-6">
                        <p class="text-slate-600 pb-4 pt-2">Pikero cuenta con las herramientas para emitir facturas conectándose con los servicios de Facturama. Los pormenores sobre folios, timbres fiscales y configuración de la integración te los proporcionará nuestro equipo de ventas según tu configuración.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. CTA Final y Contacto -->
    <section id="contacto" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl lg:flex">
                
                <!-- CTA Info -->
                <div class="lg:w-5/12 bg-brand-dark p-10 lg:p-16 text-white flex flex-col justify-center">
                    <h2 class="text-3xl font-bold mb-6">Toma el control de tu negocio hoy mismo</h2>
                    <p class="text-slate-300 text-lg mb-8">
                        Déjanos tus datos para solicitar una demostración o resolver cualquier duda sobre cómo Pikero puede organizar tu negocio. Nuestro equipo te contactará a la brevedad.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center text-slate-300">
                            <svg class="w-6 h-6 mr-3 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span contenteditable="true" class="focus-ring outline-none border-b border-transparent hover:border-slate-500">contacto@pikero.mx</span>
                        </div>
                        <div class="flex items-center text-slate-300">
                            <svg class="w-6 h-6 mr-3 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span contenteditable="true" class="focus-ring outline-none border-b border-transparent hover:border-slate-500">+52 868 3 677347</span>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="lg:w-7/12 bg-white p-10 lg:p-16 relative">
                    <h3 class="text-2xl font-bold text-brand-dark mb-6">Solicitar información</h3>
                    
                    <form id="contactForm" class="space-y-6" novalidate>
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-brand-green focus:border-brand-green outline-none transition-colors" placeholder="Ej. Juan Pérez">
                            <p class="text-red-500 text-xs mt-1 hidden" id="err-nombre">Por favor, ingresa tu nombre.</p>
                        </div>
                        <div>
                            <label for="correo" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                            <input type="email" id="correo" name="correo" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-brand-green focus:border-brand-green outline-none transition-colors" placeholder="correo@empresa.com">
                            <p class="text-red-500 text-xs mt-1 hidden" id="err-correo">Por favor, ingresa un correo válido.</p>
                        </div>
                        <input type="text" name="website" id="website" class="hidden" tabindex="-1" autocomplete="off">
                        <div>
                            <label for="mensaje" class="block text-sm font-medium text-slate-700 mb-1">Mensaje o comentarios</label>
                            <textarea id="mensaje" name="mensaje" rows="4" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-brand-green focus:border-brand-green outline-none transition-colors resize-none" placeholder="Me interesa una demostración de Pikero para mi ferretería..."></textarea>
                            <p class="text-red-500 text-xs mt-1 hidden" id="err-mensaje">Por favor, escribe un mensaje.</p>
                        </div>
                        <button type="submit" class="w-full bg-brand-green hover:bg-brand-greenHover text-white py-3.5 px-4 rounded-xl font-bold shadow-md focus-ring transition-colors">
                            Enviar solicitud
                        </button>
                    </form>

                    <!-- Success Message Toast (replaces alert) -->
                    <div id="success-toast" class="absolute inset-x-0 bottom-0 bg-green-100 border-t-4 border-brand-green p-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-brand-green mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-green-800 font-medium">¡Mensaje enviado con éxito! Nos pondremos en contacto pronto.</p>
                        </div>
                        <button id="close-toast" class="text-green-800 hover:text-green-900 focus-ring rounded p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- 10. Footer -->
    <footer class="bg-slate-50 border-t border-slate-200 pt-16 pb-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <img class="w-32 mb-6 grayscale opacity-80" src="img/logo-sin-bg.png" alt="Pikero Logo">
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Sistema de gestión integral para optimizar ventas, caja, inventario y sucursales.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-bold text-brand-dark mb-4">Navegación</h4>
                    <ul class="space-y-2">
                        <li><a href="#producto" class="text-slate-500 hover:text-brand-orange text-sm focus-ring rounded-sm">Producto</a></li>
                        <li><a href="#funciones" class="text-slate-500 hover:text-brand-orange text-sm focus-ring rounded-sm">Funciones</a></li>
                        <li><a href="#para-quien" class="text-slate-500 hover:text-brand-orange text-sm focus-ring rounded-sm">Para quién es</a></li>
                        <li><a href="#contacto" class="text-slate-500 hover:text-brand-orange text-sm focus-ring rounded-sm">Contacto</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-brand-dark mb-4">Contacto</h4>
                    <ul class="space-y-2 text-sm text-slate-500">
                        <li contenteditable="true" class="focus-ring outline-none border-b border-transparent hover:border-slate-300">ventas@pikero.mx</li>
                        <li contenteditable="true" class="focus-ring outline-none border-b border-transparent hover:border-slate-300">Soporte técnico</li>
                        <li contenteditable="true" class="focus-ring outline-none border-b border-transparent hover:border-slate-300">Lunes a Viernes, 9am - 6pm</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-brand-dark mb-4">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-500 hover:text-brand-orange text-sm focus-ring rounded-sm" contenteditable="true">Términos y condiciones</a></li>
                        <li><a href="#" class="text-slate-500 hover:text-brand-orange text-sm focus-ring rounded-sm" contenteditable="true">Aviso de privacidad</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-200 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-slate-400 text-sm">
                    &copy; 2026 Pikero. Todos los derechos reservados.
                </p>
                <div class="mt-4 md:mt-0 flex space-x-6">
                    <img src="img/icon-48x48.png" alt="Icono Pikero" class="h-6 w-6 grayscale opacity-40">
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu Toggle
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });

            // Close mobile menu on link click
            menu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    menu.classList.add('hidden');
                });
            });

            // Accordion Logic
            const accordions = document.querySelectorAll('.js-accordion-btn');
            accordions.forEach(acc => {
                acc.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('.accordion-icon');
                    
                    // Toggle current
                    content.classList.toggle('open');
                    icon.classList.toggle('rotate');
                });
            });

            // Form Validation and Submission Logic
            const form = document.getElementById('contactForm');
            const toast = document.getElementById('success-toast');
            const closeToastBtn = document.getElementById('close-toast');

            form.addEventListener('submit', async function (e) {
    e.preventDefault();

    let isValid = true;
    const nombre = document.getElementById('nombre');
    const correo = document.getElementById('correo');
    const mensaje = document.getElementById('mensaje');
    const honeypot = document.getElementById('website');
    const submitBtn = form.querySelector('button[type="submit"]');

    // Validaciones básicas
    if (!nombre.value.trim()) {
        document.getElementById('err-nombre').classList.remove('hidden');
        isValid = false;
    } else {
        document.getElementById('err-nombre').classList.add('hidden');
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!correo.value.trim() || !emailRegex.test(correo.value)) {
        document.getElementById('err-correo').classList.remove('hidden');
        isValid = false;
    } else {
        document.getElementById('err-correo').classList.add('hidden');
    }

    if (!mensaje.value.trim()) {
        document.getElementById('err-mensaje').classList.remove('hidden');
        isValid = false;
    } else {
        document.getElementById('err-mensaje').classList.add('hidden');
    }

    if (!isValid) return;

    // Estado de carga (evita doble envío)
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Enviando...';

    try {
        const response = await fetch('enviar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nombre: nombre.value.trim(),
                correo: correo.value.trim(),
                mensaje: mensaje.value.trim(),
                website: honeypot ? honeypot.value : ''
            })
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok && data.success) {
            showToast('¡Mensaje enviado correctamente!', true);
            form.reset();
        } else {
            showToast(data.message || 'No se pudo enviar el mensaje. Intenta de nuevo.', false);
        }
    } catch (err) {
        showToast('Error de conexión. Intenta más tarde.', false);
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    }
});

let toastTimer;
function showToast(text, ok) {
    const msgEl = toast.querySelector('[data-toast-text]') || toast;
    msgEl.textContent = text;
    toast.classList.toggle('error', !ok); // define .error en tu CSS si quieres otro color
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 5000);
}

            // Close Toast manually
            closeToastBtn.addEventListener('click', () => {
                toast.classList.remove('show');
            });



    const businessSpan = document.getElementById('type-business');
    
    // Lista de negocios que maneja Pikero
    const negocios = [
        'ferretería',
        'llantera',
        'refaccionaria',
        'abarrotes',
        'comercializadora',
        'electrónica',
        'negocio'
    ];

    let index = 0;
    const intervalTime = 2200; // Cambio cada 3 segundos (3000 ms)

    setInterval(() => {
        // 1. Iniciar animación de salida (Desaparecer y subir ligeramente)
        businessSpan.classList.remove('opacity-100', 'translate-y-0');
        businessSpan.classList.add('opacity-0', '-translate-y-2');

        // 2. Esperar a que termine la animación de salida (500ms) para cambiar el texto
        setTimeout(() => {
            index = (index + 1) % negocios.length;
            businessSpan.textContent = negocios[index];

            // Preparar el elemento desde abajo antes de mostrarlo
            businessSpan.classList.remove('-translate-y-2');
            businessSpan.classList.add('translate-y-2');

            // 3. Reaparecer con animación suave
            requestAnimationFrame(() => {
                businessSpan.classList.remove('opacity-0', 'translate-y-2');
                businessSpan.classList.add('opacity-100', 'translate-y-0');
            });
        }, 500); // Coincide con duration-500 de Tailwind

    }, intervalTime);
        });

       
    </script>
</body>
</html>