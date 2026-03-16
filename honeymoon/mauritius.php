<?php
$dest = [
    'title' => 'Mauritius',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Turquoise lagoons, underwater waterfalls, and the Indian Ocean all to yourselves.',
    'hero_img' => 'https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?w=1600&q=80',
    'price' => '&#8377;90,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Mauritius is Africa's most romantic island — where powdery white sand beaches meet turquoise lagoons, where the famous underwater waterfall illusion stops you in your tracks, and where luxury resorts offer the most pampering honeymoon experiences imaginable. Our Mauritius honeymoon package takes you from the colourful market of Port Louis to the dramatic Chamarel Seven Coloured Earth, from snorkeling with sea turtles to sunset dinner cruises on the Indian Ocean.",
    'highlights' => [
        ['bi-water', 'Wonder', 'Underwater Waterfall Aerial View'],
        ['bi-tropical-storm', 'Nature', 'Seven Coloured Earth Chamarel'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-heart', 'Romance', 'Sunset Catamaran Cruise'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?w=800&q=80',
        'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
        'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&q=80',
        'https://images.unsplash.com/photo-1540202404-a980bce4cb09?w=800&q=80',
        'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Mauritius', 'summary' => 'Welcome to the Pearl of the Indian Ocean', 'morning' => 'Arrive at Sir Seewoosagur Ramgoolam International Airport. Transfer to your beachfront resort.', 'afternoon' => 'Check in. Private beach walk. Swim in the warm Indian Ocean lagoon.', 'evening' => 'Welcome candlelit dinner on the beach with rose petals and champagne.'],
        ['title' => 'Day 2 — Grand Baie & Snorkeling', 'summary' => 'Crystal clear waters and coral reefs', 'morning' => 'Catamaran excursion from Grand Baie — snorkeling with colourful fish and sea turtles.', 'afternoon' => 'Visit Flat Island or Gabriel Island — uninhabited paradise beaches for a private picnic.', 'evening' => 'Sunset cocktails on the catamaran. Seafood dinner at the resort.'],
        ['title' => 'Day 3 — Seven Coloured Earth & Chamarel', 'summary' => 'Nature\'s most colourful canvas', 'morning' => 'Drive to Chamarel — the famous Seven Coloured Earth (red, brown, violet, green, blue, purple and yellow sand dunes).', 'afternoon' => 'Chamarel Waterfall (second highest in Mauritius). Rhum Chamarel distillery tour and tasting.', 'evening' => 'Dinner with view over the Chamarel plain. Traditional Mauritian Creole food.'],
        ['title' => 'Day 4 — Ile aux Cerfs Island', 'summary' => 'The most beautiful island beach', 'morning' => 'Speedboat to Ile aux Cerfs — Mauritius\'s most stunning beach island with shallow turquoise lagoon.', 'afternoon' => 'Water sports: jet skiing, parasailing, banana boat. Or simply laze on the idyllic beach.', 'evening' => 'Return to resort. Couple\'s spa with Mauritian volcanic stone massage.'],
        ['title' => 'Day 5 — Port Louis & Cultural Tour', 'summary' => 'Colours and flavours of the capital', 'morning' => 'Port Louis Central Market — colourful spices, handicrafts, and street food.', 'afternoon' => 'Aapravasi Ghat (UNESCO World Heritage Site). Blue Penny Museum.', 'evening' => 'Sunset dinner cruise on the Indian Ocean — live Sega music, Mauritian food, and dancing.'],
        ['title' => 'Day 6 — Black River Gorges & Leisure', 'summary' => 'Waterfalls and final beach day', 'morning' => 'Black River Gorges National Park — hike to the Alexandra Falls viewpoint through tropical forest.', 'afternoon' => 'Final beach afternoon at Le Morne Brabant (UNESCO World Heritage beach).', 'evening' => 'Farewell private dinner on the beach with personalised menu, fire torches, and starry sky.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Farewell, Pearl of the Indian Ocean', 'morning' => 'Final breakfast with ocean view. Check out and transfer to the airport.', 'afternoon' => 'Fly home with Mauritius blue in your hearts.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Mauritius Romance', 'price' => 'From &#8377;90,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['4-Star Beachfront Resort', 'Daily Breakfast', 'Airport Transfers', 'Ile aux Cerfs Day Trip', 'Welcome Decor']],
        ['name' => 'Ultimate Mauritius Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['5-Star All-Inclusive Resort', 'All Meals', 'Catamaran Cruise', 'Couple Spa', 'Underwater Waterfall Flight', 'Sunset Dinner Cruise']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
