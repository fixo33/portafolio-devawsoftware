<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ejemplo Tailwind CSS - DevAW Software</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{asset('vendor/fontawesome-free/css/all.min.css')}}">
</head>
<body class="bg-gray-50">
    <!-- Header con navegación -->
    <header class="bg-white shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-8 w-auto" src="{{asset('images/logo.svg')}}" alt="DevAW Software">
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="#inicio" class="px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:text-gray-700 hover:bg-gray-100">Inicio</a>
                    <a href="#servicios" class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-100">Servicios</a>
                    <a href="#portafolio" class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-100">Portafolio</a>
                    <a href="#contacto" class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-100">Contacto</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl font-bold sm:text-5xl md:text-6xl">
                    Desarrollo Web Profesional
                </h1>
                <p class="mt-6 text-xl text-blue-100 max-w-3xl mx-auto">
                    Creamos soluciones web modernas y escalables con las mejores tecnologías del mercado.
                </p>
                <div class="mt-10">
                    <a href="#contacto" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                        Comenzar Proyecto
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios Section -->
    <section id="servicios" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Nuestros Servicios</h2>
                <p class="mt-4 text-lg text-gray-600">Soluciones completas para tu negocio digital</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Servicio 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-code text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Desarrollo Web</h3>
                    <p class="text-gray-600">Sitios web modernos y responsivos con las mejores prácticas de desarrollo.</p>
                </div>

                <!-- Servicio 2 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-mobile-alt text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aplicaciones Móviles</h3>
                    <p class="text-gray-600">Apps nativas y híbridas para iOS y Android con experiencia de usuario excepcional.</p>
                </div>

                <!-- Servicio 3 -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-cloud text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Cloud Computing</h3>
                    <p class="text-gray-600">Soluciones en la nube escalables y seguras para optimizar tu infraestructura.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portafolio Section -->
    <section id="portafolio" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Nuestro Portafolio</h2>
                <p class="mt-4 text-lg text-gray-600">Proyectos destacados que hemos desarrollado</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Proyecto 1 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                    <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">E-commerce Platform</h3>
                        <p class="text-gray-600 mb-4">Plataforma de comercio electrónico completa con Laravel y Vue.js</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">Vue.js</span>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm rounded-full">Tailwind</span>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 2 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                    <div class="h-48 bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Dashboard Analytics</h3>
                        <p class="text-gray-600 mb-4">Panel de control con análisis de datos en tiempo real</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">React</span>
                            <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full">Node.js</span>
                            <span class="px-3 py-1 bg-red-100 text-red-800 text-sm rounded-full">MongoDB</span>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 3 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                    <div class="h-48 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-mobile-alt text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">App Móvil</h3>
                        <p class="text-gray-600 mb-4">Aplicación móvil nativa para gestión de tareas</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">React Native</span>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">Firebase</span>
                            <span class="px-3 py-1 bg-orange-100 text-orange-800 text-sm rounded-full">Redux</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto Section -->
    <section id="contacto" class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Contáctanos</h2>
                <p class="mt-4 text-lg text-gray-600">¿Tienes un proyecto en mente? Hablemos sobre él</p>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-8">
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                            <input type="text" id="nombre" name="nombre" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                    <div>
                        <label for="asunto" class="block text-sm font-medium text-gray-700 mb-2">Asunto</label>
                        <input type="text" id="asunto" name="asunto" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="mensaje" class="block text-sm font-medium text-gray-700 mb-2">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            Enviar Mensaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">DevAW Software</h3>
                    <p class="text-gray-400">Desarrollo web profesional y soluciones digitales innovadoras.</p>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Servicios</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Desarrollo Web</a></li>
                        <li><a href="#" class="hover:text-white">Apps Móviles</a></li>
                        <li><a href="#" class="hover:text-white">Consultoría</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Empresa</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Sobre Nosotros</a></li>
                        <li><a href="#" class="hover:text-white">Portafolio</a></li>
                        <li><a href="#" class="hover:text-white">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i>info@devawsoftware.com</li>
                        <li><i class="fas fa-phone mr-2"></i>+593 99 123 4567</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Guayaquil, Ecuador</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 DevAW Software. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html> 