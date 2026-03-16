<?php
$dest = [
    'title' => 'Switzerland',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Snow-capped peaks, mirror-still lakes, and fairy-tale villages for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=1600&q=80',
    'price' => '&#8377;1,50,000',
    'duration' => '7N/8D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Switzerland is the ultimate honeymoon destination for couples who dream of alpine meadows, chocolate-box villages, and the world's most spectacular mountain railways. From the Jungfraujoch — the Top of Europe — to a boat cruise on Lake Lucerne, from cosy Interlaken to dramatic Zermatt beneath the Matterhorn, our Switzerland honeymoon package crafts a journey through some of the most breathtakingly beautiful scenery on Earth.",
    'highlights' => [
        ['bi-snow', 'Wonder', 'Jungfraujoch Top of Europe'],
        ['bi-water', 'Scenic', 'Lake Lucerne Cruise'],
        ['bi-clock', 'Duration', '7N/8D'],
        ['bi-train-front', 'Iconic', 'Glacier Express Rail Journey'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=800&q=80',
        'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
        'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80',
        'https://images.unsplash.com/photo-1494783367193-149034c05e8f?w=800&q=80',
        'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=800&q=80',
        'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Zurich', 'summary' => 'Welcome to the Swiss Confederation', 'morning' => 'Arrive at Zurich Airport. Transfer to your hotel in Zurich city.', 'afternoon' => 'Explore Zurich\'s Old Town (Altstadt) — cobblestone streets, Grossmunster Cathedral, and lakeside promenades.', 'evening' => 'Fondue dinner at a traditional Swiss restaurant in the heart of Zurich.'],
        ['title' => 'Day 2 — Lucerne & the Lake', 'summary' => 'Switzerland\'s most romantic city', 'morning' => 'Train to Lucerne. Walk the famous Chapel Bridge (Kapellbrucke) — Europe\'s oldest covered wooden bridge.', 'afternoon' => 'Lake Lucerne cruise with panoramic views of the Alps. Visit the Lion Monument.', 'evening' => 'Check in to lakeside hotel. Dinner overlooking Lake Lucerne as the mountains glow at dusk.'],
        ['title' => 'Day 3 — Jungfraujoch', 'summary' => 'Top of Europe at 3,454m', 'morning' => 'Train journey through dramatic alpine scenery to Jungfraujoch — the highest railway station in Europe.', 'afternoon' => 'Walk on the Aletsch Glacier. Sphinx Observatory panoramic views. Snow fun in summer.', 'evening' => 'Return to Interlaken. Romantic candlelit dinner at your hotel.'],
        ['title' => 'Day 4 — Interlaken & Adventure', 'summary' => 'The adventure capital of Switzerland', 'morning' => 'Optional: paragliding, skydiving, or river rafting (seasonal). Or simply stroll Interlaken Promenade.', 'afternoon' => 'Grindelwald village and the dramatic Eiger North Face view. Cable car to First.', 'evening' => 'Check in to Grindelwald mountain hotel. Dinner with Eiger, Monch and Jungfrau views.'],
        ['title' => 'Day 5 — Zermatt & the Matterhorn', 'summary' => 'The most famous mountain in the world', 'morning' => 'Train to Zermatt — car-free village at the foot of the Matterhorn. Check in to boutique hotel.', 'afternoon' => 'Gornergrat rack railway to 3,089m for the most stunning Matterhorn close-up views.', 'evening' => 'Raclette dinner in Zermatt. Star-gazing with the Matterhorn silhouette against the night sky.'],
        ['title' => 'Day 6 — Geneva & Lake Geneva', 'summary' => 'International elegance by the lake', 'morning' => 'Train to Geneva through the Rhone Valley.  Visit the famous Jet d\'Eau on Lake Geneva.', 'afternoon' => 'Old Town (Vieille Ville), St. Peter\'s Cathedral, and the United Nations quarter.', 'evening' => 'Farewell dinner at a French-Swiss lakeside brasserie.'],
        ['title' => 'Day 7 — Montreux & Departure Prep', 'summary' => 'Jazz, vineyards and the Chillon Castle', 'morning' => 'Day trip to Montreux — stroll the lakefront promenade past palm trees and flower gardens.', 'afternoon' => 'Visit the medieval Chillon Castle on the lake. Swiss chocolate factory visit.', 'evening' => 'Return to Geneva. Final Swiss dinner and packing.'],
        ['title' => 'Day 8 — Departure', 'summary' => 'Au revoir, beautiful Switzerland', 'morning' => 'Transfer to Geneva Airport. Duty free Swiss chocolate and watches.', 'afternoon' => 'Fly home with a heart full of Alpine memories.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Switzerland Romance', 'price' => 'From &#8377;1,50,000', 'nights' => '7N/8D', 'featured' => false, 'includes' => ['3-Star Hotels', 'Daily Breakfast', 'Swiss Travel Pass', 'Jungfraujoch Trip', 'Airport Transfers']],
        ['name' => 'Ultimate Swiss Honeymoon', 'price' => 'Contact Us', 'nights' => '7N/8D', 'featured' => true, 'includes' => ['5-Star Lakeside Hotels', 'All Meals', 'First Class Swiss Pass', 'Glacier Express', 'Couple Spa', 'Private Fondue Evening']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
