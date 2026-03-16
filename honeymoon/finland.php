<?php
$dest = [
    'title' => 'Finland',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Sleep under the Northern Lights in a glass igloo — a honeymoon like no other.',
    'hero_img' => 'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=1600&q=80',
    'price' => '&#8377;1,60,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Finland offers the most extraordinary honeymoon on earth — sleeping in a glass igloo as the Northern Lights dance above you, riding reindeer sleds through frozen forests, and plunging into an ice-hole after a sauna in the heart of Lapland. For couples who want a honeymoon that is magical, unique, and completely unlike any beach resort — Finnish Lapland is the answer.",
    'highlights' => [
        ['bi-stars', 'Magic', 'Glass Igloo Northern Lights'],
        ['bi-snow', 'Adventure', 'Reindeer Safari'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-fire', 'Culture', 'Arctic Sauna & Ice Swimming'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=800&q=80',
        'https://images.unsplash.com/photo-1565026765220-d3af452d7a4a?w=800&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=800&q=80',
        'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80',
        'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?w=800&q=80',
        'https://images.unsplash.com/photo-1494783367193-149034c05e8f?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Helsinki', 'summary' => 'Finland\'s stylish capital by the sea', 'morning' => 'Arrive at Helsinki-Vantaa Airport. Transfer to a design hotel in central Helsinki.', 'afternoon' => 'Explore Helsinki — Senate Square, Helsinki Cathedral, the Market Square by the harbour.', 'evening' => 'Dinner at a modern Finnish restaurant — smoked salmon, reindeer carpaccio, cloudberry dessert.'],
        ['title' => 'Day 2 — Helsinki Culture & Sauna', 'summary' => 'Design, architecture, and Finnish traditions', 'morning' => 'Temppeliaukio Church (rock church) and Amos Rex modern art museum. Kamppi design district.', 'afternoon' => 'Ferry to Suomenlinna sea fortress — UNESCO World Heritage island.', 'evening' => 'Finnish sauna experience at Loyly or Allas Sea Pool — sauna, then plunge into the Baltic Sea.'],
        ['title' => 'Day 3 — Fly to Rovaniemi, Lapland', 'summary' => 'Crossing the Arctic Circle', 'morning' => 'Short flight to Rovaniemi — the official hometown of Santa Claus and capital of Finnish Lapland.', 'afternoon' => 'Santa Claus Village — stand on the Arctic Circle line. Reindeer farm visit. Snowshoe walk.', 'evening' => 'Check in to your glass igloo or aurora cabin. First Northern Lights watch from your bed.'],
        ['title' => 'Day 4 — Arctic Adventures', 'summary' => 'Dog sledding and snowmobiles', 'morning' => 'Husky dog sled safari through the white forests of Lapland — thrilling and beautiful.', 'afternoon' => 'Snowmobile safari to a remote wilderness cabin. Traditional Lappish lunch cooked over an open fire.', 'evening' => 'Northern Lights guided tour to best viewing spots. Hot chocolate around a bonfire in a teepee.'],
        ['title' => 'Day 5 — Reindeer Farm & Ice Fishing', 'summary' => 'The soul of Lapland', 'morning' => 'Visit a Sami reindeer herder\'s farm — feed the reindeer, learn about indigenous culture.', 'afternoon' => 'Ice fishing on a frozen lake — drill a hole, drop the line, and wait in the silence of the Arctic.', 'evening' => 'Smoke sauna session followed by an ice swim (the most Finnish experience possible). Aurora watch.'],
        ['title' => 'Day 6 — Leisure & Last Lights', 'summary' => 'Final morning in the Arctic', 'morning' => 'Sleep in. Breakfast in your glass igloo. Walk the silent snowscape around the resort.', 'afternoon' => 'Spa and couple\'s massage. Finnish hot chocolate and pastry.', 'evening' => 'Farewell dinner at your resort. Last Northern Lights watch — fingers crossed for clear skies.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Goodbye, magical Finland', 'morning' => 'Fly from Rovaniemi to Helsinki. Catch your international connection.', 'afternoon' => 'Fly home with the aurora still dancing in your memory.', 'evening' => 'Onward journey.'],
    ],
    'packages' => [
        ['name' => 'Finland Romance', 'price' => 'From &#8377;1,60,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['4-Star Helsinki Hotel', 'Aurora Cabin Rovaniemi', 'Daily Breakfast', 'Husky Safari', 'Airport Transfers']],
        ['name' => 'Ultimate Finland Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['Glass Igloo Suite', 'All Meals', 'Snowmobile Safari', 'Reindeer Farm Visit', 'Ice Fishing', 'Couple Spa', 'Northern Lights Guide']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
