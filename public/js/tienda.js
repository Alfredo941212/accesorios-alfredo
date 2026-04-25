const products = [
    {
        id: 1,
        name: 'Kit Luces LED H7',
        category: 'Iluminación',
        price: 899,
        stock: 4,
        limit: 1,
        image: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80',
        badge: 'Nuevo'
    },
    {
        id: 2,
        name: 'Tapetes Premium',
        category: 'Interior',
        price: 650,
        stock: 8,
        limit: 4,
        image: 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=900&q=80',
        badge: 'Top'
    },
    {
        id: 3,
        name: 'Cámara de Reversa HD',
        category: 'Seguridad',
        price: 1200,
        stock: 6,
        limit: 2,
        image: 'https://images.unsplash.com/photo-1489824904134-891ab64532f1?auto=format&fit=crop&w=900&q=80',
        badge: 'Oferta'
    },
    {
        id: 4,
        name: 'Pantalla Multimedia 7"',
        category: 'Audio',
        price: 3499,
        stock: 3,
        limit: 1,
        image: 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=900&q=80',
        badge: 'Premium'
    },
    {
        id: 5,
        name: 'Funda de Asientos',
        category: 'Interior',
        price: 1299,
        stock: 7,
        limit: 2,
        image: 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80',
        badge: 'Popular'
    },
    {
        id: 6,
        name: 'Sensor de Estacionamiento',
        category: 'Seguridad',
        price: 1399,
        stock: 5,
        limit: 2,
        image: 'https://images.unsplash.com/photo-1507136566006-cfc505b114fc?auto=format&fit=crop&w=900&q=80',
        badge: 'Nuevo'
    },
    {
        id: 7,
        name: 'Tira LED Interior RGB',
        category: 'Iluminación',
        price: 499,
        stock: 9,
        limit: 3,
        image: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80',
        badge: 'Flash'
    },
    {
        id: 8,
        name: 'Subwoofer Compacto',
        category: 'Audio',
        price: 2899,
        stock: 2,
        limit: 1,
        image: 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=900&q=80',
        badge: 'Audio'
    }
];

let cart = [];
let isLoggedIn = false;

const productsGrid = document.getElementById('productsGrid');
const cartItems = document.getElementById('cartItems');
const cartTotal = document.getElementById('cartTotal');
const cartCount = document.getElementById('cartCount');
const toast = document.getElementById('toast');

function showToast(message, type = 'info') {
    toast.textContent = message;
    toast.className = 'fixed left-1/2 -translate-x-1/2 bottom-5 z-[60] px-5 py-3 rounded-2xl border shadow-2xl text-sm';

    if (type === 'error') {
        toast.classList.add('bg-rose-500/15', 'text-rose-200', 'border-rose-500/30');
    } else if (type === 'success') {
        toast.classList.add('bg-emerald-500/15', 'text-emerald-200', 'border-emerald-500/30');
    } else {
        toast.classList.add('bg-slate-900', 'text-white', 'border-white/10');
    }

    toast.classList.remove('hidden');

    clearTimeout(window.toastTimer);
    window.toastTimer = setTimeout(() => {
        toast.classList.add('hidden');
    }, 2600);
}

function currency(value) {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN'
    }).format(value);
}

function renderProducts(items) {
    productsGrid.innerHTML = '';

    if (!items.length) {
        productsGrid.innerHTML = `
            <div class="col-span-full glass rounded-3xl p-8 text-center text-slate-300">
                No se encontraron productos con ese criterio.
            </div>
        `;
        return;
    }

    items.forEach(product => {
        const card = document.createElement('article');
        card.className = 'product-card scroll-reveal glass rounded-3xl overflow-hidden group';

        card.innerHTML = `
            <div class="relative overflow-hidden">
                <img src="${product.image}" alt="${product.name}" class="product-img w-full h-56 object-cover">
                <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-blue-600/90">
                    ${product.badge}
                </span>
            </div>

            <div class="p-5">
                <div class="text-xs uppercase tracking-wider text-cyan-300">${product.category}</div>
                <h3 class="mt-2 text-xl font-bold">${product.name}</h3>
                <p class="mt-2 text-slate-300 text-sm">
                    Stock disponible: <span class="text-white font-semibold">${product.stock}</span> | Límite: ${product.limit}
                </p>

                <div class="mt-5 flex items-center justify-between gap-4">
                    <div class="text-2xl font-black">${currency(product.price)}</div>
                    <button data-id="${product.id}" class="add-to-cart px-4 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 transition font-semibold">
                        Agregar
                    </button>
                </div>
            </div>
        `;

        productsGrid.appendChild(card);
    });

    applyReveal();
    bindProductMouseEvents();
}

