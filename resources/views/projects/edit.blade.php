<x-app-layout>
    <div class="p-10">
        <h1>Modifier : {{ $project->title }}</h1>
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PATCH') <label>Titre :</label><br>
            <input type="text" name="title" value="{{ $project->title }}" class="border p-2 mb-4 w-full">

            <label>Description :</label><br>
            <textarea name="description" class="border p-2 w-full">{{ $project->description }}</textarea>
            <label>URL :</label><br>
            <input type="url" name="link" value="{{$project->link}}" class="border p-2 mb-4 w-full">
            <label>Categorie :</label><br>
            <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
            </select>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 mt-4 rounded font-bold" style="background:green ;">
                Mettre à jour
            </button>
        </form>
    </div>
</x-app-layout>