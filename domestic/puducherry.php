<?php
$dest = [
    'title' => 'Puducherry',
    'subtitle' => 'French Riviera of the East',
    'tagline' => 'Colonial charm.',
    'hero_img' => 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80',
    'price' => '₹10,000',
    'duration' => '3N/4D',
    'type' => 'domestic',
    'type_tag' => 'Beach',
    'description' => "Experience the incredible beauty and culture of Puducherry with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Puducherry offers the perfect blend of colonial charm. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "3N/4D"], ["bi-compass", "Vibe", "Beach"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80", "https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80", "https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80", "https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80", "https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80", "https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Puducherry", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Puducherry. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Coastal & Beach Activities", "summary": "Sun, sand, and sea in Puducherry", "morning": "Breakfast at the hotel. Head out for watersports or snorkeling in the clear waters.", "afternoon": "Enjoy a seaside lunch. Relax on the white sands or swim in the ocean.", "evening": "Watch the sunset from the beach. Enjoy a specialized seafood dinner."}, {"title": "Day 3 - Coastal & Beach Activities", "summary": "Sun, sand, and sea in Puducherry", "morning": "Breakfast at the hotel. Head out for watersports or snorkeling in the clear waters.", "afternoon": "Enjoy a seaside lunch. Relax on the white sands or swim in the ocean.", "evening": "Watch the sunset from the beach. Enjoy a specialized seafood dinner."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Puducherry.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Puducherry Package", "price": "From \u20b910,000", "nights": "3N/4D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Puducherry Retreat", "price": "Contact for pricing", "nights": "3N/4D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>