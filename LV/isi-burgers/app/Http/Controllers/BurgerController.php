<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use Illuminate\Http\Request;

class BurgerController extends Controller
{
    // 1. Afficher la liste des burgers
    public function index() {
        $burgers = Burger::all();
        return view('burgers.index', compact('burgers'));
    }

    // 2. Afficher le formulaire pour ajouter un burger
    public function create() {
        return view('burgers.create');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',  // <-- assure stock positif
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,avif|max:5120', // jusqu'à 5 MB
        ]);

        // Préparer les données
        $data = $request->only(['name', 'description', 'price', 'quantity']);
        $data['statut'] = 'actif';

        // Stocker l'image si présente
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('burgers', 'public');
            $data['image'] = $path;
        }

        // Créer le burger
        Burger::create($data);

        // Rediriger vers le catalogue avec message
        return redirect()->route('home')->with('success', 'Burger ajouté avec succès !');
    }


    // 4. Afficher le formulaire pour modifier un burger
    public function edit($id) {
        $burger = Burger::findOrFail($id);
        return view('burgers.edit', compact('burger'));
    }

    // 5. Mettre à jour un burger
    public function update(Request $request, $id) {
        $burger = Burger::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('burgers', 'public');
            $data['image'] = $path;
        }

        $burger->update($data);

        return redirect()->route('burgers.index')->with('success', 'Burger mis à jour');
    }

    // 6. Archiver ou supprimer un burger
    public function destroy($id)
    {
        $burger = Burger::findOrFail($id);

        $burger->delete();

        return redirect()->route('burgers.index')
            ->with('success','Burger supprimé avec succès');
    }
}
