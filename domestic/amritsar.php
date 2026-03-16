<?php
$dest = [
    'title' => 'Amritsar',
    'subtitle' => 'Golden City',
    'tagline' => 'The Golden Temple awaits.',
    'hero_img' => 'https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80',
    'price' => '₹8,500',
    'duration' => '3N/4D',
    'type' => 'domestic',
    'type_tag' => 'Plains',
    'description' => "Experience the incredible beauty and culture of Amritsar with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Amritsar offers the perfect blend of the golden temple awaits. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "3N/4D"], ["bi-compass", "Vibe", "Plains"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80", "https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80", "https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80", "https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80", "https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80", "https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Amritsar", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Amritsar. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Heritage & Culture Tour", "summary": "Discover the history of Amritsar", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Day 3 - Heritage & Culture Tour", "summary": "Discover the history of Amritsar", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Amritsar.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Amritsar Package", "price": "From \u20b98,500", "nights": "3N/4D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Amritsar Retreat", "price": "Contact for pricing", "nights": "3N/4D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>