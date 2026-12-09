<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function accueil(): View
    {
        return view('pages.accueil');
    }

    public function destinations(): View
    {
        return view('pages.destinations');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function apropos(): View
    {
        return view('pages.apropos');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }


    public function destination(string $slug)
    {
        $destinations = [
            'bali' => [
                'name' => 'Bali',
                'country' => 'Indonésie',
                'flag' => '🇮🇩',
                'price' => '450 €',
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1400',
                'description' => 'Bali est une île paradisiaque réputée pour ses plages magnifiques, ses temples traditionnels, ses rizières verdoyantes et sa culture fascinante.',
                'highlights' => ['Visiter les temples traditionnels', 'Découvrir les rizières de Tegallalang', 'Profiter des plages', 'Admirer les couchers de soleil'],
                'period' => 'Avril à octobre',
                'duration' => '7 à 10 jours',
            ],

            'santorin' => [
                'name' => 'Santorin',
                'country' => 'Grèce',
                'flag' => '🇬🇷',
                'price' => '550 €',
                'image' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?w=1400',
                'description' => 'Santorin séduit par ses maisons blanches, ses dômes bleus, ses villages perchés et ses magnifiques couchers de soleil sur la mer Égée.',
                'highlights' => ['Explorer Oia et ses ruelles', 'Admirer les couchers de soleil', 'Découvrir les plages volcaniques', 'Goûter à la cuisine grecque'],
                'period' => 'Mai à octobre',
                'duration' => '5 à 7 jours',
            ],

            'maldives' => [
                'name' => 'Maldives',
                'country' => 'Maldives',
                'flag' => '🇲🇻',
                'price' => '850 €',
                'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=1400',
                'description' => 'Les Maldives offrent un cadre exceptionnel avec leurs plages de sable blanc, leurs eaux turquoise et leurs magnifiques îles tropicales.',
                'highlights' => ['Faire de la plongée', 'Profiter des plages', 'Découvrir les fonds marins', 'Séjourner dans un bungalow sur l’eau'],
                'period' => 'Novembre à avril',
                'duration' => '6 à 8 jours',
            ],

            'interlaken' => [
                'name' => 'Interlaken',
                'country' => 'Suisse',
                'flag' => '🇨🇭',
                'price' => '600 €',
                'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1400',
                'description' => 'Interlaken est une destination idéale pour les amoureux de la nature, entourée de montagnes majestueuses et de lacs magnifiques.',
                'highlights' => ['Admirer les Alpes suisses', 'Faire des randonnées', 'Découvrir les lacs', 'Pratiquer des activités en montagne'],
                'period' => 'Juin à septembre',
                'duration' => '5 à 7 jours',
            ],

            'dubai' => [
                'name' => 'Dubaï',
                'country' => 'Émirats arabes unis',
                'flag' => '🇦🇪',
                'price' => '500 €',
                'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1400',
                'description' => 'Dubaï est une ville spectaculaire qui combine architecture moderne, centres commerciaux impressionnants, plages et aventures dans le désert.',
                'highlights' => ['Découvrir le Burj Khalifa', 'Explorer le désert', 'Profiter des plages', 'Visiter les grands centres commerciaux'],
                'period' => 'Novembre à mars',
                'duration' => '5 à 7 jours',
            ],

            'paris' => [
                'name' => 'Paris',
                'country' => 'France',
                'flag' => '🇫🇷',
                'price' => '400 €',
                'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=1400',
                'description' => 'Paris, la ville lumière, est célèbre pour son patrimoine historique, ses monuments emblématiques, sa gastronomie et son atmosphère romantique.',
                'highlights' => ['Visiter la tour Eiffel', 'Découvrir le musée du Louvre', 'Se promener sur les Champs-Élysées', 'Explorer les quartiers historiques'],
                'period' => 'Avril à juin et septembre à octobre',
                'duration' => '4 à 7 jours',
            ],
        ];

        if (!array_key_exists($slug, $destinations)) {
            abort(404);
        }

        return view('pages.destination-details', [
            'destination' => $destinations[$slug]
        ]);
    }

}