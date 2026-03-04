<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sobre Nosotros - GymByte</title>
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
        <a href="/rutinas" class="hover:text-orange-500 transition">Rutinas</a>
        <a href="/tienda" class="hover:text-orange-500 transition">Tienda</a>
         <a href="/nosotros" class="text-orange-500 border-b-2 border-orange-600">Sobre Nosotros</a>
        <a href="/precios" class="hover:text-orange-500 transition">Precios</a>
    </div>
</nav>

<section class="relative bg-gray-900 py-20 border-b border-gray-800">
    <div class="container mx-auto px-12 text-center">
        <h1 class="text-6xl font-black leading-none uppercase tracking-tighter text-white">
            Nuestra <br> <span class="text-orange-600">Historia</span>
        </h1>
        <p class="text-gray-400 max-w-2xl mx-auto mt-6 text-sm leading-relaxed">
            Conoce más sobre la misión, visión y el equipo detrás de GymByte, dedicados a transformar vidas a través del fitness profesional.
        </p>
    </div>
</section>

<section class="container mx-auto px-12 py-24 flex flex-col md:flex-row gap-16 items-start bg-gray-900">
    <div class="md:w-1/2">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-10 h-0.5 bg-orange-600"></span>
            <span class="text-[10px] uppercase font-bold text-orange-600 tracking-widest">Sobre Nosotros</span>
        </div>
        <h2 class="text-5xl font-black uppercase leading-none tracking-tighter mb-8 text-white">
            Bienvenido a <span class="text-orange-600">GymByte</span>, tu camino al éxito
        </h2>
        
        <div class="flex flex-col gap-6 text-sm leading-relaxed text-gray-400">
            <p>
                Somos más que un gimnasio; somos una comunidad apasionada por la salud y el bienestar. Nuestra misión es proporcionarte las herramientas y la motivación necesarias para alcanzar tu máximo potencial.
            </p>
            <p>
                Desde rutinas personalizadas hasta el mejor equipo, nos enfocamos en ofrecerte una experiencia excepcional que te inspire día a día. Tu éxito es nuestro éxito.
            </p>
        </div>
    </div>

    <div class="md:w-1/2 relative group">
        <img src="https://images.unsplash.com/photo-1540751336040-d98c566a7b72?auto=format&fit=crop&q=80" 
             alt="Equipo de GymByte" 
             class="w-full h-auto rounded-xl object-cover grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition duration-700">
        
        <div class="absolute -right-6 -bottom-6 bg-black border-4 border-gray-800 rounded-lg overflow-hidden w-64 h-36 flex items-center justify-center group-hover:border-orange-600 transition duration-500 shadow-2xl">
             <img src="https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?auto=format&fit=crop&q=80" 
                  alt="Video" 
                  class="absolute inset-0 w-full h-full object-cover grayscale opacity-50 group-hover:grayscale-0 transition duration-500">
             <i class="fas fa-play text-white text-5xl opacity-80 group-hover:opacity-100 transition-opacity"></i>
        </div>
    </div>
</section>

<section class="bg-black py-16 px-12 border-y border-gray-800">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
        
        <div class="bg-gray-900 p-8 rounded-xl border border-gray-800 flex items-start gap-6 group hover:border-orange-600 transition-all">
            <div class="p-4 bg-black rounded-lg group-hover:bg-orange-600 transition">
                <i class="fas fa-certificate text-3xl text-orange-600 group-hover:text-white transition"></i>
            </div>
            <div>
                <h4 class="text-lg font-bold uppercase mb-2 text-white">Entrenadores Certificados</h4>
                <p class="text-xs text-gray-400">Profesionales expertos dedicados a tu evolución física.</p>
            </div>
        </div>

        <div class="bg-gray-900 p-8 rounded-xl border border-gray-800 flex items-start gap-6 group hover:border-orange-600 transition-all">
            <div class="p-4 bg-black rounded-lg group-hover:bg-orange-600 transition">
                <i class="fas fa-chart-line text-3xl text-orange-600 group-hover:text-white transition"></i>
            </div>
            <div>
                <h4 class="text-lg font-bold uppercase mb-2 text-white">Planes Personalizados</h4>
                <p class="text-xs text-gray-400">Programas diseñados según tus objetivos específicos.</p>
            </div>
        </div>

        <div class="bg-gray-900 p-8 rounded-xl border border-gray-800 flex items-start gap-6 group hover:border-orange-600 transition-all">
            <div class="p-4 bg-black rounded-lg group-hover:bg-orange-600 transition">
                <i class="fas fa-dumbbell text-3xl text-orange-600 group-hover:text-white transition"></i>
            </div>
            <div>
                <h4 class="text-lg font-bold uppercase mb-2 text-white">Equipo Moderno</h4>
                <p class="text-xs text-gray-400">Instalaciones de primer nivel para tu entrenamiento.</p>
            </div>
        </div>

    </div>
