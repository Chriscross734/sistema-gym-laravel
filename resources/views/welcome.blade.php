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
        
        /* Asegura que el scroll sea fluido */
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">

    <nav class="relative z-50 flex items-center justify-between px-12 py-6 bg-gray-900/80 backdrop-blur-md border-b border-white/5 sticky top-0">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo1.png') }}" 
                 alt="Logo GymByte"
                 class="w-10 h-10 object-contain">

            <div class="text-2xl font-black italic uppercase tracking-tighter">
                <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
            </div>
        </div>

        <div class="hidden md:flex space-x-8 text-[11px] font-bold uppercase tracking-widest text-gray-400">
            <a href="/rutinas" class="hover:text-orange-500 transition-colors">Rutinas</a>
            <a href="/tienda" class="hover:text-orange-500 transition-colors">Tienda</a>
            <a href="/nosotros" class="hover:text-orange-500 transition-colors">Sobre nosotros</a>
            <a href="/precios" class="hover:text-orange-500 transition-colors">Precios</a>
        </div>

       <div class="flex items-center space-x-4">
    @guest
        <a href="{{ route('login') }}" 
           class="relative z-[100] inline-block bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-md font-black uppercase text-[10px] tracking-widest transition shadow-lg active:scale-95">
            Iniciar Sesión
        </a>
        <a href="{{ route('register') }}" 
           class="hidden md:inline-block border border-orange-600 text-orange-600 hover:bg-orange-600 hover:text-white px-6 py-2 rounded-md font-black uppercase text-[10px] tracking-widest transition active:scale-95">
            Registrarse
        </a>
    @endguest

    @auth
        <span class="text-white text-[10px] font-black uppercase tracking-widest mr-2">
            Hola, {{ Auth::user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" 
                    class="bg-gray-800 hover:bg-red-600 text-white px-4 py-2 rounded-md font-black uppercase text-[10px] tracking-widest transition active:scale-95">
                Salir
            </button>
        </form>
    @endauth
</div>
    </nav>

    <header class="container mx-auto px-12 py-16 flex flex-col md:flex-row items-center justify-between relative">
        <div class="md:w-1/2 space-y-6 z-10">
            <h4 class="text-orange-600 font-bold tracking-[0.3em] text-xs uppercase">El mejor gimnasio de la ciudad</h4>
            <h1 class="text-7xl md:text-8xl font-black leading-[0.9] uppercase tracking-tighter">
                TRANSFORMA <br> TU CUERPO<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-orange-600">EMPIEZA HOY</span>
            </h1>
            <p class="text-gray-400 max-w-lg leading-relaxed text-sm font-medium">
                Libera tu potencial y comienza un camino hacia una versión más fuerte, saludable y segura de ti mismo. 
                Inscríbete hoy y descubre la increíble transformación que tu cuerpo puede lograr.
            </p>
            <div class="pt-4">
                <a href="{{ route('register') }}" class="inline-block bg-orange-600 hover:bg-white hover:text-black text-white px-10 py-4 rounded-sm font-black text-[11px] uppercase tracking-[0.2em] transition-all duration-300 shadow-2xl active:scale-95">
                    ¡EMPIEZA HOY!
                </a>
            </div>
        </div>

        <div class="md:w-1/2 mt-12 md:mt-0 flex justify-end relative">
            <div class="relative group">
                <div class="absolute -top-4 -right-4 w-full h-full border-2 border-orange-600/30 rounded-tr-[100px] group-hover:translate-x-2 group-hover:-translate-y-2 transition-transform duration-500"></div>
                
                <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=1000&auto=format&fit=crop" 
                     alt="Persona entrenando" 
                     class="relative z-10 w-[400px] h-[550px] object-cover rounded-tr-[80px] grayscale group-hover:grayscale-0 transition duration-700 shadow-2xl">
                
                <div class="absolute bottom-10 -left-10 z-20 bg-black border border-gray-800 p-4 rounded-xl shadow-2xl">
                    <p class="text-orange-600 font-black text-2xl tracking-tighter">+500</p>
                    <p class="text-[9px] uppercase font-bold text-gray-500 tracking-widest">Atletas Activos</p>
                </div>
            </div>
        </div>
    </header>

    <section class="container mx-auto px-12 py-24 bg-gray-900">
        <div class="flex items-center space-x-4 mb-12">
            <span class="w-12 h-[2px] bg-orange-600"></span>
            <h2 class="text-3xl font-black uppercase tracking-tighter italic">Explora nuestros <span class="text-orange-600">programas</span></h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <div class="bg-zinc-950 p-8 rounded-2xl border border-gray-900 hover:border-orange-600 group transition-all duration-500 cursor-pointer">
                <div class="bg-orange-600 group-hover:bg-white w-14 h-14 rounded-xl flex items-center justify-center mb-8 transition-colors">
                    <i class="fas fa-dumbbell text-white group-hover:text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-black uppercase mb-4 tracking-tight">Fuerza</h3>
                <p class="text-gray-500 group-hover:text-gray-300 text-xs leading-relaxed mb-8 font-medium">
                    Desarrolla tu potencia física mientras fortaleces tu mente y disciplina a través de entrenamientos especializados.
                </p>
                <a href="#" class="text-[10px] font-black uppercase tracking-widest group-hover:text-orange-500 flex items-center transition-colors">
                    Únete ahora <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                </a>
            </div>

            <div class="bg-zinc-950 p-8 rounded-2xl border border-gray-900 hover:border-orange-600 group transition-all duration-500 cursor-pointer">
                <div class="bg-orange-600 group-hover:bg-white w-14 h-14 rounded-xl flex items-center justify-center mb-8 transition-colors">
                    <i class="fas fa-heartbeat text-white group-hover:text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-black uppercase mb-4 tracking-tight">Fitness</h3>
                <p class="text-gray-500 group-hover:text-gray-300 text-xs leading-relaxed mb-8 font-medium">
                    Mejora tu salud, resistencia y bienestar general con rutinas diseñadas para mantenerte activo y en forma.
                </p>
                <a href="#" class="text-[10px] font-black uppercase tracking-widest group-hover:text-orange-500 flex items-center transition-colors">
                    Únete ahora <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                </a>
            </div>

            <div class="bg-zinc-950 p-8 rounded-2xl border border-gray-900 hover:border-orange-600 group transition-all duration-500 cursor-pointer">
                <div class="bg-orange-600 group-hover:bg-white w-14 h-14 rounded-xl flex items-center justify-center mb-8 transition-colors">
                    <i class="fas fa-running text-white group-hover:text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-black uppercase mb-4 tracking-tight">Pérdida de Peso</h3>
                <p class="text-gray-500 group-hover:text-gray-300 text-xs leading-relaxed mb-8 font-medium">
                    Combina entrenamiento estratégico y orientación profesional para alcanzar tus metas de manera efectiva.
                </p>
                <a href="#" class="text-[10px] font-black uppercase tracking-widest group-hover:text-orange-500 flex items-center transition-colors">
                    Únete ahora <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                </a>
            </div>

            <div class="bg-zinc-950 p-8 rounded-2xl border border-gray-900 hover:border-orange-600 group transition-all duration-500 cursor-pointer">
                <div class="bg-orange-600 group-hover:bg-white w-14 h-14 rounded-xl flex items-center justify-center mb-8 transition-colors">
                    <i class="fas fa-bullseye text-white group-hover:text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-black uppercase mb-4 tracking-tight">Masa Muscular</h3>
                <p class="text-gray-500 group-hover:text-gray-300 text-xs leading-relaxed mb-8 font-medium">
                    Programa enfocado en el desarrollo de masa muscular de forma saludable y totalmente sostenible.
                </p>
                <a href="#" class="text-[10px] font-black uppercase tracking-widest group-hover:text-orange-500 flex items-center transition-colors">
                    Únete ahora <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                </a>
            </div>

        </div>
    </section>

    <section class="text-center py-24 bg-black border-t border-white/5">
        <h2 class="text-4xl font-black uppercase tracking-tighter mb-4 italic">¿Listo para el <span class="text-orange-600">siguiente nivel?</span></h2>
        <p class="text-gray-500 max-w-2xl mx-auto px-4 text-sm font-medium mb-10 uppercase tracking-widest">
            Nuestra comunidad te espera para superar cada límite juntos.
        </p>
        <a href="{{ route('register') }}" class="bg-white text-black px-12 py-4 font-black uppercase text-xs tracking-widest hover:bg-orange-600 hover:text-white transition-all duration-500 shadow-2xl">
            Inscríbete Ahora
        </a>
    </section>

</body>
</html>