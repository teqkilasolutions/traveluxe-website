<?php
$dest = [
    'title' => 'Agra',
    'subtitle' => 'City of Taj',
    'tagline' => 'The symbol of love.',
    'hero_img' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80',
    'price' => '₹7,500',
    'duration' => '2N/3D',
    'type' => 'domestic',
    'type_tag' => 'Plains',
    'description' => "Experience the incredible beauty and culture of Agra with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Agra offers the perfect blend of the symbol of love. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "2N/3D"], ["bi-compass", "Vibe", "Plains"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80", "https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Agra", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Agra. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Heritage & Culture Tour", "summary": "Discover the history of Agra", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Agra.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Agra Package", "price": "From \u20b97,500", "nights": "2N/3D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Agra Retreat", "price": "Contact for pricing", "nights": "2N/3D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>