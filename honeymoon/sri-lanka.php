<?php
$dest = [
    'title' => 'Sri Lanka',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Lion Rock, tea country, and whale watching on the Emerald Isle for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=1600&q=80',
    'price' => '&#8377;48,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Sri Lanka — the Pearl of the Indian Ocean — packs an extraordinary variety of romance into one small island: the ancient rock fortress of Sigiriya rising above the jungle, the sacred Temple of the Tooth in Kandy, misty tea plantations rolling across the hill country, blue whales off Mirissa, and the perfectly preserved Dutch Galle Fort. Our Sri Lanka honeymoon takes you from ancient ruins to the beach, from mountain train journeys to whale watching on the southern coast.",
    'highlights' => [
        ['bi-geo-alt', 'Wonder', 'Sigiriya Lion Rock Fortress'],
        ['bi-cup-hot', 'Scenic', 'Tea Country Train Journey'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-water', 'Nature', 'Mirissa Whale Watching'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=800&q=80',
        'https://images.unsplash.com/photo-1540202404-a980bce4cb09?w=800&q=80',
        'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
        'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=800&q=80',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
        'https://images.unsplash.com/photo-1474044159687-1ee9f3a51722?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Colombo', 'summary' => 'Welcome to the Pearl of the Indian Ocean', 'morning' => 'Arrive at Bandaranaike International Airport. Transfer to Colombo or directly to the Cultural Triangle.', 'afternoon' => 'Colombo Fort and Pettah Market if staying overnight — colonial architecture and vibrant street life.', 'evening' => 'Welcome dinner at a Colombo rooftop restaurant — fresh seafood and Sri Lankan curry welcome feast.'],
        ['title' => 'Day 2 — Sigiriya Lion Rock', 'summary' => 'The ancient sky palace', 'morning' => 'Drive to Sigiriya. Climb the 1,200-step Lion Rock — a 5th-century palace-fortress perched on a volcanic plug.', 'afternoon' => 'Dambulla Cave Temple — five ancient caves with 150 Buddha statues painted by hand over 2,000 years.', 'evening' => 'Sunset elephant safari in Minneriya National Park — famous for the elephant gathering (hundreds of wild elephants).'],
        ['title' => 'Day 3 — Kandy & Temple of the Tooth', 'summary' => 'The sacred city of the hill country', 'morning' => 'Drive to Kandy. Sri Dalada Maligawa (Temple of the Tooth Relic) — Sri Lanka\'s most sacred Buddhist shrine.', 'afternoon' => 'Kandy Lake walk. Royal Botanical Gardens at Peradeniya — 4,000 species of tropical plants.', 'evening' => 'Traditional Kandyan dance performance — fire dancers, drums, and classical costumes.'],
        ['title' => 'Day 4 — Tea Country Train Journey', 'summary' => 'The most scenic train ride in Asia', 'morning' => 'Board the famous Kandy-Ella train — a 7-hour journey through tea estates, waterfalls, and cloud forests.', 'afternoon' => 'Arrive Ella. Nine Arches Bridge — a colonial railway viaduct surrounded by tea bushes. Little Adam\'s Peak hike.', 'evening' => 'Ella village dinner with hill country views. Fresh trout from the streams and Sri Lankan rice and curry.'],
        ['title' => 'Day 5 — Galle Fort', 'summary' => 'A Dutch colonial gem', 'morning' => 'Drive south. Galle Fort — a UNESCO World Heritage 17th-century Dutch fortification with boutique hotels, cafes, galleries.', 'afternoon' => 'Unawatuna Beach — one of Sri Lanka\'s finest beaches with a coral reef and calm bay.', 'evening' => 'Sundowner cocktails on the Galle Fort ramparts watching the Indian Ocean sunset.'],
        ['title' => 'Day 6 — Mirissa & Whale Watching', 'summary' => 'The blue whales of the Indian Ocean', 'morning' => 'Early morning whale watching boat from Mirissa harbour — spot blue whales, sperm whales, spinner dolphins.', 'afternoon' => 'Mirissa Beach — one of Sri Lanka\'s most beautiful crescent beaches. Snorkeling or lazy beach time.', 'evening' => 'Farewell beach dinner on the sands at Mirissa — fresh grilled fish, coconut king prawns, and stars above.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Goodbye, Pearl of the Indian Ocean', 'morning' => 'Transfer to Colombo airport. Spices, Ceylon tea, and batik souvenirs for the journey home.', 'afternoon' => 'Fly home with the scent of Ceylon tea and the sound of the Indian Ocean.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Sri Lanka Romance', 'price' => 'From &#8377;48,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['3-Star Hotels', 'Daily Breakfast', 'Sigiriya Entry', 'Ella Train Tickets', 'Airport Transfers']],
        ['name' => 'Ultimate Sri Lanka Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['Luxury Resorts & Tea Bungalow', 'All Meals', 'Elephant Safari', 'Whale Watching', 'Galle Fort Stay', 'Private Car']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
