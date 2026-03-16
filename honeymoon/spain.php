<?php
$dest = [
    'title' => 'Spain',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Flamenco passion, Alhambra palace, and Barcelona\'s golden beaches.',
    'hero_img' => 'https://images.unsplash.com/photo-1543785734-4b6e564642f8?w=1600&q=80',
    'price' => '&#8377;1,10,000',
    'duration' => '7N/8D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Spain burns with passion — flamenco dancers in Seville, the Moorish grandeur of Granada's Alhambra, Gaudi's surrealist architecture in Barcelona, and the golden beaches of Costa del Sol. Our Spain honeymoon package takes you through the country's greatest cities and experiences, from tapas bars to rooftop terraces, from the Sagrada Familia to the caves of the Sacromonte — Spain will sweep you both off your feet.",
    'highlights' => [
        ['bi-building', 'Wonder', 'Alhambra Palace Granada'],
        ['bi-music-note', 'Culture', 'Live Flamenco Show Seville'],
        ['bi-clock', 'Duration', '7N/8D'],
        ['bi-sun', 'Beach', 'Costa del Sol'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1543785734-4b6e564642f8?w=800&q=80',
        'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=800&q=80',
        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800&q=80',
        'https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?w=800&q=80',
        'https://images.unsplash.com/photo-1548705085-101177834f47?w=800&q=80',
        'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Madrid', 'summary' => 'Spain\'s royal capital', 'morning' => 'Arrive at Madrid-Barajas Airport. Check in to your hotel near the Gran Via.', 'afternoon' => 'Explore the Prado Museum — one of the world\'s finest art collections (Goya, Velazquez, El Greco).', 'evening' => 'Tapas and sangria at a traditional taberna in La Latina neighbourhood. Rooftop bar sunset.'],
        ['title' => 'Day 2 — Madrid & Toledo Day Trip', 'summary' => 'A medieval walled city', 'morning' => 'Royal Palace of Madrid and Almudena Cathedral (free morning visit).', 'afternoon' => 'Day trip to Toledo — ancient walled city of three cultures (Christian, Muslim, Jewish). El Greco\'s home.', 'evening' => 'Return to Madrid. Dinner at a traditional Castilian restaurant — suckling pig and roasted lamb.'],
        ['title' => 'Day 3 — Seville', 'summary' => 'The birthplace of flamenco', 'morning' => 'AVE high-speed train to Seville (2.5 hours). Check in to hotel in the historic Santa Cruz quarter.', 'afternoon' => 'Alcazar Palace of Seville (Game of Thrones filming location). Seville Cathedral and La Giralda tower.', 'evening' => 'Authentic flamenco taberna show — raw, passionate, unforgettable. Tapas bar hopping in Triana.'],
        ['title' => 'Day 4 — Granada & the Alhambra', 'summary' => 'The jewel of Moorish Spain', 'morning' => 'Train or bus to Granada. Check in with view of the Alhambra.', 'afternoon' => 'Alhambra Palace and Generalife Gardens — the greatest masterpiece of Moorish architecture in the world.', 'evening' => 'Walk through the Albaicin (old Moorish quarter). Sunset view of the Alhambra from Mirador de San Nicolas. Sacromonte cave flamenco.'],
        ['title' => 'Day 5 — Costa del Sol', 'summary' => 'The Coast of the Sun', 'morning' => 'Drive to Malaga and the Costa del Sol. Check in to beachfront hotel.', 'afternoon' => 'Beach day on Malagueta or Marbella beach. Swim in the warm Mediterranean.', 'evening' => 'Malaga\'s Picasso birthplace neighbourhood. Fresh grilled fish dinner by the sea.'],
        ['title' => 'Day 6 — Barcelona Arrival', 'summary' => 'Gaudi\'s surreal masterpiece city', 'morning' => 'Fly from Malaga to Barcelona. Check in near Las Ramblas.', 'afternoon' => 'Sagrada Familia — Gaudi\'s unfinished cathedral masterpiece. Park Guell for city views.', 'evening' => 'Gothic Quarter candlelit walk. Dinner at a Catalan restaurant — paella, patatas bravas, crema catalana.'],
        ['title' => 'Day 7 — Barcelona Full Day', 'summary' => 'Barceloneta Beach and Modernisme', 'morning' => 'Casa Batllo or Casa Mila (La Pedrera) — two more Gaudi architectural wonders.', 'afternoon' => 'Barceloneta Beach — Barcelona\'s famous city beach on the Mediterranean.', 'evening' => 'Farewell rooftop dinner over Barcelona. Champagne cava toast to your honeymoon.'],
        ['title' => 'Day 8 — Departure from Barcelona', 'summary' => 'Adios, beautiful Spain', 'morning' => 'Last Spanish breakfast — pan con tomate and cafe con leche. Transfer to El Prat Airport.', 'afternoon' => 'Fly home.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Spain Romance', 'price' => 'From &#8377;1,10,000', 'nights' => '7N/8D', 'featured' => false, 'includes' => ['3-Star Hotels', 'Daily Breakfast', 'High-Speed Rail Madrid-Seville', 'Alhambra Entry', 'Airport Transfers']],
        ['name' => 'Ultimate Spain Honeymoon', 'price' => 'Contact Us', 'nights' => '7N/8D', 'featured' => true, 'includes' => ['Boutique Hotels', 'Breakfast & Dinner', 'Alhambra Priority Entry', 'Private Flamenco Show', 'Gaudi Architecture Tour', 'Costa del Sol Resort']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
