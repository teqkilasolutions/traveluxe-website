<?php
$dest = [
    'title' => 'Paris',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'The Eiffel Tower at dusk, Seine river at midnight — the city made for lovers.',
    'hero_img' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=1600&q=80',
    'price' => '&#8377;1,20,000',
    'duration' => '6N/7D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Paris is the undisputed capital of romance — where every cobblestone street, every candlelit bistro, every Seine river bridge is a backdrop for love. Our Paris honeymoon package takes you beyond the postcard clichés and into the living, breathing city of light: a private dinner on the Eiffel Tower, a sunrise walk through Montmartre, a day-trip to the grandeur of Versailles, and an evening at the legendary Moulin Rouge. Paris does not just set the scene for romance — it is romance itself.",
    'highlights' => [
        ['bi-building', 'Iconic', 'Eiffel Tower Dinner Experience'],
        ['bi-water', 'Scenic', 'Seine River Cruise at Sunset'],
        ['bi-clock', 'Duration', '6N/7D'],
        ['bi-palette', 'Culture', 'Louvre & Montmartre Art Quarter'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
        'https://images.unsplash.com/photo-1499856871958-5b9357976b82?w=800&q=80',
        'https://images.unsplash.com/photo-1431274172761-fca41d930114?w=800&q=80',
        'https://images.unsplash.com/photo-1543349689-9a4d426bee8e?w=800&q=80',
        'https://images.unsplash.com/photo-1471623432079-b009d30b6729?w=800&q=80',
        'https://images.unsplash.com/photo-1520939817895-060bdaf4fe1b?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Paris', 'summary' => 'Bonjour, City of Light', 'morning' => 'Arrive at Charles de Gaulle Airport. Private transfer to your boutique hotel near the Seine.', 'afternoon' => 'Settle in. First walk along the Seine. Cross Pont Alexandre III — the most ornate bridge in Paris.', 'evening' => 'Welcome dinner at a classic Parisian brasserie — steak tartare, wine, and the scent of Paris in the air.'],
        ['title' => 'Day 2 — Eiffel Tower & Champs-Elysees', 'summary' => 'The icons of Paris', 'morning' => 'Morning walk to the Eiffel Tower — ascend to the second floor for panoramic Paris views.', 'afternoon' => 'Champs-Elysees stroll. Arc de Triomphe climb for a 360-degree city view.', 'evening' => 'Private dinner at a Eiffel Tower restaurant — candlelit table with the tower illuminated above you.'],
        ['title' => 'Day 3 — Versailles', 'summary' => 'The palace of kings', 'morning' => 'RER train to Versailles — arrive early before the crowds. Hall of Mirrors, the royal apartments.', 'afternoon' => 'Palace Gardens and the Grand Trianon. Rowboat on the Grand Canal — a private moment in royal grounds.', 'evening' => 'Return to Paris. Dinner in Saint-Germain-des-Pres — the most literary neighbourhood in France.'],
        ['title' => 'Day 4 — Louvre & Le Marais', 'summary' => 'Art and history', 'morning' => 'Louvre Museum — the Mona Lisa, Venus de Milo, Winged Victory. The greatest art museum on earth.', 'afternoon' => 'Le Marais neighbourhood — Place des Vosges, Jewish Quarter, Picasso Museum, artisan boutiques.', 'evening' => 'Sunset Seine river cruise. Champagne on the water as Paris glitters around you.'],
        ['title' => 'Day 5 — Montmartre & Sacre-Coeur', 'summary' => 'The village above Paris', 'morning' => 'Montmartre — the hilltop village of artists and bohemians. Sacre-Coeur basilica at dawn.', 'afternoon' => 'Place du Tertre — watch artists paint. Dali Museum. Vineyard of Montmartre.', 'evening' => 'Moulin Rouge cabaret show — the world-famous Parisian spectacle of champagne and can-can.'],
        ['title' => 'Day 6 — Champagne Region & Last Afternoon', 'summary' => 'Where champagne is born', 'morning' => 'Day trip to Reims in the Champagne region — visit a champagne house cellar (Moet, Veuve Clicquot, or Taittinger).', 'afternoon' => 'Champagne tasting and vineyard walk. Reims Cathedral — where French kings were crowned.', 'evening' => 'Final Paris dinner — Michelin-starred or a rooftop restaurant with Eiffel Tower views.'],
        ['title' => 'Day 7 — Departure', 'summary' => 'Au revoir, Paris', 'morning' => 'Final croissant and cafe au lait. Stroll the Luxembourg Gardens. Last Seine selfie.', 'afternoon' => 'Transfer to Charles de Gaulle Airport.', 'evening' => 'Fly home with Paris in your hearts forever.'],
    ],
    'packages' => [
        ['name' => 'Paris Romance', 'price' => 'From &#8377;1,20,000', 'nights' => '6N/7D', 'featured' => false, 'includes' => ['4-Star Boutique Hotel', 'Daily Breakfast', 'Versailles Day Trip', 'Seine River Cruise', 'Airport Transfers']],
        ['name' => 'Ultimate Paris Honeymoon', 'price' => 'Contact Us', 'nights' => '6N/7D', 'featured' => true, 'includes' => ['5-Star Hotel near Eiffel Tower', 'Breakfast & Dinner', 'Eiffel Tower Dinner', 'Moulin Rouge Show', 'Champagne Region Tour', 'Private Car']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
