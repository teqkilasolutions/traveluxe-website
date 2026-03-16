<?php
$dest = [
    'title' => 'Maldives',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Private overwater villas, endless turquoise lagoons, and sunsets made for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=1600&q=80',
    'price' => '&#8377;90,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Begin your forever in the Maldives, where crystal-clear lagoons and overwater bungalows set the scene for a honeymoon straight out of a dream. Our curated Maldives honeymoon package wraps you in pure luxury — private beach dinners, couple spa sessions, dolphin-watching at dusk, and mornings waking up to the sound of the Indian Ocean beneath your feet. Every detail is handled so all you need to do is fall deeper in love.",
    'highlights' => [
        ['bi-water', 'Stay', 'Overwater Bungalow'],
        ['bi-cup-straw', 'Specials', 'Private Beach Dinner'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-camera', 'Memories', 'Underwater Photoshoot'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80',
        'https://images.unsplash.com/photo-1540202404-a980bce4cb09?w=800&q=80',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
        'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80',
        'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&q=80',
        'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival & Welcome', 'summary' => 'Seaplane transfer to your private resort', 'morning' => 'Arrive at Male International Airport. Our representative meets you at arrivals.', 'afternoon' => 'Scenic seaplane transfer to your resort. Check in to your overwater villa with champagne welcome.', 'evening' => 'Romantic sunset dinner on your private deck over the lagoon.'],
        ['title' => 'Day 2 — Ocean & Snorkeling', 'summary' => 'Explore the vibrant coral reefs', 'morning' => 'Breakfast in bed delivered to your villa. Morning snorkeling in the house reef with colourful fish and corals.', 'afternoon' => 'Glass-bottom boat tour over the reef. Couple massage at the overwater spa.', 'evening' => 'Beachside barbecue dinner under the stars with live acoustic music.'],
        ['title' => 'Day 3 — Island Hopping', 'summary' => 'Discover local Maldivian life', 'morning' => 'Speedboat excursion to a local fishing island — explore the village, try Maldivian tea and short-eats.', 'afternoon' => 'Visit a sandbank for a private picnic lunch with just the two of you and the ocean.', 'evening' => 'Dolphin cruise at sunset — watch pods of spinner dolphins leap alongside the boat.'],
        ['title' => 'Day 4 — Water Sports Day', 'summary' => 'Adventure on the turquoise waters', 'morning' => 'Jet skiing, kayaking, and paddleboarding along the lagoon. Windsurfing lesson for beginners.', 'afternoon' => 'Relax by the infinity pool with cocktails. Rejuvenating couple facial at the spa.', 'evening' => 'Private underwater restaurant dinner — dine surrounded by the ocean.'],
        ['title' => 'Day 5 — Diving & Discovery', 'summary' => 'Discover the deep blue', 'morning' => 'Introductory scuba diving session for non-divers — explore the magical underwater world safely.', 'afternoon' => 'Catamaran sailing picnic lunch on a deserted lagoon.', 'evening' => 'Bioluminescent beach walk — watch the glowing plankton light up the shoreline at night.'],
        ['title' => 'Day 6 — Spa & Leisure', 'summary' => 'Pure relaxation before farewell', 'morning' => 'Full-body Balinese couple massage followed by a Jacuzzi soak in your villa.', 'afternoon' => 'Stroll the beach, collect shells, laze in your hammock over the water.', 'evening' => 'Farewell candlelit dinner on the beach with a personal butler, personalised menu.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Journey home with memories for a lifetime', 'morning' => 'Final breakfast at the resort. Check out and relax at the lounge.', 'afternoon' => 'Seaplane or speedboat back to Male International Airport.', 'evening' => 'Depart with the Maldives forever in your heart.'],
    ],
    'packages' => [
        ['name' => 'Maldives Romance', 'price' => 'From &#8377;90,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['4-Star Resort', 'Daily Breakfast', 'Seaplane Transfers', 'Special Room Decor', 'Welcome Cake']],
        ['name' => 'Ultimate Maldives Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['5-Star Overwater Villa', 'All Meals', 'Private Candlelight Dinner', 'Couples Spa', 'Dolphin Cruise', 'Photoshoot Session']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
