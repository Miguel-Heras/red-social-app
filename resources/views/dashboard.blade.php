<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inicio - DevConnect') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col md:flex-row gap-6">
            
            <aside class="w-full md:w-1/4 bg-white p-6 rounded-xl shadow-sm h-fit">
                <div class="text-center">
                    <div class="h-20 w-20 bg-blue-100 text-blue-600 rounded-full mx-auto flex items-center justify-center text-3xl font-bold mb-4">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    
                    <h3 class="font-bold text-lg text-gray-900">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ Auth::user()->email }}</p>
                    
                    <hr class="mb-4 border-gray-100">
                    <p class="text-xs text-gray-400">Desarrollador de Software</p>
                </div>
            </aside>

            <main class="w-full md:w-3/4 space-y-6">
                
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 rounded-xl shadow-sm">
                    <h2 class="text-2xl font-bold mb-2">¡Bienvenido a tu red, {{ explode(' ', Auth::user()->name)[0] }}! 🚀</h2>
                    <p class="text-blue-100">
                        Este es tu espacio para compartir ideas, proyectos de Docker, Machine Learning y conectar con otros desarrolladores.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <textarea class="w-full border-gray-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 resize-none" rows="3" placeholder="¿Qué estás desarrollando hoy, {{ explode(' ', Auth::user()->name)[0] }}?"></textarea>
                    <div class="mt-3 flex justify-end">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-full transition duration-150">
                            Publicar
                        </button>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-600 mr-3">A</div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900">Admin DevConnect</h4>
                            <p class="text-xs text-gray-500">Hace 2 horas</p>
                        </div>
                    </div>
                    <p class="text-gray-700">
                        ¡Hola a todos! Estamos emocionados de lanzar la versión beta de esta red social. Por favor compartan sus repositorios y avances aquí. 💻🎓
                    </p>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100 flex gap-6">
                        <button class="text-gray-500 hover:text-blue-600 text-sm font-semibold flex items-center gap-1 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                            Me gusta
                        </button>
                        <button class="text-gray-500 hover:text-blue-600 text-sm font-semibold flex items-center gap-1 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            Comentar
                        </button>
                    </div>
                </div>

            </main>
        </div>
    </div>
</x-app-layout>