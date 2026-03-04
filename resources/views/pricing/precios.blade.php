<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Precios y Planes - GymByte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Estilos para el carrusel */
        .carousel-container { overflow: hidden; position: relative; }
        .carousel-track { display: flex; transition: transform 0.5s ease-in-out; }
        .carousel-item { min-width: 100%; }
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
        <a href="/rutinas" class="hover:text-orange-500 transition">Rutinas</a>
        <a href="/tienda" class="hover:text-orange-500 transition">Tienda</a>
        <a href="/nosotros" class="hover:text-orange-500 transition">Sobre Nosotros</a>
        <a href="/precios" class="text-orange-500 border-b-2 border-orange-600">Precios</a>
    </div>
</nav>

<section class="bg-black py-20 px-12 border-b border-gray-800 text-center">
    <div class="flex items-center justify-center gap-3 mb-4">
        <span class="w-10 h-0.5 bg-orange-600"></span>
        <span class="text-[10px] uppercase font-bold text-orange-600 tracking-widest">Elige tu plan</span>
        <span class="w-10 h-0.5 bg-orange-600"></span>
    </div>
    <h1 class="text-6xl font-black leading-none uppercase tracking-tighter">NUESTRAS <span class="text-orange-600">TARIFAS</span></h1>
    <p class="text-gray-400 max-w-xl mx-auto mt-6 text-sm leading-relaxed">
        Planes flexibles diseñados para adaptarse a tu ritmo de vida y objetivos fitness.
    </p>
</section>

<section class="container mx-auto px-12 py-24">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="bg-black p-10 rounded-2xl border border-gray-800 flex flex-col items-center hover:border-orange-600 transition duration-500 group shadow-2xl">
            <h3 class="text-xl font-bold uppercase tracking-widest mb-2">Plan Básico</h3>
            <p class="text-[10px] text-gray-500 uppercase mb-6">Ideal para empezar</p>
            <div class="flex items-baseline mb-8">
                <span class="text-4xl font-black text-orange-600">$29</span>
                <span class="text-gray-500 ml-2">/Mes</span>
            </div>
            <ul class="space-y-4 text-sm text-gray-400 text-center mb-10 w-full">
                <li class="border-b border-gray-800 pb-2">Acceso Gym (L-V)</li>
                <li class="border-b border-gray-800 pb-2">Área de Cardio</li>
                <li class="border-b border-gray-800 pb-2 text-gray-700 italic">Entrenamiento Personal (No)</li>
                <li class="border-b border-gray-800 pb-2 text-gray-700 italic">Plan Nutricional (No)</li>
            </ul>
            <button class="w-full bg-transparent border-2 border-orange-600 py-3 text-xs font-bold uppercase tracking-widest group-hover:bg-orange-600 transition">Seleccionar Plan</button>
        </div>

        <div class="bg-orange-600 p-10 rounded-2xl border-4 border-white flex flex-col items-center transform scale-105 shadow-2xl z-10">
            <span class="bg-black text-white text-[10px] font-bold px-4 py-1 rounded-full uppercase mb-4">Más Popular</span>
            <h3 class="text-xl font-bold uppercase tracking-widest mb-2 text-white">Plan Estándar</h3>
            <p class="text-[10px] text-orange-200 uppercase mb-6">Todo lo que necesitas</p>
            <div class="flex items-baseline mb-8">
                <span class="text-5xl font-black text-black">$49</span>
                <span class="text-orange-200 ml-2">/Mes</span>
            </div>
            <ul class="space-y-4 text-sm text-white text-center mb-10 w-full font-medium">
                <li class="border-b border-orange-400 pb-2">Acceso Total 24/7</li>
                <li class="border-b border-orange-400 pb-2">Todas las Clases Grupales</li>
                <li class="border-b border-orange-400 pb-2">Seguimiento por App</li>
                <li class="border-b border-orange-400 pb-2">1 Sesión de Entrenador</li>
            </ul>
            <button class="w-full bg-black text-white py-3 text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-black transition">Comenzar Ahora</button>
        </div>

        <div class="bg-black p-10 rounded-2xl border border-gray-800 flex flex-col items-center hover:border-orange-600 transition duration-500 group shadow-2xl">
            <h3 class="text-xl font-bold uppercase tracking-widest mb-2">Plan Elite</h3>
            <p class="text-[10px] text-gray-500 uppercase mb-6">Rendimiento Máximo</p>
            <div class="flex items-baseline mb-8">
                <span class="text-4xl font-black text-orange-600">$79</span>
                <span class="text-gray-500 ml-2">/Mes</span>
            </div>
            <ul class="space-y-4 text-sm text-gray-400 text-center mb-10 w-full">
                <li class="border-b border-gray-800 pb-2">Acceso VIP Ilimitado</li>
                <li class="border-b border-gray-800 pb-2">Entrenador Personal Fijo</li>
                <li class="border-b border-gray-800 pb-2">Plan Nutricional Completo</li>
                <li class="border-b border-gray-800 pb-2">Suplementación Mensual</li>
            </ul>
            <button class="w-full bg-transparent border-2 border-orange-600 py-3 text-xs font-bold uppercase tracking-widest group-hover:bg-orange-600 transition">Seleccionar Plan</button>
        </div>

    </div>
