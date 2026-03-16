<?php
$dest = [
    'title' => 'Azerbaijan',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Flame Towers glowing over Baku, ancient silk roads, and the land of fire for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1580675292855-2d4516b46f2b?w=1600&q=80',
    'price' => '&#8377;65,000',
    'duration' => '5N/6D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Azerbaijan — the Land of Fire — is one of the most surprising and romantic honeymoon destinations in the world. A country where ancient Silk Road caravanserais stand beside ultra-modern skyscrapers, where flames burst from the earth at Yanar Dag, where the medieval Old City of Baku is a UNESCO World Heritage labyrinth of mystery, and where the mountains of the Caucasus provide a breathtaking backdrop. Our Azerbaijan honeymoon takes you from the iconic Flame Towers to the eternal fire mountain, from the Palace of the Shirvanshahs to the peaceful Caspian promenade.",
    'highlights' => [
        ['bi-fire', 'Wonder', 'Yanar Dag Eternal Fire Mountain'],
        ['bi-building', 'Heritage', 'Baku Old City — UNESCO Site'],
        ['bi-clock', 'Duration', '5N/6D'],
        ['bi-geo', 'Modern', 'Flame Towers & Heydar Aliyev Centre'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1580675292855-2d4516b46f2b?w=800&q=80',
        'https://images.unsplash.com/photo-1601922046810-c4a6c7b5a8cb?w=800&q=80',
        'https://images.unsplash.com/photo-1562774053-701939374585?w=800&q=80',
        'https://images.unsplash.com/photo-1565689157206-0fddef7589a2?w=800&q=80',
        'https://images.unsplash.com/photo-1508193638397-1c4234db14d8?w=800&q=80',
        'https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Baku', 'summary' => 'Welcome to the City of Winds', 'morning' => 'Arrive at Heydar Aliyev International Airport. Transfer to your hotel on the Baku Boulevard.', 'afternoon' => 'First walk along the Caspian promenade (Bulvar) — the beautiful seaside park stretching for miles.', 'evening' => 'Welcome dinner at a rooftop restaurant with Flame Towers view — traditional Azerbaijani cuisine: plov, dolma, pomegranate.'],
        ['title' => 'Day 2 — Baku Old City & Modern Icons', 'summary' => 'Ancient meets ultramodern', 'morning' => 'Old City (Icheri Sheher) — UNESCO World Heritage Site. Maiden Tower, Palace of the Shirvanshahs, caravanserais.', 'afternoon' => 'Heydar Aliyev Cultural Centre — the extraordinary Zaha Hadid-designed white building. Contemporary art inside.', 'evening' => 'Sunset at the Flame Towers viewpoint. Dinner in the Old City at a traditional restaurant.'],
        ['title' => 'Day 3 — Yanar Dag & Gobustan', 'summary' => 'Fire and ancient rock art', 'morning' => 'Gobustan National Park — 6,000-year-old petroglyphs (rock carvings) and mud volcanoes. A prehistoric world.', 'afternoon' => 'Ateshgah Fire Temple — where Zoroastrian pilgrims worshipped natural gas flames for centuries.', 'evening' => 'Yanar Dag — the hillside that burns permanently with natural gas. Visit at dusk for magical effect.'],
        ['title' => 'Day 4 — Sheki Day Trip', 'summary' => 'The most beautiful town in Azerbaijan', 'morning' => 'Drive to Sheki (or fly) — the Silk Road town in the Caucasus foothills. Check in to a caravanserai hotel.', 'afternoon' => 'Sheki Khan Palace — extraordinary stained-glass murals. Old bazaar. Walnut and saffron sweets.', 'evening' => 'Dinner in Sheki — lamb dishes, fresh bread, and Azerbaijani tea ceremony.'],
        ['title' => 'Day 5 — Return to Baku & Leisure', 'summary' => 'Final Baku day', 'morning' => 'Return to Baku. Nizami Street shopping — the Champs-Elysees of Baku for luxury and local crafts.', 'afternoon' => 'Baku Museum of Modern Art or Carpet Museum (world-famous collection of Azerbaijani carpets).', 'evening' => 'Farewell dinner on the Caspian seafront with fresh sturgeon and caviar.'],
        ['title' => 'Day 6 — Departure', 'summary' => 'Goodbye, Land of Fire', 'morning' => 'Final Baku morning. Last Caspian promenade walk. Transfer to airport.', 'afternoon' => 'Fly home with the flame of Azerbaijan burning in your memory.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Azerbaijan Romance', 'price' => 'From &#8377;65,000', 'nights' => '5N/6D', 'featured' => false, 'includes' => ['4-Star Baku Hotel', 'Daily Breakfast', 'Gobustan Tour', 'Yanar Dag Visit', 'Airport Transfers']],
        ['name' => 'Ultimate Azerbaijan Honeymoon', 'price' => 'Contact Us', 'nights' => '5N/6D', 'featured' => true, 'includes' => ['Boutique Old City Hotel', 'All Meals', 'Sheki Day Trip', 'Caravanserai Stay', 'Caviar Dinner', 'Private Car Throughout']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
