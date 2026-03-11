<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function message(Request $request)
    {
        $message = strtolower($request->message);

        // Combien de burgers
        if(str_contains($message,"combien") && str_contains($message,"burger")){

            $count = Burger::count();

            return response()->json([
                "reply" => "Nous avons actuellement $count burgers dans notre menu 🍔"
            ]);
        }

        // Chercher un burger par nom
        $burger = Burger::where('name','like','%'.$message.'%')->first();

        if($burger){

            return response()->json([
                "reply" => "Oui 👍 nous avons le burger ".$burger->name.
                    ". Prix : ".$burger->price." €. Stock : ".$burger->quantity
            ]);
        }

        // réponses simples
        $responses = [
            "bonjour" => "Bonjour 👋 comment puis-je vous aider ?",
            "menu" => "Vous pouvez voir tous les burgers dans la page catalogue 🍔",
            "commande" => "Cliquez sur 'Commander' pour passer votre commande",
            "au revoir" => "Merci pour votre visite chez ISI BURGER 🍔"
        ];

        $response = $responses[$message] ?? "Désolé je ne comprends pas votre question.";

        return response()->json([
            "reply"=>$response
        ]);
    }
}
