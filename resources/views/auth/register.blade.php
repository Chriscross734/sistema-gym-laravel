<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-900">

    <div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6 py-10">
        
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-orange-600/20 rounded-full blur-[120px] z-0"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[400px] h-[400px] bg-orange-600/10 rounded-full blur-[100px] z-0"></div>

        <div class="relative z-10 flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-[40px] overflow-hidden shadow-[0_35px_60px_-15px_rgba(0,0,0,0.5)]">
            
            <div class="md:w-[40%] bg-orange-600 relative p-12 flex flex-col justify-center overflow-hidden">
                <div class="absolute top-[-50px] left-[-100px] w-80 h-80 bg-black/10 rounded-full"></div>
                <div class="absolute bottom-[-80px] right-[-20px] w-64 h-64 bg-black/20 rounded-full"></div>
                
                <div class="relative z-10 text-center md:text-left">
                    <h2 class="text-white text-5xl font-black uppercase tracking-tighter leading-[0.9]">
                        ÚNETE AL <br> <span class="text-black/80 text-4xl">EQUIPO</span>
                    </h2>
                    <p class="text-white/90 mt-6 text-sm font-medium tracking-wide max-w-[280px]">
                        Crea tu cuenta en <span class="font-bold">GymByte</span> y comienza a registrar tu progreso hoy mismo.
                    </p>
                </div>
            </div>

            <div class="md:w-[60%] bg-white p-10 md:px-16 md:py-12 flex flex-col justify-center">
                
                <div class="mb-8">
                    <h3 class="text-3xl font-black text-gray-900 uppercase tracking-tight">Crear Cuenta</h3>
                    <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Regístrate para comenzar tu transformación</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-600 transition-colors">
                            <i class="fas fa-id-card text-xs"></i>
                        </span>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus 
                               class="w-full bg-gray-50 border-none rounded-2xl py-3.5 pl-11 pr-4 text-gray-900 text-sm focus:ring-2 focus:ring-orange-600 outline-none shadow-sm"
                               placeholder="Nombre Completo">
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-[10px] font-bold text-red-500 uppercase px-2" />
                    </div>

                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-600 transition-colors">
                            <i class="fas fa-envelope text-xs"></i>
                        </span>
                        <input id="email" type="email" name="email" :value="old('email')" required 
                               class="w-full bg-gray-50 border-none rounded-2xl py-3.5 pl-11 pr-4 text-gray-900 text-sm focus:ring-2 focus:ring-orange-600 outline-none shadow-sm"
                               placeholder="Correo Electrónico">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px] font-bold text-red-500 uppercase px-2" />
                    </div>

                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-600 transition-colors">
                            <i class="fas fa-lock text-xs"></i>
                        </span>
                        <input id="password" type="password" name="password" required 
                               class="w-full bg-gray-50 border-none rounded-2xl py-3.5 pl-11 pr-4 text-gray-900 text-sm focus:ring-2 focus:ring-orange-600 outline-none shadow-sm"
                               placeholder="Crear Contraseña">
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px] font-bold text-red-500 uppercase px-2" />
                    </div>

                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-600 transition-colors">
                            <i class="fas fa-check-circle text-xs"></i>
                        </span>
                        <input id="password_confirmation" type="password" name="password_confirmation" required 
                               class="w-full bg-gray-50 border-none rounded-2xl py-3.5 pl-11 pr-4 text-gray-900 text-sm focus:ring-2 focus:ring-orange-600 outline-none shadow-sm"
                               placeholder="Confirmar Contraseña">
                    </div>

                    <button type="submit" class="w-full bg-[#1e2d5b] hover:bg-orange-600 text-white py-4 rounded-2xl text-xs font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-lg active:scale-95 mt-4">
                        Registrarme Ahora
                    </button>

                    <div class="text-center mt-6">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-tight">
                            ¿Ya tienes una cuenta? 
                            <a href="{{ route('login') }}" class="text-orange-600 hover:underline">Inicia Sesión</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>