</section>

<section class="container mx-auto px-12 py-24 bg-gray-900">
    <div class="text-center mb-16">
        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-10 h-0.5 bg-orange-600"></span>
            <span class="text-[10px] uppercase font-bold text-orange-600 tracking-widest">Nuestro Equipo</span>
            <span class="w-10 h-0.5 bg-orange-600"></span>
        </div>
        <h2 class="text-5xl font-black uppercase tracking-tighter leading-none mb-6">CONOCE A <br> <span class="text-orange-600">LOS EXPERTOS</span></h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="bg-black rounded-lg border border-gray-800 overflow-hidden group">
            <img src="https://images.unsplash.com/photo-1543132220-3ec99c6094dc?auto=format&fit=crop&q=80" class="w-full h-80 object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition duration-500">
            <div class="p-6 text-center">
                <h5 class="text-xl font-bold mb-1">Sarah Madison</h5>
                <p class="text-[10px] uppercase tracking-widest text-orange-600">Directora</p>
            </div>
        </div>
        <div class="bg-black rounded-lg border border-gray-800 overflow-hidden group">
            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&q=80" class="w-full h-80 object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition duration-500">
            <div class="p-6 text-center">
                <h5 class="text-xl font-bold mb-1">Andrés Vargas</h5>
                <p class="text-[10px] uppercase tracking-widest text-orange-600">Head Coach</p>
            </div>
        </div>
        <div class="bg-black rounded-lg border border-gray-800 overflow-hidden group">
            <img src="https://images.unsplash.com/photo-1518175144577-fb3e4d94b413?auto=format&fit=crop&q=80" class="w-full h-80 object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition duration-500">
            <div class="p-6 text-center">
                <h5 class="text-xl font-bold mb-1">Lucía Gómez</h5>
                <p class="text-[10px] uppercase tracking-widest text-orange-600">Nutrición</p>
            </div>
        </div>
        <div class="bg-black rounded-lg border border-gray-800 overflow-hidden group">
            <img src="https://images.unsplash.com/photo-1534367507873-d2d7e24c797f?auto=format&fit=crop&q=80" class="w-full h-80 object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition duration-500">
            <div class="p-6 text-center">
                <h5 class="text-xl font-bold mb-1">Diego Morales</h5>
                <p class="text-[10px] uppercase tracking-widest text-orange-600">Trainer</p>
            </div>
        </div>
    </div>
</section>

<section class="px-12 py-24 bg-black border-t border-gray-800">
    <div class="container mx-auto flex flex-col md:flex-row gap-16">
        <div class="md:w-1/3">
            <h2 class="text-4xl font-black uppercase tracking-tighter leading-none mb-4 text-white">¿TIENES <br> <span class="text-orange-600">DUDAS?</span></h2>
            <p class="text-sm text-gray-500">Completa el formulario y nos pondremos en contacto contigo.</p>
        </div>
        <div class="md:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6">
            <input type="text" placeholder="Nombre completo" class="bg-transparent border-b border-gray-800 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
            <input type="email" placeholder="Correo electrónico" class="bg-transparent border-b border-gray-800 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
            <input type="text" placeholder="Asunto" class="bg-transparent border-b border-gray-800 py-3 text-sm md:col-span-2 focus:outline-none focus:border-orange-600 transition text-white">
            <button class="bg-orange-600 text-white px-10 py-4 text-[10px] font-bold uppercase tracking-widest w-max mt-4 hover:bg-orange-700 transition shadow-lg">ENVIAR MENSAJE</button>
        </div>
    </div>
</section>

</body>
</html>