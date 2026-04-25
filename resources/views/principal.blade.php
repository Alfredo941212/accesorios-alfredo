@extends('layouts.app')

@section('content')
<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/85 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="#inicio" class="flex items-center gap-3 font-bold text-xl tracking-wide">
                <span class="w-10 h-10 rounded-2xl bg-blue-600 grid place-content-center shadow-neon">🚘</span>
                <span>Accesorios <span class="text-blue-400">TG</span></span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm">
                <a class="hover:text-blue-300" href="#inicio">Inicio</a>
                <a class="hover:text-blue-300" href="#catalogo">Catálogo</a>
                <a class="hover:text-blue-300" href="#blog">Blog</a>
                <a class="hover:text-blue-300" href="#cupones">Cupones</a>
                <a class="hover:text-blue-300" href="#contacto">Contacto</a>
            </nav>

            <div class="flex items-center gap-3">
                <button id="openLoginBtn" class="hidden sm:inline-flex px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition">
                    Iniciar sesión
                </button>

                <button id="cartBtn" class="relative px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 transition shadow-neon">
                    Carrito
                    <span id="cartCount" class="absolute -top-2 -right-2 min-w-6 h-6 px-1 rounded-full bg-rose-500 text-xs grid place-content-center">0</span>
                </button>

                <button id="menuBtn" class="lg:hidden px-3 py-2 rounded-xl bg-white/10">☰</button>
            </div>
        </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden border-t border-white/10 bg-slate-950/95">
        <div class="px-4 py-4 space-y-3">
            <a class="block hover:text-blue-300" href="#inicio">Inicio</a>
            <a class="block hover:text-blue-300" href="#catalogo">Catálogo</a>
            <a class="block hover:text-blue-300" href="#blog">Blog</a>
            <a class="block hover:text-blue-300" href="#cupones">Cupones</a>
            <a class="block hover:text-blue-300" href="#contacto">Contacto</a>
            <button id="mobileLoginBtn" class="w-full text-left px-4 py-2 rounded-xl bg-white/10">Iniciar sesión</button>
        </div>
    </div>
</header>

<section id="inicio" class="relative overflow-hidden">
    <div class="absolute inset-0 hero-bg"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
            <div class="scroll-reveal">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/15 text-blue-300 text-sm border border-blue-500/20">
                    Accesorios premium para tu auto
                </span>

                <h1 class="mt-6 text-4xl md:text-6xl font-black from-cyan-950">
                    Equipa tu carro con
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-blue-400">
                        estilo, seguridad y potencia
                    </span>
                </h1>

                <p class="mt-5 text-slate-300 text-lg max-w-xl">
                    Luces LED, tapetes, cámaras, fundas, audio y mucho más. Compra con una experiencia moderna, rápida y segura.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#catalogo" class="px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 transition shadow-neon">
                        Comprar ahora
                    </a>
                    <button id="togglePromoBtn" class="px-6 py-3 rounded-2xl bg-white/10 hover:bg-white/20 transition">
                        Mostrar promoción
                    </button>
                </div>

                <div id="promoBox" class="hidden mt-5 p-4 rounded-2xl glass text-sm text-cyan-200 animate-slide-in">
                    🎁 Usa el cupón <strong class="text-white">AUTO10</strong> y obtén 10% de descuento en compras mayores a $1,500.
                </div>
            </div>

            <div class="scroll-reveal">
                <div class="relative rounded-3xl overflow-hidden glass shadow-2xl">
                    <div id="heroSlides" class="relative h-[340px] sm:h-[420px]">
                        <div class="hero-slide absolute inset-0 p-8 flex flex-col justify-end hero-slide-1">
                            <span class="text-cyan-300 text-sm mb-2">Oferta destacada</span>
                            <h3 class="text-3xl font-bold">Kit LED deportivo</h3>
                            <p class="text-slate-300 mt-2">Iluminación potente y elegante para carretera y ciudad.</p>
                        </div>

                        <div class="hero-slide absolute inset-0 p-8 flex flex-col justify-end hero-slide-2 hidden">
                            <span class="text-cyan-300 text-sm mb-2">Nuevo ingreso</span>
                            <h3 class="text-3xl font-bold">Cámara + sensores</h3>
                            <p class="text-slate-300 mt-2">Mayor seguridad al estacionarte o maniobrar.</p>
                        </div>

                        <div class="hero-slide absolute inset-0 p-8 flex flex-col justify-end hero-slide-3 hidden">
                            <span class="text-cyan-300 text-sm mb-2">Más vendidos</span>
                            <h3 class="text-3xl font-bold">Tapetes y fundas premium</h3>
                            <p class="text-slate-300 mt-2">Protección, limpieza y mejor apariencia interior.</p>
                        </div>
                    </div>

                    <div class="absolute bottom-4 right-4 flex gap-2">
                        <button class="hero-dot w-3 h-3 rounded-full bg-white"></button>
                        <button class="hero-dot w-3 h-3 rounded-full bg-white/30"></button>
                        <button class="hero-dot w-3 h-3 rounded-full bg-white/30"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-4">
            <div class="glass rounded-2xl p-5 scroll-reveal">
                <div class="text-3xl font-black text-blue-300">+500</div>
                <div class="text-slate-300">Productos</div>
            </div>
            <div class="glass rounded-2xl p-5 scroll-reveal">
                <div class="text-3xl font-black text-blue-300">24/7</div>
                <div class="text-slate-300">Atención</div>
            </div>
            <div class="glass rounded-2xl p-5 scroll-reveal">
                <div class="text-3xl font-black text-blue-300">100%</div>
                <div class="text-slate-300">Pago seguro</div>
            </div>
            <div class="glass rounded-2xl p-5 scroll-reveal">
                <div class="text-3xl font-black text-blue-300">Envíos</div>
                <div class="text-slate-300">A todo México</div>
            </div>
        </div>
    </div>
