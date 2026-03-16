<?php
$dest = [
    'title' => 'Chennai',
    'subtitle' => 'Gateway to South',
    'tagline' => 'Temples and coastlines.',
    'hero_img' => 'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80',
    'price' => '₹10,000',
    'duration' => '3N/4D',
    'type' => 'domestic',
    'type_tag' => 'Plains',
    'description' => "Experience the incredible beauty and culture of Chennai with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Chennai offers the perfect blend of temples and coastlines. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "3N/4D"], ["bi-compass", "Vibe", "Plains"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80", "https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Chennai", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Chennai. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Heritage & Culture Tour", "summary": "Discover the history of Chennai", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Day 3 - Heritage & Culture Tour", "summary": "Discover the history of Chennai", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Chennai.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Chennai Package", "price": "From \u20b910,000", "nights": "3N/4D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Chennai Retreat", "price": "Contact for pricing", "nights": "3N/4D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>