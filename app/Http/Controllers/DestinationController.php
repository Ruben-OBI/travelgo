<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DestinationController extends Controller
{
    private array $destinations = [
        'bali' => [
            'name' => 'Bali',
            'country' => 'Indonésie',
            'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1800&q=85',
            'description' => 'Découvrez Bali, une île fascinante où les plages tropicales, les temples traditionnels et les paysages verdoyants créent une expérience de voyage unique.',
            'highlights' => [
                'Visiter les temples traditionnels',
                'Découvrir les rizières de Tegallalang',
                'Profiter des plages paradisiaques',
                'Explorer les marchés locaux',
            ],
        ],

        'santorin' => [
            'name' => 'Santorin',
            'country' => 'Grèce',
            'image' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1800&q=85',
            'description' => 'Santorin séduit par ses maisons blanches, ses dômes bleus et ses couchers de soleil spectaculaires au-dessus de la mer Égée.',
            'highlights' => [
                'Explorer les villages d’Oia et Fira',
                'Admirer les couchers de soleil',
                'Découvrir les plages volcaniques',
                'Profiter des paysages de la mer Égée',
            ],
        ],

        'maldives' => [
            'name' => 'Maldives',
            'country' => 'Océan Indien',
            'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=1800&q=85',
            'description' => 'Les Maldives offrent un cadre exceptionnel avec leurs eaux turquoise, leurs plages de sable blanc et leurs îles tropicales.',
            'highlights' => [
                'Se détendre sur les plages',
                'Faire du snorkeling',
                'Explorer les fonds marins',
                'Profiter des paysages tropicaux',
            ],
        ],

        'interlaken' => [
            'name' => 'Interlaken',
            'country' => 'Suisse',
            'image' => 'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?auto=format&fit=crop&w=1800&q=85',
            'description' => 'Entourée de montagnes et de lacs, Interlaken est une destination idéale pour les amoureux de nature et de sensations fortes.',
            'highlights' => [
                'Admirer les Alpes suisses',
                'Découvrir les lacs de montagne',
                'Faire des randonnées',
                'Profiter des activités en plein air',
            ],
        ],

        'dubai' => [
            'name' => 'Dubaï',
            'country' => 'Émirats arabes unis',
            'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1800&q=85',
            'description' => 'Dubaï mélange architecture spectaculaire, expériences modernes, centres commerciaux impressionnants et aventures dans le désert.',
            'highlights' => [
                'Admirer le Burj Khalifa',
                'Découvrir les quartiers modernes',
                'Faire une excursion dans le désert',
                'Profiter des plages de la ville',
            ],
        ],

        'paris' => [
            'name' => 'Paris',
            'country' => 'France',
            'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1800&q=85',
            'description' => 'Paris est une ville emblématique connue pour ses monuments, son architecture, ses musées et son atmosphère romantique.',
            'highlights' => [
                'Visiter la tour Eiffel',
                'Découvrir le musée du Louvre',
                'Se promener le long de la Seine',
                'Explorer les quartiers historiques',
            ],
        ],
    ];

    public function show(string $slug)
    {
        if (!array_key_exists($slug, $this->destinations)) {
            abort(404);
        }

        $destination = $this->destinations[$slug];

        return view('pages.destination-details', compact('destination'));
    }
}