<?php
$dest = [
    'title' => 'Vietnam',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Halong Bay at dawn, lantern-lit Hoi An at night — pure romance.',
    'hero_img' => 'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=1600&q=80',
    'price' => '&#8377;45,000',
    'duration' => '7N/8D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Vietnam is Southeast Asia's most underrated honeymoon destination — a country that moves at the pace of love. Cruise through the mystical limestone karsts of Halong Bay on a private junk boat, walk hand-in-hand through the lantern-lit streets of ancient Hoi An, and unwind on the white sand beaches of Da Nang. Our Vietnam honeymoon package reveals this extraordinary country at its most romantic.",
    'highlights' => [
        ['bi-water', 'Cruise', 'Halong Bay Private Junk Boat'],
        ['bi-lamp', 'Culture', 'Hoi An Lantern Festival'],
        ['bi-clock', 'Duration', '7N/8D'],
        ['bi-camera', 'Memories', 'Lantern Float Photoshoot'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=800&q=80',
        'https://images.unsplash.com/photo-1526481280693-3bfa7568e0f3?w=800&q=80',
        'https://images.unsplash.com/photo-1557750255-c76072a7aad1?w=800&q=80',
        'https://images.unsplash.com/photo-1518998053901-5348d3961a04?w=800&q=80',
        'https://images.unsplash.com/photo-1556750041-ee35e3a1e9d7?w=800&q=80',
        'https://images.unsplash.com/photo-1540611025311-01df3cef54b5?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Hanoi', 'summary' => 'The ancient capital welcomes you', 'morning' => 'Arrive at Noi Bai International Airport, Hanoi. Hotel check-in in the Old Quarter.', 'afternoon' => 'Explore Hoan Kiem Lake and Ngoc Son Temple (Jade Island Temple). Stroll the 36 Old Quarter streets.', 'evening' => 'Romantic dinner at a rooftop restaurant overlooking Hoan Kiem Lake.'],
        ['title' => 'Day 2 — Halong Bay Cruise Day 1', 'summary' => 'Emerald waters and limestone karsts', 'morning' => 'Drive to Ha Long Bay (3.5 hours). Board your private junk boat. Sail into the bay with 1,969 limestone islands.', 'afternoon' => 'Kayak through hidden caves and lagoons. Visit a floating fishing village.', 'evening' => 'Sunset cocktails on the top deck. Fresh seafood dinner onboard. Sleep aboard the boat.'],
        ['title' => 'Day 3 — Halong Bay & Back to Hanoi', 'summary' => 'Morning mist over the bay', 'morning' => 'Wake up to mist over the karsts. Tai Chi on deck. Cooking demonstration onboard.', 'afternoon' => 'Return to harbour. Drive back to Hanoi.', 'evening' => 'Water Puppet Theatre show. Vietnamese street food tour in the Old Quarter.'],
        ['title' => 'Day 4 — Fly to Da Nang / Hoi An', 'summary' => 'Ancient Town by the sea', 'morning' => 'Fly from Hanoi to Da Nang. Transfer to charming Hoi An Ancient Town.', 'afternoon' => 'Wander through UNESCO-listed Hoi An — Japanese Covered Bridge, old merchant houses, tailor shops.', 'evening' => 'Lantern release ceremony on the Thu Bon River. Candlelit dinner in Hoi An.'],
        ['title' => 'Day 5 — Da Nang Beach & Ba Na Hills', 'summary' => 'Golden Bridge and white sand beaches', 'morning' => 'Ba Na Hills cable car to the famous Golden Bridge (held by giant stone hands, 1,400m up).', 'afternoon' => 'Return to Da Nang. My Khe Beach — one of Asia\'s finest stretches of white sand.', 'evening' => 'Dinner at a beachfront restaurant. Couple massage at a Da Nang resort spa.'],
        ['title' => 'Day 6 — My Son Sanctuary', 'summary' => 'Ancient Cham temple ruins in the jungle', 'morning' => 'Day trip to My Son Sanctuary — dramatic Hindu temple ruins hidden in a jungle valley.', 'afternoon' => 'Return to Hoi An. Cooking class — learn to make Vietnamese spring rolls and pho together.', 'evening' => 'Farewell dinner at one of Hoi An\'s celebrated restaurants with river view.'],
        ['title' => 'Day 7 — Ho Chi Minh City', 'summary' => 'The electric southern city', 'morning' => 'Fly from Da Nang to Ho Chi Minh City. Check into hotel. Notre-Dame Cathedral and Central Post Office.', 'afternoon' => 'Cu Chi Tunnels — fascinating network of Viet Cong tunnels. Ben Thanh Market.', 'evening' => 'Saigon Skydeck (Bitexco Tower) sunset views. Dinner in Bui Vien Street.'],
        ['title' => 'Day 8 — Departure', 'summary' => 'Au revoir, beautiful Vietnam', 'morning' => 'Final Vietnamese breakfast (pho and banh mi). Transfer to Tan Son Nhat Airport.', 'afternoon' => 'Fly home with Vietnam in your hearts.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Vietnam Romance', 'price' => 'From &#8377;45,000', 'nights' => '7N/8D', 'featured' => false, 'includes' => ['3-Star Hotels', 'Daily Breakfast', 'Airport Transfers', 'Halong Bay Cruise (Shared)', 'Domestic Flights']],
        ['name' => 'Ultimate Vietnam Honeymoon', 'price' => 'Contact Us', 'nights' => '7N/8D', 'featured' => true, 'includes' => ['Boutique Hotels', 'Breakfast & Dinner', 'Private Junk Boat (Halong)', 'Private Car', 'Cooking Class', 'Lantern Float Experience']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
