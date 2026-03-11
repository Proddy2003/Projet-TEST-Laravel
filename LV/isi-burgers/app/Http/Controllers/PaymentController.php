<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Http;
use App\Models\Commande;

class PaymentController extends Controller
{


    public function stripe($commande_id)
    {
        $commande = Commande::findOrFail($commande_id);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Commande Burger '.$commande->id,
                    ],
                    'unit_amount' => 2000,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('paiement.success',$commande->id),
            'cancel_url' => route('paiement.cancel'),
        ]);

        return redirect($session->url);
    }

    public function cancel()
    {
        return "Paiement annulé";
    }


public function paypal($commande_id)
{
    $provider = new PayPalClient;
    $provider->setApiCredentials(config('paypal'));
    $provider->getAccessToken();

    $response = $provider->createOrder([
        "intent" => "CAPTURE",
        "purchase_units" => [
            [
                "amount" => [
                    "currency_code" => "EUR",
                    "value" => "20"
                ]
            ]
        ],
        "application_context" => [
            "return_url" => route('paiement.success',$commande_id),
            "cancel_url" => route('paiement.cancel')
        ]
    ]);

    foreach ($response['links'] as $link) {
        if ($link['rel'] == 'approve') {
            return redirect($link['href']);
        }
    }
}



   /* public function orange($commande_id)
    {

        $response = Http::withHeaders([
            'Authorization' => 'Bearer TOKEN'
        ])->post('https://api.orange.com/orange-money-webpay/dev/v1/webpayment',[

            "merchant_key"=>"MERCHANT_KEY",
            "currency"=>"XOF",
            "order_id"=>$commande_id,
            "amount"=>5000,
            "return_url"=>route('paiement.success',$commande_id),
            "cancel_url"=>route('paiement.cancel')

        ]);

        return $response->json();

    }*/

}
