<?php
$dest = [
    'title' => 'Delhi',
    'subtitle' => 'Capital City',
    'tagline' => 'History, food, and culture.',
    'hero_img' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80',
    'price' => '₹8,000',
    'duration' => '3N/4D',
    'type' => 'domestic',
    'type_tag' => 'Plains',
    'description' => "Experience the incredible beauty and culture of Delhi with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Delhi offers the perfect blend of history, food, and culture. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "3N/4D"], ["bi-compass", "Vibe", "Plains"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80", "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80", "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80", "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80", "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80", "https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Delhi", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Delhi. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Heritage & Culture Tour", "summary": "Discover the history of Delhi", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Day 3 - Heritage & Culture Tour", "summary": "Discover the history of Delhi", "morning": "Guided tour of the grand forts, palaces, or historical monuments in the city.", "afternoon": "Explore the local bustling markets. Shop for traditional handicrafts.", "evening": "Attend a cultural show or light & sound event. Traditional dinner."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Delhi.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Delhi Package", "price": "From \u20b98,000", "nights": "3N/4D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Delhi Retreat", "price": "Contact for pricing", "nights": "3N/4D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>