function bindProductMouseEvents() {
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.classList.add('shadow-neon', 'scale-[1.01]');
        });

        card.addEventListener('mouseleave', () => {
            card.classList.remove('shadow-neon', 'scale-[1.01]');
        });
    });
}

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    const existing = cart.find(item => item.id === productId);

    if (!product || product.stock <= 0) {
        showToast('Producto agotado.', 'error');
        return;
    }

    if (existing) {
        if (existing.quantity >= product.limit) {
            showToast(`No puedes agregar más de ${product.limit} unidad(es) de este producto.`, 'error');
            return;
        }

        if (existing.quantity + 1 > product.stock) {
            showToast('No hay suficiente stock disponible.', 'error');
            return;
        }

        existing.quantity += 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }

    renderCart();
    showToast('Producto agregado al carrito.', 'success');
}

function updateQuantity(productId, change) {
    const item = cart.find(p => p.id === productId);
    if (!item) return;

    const product = products.find(p => p.id === productId);
    const newQty = item.quantity + change;

    if (newQty <= 0) {
        cart = cart.filter(p => p.id !== productId);
    } else if (newQty > product.limit) {
        showToast(`Límite alcanzado: máximo ${product.limit}.`, 'error');
    } else if (newQty > product.stock) {
        showToast('No hay suficiente stock.', 'error');
    } else {
        item.quantity = newQty;
    }

    renderCart();
}

