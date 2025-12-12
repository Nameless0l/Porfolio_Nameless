@extends('admin.layouts.app')

@section('title', 'Gestion des distinctions')
@section('header', 'Gestion des distinctions')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-lg font-medium text-gray-900">Liste des distinctions - Hackathons, Prix & Certifications</h3>
    <a href="{{ route('admin.awards.create') }}" class="bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700">
        <i class="fas fa-plus mr-2"></i> Ajouter une distinction
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 flex justify-between bg-gray-50">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Toutes les distinctions</h3>
        <span class="text-sm text-gray-500">Total : {{ $awards->total() }} distinctions</span>
    </div>
    <div class="border-t border-gray-200">
        @if(count($awards) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organisation</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ordre</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($awards as $award)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($award->image)
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded object-cover" src="{{ asset('storage/' . $award->image) }}" alt="image">
                                        </div>
                                    @else
                                        <div class="flex-shrink-0 h-10 w-10 bg-yellow-100 rounded flex items-center justify-center">
                                            <i class="fas fa-trophy text-yellow-600"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $award->title }}</div>
                                    @if($award->location)
                                        <div class="text-xs text-gray-500">
                                            <i class="fas fa-map-marker-alt"></i> {{ $award->location }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($award->type == 'hackathon') bg-purple-100 text-purple-800
                                        @elseif($award->type == 'competition') bg-blue-100 text-blue-800
                                        @elseif($award->type == 'certification') bg-green-100 text-green-800
                                        @elseif($award->type == 'prize') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ $award->getTypeLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $award->organization }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $award->awarded_at->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-medium text-gray-900">{{ $award->order }}</span>
                                        <div class="flex flex-col ml-2">
                                            @if(!$loop->first)
                                                <form action="{{ route('admin.awards.move', $award) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="direction" value="up">
                                                    <button type="submit" class="text-gray-400 hover:text-indigo-600" title="Déplacer vers le haut">
                                                        <i class="fas fa-chevron-up text-xs"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            @if(!$loop->last)
                                                <form action="{{ route('admin.awards.move', $award) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="direction" value="down">
                                                    <button type="submit" class="text-gray-400 hover:text-indigo-600" title="Déplacer vers le bas">
                                                        <i class="fas fa-chevron-down text-xs"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($award->is_featured)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-star mr-1"></i> En vedette
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Normal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.awards.edit', $award) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <form class="inline-block" action="{{ route('admin.awards.destroy', $award) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette distinction?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($awards->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $awards->links() }}
                </div>
            @endif
        @else
            <div class="px-4 py-12 text-center">
                <i class="fas fa-trophy text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-500 mb-2">Aucune distinction n'a été ajoutée.</p>
                <p class="text-sm text-gray-400 mb-4">Ajoutez vos hackathons, prix, certifications et autres distinctions.</p>
                <a href="{{ route('admin.awards.create') }}" class="inline-block text-indigo-600 hover:text-indigo-900">
                    <i class="fas fa-plus mr-1"></i> Ajouter votre première distinction
                </a>
            </div>
        @endif
    </div>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-blue-400 text-xl"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">À propos des distinctions</h3>
            <div class="mt-2 text-sm text-blue-700">
                <ul class="list-disc pl-5 space-y-1">
                    <li>Les distinctions mettent en valeur vos réussites et accomplissements professionnels</li>
                    <li>Utilisez les flèches <i class="fas fa-chevron-up"></i> <i class="fas fa-chevron-down"></i> dans la colonne "Ordre" pour réorganiser</li>
                    <li>Marquez les distinctions importantes comme "En vedette" pour les mettre en avant</li>
                    <li>Types disponibles: Hackathon, Compétition, Certification, Prix, Autre</li>
                    <li>Ajoutez une image/logo pour rendre vos distinctions plus visuelles</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
