<?php
$dest = [
    'title' => 'Gulmarg',
    'subtitle' => 'Meadow of Flowers',
    'tagline' => 'Asia\'s premier skiing destination in Kashmir.',
    'hero_img' => 'https://images.unsplash.com/photo-1609766418204-94aae0ecfdfc?w=1600&q=80',
    'price' => '₹18,000',
    'duration' => '5N/6D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'Gulmarg, renowned for its legendary beauty and world-class skiing, sits like a crown jewel in the Kashmir Valley.

Ride the famous Gulmarg Gondola (one of the highest in the world), ski down pristine slopes in winter, or hike through flower-carpeted meadows in summer.',
    'highlights' => json_decode('[["bi-snow2", "Main Attraction", "Skiing & Snow"], ["bi-bezier2", "Transport", "Gulmarg Gondola"], ["bi-flower1", "Vibe", "Alpine Meadows"], ["bi-calendar3", "Best Time", "Dec \u2013 Mar (Snow) / Apr \u2013 Jun (Summer)"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1609766418204-94aae0ecfdfc?w=800&q=80", "https://images.unsplash.com/photo-1596417724217-1dbbbfb16584?w=800&q=80", "https://images.unsplash.com/photo-1620815418146-21509a2b535d?w=800&q=80", "https://images.unsplash.com/photo-1618648174786-8ad3cfd0ffeb?w=800&q=80", "https://images.unsplash.com/photo-1615568551978-7b81965bb7b9?w=800&q=80", "https://images.unsplash.com/photo-1593693411515-c20261baec6e?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Srinagar & Transfer", "summary": "Welcome to Kashmir", "morning": "Arrive at Srinagar airport. Meet our representative.", "afternoon": "Scenic drive to Gulmarg through pine forests.", "evening": "Check into your cozy, heated resort and relax."}, {"title": "Gulmarg Gondola", "summary": "To the top of the world", "morning": "Take the famous Gondola Phase 1 (Kongdoori).", "afternoon": "Take Phase 2 (Apharwat Peak) if weather permits. Play in the snow.", "evening": "Warm up with traditional Kahwa tea at the hotel."}, {"title": "Skiing / Meadow Walks", "summary": "A day of activity", "morning": "Winter: Enjoy an introductory skiing lesson. Summer: Pony ride through meadows.", "afternoon": "Visit the historic St Mary\'s Church and the Golf Course.", "evening": "Enjoy a traditional Wazwan dinner."}, {"title": "Srinagar Shikara Ride", "summary": "Return to the Dal Lake", "morning": "Drive back to Srinagar.", "afternoon": "Check into a luxury houseboat. Take a relaxing Shikara ride.", "evening": "Shop for Pashmina and artisan crafts."}, {"title": "Mughal Gardens", "summary": "Royal beauty", "morning": "Visit Nishat Bagh and Shalimar Bagh.", "afternoon": "Visit the Shankaracharya Temple overlooking the city.", "evening": "Last evening on the houseboat under the stars."}, {"title": "Departure", "summary": "Bidding adieu", "morning": "Breakfast on the houseboat.", "afternoon": "Transfer to Srinagar airport.", "evening": "Onward journey."}]', true),
    'packages' => json_decode('[{"name": "Gulmarg Winter Magic", "price": "\u20b918,000", "nights": "5 Nights", "featured": false, "includes": ["Houseboat & Hotel", "Breakfast & Dinner", "Ski Lesson"]}, {"name": "Kashmir Luxury Paradise", "price": "\u20b932,000", "nights": "5 Nights", "featured": true, "includes": ["Khyber Resort", "All Meals", "Gondola Tickets VIP"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>