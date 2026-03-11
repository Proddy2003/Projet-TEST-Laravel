<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Commande_details;
use DB;

class StatistiqueController extends Controller
{

    public function index()
    {

        // Total commandes
        $totalCommandes = Commande::count();

        // Chiffre d'affaires
        $chiffreAffaire = Commande_details::select(DB::raw('SUM(prix * quantite) as total'))
            ->value('total');

        // Panier moyen
        $panierMoyen = 0;
        if ($totalCommandes > 0) {
            $panierMoyen = $chiffreAffaire / $totalCommandes;
        }

        // Chiffre d'affaire par mois
        $ventesParMois = Commande_details::join('commandes', 'commande_details.commande_id', '=', 'commandes.id')
            ->select(
                DB::raw('EXTRACT(MONTH FROM commandes.created_at) as mois'),
                DB::raw('SUM(prix * quantite) as total')
            )
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        // Burgers les plus vendus
        $topBurgers = Commande_details::join('burgers', 'commande_details.burger_id', '=', 'burgers.id')
            ->select(
                'burgers.name',
                DB::raw('SUM(quantite) as total')
            )
            ->groupBy('burgers.name')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('admin.statistiques', compact(
            'totalCommandes',
            'chiffreAffaire',
            'panierMoyen',
            'ventesParMois',
            'topBurgers'
        ));
    }
}
