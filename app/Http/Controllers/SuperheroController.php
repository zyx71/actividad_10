<?php

namespace App\Http\Controllers;

use App\Models\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    public function index()
    {
        // Solo mostrar registros activos (soft delete más adelante)
        $superheroes = Superhero::all();
        return view('superheroes.index', compact('superheroes'));
    }

    public function create()
    {
        return view('superheroes.create');
    }

    public function store(Request $request)
    {
        // Validar datos
        $request->validate([
            'real_name' => 'required|string|max:255',
            'hero_name' => 'required|string|max:255',
            'photo_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'additional_info' => 'nullable|string',
        ]);

        $path = null;

        // Si se sube una imagen, guardarla en public/images/superheroes
        if ($request->hasFile('photo_url')) {
            $image = $request->file('photo_url');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $path = 'images/superheroes/' . $imageName;
            $image->move(public_path('images/superheroes'), $imageName);
        }

        // Crear nuevo superhéroe con la ruta de la imagen
        Superhero::create([
            'real_name' => $request->real_name,
            'hero_name' => $request->hero_name,
            'photo_url' => $path,
            'additional_info' => $request->additional_info,
        ]);

        return redirect()->route('superheroes.index')
                         ->with('success', 'Superhéroe creado correctamente.');
    }

    public function show(Superhero $superhero)
    {
        return view('superheroes.show', compact('superhero'));
    }

    public function edit(Superhero $superhero)
    {
        return view('superheroes.edit', compact('superhero'));
    }

    public function update(Request $request, Superhero $superhero)
    {
        // Validación
        $request->validate([
            'real_name' => 'required|string|max:255',
            'hero_name' => 'required|string|max:255',
            'photo_url' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'additional_info' => 'nullable|string',
        ]);

        $data = $request->only(['real_name', 'hero_name', 'additional_info']);

        // Si hay nueva imagen, guardarla
        if ($request->hasFile('photo_url')) {
            $image = $request->file('photo_url');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $path = 'images/superheroes/' . $imageName;
            $image->move(public_path('images/superheroes'), $imageName);
            $data['photo_url'] = $path;
        }

        // Actualizar datos
        $superhero->update($data);

        return redirect()->route('superheroes.index')
                         ->with('success', 'Superhéroe actualizado correctamente.');
    }

    public function destroy(Superhero $superhero)
    {
        $superhero->delete();
        return redirect()->route('superheroes.index')
                         ->with('success', 'Superhéroe eliminado correctamente.');
    }
}
