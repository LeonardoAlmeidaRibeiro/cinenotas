<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::orderBy('name')->paginate(5);
        return view('genre.index', compact('genres'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|max:10',
            ], [
                'name.required' => 'O campo nome do gênero é obrigatório.',
                'name.max' => 'O nome do gênero não pode ter mais que :max caracteres.',
            ]);

            Genre::create($validated);

            return redirect()->route('genres.index')
                ->with('success', 'Gênero criado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('genres.index')
                ->with('error', 'Erro ao cadastrar gênero: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $genre = Genre::find($id);

            $validated = $request->validate([
                'name' => 'required|max:10',
            ], [
                'name.required' => 'O campo nome do gênero é obrigatório.',
                'name.max' => 'O nome do gênero não pode ter mais que :max caracteres.',
            ]);
            $genre->update($validated);

            return redirect()->route('genres.index')
                ->with('success', 'Gênero atualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('genres.index')
                ->with('error', 'Erro ao atualizar gênero: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $genre = Genre::findOrFail($id);
            $genreName = $genre->name;
            $genre->delete();

            return redirect()->route('genres.index')
                ->with('success', 'Gênero excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('genres.index')
                ->with('error', 'Erro ao excluir gênero: ' . $e->getMessage());
        }
    }
}
