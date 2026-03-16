<?php
$dest = [
    'title' => 'Manali',
    'subtitle' => 'Valley of the Gods',
    'tagline' => 'Snow-capped peaks and adventure in Himachal.',
    'hero_img' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=1600&q=80',
    'price' => '₹12,000',
    'duration' => '5N/6D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'Nestled in the Beas River Valley, Manali is a high-altitude Himalayan resort town known for its backpacking center and honeymoon destination. Surrounded by towering peaks and lush pine forests, it offers the perfect blend of tranquility and adventure.

From skiing in Solang Valley to crossing the Rohtang Pass, Manali promises an unforgettable mountain getaway.',
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Oct \u2013 Jun"], ["bi-airplane", "Nearest Airport", "Bhuntar (Kullu)"], ["bi-cloud-snow", "Climate", "Cold / Snowy in Winter"], ["bi-compass", "Activities", "Skiing, Trekking, Paragliding"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1605649487212-4d4ce7bb8ec9?w=800&q=80", "https://images.unsplash.com/photo-1593693397690-afaca5202868?w=800&q=80", "https://images.unsplash.com/photo-1598094622176-b33346571597?w=800&q=80", "https://images.unsplash.com/photo-1598387063462-243e8bd6654b?w=800&q=80", "https://images.unsplash.com/photo-1593693411515-c20261baec6e?w=800&q=80", "https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Manali", "summary": "Welcome to the mountains", "morning": "Arrive in Manali. Transfer to your luxury mountain resort.", "afternoon": "Relax and acclimatize to the altitude.", "evening": "Stroll down Mall Road and enjoy local Himachali cuisine."}, {"title": "Solang Valley Adventure", "summary": "Snow and thrill", "morning": "Head to Solang Valley for paragliding and zorbing.", "afternoon": "Enjoy skiing or a cable car ride offering panoramic mountain views.", "evening": "Return to the hotel for a cozy bonfire dinner."}, {"title": "Rohtang Pass Excursion", "summary": "To the high pass", "morning": "Early drive to Rohtang Pass (subject to weather/permits).", "afternoon": "Play in the snow and marvel at the majestic Himalayan peaks.", "evening": "Drive back to Manali. Rest at the hotel."}, {"title": "Old Manali & Temples", "summary": "Culture and cafes", "morning": "Visit the ancient Hadimba Temple surrounded by cedar forests.", "afternoon": "Explore Old Manali\'s vibrant cafes and buy souvenirs.", "evening": "Visit the Vashisht Hot Springs for a relaxing dip."}, {"title": "Kullu & Naggar Castle", "summary": "Heritage tour", "morning": "Drive to Kullu for river rafting.", "afternoon": "Visit the historic Naggar Castle and Roerich Art Gallery.", "evening": "Enjoy a farewell dinner with local folk music."}, {"title": "Departure", "summary": "Journey home", "morning": "Enjoy a final mountain breakfast.", "afternoon": "Transfer to Bhuntar airport or bus stand.", "evening": "Onward journey with beautiful memories."}]', true),
    'packages' => json_decode('[{"name": "Manali Snow Retreat", "price": "\u20b912,000", "nights": "5 Nights", "featured": false, "includes": ["3-Star Hotel", "Breakfast & Dinner", "Sightseeing Cab"]}, {"name": "Luxury Himalayan Escape", "price": "\u20b925,000", "nights": "5 Nights", "featured": true, "includes": ["5-Star Resort", "All Meals", "Private SUV", "Spa Session"]}, {"name": "Adventure Manali", "price": "\u20b915,000", "nights": "5 Nights", "featured": false, "includes": ["Boutique Hotel", "Breakfast", "Paragliding & Rafting"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>