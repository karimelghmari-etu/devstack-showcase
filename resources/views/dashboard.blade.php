<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6"> <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex justify-between items-center">
                    <div>
                        <p class="text-lg font-medium">{{ __("Bienvenue sur votre portfolio !") }}</p>
                        <p class="text-sm text-gray-600">Gérez vos projets ici.</p>
                    </div>
                    <div style="background: red; padding: 20px;">
                        <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 transition ease-in-out duration-150">
                        + Ajouter un projet
                    </a>
                    </div>

                </div>
            </div>

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-2">Mes Projets</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($projects as $project)
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden">
                            <div class="h-2 bg-indigo-600"></div>
                            
                            <div class="p-6 flex-grow">
                                    @if($project->category)
                                        <span class="inline-block px-2 py-1 mb-3 text-[10px] font-bold uppercase tracking-wider text-indigo-700 bg-indigo-100 rounded-full">
                                            {{ $project->category->name }}
                                        </span>
                                    @endif

                                    <h4 class="text-xl font-bold text-gray-800 mb-3 capitalize">
                                        {{ $project->title }}
                                    </h4>
                                    
                                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                        {{ Str::limit($project->description, 120) }}
                                    </p>

                                @if($project->link)
                                    <a href="{{ $project->link }}" target="_blank" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800 group">
                                        Voir le code sur GitHub
                                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </a>
                                @endif
                            </div>

                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3">
                                <a href="{{ route('projects.edit', $project) }}" class="text-xs font-bold text-gray-500 hover:text-blue-600 uppercase tracking-wider transition">
                                    Modifier
                                </a>

                                <span class="text-gray-300">|</span>

                                <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');" class="inline-flex">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-gray-500 hover:text-red-600 uppercase tracking-wider transition">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-12 text-center">
                            <p class="text-gray-500 italic">Aucun projet pour le moment. Commencez par en ajouter un !</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>