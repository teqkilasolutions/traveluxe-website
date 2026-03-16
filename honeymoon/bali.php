<?php
$dest = [
    'title' => 'Bali',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Lush jungle villas, ancient temples, and Instagrammable sunsets at Uluwatu.',
    'hero_img' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1600&q=80',
    'price' => '&#8377;65,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Bali is the world's most beloved honeymoon island — and for good reason. From the emerald rice terraces of Ubud to the dramatic clifftop temples of Uluwatu, from couple spa retreats to private pool villas, Bali offers a perfect blend of romance, culture, and natural beauty. Our Bali honeymoon package is crafted for couples who want more than just a beach — they want to feel the soul of the island together.",
    'highlights' => [
        ['bi-tree', 'Stay', 'Private Jungle Pool Villa'],
        ['bi-water', 'Specials', 'Balinese Couple Spa'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-camera', 'Memories', 'Rice Terrace Photoshoot'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80',
        'https://images.unsplash.com/photo-1523050854508-d6f785a05f67?w=800&q=80',
        'https://images.unsplash.com/photo-1604328702728-c3aa0f647a9f?w=800&q=80',
        'https://images.unsplash.com/photo-1545579133-99bb5ab189bd?w=800&q=80',
        'https://images.unsplash.com/photo-1581535682-1e79f5bfcb0e?w=800&q=80',
        'https://images.unsplash.com/photo-1512852939750-1305098529bf?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Ubud', 'summary' => 'Welcome to the cultural heart of Bali', 'morning' => 'Arrive at Ngurah Rai International Airport, Bali. Greeted by your driver with flower garland welcome.', 'afternoon' => 'Scenic drive to Ubud through rice paddies. Check in to your jungle pool villa.', 'evening' => 'Romantic candlelit dinner by your private pool with traditional Balinese dance performance.'],
        ['title' => 'Day 2 — Ubud Temples & Terraces', 'summary' => 'Explore Bali\'s sacred heartland', 'morning' => 'Visit Tirta Empul Holy Water Temple (purification ritual). Explore Goa Gajah Elephant Cave.', 'afternoon' => 'Tegallalang Rice Terrace swing photo experience. Bali cooking class for two.', 'evening' => 'Sunset cocktails at a ridge-top bar overlooking the valley. Traditional Balinese massage.'],
        ['title' => 'Day 3 — Tanah Lot & West Bali', 'summary' => 'Iconic temples and black sand beaches', 'morning' => 'Drive to Tanah Lot Sea Temple — most photographed temple in Bali, on a rocky outcrop.', 'afternoon' => 'Visit Pura Taman Ayun temple gardens. Stop at Jatiluwih UNESCO rice terraces.', 'evening' => 'Dramatic sunset at Tanah Lot. Seafood dinner at a beachfront restaurant in Seminyak.'],
        ['title' => 'Day 4 — Seminyak Beach Day', 'summary' => 'Sun, surf, and beachclub luxury', 'morning' => 'Lazy morning in Seminyak — stroll the beach, brunch at a stylish café.', 'afternoon' => 'Afternoon at a beachclub (Potato Head or Ku De Ta). Sunset cocktails by the Indian Ocean.', 'evening' => 'Romantic dinner at Merah Putih — Bali\'s finest Indonesian restaurant with stunning interiors.'],
        ['title' => 'Day 5 — Uluwatu & Cliffs', 'summary' => 'Drama and romance at Bali\'s edge', 'morning' => 'Drive to Uluwatu cliffs. Visit the dramatic clifftop Uluwatu Temple (Pura Luhur Uluwatu).', 'afternoon' => 'Snorkeling or surfing lesson at Crystal Bay beach (optional). Couple spa at a clifftop resort.', 'evening' => 'Legendary Kecak Fire Dance performance at the temple at sunset. Cliff-side seafood dinner.'],
        ['title' => 'Day 6 — Nusa Islands Day Trip', 'summary' => 'Island-hop to paradise beaches', 'morning' => 'Speedboat to Nusa Penida — visit Kelingking Beach viewpoint (T-Rex cliff) and Angel\'s Billabong.', 'afternoon' => 'Snorkeling at Crystal Bay. Spot Mola-Mola sunfish (seasonal). Return to Bali by evening.', 'evening' => 'Farewell private dinner with flower petals, candles, and personalized menu at your villa.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Carrying Bali\'s magic home', 'morning' => 'Final Balinese breakfast. Last dip in your private pool. Pack up and check out.', 'afternoon' => 'Transfer to Ngurah Rai International Airport.', 'evening' => 'Fly home with a heart full of Bali memories.'],
    ],
    'packages' => [
        ['name' => 'Bali Romance', 'price' => 'From &#8377;65,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['3-Star Pool Villa', 'Daily Breakfast', 'Airport Transfers', 'Tanah Lot Sunset Tour', 'Welcome Decor']],
        ['name' => 'Ultimate Bali Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['Luxury Jungle Villa', 'Breakfast & Dinner', 'Private Car & Driver', 'Couple Spa', 'Nusa Penida Trip', 'Photoshoot at Rice Terraces']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
