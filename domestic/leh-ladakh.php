<?php
$dest = [
    'title' => 'Leh-Ladakh',
    'subtitle' => 'Land of High Passes',
    'tagline' => 'Barren beauty, monasteries and crystal lakes.',
    'hero_img' => 'https://images.unsplash.com/photo-1589793907316-f94025b46850?w=1600&q=80',
    'price' => '₹22,000',
    'duration' => '7N/8D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'Ladakh is an unparalleled region of rugged mountains, high-altitude deserts, and deep-rooted Buddhist culture.

From the stunningly blue waters of Pangong Tso to the dramatic landscapes of Nubra Valley driven over the Khardung La pass, Ladakh is the ultimate road trip and adventure destination.',
    'highlights' => json_decode('[["bi-triangle-fill", "Main Attraction", "Pangong Lake"], ["bi-bicycle", "Activity", "Himalayan Road Trip"], ["bi-brightness-high", "Climate", "High Altitude Desert"], ["bi-calendar3", "Best Time", "May \u2013 Sep"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1589793907316-f94025b46850?w=800&q=80", "https://images.unsplash.com/photo-1605378278065-27a3d906e579?w=800&q=80", "https://images.unsplash.com/photo-1594002636257-2eec308eabec?w=800&q=80", "https://images.unsplash.com/photo-1598289417088-bf29c9c3dcbd?w=800&q=80", "https://images.unsplash.com/photo-1563276686-2ed5fdaf9f7e?w=800&q=80", "https://images.unsplash.com/photo-1627993072551-ceb5c3258c42?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Leh", "summary": "Acclimatization day", "morning": "Arrive at Leh airport. Transfer to hotel.", "afternoon": "Strictly rest all day to acclimatize to high altitude (11,500 ft).", "evening": "Short walk to Leh Market."}, {"title": "Leh Local Sightseeing", "summary": "Monasteries & Palaces", "morning": "Visit Shanti Stupa and Leh Palace.", "afternoon": "Explore Spituk Monastery and Pathar Sahib Gurudwara.", "evening": "Witness sunset at Magnetic Hill and Sangam (confluence)."}, {"title": "Nubra Valley via Khardung La", "summary": "The highest motorable road", "morning": "Drive to Nubra Valley via Khardung La (18,380 ft).", "afternoon": "Arrive in Hunder. Check into your desert camp.", "evening": "Enjoy a ride on the double-humped Bactrian camels at sand dunes."}, {"title": "Turtuk Village", "summary": "The last northern village", "morning": "Day trip to Turtuk, a beautiful border village.", "afternoon": "Explore the apricot orchards and local Balti culture.", "evening": "Return to Nubra camp."}, {"title": "Pangong Tso", "summary": "Lake of changing colors", "morning": "Drive to Pangong Lake via the scenic Shyok river route.", "afternoon": "Check into lakeside camps. Marvel at the blue waters.", "evening": "Stargazing at the Milky Way above the lake."}, {"title": "Return to Leh through Chang La", "summary": "Another high pass", "morning": "Witness a magical sunrise over Pangong Tso.", "afternoon": "Drive back to Leh via Chang La pass.", "evening": "Visit Hemis or Thiksey Monastery on the way. Rest in Leh."}, {"title": "Departure", "summary": "Julley!", "morning": "Early breakfast.", "afternoon": "Transfer to Kushok Bakula Rimpochee Airport.", "evening": "Flight home with stories of adventure."}]', true),
    'packages' => json_decode('[{"name": "Ladakh Explorer", "price": "\u20b922,000", "nights": "7 Nights", "featured": false, "includes": ["Standard Camps & Hotel", "All Meals", "Tempo Traveller/Innova"]}, {"name": "Ladakh Premium SUV Tour", "price": "\u20b935,000", "nights": "7 Nights", "featured": true, "includes": ["Premium Camps", "All Meals", "Private 4x4 SUV", "Oxygen Cylinder"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>