<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GymByte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-900">

    <div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6">
        
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-orange-600/20 rounded-full blur-[120px] z-0"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[400px] h-[400px] bg-orange-600/10 rounded-full blur-[100px] z-0"></div>

        <div class="relative z-10 flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-[40px] overflow-hidden shadow-[0_35px_60px_-15px_rgba(0,0,0,0.5)] min-h-[600px]">
            
            <div class="md:w-[45%] bg-orange-600 relative p-12 flex flex-col justify-center overflow-hidden">
                <div class="absolute top-[-50px] left-[-100px] w-80 h-80 bg-black/10 rounded-full"></div>
                <div class="absolute bottom-[-80px] right-[-20px] w-64 h-64 bg-black/20 rounded-full"></div>
                
                <div class="relative z-10">
                    <h2 class="text-white text-6xl font-black uppercase tracking-tighter leading-[0.9]">
                        HOLA DE <br> <span class="text-black/80 text-5xl">NUEVO</span>
                    </h2>
                    <p class="text-white/90 mt-6 text-sm font-medium tracking-wide">
                        Ingresa a tu panel de control en <span class="font-bold">GymByte</span> y continúa con tu transformación.
                    </p>
                </div>
            </div>

            <div class="md:w-[55%] bg-white p-10 md:p-20 flex flex-col justify-center">
                
                <div class="mb-10">
                    <h3 class="text-4xl font-black text-gray-900 uppercase tracking-tight">Entrar</h3>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-2">Bienvenido de nuevo, Atleta</p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 text-red-600 text-xs font-bold uppercase tracking-wide">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Correo o contraseña incorrectos.
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

    <div class="relative group">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-600 transition-colors">
            <i class="fas fa-user"></i>
        </span>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus 
               class="w-full bg-gray-50 border-none rounded-2xl py-4 pl-12 pr-4 text-gray-900 text-sm focus:ring-2 focus:ring-orange-600 outline-none shadow-sm"
               placeholder="Correo Electrónico">
    </div>

    <div class="relative group">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-orange-600 transition-colors">
            <i class="fas fa-lock"></i>
        </span>
        <input type="password" name="password" required 
               class="w-full bg-gray-50 border-none rounded-2xl py-4 pl-12 pr-4 text-gray-900 text-sm focus:ring-2 focus:ring-orange-600 outline-none shadow-sm"
               placeholder="Contraseña">
    </div>

    <div class="flex items-center px-2">
        <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-600">
        <label for="remember" class="ml-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest cursor-pointer">Recordarme</label>
    </div>

    @if ($errors->any())
        <div class="px-2 text-red-600 text-[10px] font-black uppercase tracking-wide">
            <i class="fas fa-exclamation-triangle mr-1"></i> Credenciales incorrectas.
        </div>
    @endif

    <button type="submit" class="w-full bg-[#1e2d5b] hover:bg-orange-600 text-white py-4 rounded-2xl text-xs font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-lg active:scale-95 mt-4">
        Iniciar Sesión
    </button>

    <p class="text-center text-[11px] font-bold text-gray-400 uppercase mt-6 tracking-tight">
        ¿No tienes una cuenta? 
        <a href="{{ route('register') }}" class="text-orange-600 hover:underline">Regístrate aquí</a>
    </p>
</form>
            </div>
        </div>
    </div>

</body>
</html>