</section>

<section id="catalogo" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
            <div class="scroll-reveal">
                <h2 class="text-3xl md:text-4xl font-black">Catálogo de productos</h2>
                <p class="text-slate-300 mt-2">Explora nuestros accesorios para mejorar el rendimiento y el estilo de tu vehículo.</p>
            </div>

            <div class="flex gap-3 scroll-reveal">
                <input id="searchInput" type="text" placeholder="Buscar producto..."
                    class="px-4 py-3 rounded-2xl bg-white/10 border border-white/10 outline-none focus:border-blue-400 w-full md:w-72">

                <select id="categoryFilter"
                    class="px-4 py-3 rounded-2xl bg-white/10 border border-white/10 outline-none focus:border-blue-400">
                    <option value="all">Todas</option>
                    <option value="Iluminación">Iluminación</option>
                    <option value="Interior">Interior</option>
                    <option value="Seguridad">Seguridad</option>
                    <option value="Audio">Audio</option>
                </select>
            </div>
        </div>

        <div id="productsGrid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
    </div>
</section>

<section id="cupones" class="py-16 bg-white/5 border-y border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="scroll-reveal text-center max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-black">Cupones y promociones</h2>
            <p class="text-slate-300 mt-3">Aprovecha descuentos exclusivos para equipar tu auto a mejor precio.</p>
        </div>

        <div class="mt-10 grid md:grid-cols-3 gap-6">
            <div class="glass rounded-3xl p-6 scroll-reveal">
                <div class="text-blue-300 font-bold">AUTO10</div>
                <h3 class="text-xl font-bold mt-2">10% de descuento</h3>
                <p class="text-slate-300 mt-2">Válido en compras mayores a $1,500 MXN.</p>
            </div>

            <div class="glass rounded-3xl p-6 scroll-reveal">
                <div class="text-blue-300 font-bold">FLETEFREE</div>
                <h3 class="text-xl font-bold mt-2">Envío gratis</h3>
                <p class="text-slate-300 mt-2">Disponible en pedidos seleccionados.</p>
            </div>

            <div class="glass rounded-3xl p-6 scroll-reveal">
                <div class="text-blue-300 font-bold">LUCES15</div>
                <h3 class="text-xl font-bold mt-2">15% en LED</h3>
                <p class="text-slate-300 mt-2">Exclusivo para la categoría iluminación.</p>
            </div>
        </div>
    </div>
</section>