</section>

<section class="bg-black py-24 px-12 border-y border-gray-800 overflow-hidden">
    <div class="container mx-auto max-w-4xl text-center">
        <i class="fas fa-quote-left text-5xl text-orange-600 mb-8 opacity-50"></i>
        <h2 class="text-3xl font-black uppercase tracking-tighter mb-12">LO QUE <span class="text-orange-600">DICEN</span> NUESTROS CLIENTES</h2>
        
        <div class="carousel-container">
            <div class="carousel-track" id="carouselTrack">
                <div class="carousel-item px-4">
                    <p class="text-xl italic text-gray-400 mb-8 leading-relaxed">
                        "GymByte cambió por completo mi forma de entrenar. El plan Pro me ha dado los resultados que buscaba en apenas 3 meses."
                    </p>
                    <div class="flex items-center justify-center gap-4">
                        <img src="https://i.pravatar.cc/150?u=1" class="w-16 h-16 rounded-full grayscale border-2 border-orange-600">
                        <div class="text-left">
                            <h5 class="font-bold uppercase text-sm">Juan Pérez</h5>
                            <p class="text-xs text-orange-600 font-bold uppercase tracking-widest">Miembro desde 2023</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item px-4">
                    <p class="text-xl italic text-gray-400 mb-8 leading-relaxed">
                        "La comodidad del acceso 24/7 y la calidad de las máquinas es de otro nivel. La mejor inversión en mi salud."
                    </p>
                    <div class="flex items-center justify-center gap-4">
                        <img src="https://i.pravatar.cc/150?u=2" class="w-16 h-16 rounded-full grayscale border-2 border-orange-600">
                        <div class="text-left">
                            <h5 class="font-bold uppercase text-sm">Carla Méndez</h5>
                            <p class="text-xs text-orange-600 font-bold uppercase tracking-widest">Atleta Pro</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-center gap-4 mt-12">
                <button onclick="moveCarousel(-1)" class="w-10 h-10 border border-gray-800 rounded-full hover:bg-orange-600 hover:border-orange-600 transition flex items-center justify-center">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="moveCarousel(1)" class="w-10 h-10 border border-gray-800 rounded-full hover:bg-orange-600 hover:border-orange-600 transition flex items-center justify-center">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="px-12 py-24 bg-gray-900">
    <div class="container mx-auto flex flex-col md:flex-row gap-16">
        <div class="md:w-1/3">
            <h2 class="text-4xl font-black uppercase tracking-tighter leading-none mb-4">¿NECESITAS <br> <span class="text-orange-600">AYUDA?</span></h2>
            <p class="text-sm text-gray-500">Nuestro equipo de soporte está disponible para asesorarte sobre el mejor plan para ti.</p>
        </div>
        <div class="md:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6">
            <input type="text" placeholder="Nombre completo" class="bg-transparent border-b border-gray-800 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
            <input type="email" placeholder="Correo electrónico" class="bg-transparent border-b border-gray-800 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
            <input type="text" placeholder="Asunto" class="bg-transparent border-b border-gray-800 py-3 text-sm md:col-span-2 focus:outline-none focus:border-orange-600 transition text-white">
            <button class="bg-orange-600 text-white px-10 py-4 text-[10px] font-bold uppercase tracking-widest w-max mt-4 hover:bg-orange-700 transition">ENVIAR CONSULTA</button>
        </div>
    </div>
</section>

<script>
    let currentSlide = 0;
    const track = document.getElementById('carouselTrack');
    const items = document.querySelectorAll('.carousel-item');

    function moveCarousel(direction) {
        currentSlide = (currentSlide + direction + items.length) % items.length;
        track.style.transform = `translateX(-${currentSlide * 100}%)`;
    }
</script>

</body>
</html>