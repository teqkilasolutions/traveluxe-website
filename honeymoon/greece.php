<?php
$dest = [
    'title' => 'Greece',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Santorini sunsets, Aegean seas, and whitewashed villages made for romance.',
    'hero_img' => 'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=1600&q=80',
    'price' => '&#8377;1,10,000',
    'duration' => '7N/8D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Greece is mythology and romance poured into one — the ancient Acropolis rising over Athens, the dazzling party energy of Mykonos, and the incomparable beauty of Santorini, where blue-domed churches cling to volcanic cliffs above an indigo sea. Our Greece honeymoon takes you from the Parthenon to the most famous sunset on earth at Oia, from Aegean sailing to volcanic hot springs and wine on the caldera rim. Greece will make you feel like gods.",
    'highlights' => [
        ['bi-building', 'Ancient', 'Acropolis & Parthenon Athens'],
        ['bi-sunset', 'Romantic', 'Santorini Oia Sunset'],
        ['bi-clock', 'Duration', '7N/8D'],
        ['bi-water', 'Island', 'Aegean Sailing & Hot Springs'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=800&q=80',
        'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=800&q=80',
        'https://images.unsplash.com/photo-1533105079780-92b9be482077?w=800&q=80',
        'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800&q=80',
        'https://images.unsplash.com/photo-1539635278303-d4002c07eae3?w=800&q=80',
        'https://images.unsplash.com/photo-1601581875309-fafbf2d3ed3a?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Athens', 'summary' => 'The cradle of civilization', 'morning' => 'Arrive at Athens International Airport. Transfer to your boutique hotel in Plaka, the old town.', 'afternoon' => 'Wander through Plaka — the charming neighbourhood beneath the Acropolis. Greek coffee in a taverna.', 'evening' => 'Rooftop dinner with Acropolis views — moussaka, tzatziki, and a carafe of local wine under the stars.'],
        ['title' => 'Day 2 — Acropolis & Athens', 'summary' => 'Walking among the ancients', 'morning' => 'Acropolis — the Parthenon, the Erechtheion, the Temple of Athena Nike. The most iconic ancient site on earth.', 'afternoon' => 'Acropolis Museum. Monastiraki flea market. Constitution Square and the Evzones guards.', 'evening' => 'Farewell Athens dinner in a rooftop restaurant. Ferry or flight to Mykonos.'],
        ['title' => 'Day 3 — Mykonos', 'summary' => 'The island of the winds', 'morning' => 'Arrive Mykonos. Check in to your boutique hotel. Explore Mykonos Town — Little Venice, windmills.', 'afternoon' => 'Paradise Beach or Super Paradise Beach — swim in the crystal-clear Aegean.', 'evening' => 'Sunset cocktails at a Little Venice waterfront bar. Seafood dinner in the narrow alleys.'],
        ['title' => 'Day 4 — Delos Sacred Island', 'summary' => 'The mythological island', 'morning' => 'Ferry to Delos — the tiny uninhabited island that was the birthplace of Apollo and Artemis. Ancient ruins, no residents.', 'afternoon' => 'Return to Mykonos. Luxury beach club afternoon on the sand.', 'evening' => 'Final Mykonos night — private dinner by the sea.'],
        ['title' => 'Day 5 — Santorini Arrival', 'summary' => 'The most beautiful island in the world', 'morning' => 'Ferry to Santorini. First glimpse of the caldera — the white villages on black volcanic cliffs.', 'afternoon' => 'Check in to your cave hotel in Oia or Fira. Explore the main town.', 'evening' => 'Oia sunset — the most famous sunset on earth. Find your spot on the castle ramparts. Dinner after.'],
        ['title' => 'Day 6 — Santorini Full Day', 'summary' => 'Caldera, hot springs, and wine', 'morning' => 'Sailing trip around the caldera — visit the volcanic hot springs, swim in warm thermal water, Red Beach.', 'afternoon' => 'Akrotiri — the Minoan city preserved under volcanic ash (the real Pompeii of Greece).', 'evening' => 'Wine tasting at a Santorini winery — Assyrtiko wine on the caldera rim as the sun goes down.'],
        ['title' => 'Day 7 — Leisure & Couple Time', 'summary' => 'Your perfect Santorini day', 'morning' => 'Sleep in. Breakfast delivered to your cave terrace overlooking the caldera.', 'afternoon' => 'Spa for two. Wander Oia village — blue domes, bougainvillea, whitewashed steps.', 'evening' => 'Private sunset dinner on your hotel terrace with champagne and personalised menu.'],
        ['title' => 'Day 8 — Departure', 'summary' => 'Goodbye, beautiful Greece', 'morning' => 'Final Santorini morning — coffee on the caldera. Transfer to Santorini Airport.', 'afternoon' => 'Fly home via Athens.', 'evening' => 'Onward journey with Aegean blue in your eyes forever.'],
    ],
    'packages' => [
        ['name' => 'Greece Romance', 'price' => 'From &#8377;1,10,000', 'nights' => '7N/8D', 'featured' => false, 'includes' => ['Athens Boutique Hotel', 'Mykonos Hotel', 'Santorini Cave Hotel', 'Daily Breakfast', 'Ferry Transfers']],
        ['name' => 'Ultimate Greece Honeymoon', 'price' => 'Contact Us', 'nights' => '7N/8D', 'featured' => true, 'includes' => ['Caldera-View Cave Suite', 'Breakfast & Dinner', 'Delos Island Tour', 'Caldera Sailing', 'Santorini Wine Tasting', 'Couple Spa']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
