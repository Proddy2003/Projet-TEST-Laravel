<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use App\Models\Commande;
use App\Models\Commande_details;
use App\Models\User;
use App\Notifications\NouvelleCommandeNotification;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CommandeController extends Controller
{
    // ===============================
    // CÔTÉ CLIENT
    // ===============================

    public function catalogue()
    {
        // Récupérer tous les burgers actifs et en stock
        $burgers = Burger::where('statut', 'actif')
            ->where('quantity', '>', 0)
            ->get();

        return view('welcome', compact('burgers'));
    }

    public function showBurger($id)
    {
        $burger = Burger::findOrFail($id);
        return view('client.burger_detail', compact('burger'));
    }

    public function create()
    {
        $burgers = Burger::where('quantity', '>', 0)->get();
        return view('client.commande_create', compact('burgers'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'client_nom'=>'required',
            'client_tel'=>'required'
        ]);


        $commande = Commande::create([
            'client_nom' => $request->client_nom,
            'client_tel' => $request->client_tel,
            'statut' => 'en_attente'
        ]);



        // Enregistrer les détails des burgers
        foreach ($request->burgers as $burger_id => $quantite) {
            if ($quantite > 0) {
                $burger = Burger::find($burger_id);

                if ($burger && $burger->quantity >= $quantite) {
                    Commande_details::create([
                        'commande_id' => $commande->id,
                        'burger_id'   => $burger_id,
                        'quantite'    => $quantite,
                        'prix'        => $burger->price
                    ]);

                    // Diminue le stock
                    $burger->decrement('quantity', $quantite);
                }
            }
        }

        // Envoyer notification à l'admin
        $admin = User::first();
        if ($admin) {
            $admin->notify(new NouvelleCommandeNotification($commande));
        }

        // Rediriger vers la page principale ou catalogue avec message
        return redirect()->route('catalogue')->with('success', 'Commande créée avec succès !');
    }


    // ===============================
    // CÔTÉ GESTIONNAIRE
    // ===============================

    public function index()
    {
        $commandes = Commande::with('details.burger')->get();
        return view('admin.commandes_index', compact('commandes'));
    }

    public function show($id)
    {
        $commande = Commande::with('details.burger')->findOrFail($id);
        return view('admin.commande_show', compact('commande'));
    }

    public function updateStatut(Request $request, $id)
    {
        $commande = Commande::findOrFail($id);
        $commande->statut = $request->statut;
        $commande->save();

        return redirect()->route('admin.commandes.index')
            ->with('success', 'Statut mis à jour');
    }

    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        $commande->delete();

        return redirect()->route('admin.commandes.index')
            ->with('success', 'Commande annulée');
    }

    public function exportPdf()
    {
        $commandes = Commande::with('details.burger')->get();

        $pdf = Pdf::loadView('admin.commandes_pdf', compact('commandes'));

        return $pdf->download('commandes.pdf');
    }
}
