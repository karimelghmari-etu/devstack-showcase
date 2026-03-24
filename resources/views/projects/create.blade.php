<x-app-layout>
    <div style="padding: 40px;">
        <h1>Ajouter un nouveau projet</h1>
        <form method="POST" action="{{route('projects.store')}}">
            @csrf  <div>
                <label>Nom du projet:</label><br>
                <input type="text" name="title" style="border:1px solid #000;">
                </div>
                <div style="margin-top: 20px;">
                <label>Description :</label><br>
                <textarea name="description" style="border: 1px solid #000;"></textarea>
            </div>
                <div>
                    <label>URL :</label><br>
                    <input type="url" name="link" style="border:1px solid #000;">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold">Catégorie du projet :</label>
                    <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

            <button type="submit" style="margin-top: 20px; background: blue; color: white; padding: 10px;">
                Enregistrer le projet
            </button>
        </form>
    </div>
</x-app-layout>
            