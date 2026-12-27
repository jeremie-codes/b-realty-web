<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function reply(Request $request): JsonResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'min:2', 'max:1000']]);
        $message = mb_strtolower($data['message']);
        $english = app()->getLocale() === 'en';

        $answers = [
            ['keywords' => ['property', 'properties', 'bien', 'biens', 'logement', 'maison', 'appartement', 'annonce'], 'answer' => $english
                ? 'You can browse available properties from the Properties menu. Open a listing to see its details and contact the team.'
                : 'Consultez les biens disponibles depuis le menu « Biens ». Ouvrez une annonce pour voir les détails et contacter l’équipe.'],
            ['keywords' => ['contact', 'joindre', 'appeler', 'email', 'téléphone', 'telephone'], 'answer' => $english
                ? 'Open a property listing and use its contact form, or visit the Contact page in the site menu.'
                : 'Ouvrez une annonce et utilisez son formulaire de contact, ou consultez la page Contact depuis le menu du site.'],
            ['keywords' => ['financ', 'crédit', 'credit', 'prêt', 'pret', 'loan', 'mortgage'], 'answer' => $english
                ? 'Visit the Financing page to submit a request. An active client account is required to send an application.'
                : 'Rendez-vous sur la page Financement pour envoyer une demande. Un compte client actif est nécessaire pour la soumettre.'],
            ['keywords' => ['compte', 'inscri', 'connexion', 'connecter', 'login', 'account', 'register', 'sign up'], 'answer' => $english
                ? 'Use the account icon in the site header to sign in. You can create an account from the sign-in page.'
                : 'Utilisez l’icône de compte dans l’en-tête pour vous connecter. Vous pouvez créer un compte depuis la page de connexion.'],
            ['keywords' => ['favori', 'favorite', 'visite', 'viewing', 'rendez-vous', 'rdv'], 'answer' => $english
                ? 'Sign in to save favorites or request a viewing from a property listing.'
                : 'Connectez-vous pour enregistrer des favoris ou demander une visite depuis une annonce.'],
            ['keywords' => ['partenaire', 'partner', 'service', 'prestataire'], 'answer' => $english
                ? 'Browse the Partners and Services pages from the site menu to find professionals.'
                : 'Consultez les pages Partenaires et Services depuis le menu pour trouver des professionnels.'],
        ];

        foreach ($answers as $item) {
            foreach ($item['keywords'] as $keyword) {
                if (str_contains($message, $keyword)) {
                    return response()->json(['reply' => $item['answer']]);
                }
            }
        }

        return response()->json(['reply' => $english
            ? 'I can help with properties, financing, accounts, viewings, partners, and site navigation. Could you rephrase your question around one of these topics?'
            : 'Je peux vous aider pour les biens, le financement, les comptes, les visites, les partenaires et la navigation. Pouvez-vous reformuler votre question autour de l’un de ces sujets ?']);
    }
}