<section id="blog" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="scroll-reveal mb-8">
            <h2 class="text-3xl md:text-4xl font-black">Blog</h2>
            <p class="text-slate-300 mt-2">Consejos, tendencias y recomendaciones para tu carro.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <article class="glass rounded-3xl overflow-hidden scroll-reveal">
                <div class="h-48 blog-1 bg-cover bg-center"></div>
                <div class="p-6">
                    <h3 class="font-bold text-xl">Cómo elegir luces LED para tu auto</h3>
                    <p class="text-slate-300 mt-3">Conoce los tipos de iluminación y cuál conviene más según tu uso.</p>
                </div>
            </article>

            <article class="glass rounded-3xl overflow-hidden scroll-reveal">
                <div class="h-48 blog-2 bg-cover bg-center"></div>
                <div class="p-6">
                    <h3 class="font-bold text-xl">Accesorios esenciales para viajes largos</h3>
                    <p class="text-slate-300 mt-3">Seguridad, comodidad y tecnología para trayectos más tranquilos.</p>
                </div>
            </article>

            <article class="glass rounded-3xl overflow-hidden scroll-reveal">
                <div class="h-48 blog-3 bg-cover bg-center"></div>
                <div class="p-6">
                    <h3 class="font-bold text-xl">Mantén tu interior impecable</h3>
                    <p class="text-slate-300 mt-3">Tapetes, fundas y accesorios para conservar el valor de tu vehículo.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="contacto" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass rounded-3xl p-8 md:p-10 grid lg:grid-cols-2 gap-10">
            <div class="scroll-reveal">
                <h2 class="text-3xl md:text-4xl font-black">Atención al cliente</h2>
                <p class="text-slate-300 mt-4">Resolvemos dudas sobre productos, pagos, envíos y promociones.</p>

                <a href="https://wa.me/5219990000000?text=Hola,%20quiero%20informaci%C3%B3n%20sobre%20accesorios%20para%20carros"
                   target="_blank"
                   class="inline-flex mt-6 px-6 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-400 transition font-semibold">
                    Ir a WhatsApp
                </a>
            </div>

            <div class="scroll-reveal">
                <div class="rounded-3xl bg-slate-950/60 border border-white/10 p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-lg">Chatbot</h3>
                        <button id="clearChatBtn" class="text-xs px-3 py-1 rounded-full bg-white/10">Limpiar</button>
                    </div>

                    <div id="chatMessages" class="h-72 overflow-y-auto space-y-3 pr-2"></div>

                    <form id="chatForm" class="mt-4 flex gap-3">
                        <input id="chatInput" type="text" placeholder="Escribe tu mensaje..."
                            class="flex-1 px-4 py-3 rounded-2xl bg-white/10 border border-white/10 outline-none focus:border-blue-400">
                        <button class="px-5 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="border-t border-white/10 py-8 text-center text-slate-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        © 2026 AutoStyle Shop. Todos los derechos reservados.
    </div>
</footer>

<div id="loginModal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm p-4">
    <div class="min-h-full grid place-content-center">
        <div class="w-full max-w-md glass rounded-3xl p-8 animate-slide-in">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-black">Iniciar sesión</h3>
                    <p class="text-slate-300 mt-2 text-sm">Accede para comprar, aplicar cupones y finalizar pedidos.</p>
                </div>
                <button id="closeLoginBtn" class="px-3 py-2 rounded-xl bg-white/10">✕</button>
            </div>

            <form id="loginForm" class="mt-6 space-y-4">
                <div>
                    <label class="text-sm text-slate-300">Correo electrónico</label>
                    <input type="email"
                        class="mt-2 w-full px-4 py-3 rounded-2xl bg-white/10 border border-white/10 outline-none focus:border-blue-400"
                        placeholder="correo@ejemplo.com" required>
                </div>

                <div>
                    <label class="text-sm text-slate-300">Contraseña</label>
                    <div class="mt-2 flex gap-2">
                        <input id="passwordInput" type="password" minlength="12"
                            class="flex-1 px-4 py-3 rounded-2xl bg-white/10 border border-white/10 outline-none focus:border-blue-400"
                            placeholder="Mínimo 12 caracteres" required>
                        <button type="button" id="togglePasswordBtn" class="px-4 rounded-2xl bg-white/10">👁</button>
                    </div>
                </div>

                <button class="w-full px-5 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 font-semibold">
                    Entrar
                </button>
            </form>

            <div class="relative my-5">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-white/10"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-slate-900 px-3 text-slate-400">o continúa con</span>
                </div>
            </div>

            <button class="w-full px-5 py-3 rounded-2xl bg-white text-slate-900 font-semibold hover:bg-slate-200 transition">
                Google OAuth
            </button>
        </div>
    </div>
</div>

<aside id="cartPanel" class="fixed top-0 right-0 z-50 h-full w-full sm:w-[430px] translate-x-full transition-transform duration-300 bg-slate-950 border-l border-white/10 shadow-2xl">
    <div class="h-full flex flex-col">
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-black">Tu carrito</h3>
                <p class="text-slate-400 text-sm">Revisa tus productos antes de pagar.</p>
            </div>
            <button id="closeCartBtn" class="px-3 py-2 rounded-xl bg-white/10">✕</button>
        </div>

        <div id="cartItems" class="flex-1 overflow-y-auto p-5 space-y-4"></div>

        <div class="p-5 border-t border-white/10 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-slate-300">Total:</span>
                <span id="cartTotal" class="text-2xl font-black">$0.00</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button id="clearCartBtn" class="px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20">Vaciar</button>
                <button id="checkoutBtn" class="px-4 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 font-semibold">Comprar</button>
            </div>

            <p class="text-xs text-slate-400">
                Si no has iniciado sesión, al continuar serás redirigido al inicio de sesión.
            </p>
        </div>
    </div>
</aside>

<div id="toast" class="fixed left-1/2 -translate-x-1/2 bottom-5 z-[60] hidden px-5 py-3 rounded-2xl bg-slate-900 border border-white/10 shadow-2xl text-sm"></div>
@endsection