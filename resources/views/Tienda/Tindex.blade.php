<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Oficial - GymByte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Estilo para la barra de desplazamiento */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: #ea580c; border-radius: 4px; }
    </style>
</head>

<body class="bg-gray-900 text-white min-h-screen">

<nav class="flex items-center justify-between px-12 py-8 bg-gray-900 border-b border-gray-800 sticky top-0 z-50">
    <div class="flex items-center space-x-2">
        <div class="text-2xl font-black tracking-tighter uppercase">
            <span class="text-white">Gym</span><span class="text-orange-600">Byte</span>
        </div>
    </div>
    <div class="hidden md:flex space-x-10 text-xs font-bold uppercase tracking-widest text-gray-400">
        <a href="/" class="hover:text-orange-500 transition">Inicio</a>
        <a href="/rutinas" class="hover:text-orange-500 transition">Rutinas</a>
         <a href="/tienda" class="text-orange-500 border-b-2 border-orange-600">Tienda</a>
        <a href="/nosotros" class="hover:text-orange-500 transition">Sobre Nosotros</a>
        <a href="/precios" class="hover:text-orange-500 transition">Precios</a>
    </div>
    <div class="relative cursor-pointer group">
        <i class="fas fa-shopping-cart text-xl text-gray-400 group-hover:text-orange-500 transition"></i>
        <span class="absolute -top-2 -right-3 bg-orange-600 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center">3</span>
    </div>
</nav>

<section class="bg-black py-16 px-12 border-b border-gray-800">
    <div class="container mx-auto text-center">
        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-10 h-0.5 bg-orange-600"></span>
            <span class="text-[10px] uppercase font-bold text-orange-600 tracking-widest">Equipamiento Profesional</span>
            <span class="w-10 h-0.5 bg-orange-600"></span>
        </div>
        <h1 class="text-6xl font-black leading-none uppercase tracking-tighter text-white">
            TIENDA <span class="text-orange-600">OFICIAL</span>
        </h1>
        <p class="text-gray-400 max-w-xl mx-auto mt-6 text-sm leading-relaxed">
            Suplementación premium, accesorios de alta resistencia y ropa técnica diseñada para maximizar tu rendimiento.
        </p>
    </div>
</section>

