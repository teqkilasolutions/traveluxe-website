<?php
$dest = [
    'title' => 'Singapore',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Futuristic gardens, rooftop infinity pools, and a city that sparkles at night.',
    'hero_img' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=1600&q=80',
    'price' => '&#8377;65,000',
    'duration' => '5N/6D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Singapore is a city that defies imagination — where supertrees glow neon at night, where a hotel rooftop holds an infinity pool above the clouds, and where world-class cuisine meets spotless streets. Our Singapore honeymoon package gives you the iconic Marina Bay Sands infinity pool experience, the fantastical Gardens by the Bay, a Sentosa island beach day, and the best of this city-state's extraordinary food scene.",
    'highlights' => [
        ['bi-buildings', 'Icon', 'Marina Bay Sands Sky Park'],
        ['bi-tree', 'Marvel', 'Gardens by the Bay Supertrees'],
        ['bi-clock', 'Duration', '5N/6D'],
        ['bi-bag', 'Shopping', 'Orchard Road & Sentosa'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=800&q=80',
        'https://images.unsplash.com/photo-1506970845246-18f21d533b20?w=800&q=80',
        'https://images.unsplash.com/photo-1508964942454-1a56651d54ac?w=800&q=80',
        'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=800&q=80',
        'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?w=800&q=80',
        'https://images.unsplash.com/photo-1562802378-063ec186a863?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Singapore', 'summary' => 'The Lion City awaits', 'morning' => 'Arrive at Changi Airport (consistently voted world\'s best airport). Hotel check-in.', 'afternoon' => 'Explore the hotel and surroundings. Visit Marina Bay waterfront promenade.', 'evening' => 'Marina Bay Sands SkyPark Observation Deck at sunset. Dinner at a Marina Bay restaurant.'],
        ['title' => 'Day 2 — Gardens by the Bay & Orchard Road', 'summary' => 'Supertrees, flowers, and shopping', 'morning' => 'Gardens by the Bay — Flower Dome and Cloud Forest conservatories. Walking among the Supertrees.', 'afternoon' => 'Orchard Road — Singapore\'s famous shopping boulevard. ION Orchard rooftop views.', 'evening' => 'Supertree Grove light show (Garden Rhapsody) after dark. Dinner in Chinatown.'],
        ['title' => 'Day 3 — Universal Studios & Sentosa', 'summary' => 'Thrills and beach on Sentosa Island', 'morning' => 'Universal Studios Singapore — rides, shows, and film-themed worlds.', 'afternoon' => 'Siloso or Palawan Beach on Sentosa — sunbathe, swim, and stroll Singapore\'s beaches.', 'evening' => 'Wings of Time show — epic outdoor light, fire, and water spectacle on Sentosa beach.'],
        ['title' => 'Day 4 — Cultural Singapore', 'summary' => 'Little India, Chinatown, and Clarke Quay', 'morning' => 'Little India — Sri Veeramakaliamman Temple, flower garlands, and fragrant food.', 'afternoon' => 'Chinatown — Buddha Tooth Relic Temple, hawker centre lunch. Kampong Glam (Malay Quarter) and Sultan Mosque.', 'evening' => 'Clarke Quay — riverside bars, restaurants, and bumboat cruise along the Singapore River.'],
        ['title' => 'Day 5 — Night Safari & Couple Leisure', 'summary' => 'World\'s first nocturnal zoo experience', 'morning' => 'Singapore Botanic Gardens — tranquil UNESCO World Heritage Site. Orchid Garden.', 'afternoon' => 'Couple spa session at a luxury Singapore spa — relaxing facial and full body massage.', 'evening' => 'Singapore Night Safari — the world\'s first nocturnal zoo, see animals in their natural night habitat.'],
        ['title' => 'Day 6 — Departure', 'summary' => 'Au revoir, the Lion City', 'morning' => 'Final breakfast. Last view of the skyline from your hotel. Souvenir shopping.', 'afternoon' => 'Transfer to Changi Airport. Enjoy the airport\'s own attractions before departure.', 'evening' => 'Fly home with Singapore skyline memories.'],
    ],
    'packages' => [
        ['name' => 'Singapore Romance', 'price' => 'From &#8377;65,000', 'nights' => '5N/6D', 'featured' => false, 'includes' => ['4-Star Hotel', 'Daily Breakfast', 'Airport Transfers', 'Gardens by the Bay', 'City Tour']],
        ['name' => 'Ultimate Singapore Honeymoon', 'price' => 'Contact Us', 'nights' => '5N/6D', 'featured' => true, 'includes' => ['Marina Bay Sands Hotel', 'Breakfast & Dinner', 'Universal Studios Tickets', 'Night Safari', 'Couple Spa', 'Sentosa Cable Car']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
