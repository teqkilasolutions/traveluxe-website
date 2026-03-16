<?php
$dest = [
    'title' => 'Armenia',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Ancient monasteries, volcanic lakes, and the world\'s longest aerial tramway for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1605106702734-205df224ecce?w=1600&q=80',
    'price' => '&#8377;58,000',
    'duration' => '5N/6D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Armenia is the world's oldest Christian country and one of its most hidden romantic gems — where 1,700-year-old monasteries cling to canyon walls, where the Khor Virap monastery stands beneath the shadow of biblical Mount Ararat, where the Wings of Tatev cable car sweeps you over a gorge for 5.7 kilometres. Yerevan — the Pink City — buzzes with a lively cafe culture, brandy bars, and modern art. Armenia is for couples who want something different, something ancient, something unforgettable.",
    'highlights' => [
        ['bi-building', 'Ancient', 'Khor Virap with Mount Ararat View'],
        ['bi-geo-alt', 'Wonder', 'Wings of Tatev Cable Car'],
        ['bi-clock', 'Duration', '5N/6D'],
        ['bi-water', 'Nature', 'Lake Sevan — Jewel of the Caucasus'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1605106702734-205df224ecce?w=800&q=80',
        'https://images.unsplash.com/photo-1601196297891-30d6a6494c9b?w=800&q=80',
        'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&q=80',
        'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=800&q=80',
        'https://images.unsplash.com/photo-1542396601-dca920ea2807?w=800&q=80',
        'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Yerevan', 'summary' => 'The Pink City of the Caucasus', 'morning' => 'Arrive at Zvartnots International Airport. Transfer to your hotel in central Yerevan.', 'afternoon' => 'Republic Square — the heart of Yerevan. The famous singing fountains show at dusk. Armenian Brandy Museum.', 'evening' => 'Welcome dinner at a Yerevan rooftop restaurant — khorovats (Armenian BBQ), dolma, and Ararat brandy.'],
        ['title' => 'Day 2 — Khor Virap & Noravank', 'summary' => 'Monasteries and volcanic peaks', 'morning' => 'Khor Virap monastery — built over the pit where Gregory the Illuminator was imprisoned. Majestic views of Mount Ararat.', 'afternoon' => 'Noravank canyon — a dramatic red-rock gorge with a 13th-century monastery carved into the cliff face.', 'evening' => 'Wine tasting in the Areni wine village — Armenia has 6,000 years of winemaking history.'],
        ['title' => 'Day 3 — Tatev & the Cable Car', 'summary' => 'The wings of Tatev', 'morning' => 'Drive to Syunik. Board the Wings of Tatev — the world\'s longest non-stop double track cable car (5.7 km).', 'afternoon' => 'Tatev Monastery — perched on a basalt plateau above a dramatic gorge. 9th-century masterpiece.', 'evening' => 'Return via the gorge road. Dinner in a family guesthouse — slow-cooked Armenian lamb and fresh lavash bread.'],
        ['title' => 'Day 4 — Lake Sevan', 'summary' => 'The jewel of the Caucasus', 'morning' => 'Drive to Lake Sevan — one of the largest freshwater high-altitude lakes in the world, electric blue water.', 'afternoon' => 'Sevanavank monastery on the peninsula above the lake. Boat trip on the lake.', 'evening' => 'Fresh crayfish and trout dinner on the lake shore. Return to Yerevan.'],
        ['title' => 'Day 5 — Geghard & Garni', 'summary' => 'Pagan temple meets medieval monastery', 'morning' => 'Garni Temple — the only surviving Greco-Roman colonnaded building in the post-Soviet world. Dramatic gorge setting.', 'afternoon' => 'Geghard Monastery — partly carved into a cliff face, UNESCO World Heritage. Ancient choral music echoes inside.', 'evening' => 'Final Yerevan evening — Cascade complex, modern art, and a last Armenian brandy toast to your honeymoon.'],
        ['title' => 'Day 6 — Departure', 'summary' => 'Goodbye, ancient Armenia', 'morning' => 'Final Yerevan morning. Vernissage open-air market for Armenian souvenirs — carpets, pomegranate wine, apricot jam.', 'afternoon' => 'Transfer to airport. Fly home with Mount Ararat in your hearts.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Armenia Romance', 'price' => 'From &#8377;58,000', 'nights' => '5N/6D', 'featured' => false, 'includes' => ['4-Star Yerevan Hotel', 'Daily Breakfast', 'Khor Virap Tour', 'Lake Sevan Visit', 'Airport Transfers']],
        ['name' => 'Ultimate Armenia Honeymoon', 'price' => 'Contact Us', 'nights' => '5N/6D', 'featured' => true, 'includes' => ['Boutique Yerevan Hotel', 'All Meals', 'Tatev Cable Car', 'Areni Wine Tasting', 'Geghard & Garni Tour', 'Private Car']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
