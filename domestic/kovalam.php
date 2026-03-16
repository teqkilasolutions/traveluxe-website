<?php
$dest = [
    'title' => 'Kovalam',
    'subtitle' => 'Lighthouse Beach',
    'tagline' => 'Sun, sand, and surf.',
    'hero_img' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80',
    'price' => '₹12,000',
    'duration' => '4N/5D',
    'type' => 'domestic',
    'type_tag' => 'Beach',
    'description' => "Experience the incredible beauty and culture of Kovalam with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Kovalam offers the perfect blend of sun, sand, and surf. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "4N/5D"], ["bi-compass", "Vibe", "Beach"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80", "https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80", "https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80", "https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80", "https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80", "https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Kovalam", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Kovalam. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Coastal & Beach Activities", "summary": "Sun, sand, and sea in Kovalam", "morning": "Breakfast at the hotel. Head out for watersports or snorkeling in the clear waters.", "afternoon": "Enjoy a seaside lunch. Relax on the white sands or swim in the ocean.", "evening": "Watch the sunset from the beach. Enjoy a specialized seafood dinner."}, {"title": "Day 3 - Coastal & Beach Activities", "summary": "Sun, sand, and sea in Kovalam", "morning": "Breakfast at the hotel. Head out for watersports or snorkeling in the clear waters.", "afternoon": "Enjoy a seaside lunch. Relax on the white sands or swim in the ocean.", "evening": "Watch the sunset from the beach. Enjoy a specialized seafood dinner."}, {"title": "Day 4 - Coastal & Beach Activities", "summary": "Sun, sand, and sea in Kovalam", "morning": "Breakfast at the hotel. Head out for watersports or snorkeling in the clear waters.", "afternoon": "Enjoy a seaside lunch. Relax on the white sands or swim in the ocean.", "evening": "Watch the sunset from the beach. Enjoy a specialized seafood dinner."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Kovalam.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Kovalam Package", "price": "From \u20b912,000", "nights": "4N/5D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Kovalam Retreat", "price": "Contact for pricing", "nights": "4N/5D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>