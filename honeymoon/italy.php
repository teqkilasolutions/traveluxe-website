<?php
$dest = [
    'title' => 'Italy',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'Gondolas in Venice, Tuscan wine, Amalfi sunsets — la dolce vita for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=1600&q=80',
    'price' => '&#8377;1,20,000',
    'duration' => '8N/9D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "Italy is a symphony of romance — gondola serenades in Venice, Renaissance art in Florence, ancient grandeur of Rome, vine-covered Tuscan hills, and the cliff-hanging villages of the Amalfi Coast. Our Italy honeymoon package takes you through the greatest hits of this extraordinary country, letting you live la dolce vita in true style — great food, great art, and great love.",
    'highlights' => [
        ['bi-water', 'Iconic', 'Venice Gondola Serenade'],
        ['bi-cup-hot', 'Flavour', 'Tuscany Wine & Truffle Tasting'],
        ['bi-clock', 'Duration', '8N/9D'],
        ['bi-building', 'History', 'Colosseum & Vatican City'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=800&q=80',
        'https://images.unsplash.com/photo-1534430480872-3498386e7856?w=800&q=80',
        'https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?w=800&q=80',
        'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800&q=80',
        'https://images.unsplash.com/photo-1499856871958-5b9357976b82?w=800&q=80',
        'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in Rome', 'summary' => 'The Eternal City awaits', 'morning' => 'Arrive at Rome Fiumicino Airport. Transfer to your hotel near Trastevere.', 'afternoon' => 'Walk Trastevere\'s medieval lanes. Trevi Fountain — toss two coins for luck in love.', 'evening' => 'Rooftop aperitivo with views of Rome\'s terracotta skyline. Dinner in Campo de\' Fiori.'],
        ['title' => 'Day 2 — Rome Classics', 'summary' => 'Emperors, popes, and masterpieces', 'morning' => 'Colosseum, Roman Forum, and Palatine Hill — 2,000 years of history in one morning.', 'afternoon' => 'Vatican Museums and Sistine Chapel. St. Peter\'s Basilica and climb the dome.', 'evening' => 'Romantic dinner near Piazza Navona. Gelato stroll through the ancient streets.'],
        ['title' => 'Day 3 — Florence', 'summary' => 'The cradle of the Renaissance', 'morning' => 'High-speed train to Florence. Climb the Duomo dome for panoramic views.', 'afternoon' => 'Uffizi Gallery — Botticelli\'s Birth of Venus, Michelangelo\'s Tondo Doni.', 'evening' => 'Sunset from Piazzale Michelangelo. Dinner with views over Florence\'s rooftops.'],
        ['title' => 'Day 4 — Florence & Ponte Vecchio', 'summary' => 'Art and gold', 'morning' => 'Ponte Vecchio — Florence\'s famous gold-jeweller\'s bridge over the Arno.', 'afternoon' => 'Pitti Palace and Boboli Gardens. Artisan leather shopping at San Lorenzo Market.', 'evening' => 'Farewell Florentine steak dinner (bistecca alla Fiorentina).'],
        ['title' => 'Day 5 — Tuscany Wine Country', 'summary' => 'Rolling hills and Chianti', 'morning' => 'Day trip into Chianti wine country — Greve, Panzano, medieval hilltop villages.', 'afternoon' => 'Vineyard tour and wine tasting — Chianti Classico, Brunello. Truffle hunting (seasonal).', 'evening' => 'Farm-to-table Tuscan dinner at an agriturismo with vine views.'],
        ['title' => 'Day 6 — Venice', 'summary' => 'The city on water', 'morning' => 'Train to Venice. Your first view: the Grand Canal. Check in.', 'afternoon' => 'Explore the labyrinthine calli (lanes) of Venice. St. Mark\'s Basilica.', 'evening' => 'Gondola serenade at dusk — the quintessential Venice experience.'],
        ['title' => 'Day 7 — Venice Islands', 'summary' => 'Murano glass and Burano colours', 'morning' => 'Doge\'s Palace. Climb the Campanile for views over Venice and the lagoon.', 'afternoon' => 'Vaporetto to Murano (watch glass-blowing) and Burano (colourful fishermen\'s houses).', 'evening' => 'Candlelit dinner along a quiet Venice canal.'],
        ['title' => 'Day 8 — Amalfi Coast', 'summary' => 'The world\'s most scenic coastal road', 'morning' => 'Fly from Venice to Naples. Drive the breathtaking Amalfi Coast road.', 'afternoon' => 'Positano — cliff-side boutiques and pebble beach. Sunset aperitivo on a terrace over the sea.', 'evening' => 'Farewell Amalfi seafood dinner overlooking the Mediterranean.'],
        ['title' => 'Day 9 — Departure from Naples', 'summary' => 'Arrivederci, beautiful Italy', 'morning' => 'Transfer to Naples Airport. Limoncello and handmade pasta for souvenirs.', 'afternoon' => 'Fly home. Pizza one last time — birthplace of pizza.', 'evening' => 'Onward journey home.'],
    ],
    'packages' => [
        ['name' => 'Italy Romance', 'price' => 'From &#8377;1,20,000', 'nights' => '8N/9D', 'featured' => false, 'includes' => ['3-Star Hotels Rome+Florence+Venice', 'Daily Breakfast', 'High-Speed Rail', 'Gondola Ride', 'Airport Transfers']],
        ['name' => 'Ultimate Italy Honeymoon', 'price' => 'Contact Us', 'nights' => '8N/9D', 'featured' => true, 'includes' => ['Boutique Hotels', 'Breakfast & Dinner', 'Colosseum Priority Entry', 'Truffle Tasting', 'Amalfi Coast Drive', 'Couple Cooking Class Rome']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
