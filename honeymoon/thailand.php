<?php
$dest = [
    'title' => 'Thailand',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Emerald islands, golden temples, and the most romantic beaches in Asia.',
    'hero_img' => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=1600&q=80',
    'price' => '&#8377;55,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Thailand is a honeymooner's paradise — from the glittering temple spires of Bangkok to the pristine white sand beaches of Phuket and the limestone karsts of Krabi. Our Thailand honeymoon package takes you through the best of both worlds — cultural richness and island bliss, wrapped in legendary warmth and hospitality. Enjoy beachside massages, longtail boat adventures, floating market breakfasts, and private villa stays.",
    'highlights' => [
        ['bi-tsunami', 'Beach', 'Phi Phi Islands Cruise'],
        ['bi-flower1', 'Culture', 'Temple Blessing for Couples'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-camera', 'Memories', 'Karst Viewpoint Shoot'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=800&q=80',
        'https://images.unsplash.com/photo-1506665215-7ec39a64f57a?w=800&q=80',
        'https://images.unsplash.com/photo-1528181304800-259b08848526?w=800&q=80',
        'https://images.unsplash.com/photo-1563492065-d4405b0f14ab?w=800&q=80',
        'https://images.unsplash.com/photo-1540946485063-a40da27545f8?w=800&q=80',
        'https://images.unsplash.com/photo-1504214208698-ea1916a2195a?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Bangkok', 'summary' => 'The Golden City welcomes you', 'morning' => 'Arrive at Suvarnabhumi International Airport. Hotel check-in with welcome fruit and rose petals.', 'afternoon' => 'Rest and freshen up. Evening tuk-tuk ride through Bangkok\'s old city streets.', 'evening' => 'Rooftop dinner at a sky bar overlooking the glittering Bangkok skyline.'],
        ['title' => 'Day 2 — Temples & Floating Market', 'summary' => 'Culture and colour in the capital', 'morning' => 'Visit Wat Phra Kaew (Temple of the Emerald Buddha) and the Grand Palace complex.', 'afternoon' => 'Damnoen Saduak Floating Market — navigate canals by boat and sample fresh tropical fruits.', 'evening' => 'Chao Phraya dinner cruise past illuminated temples.'],
        ['title' => 'Day 3 — Fly to Phuket', 'summary' => 'Island life begins', 'morning' => 'Domestic flight to Phuket. Check in to your beachfront resort.', 'afternoon' => 'Relax by the pool or stroll Kata or Patong Beach.', 'evening' => 'Sunset cocktails on the beach. Authentic Thai seafood dinner.'],
        ['title' => 'Day 4 — Phi Phi Islands', 'summary' => 'The most beautiful bay in Thailand', 'morning' => 'Full-day speedboat to Phi Phi Islands — snorkel at coral gardens, swim in turquoise waters.', 'afternoon' => 'Visit Maya Bay, Monkey Bay, and Viking Cave. Lunch on the boat.', 'evening' => 'Return to Phuket. Couple massage at a Thai spa.'],
        ['title' => 'Day 5 — Phang Nga Bay', 'summary' => 'Limestone karsts and James Bond Island', 'morning' => 'Long-tail boat through Phang Nga Bay — massive limestone pillars rising from the sea.', 'afternoon' => 'Visit James Bond Island. Kayak through sea caves and mangrove tunnels.', 'evening' => 'Romantic beachside dinner with live Thai music.'],
        ['title' => 'Day 6 — Railay Beach', 'summary' => 'The beach only reachable by boat', 'morning' => 'Boat to Railay Beach — one of Thailand\'s most stunning spots, accessible only by sea.', 'afternoon' => 'Snorkeling at Phra Nang Cave beach. Optional cliff jumping or couples yoga.', 'evening' => 'Farewell sunset dinner at the resort\'s beachfront restaurant.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Goodbye, land of smiles', 'morning' => 'Final Thai breakfast. Check out and transfer to Phuket International Airport.', 'afternoon' => 'Fly home via Bangkok.', 'evening' => 'Journey home carrying the beauty of Thailand.'],
    ],
    'packages' => [
        ['name' => 'Thailand Romance', 'price' => 'From &#8377;55,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['3-Star Beachfront Hotel', 'Daily Breakfast', 'Airport Transfers', 'Bangkok City Tour', 'Phi Phi Day Trip']],
        ['name' => 'Ultimate Thailand Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['Luxury Pool Villa', 'All Meals', 'Private Longtail Boat', 'Thai Couple Spa', 'Phang Nga Bay Kayak', 'Rooftop Bangkok Dinner']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
