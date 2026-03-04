<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rutinas - GymByte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-900 text-white min-h-screen">

<nav class="flex items-center justify-between px-12 py-8 bg-gray-900 border-b border-gray-800">
    <div class="flex items-center space-x-2">
        <div class="text-2xl font-black tracking-tighter uppercase">
            <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
        </div>
    </div>
    <div class="hidden md:flex space-x-10 text-xs font-bold uppercase tracking-widest text-gray-400">
        <a href="/" class="hover:text-orange-500 transition">Inicio</a>
        <a href="/rutinas" class="text-orange-500 border-b-2 border-orange-600">Rutinas</a>
        <a href="/tienda" class="hover:text-orange-500 transition">Tienda</a>
        <a href="/nosotros" class="hover:text-orange-500 transition">Sobre Nosotros</a>
        <a href="#" class="hover:text-orange-500 transition">Precios</a>
    </div>
</nav>

<section class="flex flex-col md:flex-row items-center px-12 py-16 gap-12 border-b border-gray-800">
    <div class="md:w-1/2">
        <h1 class="text-7xl font-black leading-none uppercase mb-6">
            ENTRENA DURO, <br> <span class="text-gray-700">DESCANSA MEJOR</span>
        </h1>
        <p class="text-gray-400 max-w-sm mb-6 text-sm leading-relaxed">
            Explora nuestras rutinas diseñadas para ayudarte a alcanzar tus objetivos físicos de forma efectiva y profesional con GymByte.
        </p>
        <button class="border-2 border-orange-600 px-8 py-3 text-xs font-bold uppercase tracking-widest hover:bg-orange-600 hover:text-white transition">
            VER BIOGRAFÍA COMPLETA
        </button>
    </div>
    <div class="md:w-1/2 grid grid-cols-2 gap-4">
        <div class="h-64 bg-gray-800 bg-[url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&q=80')] bg-cover bg-center grayscale hover:grayscale-0 transition duration-500"></div>
        <div class="h-64 bg-gray-800 bg-[url('https://images.unsplash.com/photo-1541534741688-6078c65b5ca5?auto=format&fit=crop&q=80')] bg-cover bg-center grayscale hover:grayscale-0 transition duration-500"></div>
    </div>
</section>

<section class="bg-black text-white py-12 px-12 flex flex-wrap justify-around text-center">
    <div>
        <div class="text-4xl font-black text-orange-600">356</div>
        <div class="text-[10px] uppercase tracking-widest text-gray-500 mt-2">Calorías Quemadas</div>
    </div>
    <div>
        <div class="text-4xl font-black text-orange-600">483</div>
        <div class="text-[10px] uppercase tracking-widest text-gray-500 mt-2">Horas Entrenadas</div>
    </div>
    <div>
        <div class="text-4xl font-black text-orange-600">157</div>
        <div class="text-[10px] uppercase tracking-widest text-gray-500 mt-2">Clientes Felices</div>
    </div>
    <div>
        <div class="text-4xl font-black text-orange-600">269</div>
        <div class="text-[10px] uppercase tracking-widest text-gray-500 mt-2">Récords Personales</div>
    </div>
</section>

<section class="px-12 py-24 flex flex-col md:flex-row gap-20 bg-gray-900">
    <div class="md:w-1/2">
        <h2 class="text-4xl font-black uppercase mb-6 tracking-tighter">MIS ÁREAS DE <br> <span class="text-orange-600">EXPERTISE</span></h2>
        <p class="text-gray-400 text-sm leading-relaxed mb-8">
            Nuestra metodología se basa en resultados comprobados y técnica científica aplicada al deporte de alto rendimiento.
        </p>
        <button class="bg-orange-600 text-white px-8 py-3 text-xs font-bold uppercase tracking-widest hover:bg-orange-700 transition">VER MÁS VIDEOS</button>
    </div>
    <div class="md:w-1/2 space-y-6">
        <div>
            <div class="flex justify-between text-[10px] font-bold uppercase mb-2">
                <span>Preparación Específica</span>
                <span class="text-orange-500">80%</span>
            </div>
            <div class="w-full bg-gray-800 h-2"><div class="bg-orange-600 h-2" style="width: 80%"></div></div>
        </div>
        <div>
            <div class="flex justify-between text-[10px] font-bold uppercase mb-2">
                <span>Habilidades de Nutrición</span>
                <span class="text-orange-500">62%</span>
            </div>
            <div class="w-full bg-gray-800 h-2"><div class="bg-orange-600 h-2" style="width: 62%"></div></div>
        </div>
        <div>
            <div class="flex justify-between text-[10px] font-bold uppercase mb-2">
                <span>Acondicionamiento Cardio</span>
                <span class="text-orange-500">95%</span>
            </div>
            <div class="w-full bg-gray-800 h-2"><div class="bg-orange-600 h-2" style="width: 95%"></div></div>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-2 border-t border-gray-800">
    <div class="relative h-80 group overflow-hidden border-r border-b border-gray-800">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover grayscale opacity-50 group-hover:opacity-80 group-hover:grayscale-0 transition duration-700">
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
            <h3 class="text-3xl font-black uppercase italic tracking-tighter">Acondicionamiento</h3>
            <button class="mt-4 border border-orange-600 px-6 py-2 text-[10px] uppercase tracking-widest bg-black/40 hover:bg-orange-600 transition">LEER MÁS</button>
        </div>
    </div>
    <div class="relative h-80 group overflow-hidden border-b border-gray-800">
        <img src="https://images.unsplash.com/photo-1534367507873-d2d7e24c797f?auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover grayscale opacity-50 group-hover:opacity-80 group-hover:grayscale-0 transition duration-700">
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
            <h3 class="text-3xl font-black uppercase italic tracking-tighter text-orange-600">Fuerza</h3>
            <button class="mt-4 border border-white px-6 py-2 text-[10px] uppercase tracking-widest bg-black/40 hover:bg-white hover:text-black transition">LEER MÁS</button>
        </div>
    </div>
</section>

<section class="px-12 py-24 bg-black flex flex-col md:flex-row gap-16">
    <div class="md:w-1/3">
        <h2 class="text-4xl font-black uppercase tracking-tighter leading-none">NO DUDES EN <br> <span class="text-orange-600">PREGUNTAR</span></h2>
        <p class="mt-4 text-[10px] text-gray-500 uppercase tracking-widest">Estamos aquí para resolver tus dudas.</p>
    </div>
    <div class="md:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6">
        <input type="text" placeholder="Nombre completo" class="bg-transparent border-b border-gray-700 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
        <input type="email" placeholder="Correo electrónico" class="bg-transparent border-b border-gray-700 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
        <input type="text" placeholder="Asunto" class="bg-transparent border-b border-gray-700 py-3 text-sm md:col-span-2 focus:outline-none focus:border-orange-600 transition text-white">
        <button class="bg-orange-600 text-white px-10 py-4 text-[10px] font-bold uppercase tracking-widest w-max mt-4 hover:bg-orange-700 transition">ENVIAR MENSAJE</button>
    </div>
</section>

</body>
</html>