<?php
$dest = [
    'title' => 'France',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'French Riviera glamour, Provence lavender, and Monaco by the sea.',
    'hero_img' => 'https://images.unsplash.com/photo-1499856871958-5b9357976b82?w=1600&q=80',
    'price' => '&#8377;1,25,000',
    'duration' => '7N/8D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "France beyond Paris is a revelation — the lavender-purple hills of Provence, the glamorous Cote d'Azur with its yacht-filled harbours, the wine chateaux of Bordeaux, and the fairy-tale castles of the Loire Valley. Our South of France honeymoon package takes you through the most romantically beautiful corner of Europe, where every meal, every view, and every moment feels like a painting come to life.",
    'highlights' => [
        ['bi-water', 'Riviera', 'French Riviera Cannes & Nice'],
        ['bi-flower2', 'Scenic', 'Provence Lavender Fields'],
        ['bi-clock', 'Duration', '7N/8D'],
        ['bi-trophy', 'Luxury', 'Monaco Day Trip'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1499856871958-5b9357976b82?w=800&q=80',
        'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
        'https://images.unsplash.com/photo-1471623432079-b009d30b6729?w=800&q=80',
        'https://images.unsplash.com/photo-1543349689-9a4d426bee8e?w=800&q=80',
        'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80',
        'https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Paris', 'summary' => 'Start in the City of Light', 'morning' => 'Arrive at Charles de Gaulle Airport. Check in near the Seine.', 'afternoon' => 'Arc de Triomphe and Champs-Elysees stroll. Eiffel Tower first glimpse.', 'evening' => 'Romantic dinner in Saint-Germain-des-Pres — the most literary neighbourhood in Paris.'],
        ['title' => 'Day 2 — Loire Valley Chateaux', 'summary' => 'The Garden of France', 'morning' => 'Train to Tours. Drive through the Loire Valley — the most beautiful valley in France.', 'afternoon' => 'Visit Chateau de Chambord (largest Loire chateau) and Chateau de Chenonceau (built over a river).', 'evening' => 'Wine tasting at a Loire Valley domaine. Return to Tours.'],
        ['title' => 'Day 3 — Bordeaux', 'summary' => 'The wine capital of the world', 'morning' => 'TGV to Bordeaux — UNESCO World Heritage city of grand 18th-century architecture.', 'afternoon' => 'La Cite du Vin — the magnificent wine museum. Bordeaux riverside walk.', 'evening' => 'Dinner at a Michelin-starred or acclaimed Bordeaux restaurant. Wine included.'],
        ['title' => 'Day 4 — Provence', 'summary' => 'Lavender, sunflowers, and rosé', 'morning' => 'Drive into Provence. Luberon villages — Gordes (most beautiful village in France), Roussillon ochre cliffs.', 'afternoon' => 'Lavender fields of Valensole plateau (July-August) or Lavender Museum (year-round).', 'evening' => 'Rosé wine dinner at a Provencal mas (farmhouse). Fragrant summer evening under the stars.'],
        ['title' => 'Day 5 — Nice & French Riviera', 'summary' => 'Glamour on the Cote d\'Azur', 'morning' => 'Drive to Nice. Promenade des Anglais — the iconic seafront boulevard.', 'afternoon' => 'Old Nice (Vieux Nice) — Baroque churches, flower market, colourful facades. Nicoïse salad for lunch.', 'evening' => 'Dinner in a Nice restaurant with sea view. Sunset cocktails at a Riviera rooftop bar.'],
        ['title' => 'Day 6 — Monaco & Cannes', 'summary' => 'The playground of the rich and famous', 'morning' => 'Day trip to Monaco — Prince\'s Palace, Monte Carlo Casino (exterior), Formula 1 circuit.', 'afternoon' => 'Drive along the Corniche to Cannes — La Croisette, Palais des Festivals.', 'evening' => 'Cannes beachside farewell dinner. Champagne to celebrate your French honeymoon.'],
        ['title' => 'Day 7 — Nice & Eze Village', 'summary' => 'Hilltop village above the sea', 'morning' => 'Visit Eze — a medieval hilltop village perched above the Riviera with views of Monaco and Italy.', 'afternoon' => 'Last afternoon on the Riviera beach. Perfume factory visit (Fragonard or Molinard).', 'evening' => 'Transfer to Nice Cote d\'Azur Airport.'],
        ['title' => 'Day 8 — Departure', 'summary' => 'Au revoir, France magnifique', 'morning' => 'Fly from Nice home.', 'afternoon' => 'Arrive home with the scent of Provence and taste of Bordeaux.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'France Romance', 'price' => 'From &#8377;1,25,000', 'nights' => '7N/8D', 'featured' => false, 'includes' => ['3-Star Hotels', 'Daily Breakfast', 'TGV Rail Paris-Bordeaux', 'Loire Valley Tour', 'Airport Transfers']],
        ['name' => 'Ultimate France Honeymoon', 'price' => 'Contact Us', 'nights' => '7N/8D', 'featured' => true, 'includes' => ['Boutique Hotels & Chateaux', 'Breakfast & Dinner', 'Bordeaux Wine Tasting', 'Provence Lavender Tour', 'Monaco Day Trip', 'Riviera Yacht Cruise']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