function renderCart() {
    cartItems.innerHTML = '';
    let total = 0;
    let count = 0;

    if (!cart.length) {
        cartItems.innerHTML = '<div class="text-slate-400 text-center py-8">Tu carrito está vacío.</div>';
    }

    cart.forEach(item => {
        const subtotal = item.price * item.quantity;
        total += subtotal;
        count += item.quantity;

        const div = document.createElement('div');
        div.className = 'rounded-2xl bg-white/5 border border-white/10 p-4';

        div.innerHTML = `
            <div class="flex gap-4">
                <img src="${item.image}" alt="${item.name}" class="w-24 h-24 rounded-2xl object-cover">
                <div class="flex-1">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h4 class="font-bold">${item.name}</h4>
                            <p class="text-sm text-slate-400 mt-1">${item.category}</p>
                        </div>
                        <button class="remove-item text-rose-300" data-id="${item.id}">Eliminar</button>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <button class="qty-btn px-3 py-1 rounded-xl bg-white/10" data-id="${item.id}" data-change="-1">-</button>
                            <span class="w-8 text-center">${item.quantity}</span>
                            <button class="qty-btn px-3 py-1 rounded-xl bg-white/10" data-id="${item.id}" data-change="1">+</button>
                        </div>

                        <div class="text-right">
                            <div class="text-sm text-slate-400">Subtotal</div>
                            <div class="font-black">${currency(subtotal)}</div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        cartItems.appendChild(div);
    });

    cartTotal.textContent = currency(total);
    cartCount.textContent = count;
}

function filterProducts() {
    const term = document.getElementById('searchInput').value.toLowerCase().trim();
    const category = document.getElementById('categoryFilter').value;

    const filtered = products.filter(product => {
        const matchesTerm =
            product.name.toLowerCase().includes(term) ||
            product.category.toLowerCase().includes(term);

        const matchesCategory = category === 'all' || product.category === category;

        return matchesTerm && matchesCategory;
    });

    renderProducts(filtered);
}

const loginModal = document.getElementById('loginModal');
const openLoginBtn = document.getElementById('openLoginBtn');
const mobileLoginBtn = document.getElementById('mobileLoginBtn');
const closeLoginBtn = document.getElementById('closeLoginBtn');

function openLogin() {
    loginModal.classList.remove('hidden');
}

function closeLogin() {
    loginModal.classList.add('hidden');
}

openLoginBtn.addEventListener('click', openLogin);
closeLoginBtn.addEventListener('click', closeLogin);

if (mobileLoginBtn) {
    mobileLoginBtn.addEventListener('click', openLogin);
}

loginModal.addEventListener('click', e => {
    if (e.target === loginModal) {
        closeLogin();
    }
});

document.getElementById('loginForm').addEventListener('submit', e => {
    e.preventDefault();
    isLoggedIn = true;
    closeLogin();
    showToast('Sesión iniciada. Luego aquí conectas Laravel Auth.', 'success');
});

document.getElementById('togglePasswordBtn').addEventListener('click', () => {
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
});

document.getElementById('menuBtn').addEventListener('click', () => {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});

document.getElementById('togglePromoBtn').addEventListener('click', () => {
    document.getElementById('promoBox').classList.toggle('hidden');
});

const cartPanel = document.getElementById('cartPanel');

document.getElementById('cartBtn').addEventListener('click', () => {
    cartPanel.classList.remove('translate-x-full');
});

document.getElementById('closeCartBtn').addEventListener('click', () => {
    cartPanel.classList.add('translate-x-full');
});

document.getElementById('clearCartBtn').addEventListener('click', () => {
    cart = [];
    renderCart();
    showToast('Carrito vaciado.');
});

document.getElementById('checkoutBtn').addEventListener('click', () => {
    if (!cart.length) {
        showToast('Tu carrito está vacío.', 'error');
        return;
    }

    if (!isLoggedIn) {
        cartPanel.classList.add('translate-x-full');
        openLogin();
        showToast('Debes iniciar sesión para comprar.', 'info');
        return;
    }

    showToast('Aquí conectas el checkout real.', 'success');
});

cartItems.addEventListener('click', e => {
    if (e.target.classList.contains('remove-item')) {
        const id = Number(e.target.dataset.id);
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    if (e.target.classList.contains('qty-btn')) {
        const id = Number(e.target.dataset.id);
        const change = Number(e.target.dataset.change);
        updateQuantity(id, change);
    }
});

productsGrid.addEventListener('click', e => {
    if (e.target.classList.contains('add-to-cart')) {
        addToCart(Number(e.target.dataset.id));
    }
});

document.getElementById('searchInput').addEventListener('input', filterProducts);
document.getElementById('categoryFilter').addEventListener('change', filterProducts);

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
}, { threshold: 0.15 });

function applyReveal() {
    document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
}

const heroSlides = Array.from(document.querySelectorAll('.hero-slide'));
const heroDots = Array.from(document.querySelectorAll('.hero-dot'));
let heroIndex = 0;

function showHeroSlide(index) {
    heroSlides.forEach((slide, i) => slide.classList.toggle('hidden', i !== index));
    heroDots.forEach((dot, i) => {
        dot.classList.toggle('bg-white', i === index);
        dot.classList.toggle('bg-white/30', i !== index);
    });
}

heroDots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
        heroIndex = i;
        showHeroSlide(heroIndex);
    });
});

setInterval(() => {
    heroIndex = (heroIndex + 1) % heroSlides.length;
    showHeroSlide(heroIndex);
}, 4000);

const chatMessages = document.getElementById('chatMessages');
const chatInput = document.getElementById('chatInput');
const chatForm = document.getElementById('chatForm');

function addChatMessage(text, from = 'bot') {
    const bubble = document.createElement('div');

    bubble.className = from === 'bot'
        ? 'max-w-[85%] rounded-2xl rounded-tl-md px-4 py-3 bg-blue-600/20 border border-blue-500/20 text-slate-100'
        : 'max-w-[85%] ml-auto rounded-2xl rounded-tr-md px-4 py-3 bg-white/10 border border-white/10 text-slate-100';

    bubble.textContent = text;
    chatMessages.appendChild(bubble);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function botRespuesta(message) {
    const msg = message.toLowerCase();

    if (msg.includes('envío') || msg.includes('envio')) {
        return 'Realizamos envíos a todo México. Después puedes conectarlo a tu backend.';
    }

    if (msg.includes('pago')) {
        return 'Aceptamos tarjeta, efectivo y criptomoneda. Luego conectarás la pasarela real.';
    }

    if (msg.includes('cupón') || msg.includes('cupon')) {
        return 'Puedes usar AUTO10 para simular un 10% de descuento en compras mayores a $1,500.';
    }

    if (msg.includes('horario') || msg.includes('atención')) {
        return 'Nuestro horario de atención es de lunes a sábado de 9:00 a 19:00.';
    }

    return 'Puedo ayudarte con productos, pagos, envíos, cupones y soporte. También puedes ir a WhatsApp.';
}

chatForm.addEventListener('submit', e => {
    e.preventDefault();

    const message = chatInput.value.trim();
    if (!message) return;

    addChatMessage(message, 'user');
    chatInput.value = '';

    setTimeout(() => {
        addChatMessage(botRespuesta(message), 'bot');
    }, 400);
});

document.getElementById('clearChatBtn').addEventListener('click', () => {
    chatMessages.innerHTML = '';
    addChatMessage('Hola, soy tu asistente virtual. ¿En qué puedo ayudarte hoy?', 'bot');
});

renderProducts(products);
renderCart();
applyReveal();
addChatMessage('Hola, soy tu asistente virtual. ¿En qué puedo ayudarte hoy?', 'bot');
showHeroSlide(heroIndex);