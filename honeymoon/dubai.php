<?php
$dest = [
    'title' => 'Dubai',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Luxury without limits — skyscrapers, deserts, and gold-dusted romance.',
    'hero_img' => 'https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80',
    'price' => '&#8377;75,000',
    'duration' => '5N/6D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Dubai is where extravagance meets romance — towering above the desert in glass and steel, yet offering golden dunes and star-lit nights just minutes away. Our Dubai honeymoon package blends iconic sights like the Burj Khalifa and Dubai Frame with unforgettable desert safari evenings, yacht dinner cruises, and luxurious spa retreats. This is honeymoon on the grandest scale.",
    'highlights' => [
        ['bi-building', 'Icon', 'Burj Khalifa Sky Deck'],
        ['bi-stars', 'Adventure', 'Desert Safari & BBQ Dinner'],
        ['bi-clock', 'Duration', '5N/6D'],
        ['bi-gem', 'Shopping', 'Gold Souk & Dubai Mall'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1518684079-3c830dcef090?w=800&q=80',
        'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
        'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?w=800&q=80',
        'https://images.unsplash.com/photo-1547424930-85a64c55e5b2?w=800&q=80',
        'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=800&q=80',
        'https://images.unsplash.com/photo-1496568816309-dd6af5015f0a?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Dubai', 'summary' => 'Welcome to the City of Gold', 'morning' => 'Arrive at Dubai International Airport. Luxury car transfer to your 5-star hotel.', 'afternoon' => 'Freshen up and explore Downtown Dubai — walk along The Dubai Fountain.', 'evening' => 'Dinner at a rooftop restaurant with a view of the Burj Khalifa. Evening stroll along the Dubai Canal.'],
        ['title' => 'Day 2 — Iconic Dubai', 'summary' => 'Burj Khalifa & city highlights', 'morning' => 'Visit Burj Khalifa\'s At the Top Sky observation deck — panoramic views over the desert and sea.', 'afternoon' => 'Dubai Mall — the world\'s largest shopping mall. Dubai Aquarium & Underwater Zoo visit.', 'evening' => 'Dubai Fountain show at sunset. Dinner at Atmosphere, 122 floors above the city.'],
        ['title' => 'Day 3 — Old Dubai & Gold Souk', 'summary' => 'The historic soul of the city', 'morning' => 'Abra (traditional boat) ride across Dubai Creek. Explore Deira Spice Souk and Gold Souk.', 'afternoon' => 'Visit Al Fahidi Historical District (oldest neighbourhood). Tour Dubai Museum.', 'evening' => 'Dhow cruise dinner on Dubai Creek — traditional boat, live entertainment, and Arabian food buffet.'],
        ['title' => 'Day 4 — Desert Safari', 'summary' => 'Golden dunes and Bedouin magic', 'morning' => 'Morning at leisure — enjoy your hotel pool and spa. Optional Palm Jumeirah walk.', 'afternoon' => 'Desert Safari: dune bashing, sandboarding, camel ride in the golden Arabian dunes.', 'evening' => 'Bedouin camp — henna, shisha, belly dance performance, BBQ dinner under the stars.'],
        ['title' => 'Day 5 — Luxury & Leisure', 'summary' => 'Yas Island or beach day', 'morning' => 'Option A: JBR Beach morning. Option B: Aquaventure Waterpark at Atlantis (self-pay).', 'afternoon' => 'Couple\'s luxury spa session at your hotel — scrub, wrap, and massage.', 'evening' => 'Yacht dinner cruise along Dubai Marina — skyline, sea, and stars.'],
        ['title' => 'Day 6 — Departure', 'summary' => 'Farewell from the City of Gold', 'morning' => 'Final breakfast. Souvenir shopping at Dubai Duty Free.', 'afternoon' => 'Transfer to Dubai International Airport. Depart with golden memories.', 'evening' => 'Onward journey home.'],
    ],
    'packages' => [
        ['name' => 'Dubai Romance', 'price' => 'From &#8377;75,000', 'nights' => '5N/6D', 'featured' => false, 'includes' => ['4-Star Hotel', 'Daily Breakfast', 'Airport Transfers', 'Desert Safari', 'Dubai City Tour']],
        ['name' => 'Ultimate Dubai Honeymoon', 'price' => 'Contact Us', 'nights' => '5N/6D', 'featured' => true, 'includes' => ['5-Star Luxury Hotel', 'All Meals', 'Burj Khalifa Visit', 'Yacht Dinner Cruise', 'Couple Spa', 'Dhow Cruise Dinner']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