<main class="container mx-auto px-12 py-24 flex flex-col md:flex-row gap-12">
    
    <aside class="md:w-1/4 space-y-10 sticky top-32 h-max">
        
        <div>
            <h3 class="text-sm font-bold uppercase tracking-widest text-white mb-6 border-l-4 border-orange-600 pl-3">Categorías</h3>
            <ul class="space-y-3 text-sm text-gray-400">
                <li><a href="#" class="hover:text-orange-500 transition flex justify-between"><span>Proteínas</span><span class="text-xs text-gray-600">(15)</span></a></li>
                <li><a href="#" class="hover:text-orange-500 transition flex justify-between"><span>Creatinas & Aminos</span><span class="text-xs text-gray-600">(8)</span></a></li>
                <li><a href="#" class="hover:text-orange-500 transition flex justify-between font-bold text-orange-600"><span>Ropa Técnica</span><span class="text-xs text-gray-600">(22)</span></a></li>
                <li><a href="#" class="hover:text-orange-500 transition flex justify-between"><span>Accesorios</span><span class="text-xs text-gray-600">(12)</span></a></li>
                <li><a href="#" class="hover:text-orange-500 transition flex justify-between"><span> Shakers & Botellas</span><span class="text-xs text-gray-600">(5)</span></a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-widest text-white mb-6 border-l-4 border-orange-600 pl-3">Rango de Precio</h3>
            <input type="range" min="10" max="200" value="100" class="w-full h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-orange-600">
            <div class="flex justify-between text-xs text-gray-500 mt-2">
                <span>$10</span>
                <span>$200+</span>
            </div>
        </div>

        <div class="bg-black p-6 rounded-xl border border-gray-800 text-center group overflow-hidden relative">
            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&q=80" class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale group-hover:scale-110 transition duration-700">
            <div class="relative z-10">
                <h4 class="text-2xl font-black uppercase tracking-tighter text-orange-600">PACK <br> FUERZA TOTAL</h4>
                <p class="text-xs text-gray-400 mt-2 mb-4">Whey + Creatina + Shaker</p>
                <button class="bg-white text-black px-6 py-2 text-[10px] font-bold uppercase tracking-widest hover:bg-orange-600 hover:text-white transition">AHORRA 20%</button>
            </div>
        </div>
    </aside>

    <section class="md:w-3/4">
        
        <div class="flex justify-between items-center mb-10 bg-black p-4 rounded-xl border border-gray-800">
            <p class="text-xs text-gray-400 uppercase tracking-widest">Mostrando <span class="text-white font-bold">1-9</span> de 62 productos</p>
            <select class="bg-transparent text-xs text-gray-400 uppercase tracking-widest focus:outline-none focus:text-orange-600 cursor-pointer">
                <option>Ordenar por: Relevancia</option>
                <option>Precio: Bajo a Alto</option>
                <option>Precio: Alto a Bajo</option>
                <option>Novedades</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="bg-black rounded-xl border border-gray-800 overflow-hidden group hover:border-orange-600 transition-all flex flex-col shadow-xl">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1593095948071-474c5cc2989d?auto=format&fit=crop&q=80" alt="Whey Protein" class="w-full h-full object-cover grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition duration-700">
                    <span class="absolute top-4 left-4 bg-orange-600 text-white text-[10px] font-bold uppercase px-3 py-1 rounded-full">TOP VENTAS</span>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <p class="text-[10px] uppercase text-gray-600 tracking-widest mb-1">Suplementos</p>
                    <h5 class="text-lg font-bold text-white mb-2 leading-tight flex-grow">ISO Whey Protein - 2kg <br><span class="text-xs text-gray-500 font-normal">Vainilla Intensa</span></h5>
                    <div class="flex justify-between items-end mt-4">
                        <p class="text-3xl font-black text-orange-600">$59.99</p>
                        <button class="bg-gray-800 text-white p-3 rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-black rounded-xl border border-gray-800 overflow-hidden group hover:border-orange-600 transition-all flex flex-col shadow-xl">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2fda61?auto=format&fit=crop&q=80" alt="Camiseta Técnica" class="w-full h-full object-cover grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition duration-700">
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <p class="text-[10px] uppercase text-gray-600 tracking-widest mb-1">Ropa Técnica</p>
                    <h5 class="text-lg font-bold text-white mb-2 leading-tight flex-grow">Camiseta de Compresión "ByteForce" <br><span class="text-xs text-gray-500 font-normal">Gris Espacial</span></h5>
                    <div class="flex justify-between items-end mt-4">
                        <p class="text-3xl font-black text-white">$29.99</p>
                        <button class="bg-gray-800 text-white p-3 rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-black rounded-xl border border-gray-800 overflow-hidden group hover:border-orange-600 transition-all flex flex-col shadow-xl">
                <div class="relative overflow-hidden aspect-square">
                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&q=80" alt="Cinturón Lumbar" class="w-full h-full object-cover grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition duration-700">
                    <span class="absolute top-4 left-4 bg-gray-700 text-white text-[10px] font-bold uppercase px-3 py-1 rounded-full">NUEVO</span>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <p class="text-[10px] uppercase text-gray-600 tracking-widest mb-1">Accesorios</p>
                    <h5 class="text-lg font-bold text-white mb-2 leading-tight flex-grow">Cinturón de Cuero para Levantamiento <br><span class="text-xs text-gray-500 font-normal">Negro Mate</span></h5>
                    <div class="flex justify-between items-end mt-4">
                        <p class="text-3xl font-black text-white">$45.00</p>
                        <button class="bg-gray-800 text-white p-3 rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            </div>

        <div class="flex justify-center mt-16 space-x-2 text-xs font-bold uppercase tracking-widest">
            <a href="#" class="px-4 py-2 border border-gray-800 rounded hover:border-orange-600 transition text-gray-500">Anterior</a>
            <a href="#" class="px-4 py-2 border border-orange-600 rounded bg-orange-600 text-white">1</a>
            <a href="#" class="px-4 py-2 border border-gray-800 rounded hover:border-orange-600 transition text-gray-400">2</a>
            <a href="#" class="px-4 py-2 border border-gray-800 rounded hover:border-orange-600 transition text-gray-500">Siguiente</a>
        </div>
    </section>
</main>

<section class="px-12 py-24 bg-black border-t border-gray-800">
    <div class="container mx-auto flex flex-col md:flex-row gap-16">
        <div class="md:w-1/3">
            <h2 class="text-4xl font-black uppercase tracking-tighter leading-none mb-4 text-white">¿DUDAS CON <br> <span class="text-orange-600">TU PEDIDO?</span></h2>
            <p class="text-sm text-gray-500">Escríbenos y nuestro equipo de soporte te ayudará con tu compra.</p>
        </div>
        <div class="md:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6">
            <input type="text" placeholder="Número de pedido (opcional)" class="bg-transparent border-b border-gray-800 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
            <input type="email" placeholder="Correo electrónico" class="bg-transparent border-b border-gray-800 py-3 text-sm focus:outline-none focus:border-orange-600 transition text-white">
            <input type="text" placeholder="Asunto" class="bg-transparent border-b border-gray-800 py-3 text-sm md:col-span-2 focus:outline-none focus:border-orange-600 transition text-white">
            <button class="bg-orange-600 text-white px-10 py-4 text-[10px] font-bold uppercase tracking-widest w-max mt-4 hover:bg-orange-700 transition shadow-lg">ENVIAR CONSULTA</button>
        </div>
    </div>
</section>

</body>
</html>