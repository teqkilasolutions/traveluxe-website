<?php
$dest = [
    'title' => 'Auli',
    'subtitle' => 'Ski Destination',
    'tagline' => 'Uttarakhand's winter paradise.',
    'hero_img' => 'https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80',
    'price' => '₹14,000',
    'duration' => '4N/5D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => "Experience the incredible beauty and culture of Auli with Traveluxe. Whether you are looking for a weekend getaway or an extended holiday, Auli offers the perfect blend of uttarakhand's winter paradise. that promises an unforgettable trip.",
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Year Round"], ["bi-airplane", "Airport", "Nearest Major Airport"], ["bi-clock", "Duration", "4N/5D"], ["bi-compass", "Vibe", "Mountain"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80", "https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80", "https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80", "https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80", "https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80", "https://images.unsplash.com/photo-1590496794008-383c8070b257?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Auli", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Auli. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - Alpine Excursion", "summary": "Mountain vistas in Auli", "morning": "Early breakfast. Head out to the high-altitude viewpoints or take a cable car ride.", "afternoon": "Explore the local mountain trails or enjoy snow activities.", "evening": "Return to the resort. Enjoy a cozy dinner by the bonfire or fireplace."}, {"title": "Day 3 - Alpine Excursion", "summary": "Mountain vistas in Auli", "morning": "Early breakfast. Head out to the high-altitude viewpoints or take a cable car ride.", "afternoon": "Explore the local mountain trails or enjoy snow activities.", "evening": "Return to the resort. Enjoy a cozy dinner by the bonfire or fireplace."}, {"title": "Day 4 - Alpine Excursion", "summary": "Mountain vistas in Auli", "morning": "Early breakfast. Head out to the high-altitude viewpoints or take a cable car ride.", "afternoon": "Explore the local mountain trails or enjoy snow activities.", "evening": "Return to the resort. Enjoy a cozy dinner by the bonfire or fireplace."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Auli.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Classic Auli Package", "price": "From \u20b914,000", "nights": "4N/5D", "featured": false, "includes": ["3/4-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Auli Retreat", "price": "Contact for pricing", "nights": "4N/5D", "featured": true, "includes": ["5-Star Hotel", "All Meals", "Premium Transfers"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>