<?php
$dest = [
    'title' => 'United Kingdom',
    'subtitle' => 'Honeymoon Package',
    'tagline' => 'London theatres, Scottish Highlands, and Cotswolds villages — Britain for two.',
    'hero_img' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=1600&q=80',
    'price' => '&#8377;1,60,000',
    'duration' => '8N/9D',
    'type' => 'honeymoon',
    'type_tag' => 'Honeymoon',
    'description' => "The United Kingdom is a honeymoon destination of extraordinary variety — from the theatrical grandeur of London with its West End shows and royal palaces, to the impossibly picturesque honey-stone villages of the Cotswolds, the medieval magnificence of Edinburgh Castle, the mist-shrouded lochs of the Scottish Highlands, and the wild romantic drama of Loch Ness. Our UK honeymoon journey takes you through England and Scotland, from Big Ben to the Highlands, from afternoon tea in the Cotswolds to whisky tasting in a distillery.",
    'highlights' => [
        ['bi-building', 'Royal', 'Buckingham Palace & Windsor Castle'],
        ['bi-flower1', 'Scenic', 'Cotswolds Honey-Stone Villages'],
        ['bi-clock', 'Duration', '8N/9D'],
        ['bi-geo-alt', 'Scotland', 'Edinburgh Castle & Scottish Highlands'],
    ],
    'gallery' => [
        'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80',
        'https://images.unsplash.com/photo-1486299267070-83823f5448dd?w=800&q=80',
        'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80',
        'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=800&q=80',
        'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80',
        'https://images.unsplash.com/photo-1499856871958-5b9357976b82?w=800&q=80',
    ],
    'itinerary' => [
        ['title' => 'Day 1 — Arrival in London', 'summary' => 'Welcome to the capital of the world', 'morning' => 'Arrive at Heathrow or Gatwick Airport. Transfer to your hotel in central London near the Thames.', 'afternoon' => 'First London walk — Westminster Bridge, Big Ben, Houses of Parliament, Buckingham Palace.', 'evening' => 'Welcome dinner at a classic British restaurant — fish and chips or modern British cuisine with Thames views.'],
        ['title' => 'Day 2 — London Highlights', 'summary' => 'The royal city', 'morning' => 'Tower of London — Crown Jewels, Beefeaters, Tower Bridge. Walk across Tower Bridge.', 'afternoon' => 'Borough Market for lunch. Tate Modern. St Paul\'s Cathedral dome climb for rooftop London views.', 'evening' => 'West End theatre show — a world-class musical on the London stage. Dinner in Covent Garden.'],
        ['title' => 'Day 3 — Windsor & Afternoon Tea', 'summary' => 'Royal England at its finest', 'morning' => 'Day trip to Windsor Castle — the world\'s largest occupied castle, royal residence, St George\'s Chapel.', 'afternoon' => 'Return via Richmond Park — home to 600 free-roaming red deer. Couple\'s afternoon tea at a classic tearoom.', 'evening' => 'Thames river dinner cruise — London illuminated at night from the water.'],
        ['title' => 'Day 4 — Cotswolds', 'summary' => 'England\'s most beautiful countryside', 'morning' => 'Drive to the Cotswolds — Bourton-on-the-Water, Burford, Castle Combe (the prettiest village in England).', 'afternoon' => 'Bibury — the honey-stone Arlington Row cottages that grace every English postcard.', 'evening' => 'Overnight in a Cotswolds country inn. Dinner by a roaring fireplace — local lamb and Cotswolds ale.'],
        ['title' => 'Day 5 — Edinburgh, Scotland', 'summary' => 'The capital of the North', 'morning' => 'Train to Edinburgh (4.5 hours — scenic journey). Arrive and transfer to hotel on the Royal Mile.', 'afternoon' => 'Edinburgh Castle — the crown jewels of Scotland, the Stone of Destiny, cannon fire at 1pm.', 'evening' => 'Royal Mile dinner — Scottish haggis, neeps and tatties, single malt Scotch whisky tasting.'],
        ['title' => 'Day 6 — Scottish Highlands', 'summary' => 'The wild and romantic north', 'morning' => 'Drive into the Highlands — the A9 through Perthshire\'s mountains, Pitlochry distillery stop.', 'afternoon' => 'Loch Ness — cruise on the legendary loch. Urquhart Castle ruins on the loch shore.', 'evening' => 'Highland inn overnight. Dinner by a crackling fire with Highland views. Whisky nightcap.'],
        ['title' => 'Day 7 — Glencoe & Stirling', 'summary' => 'The most dramatic glen in Scotland', 'morning' => 'Glencoe Valley — the most hauntingly beautiful and dramatic landscape in all of Scotland.', 'afternoon' => 'Stirling Castle — where Mary Queen of Scots was crowned. Views over the Scottish lowlands.', 'evening' => 'Return to Edinburgh. Final Scotland dinner in the Georgian New Town.'],
        ['title' => 'Day 8 — Return to London', 'summary' => 'Last London evening', 'morning' => 'Fly from Edinburgh to London. Afternoon free — Notting Hill, Portobello Market, Hyde Park.', 'afternoon' => 'Kensington Palace. Serpentine Gallery. Rowboat on the Serpentine lake.', 'evening' => 'Farewell dinner in Mayfair. Last London evening stroll along the Embankment.'],
        ['title' => 'Day 9 — Departure', 'summary' => 'Cheerio, Great Britain', 'morning' => 'Transfer to Heathrow. British souvenirs — Scotch whisky, shortbread, classic English tea.', 'afternoon' => 'Fly home.', 'evening' => 'Onward journey home.'],
    ],
    'packages' => [
        ['name' => 'UK Romance', 'price' => 'From &#8377;1,60,000', 'nights' => '8N/9D', 'featured' => false, 'includes' => ['3-Star London Hotel', 'Edinburgh Hotel', 'Daily Breakfast', 'London-Edinburgh Train', 'Airport Transfers']],
        ['name' => 'Ultimate UK Honeymoon', 'price' => 'Contact Us', 'nights' => '8N/9D', 'featured' => true, 'includes' => ['Luxury London Hotel', 'Cotswolds Country Inn', 'Highland Lodge', 'Afternoon Tea', 'Thames River Dinner', 'West End Show', 'Whisky Tasting']],
    ],
    'root' => '../'
];
include '../assets/dest-template.php';
?>
