<?php
$dest = [
    'title' => 'Dubai',
    'subtitle' => 'Middle East Destination',
    'tagline' => 'Desert luxury.',
    'hero_img' => 'https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80',
    'price' => '₹65,000',
    'duration' => '5N/6D',
    'type' => 'explore',
    'type_tag' => 'Middle East',
    'description' => "Discover the magic of Dubai with our meticulously planned international packages. Dubai offers world-class experiences, stunning sights, and a vibrant culture. Traveluxe ensures a luxurious and hassle-free journey across the globe.",
    'highlights' => json_decode('[["bi-calendar3", "Season", "Flexible"], ["bi-airplane", "Flights", "Included in Packages"], ["bi-clock", "Duration", "5N/6D"], ["bi-globe", "Region", "Middle East"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80", "https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80", "https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80", "https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80", "https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80", "https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1600&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Dubai", "summary": "Welcome to your destination", "morning": "Arrive at the nearest airport to Dubai. Meet our representative.", "afternoon": "Transfer to your hotel/resort and check in.", "evening": "Relax and explore the local surroundings at your own pace."}, {"title": "Day 2 - City Sightseeing", "summary": "Highlights of Dubai", "morning": "After breakfast, embark on a comprehensive city tour visiting iconic landmarks.", "afternoon": "Wander through the famous streets and enjoy shopping.", "evening": "Experience the local nightlife or enjoy a relaxed fine-dining experience."}, {"title": "Day 3 - City Sightseeing", "summary": "Highlights of Dubai", "morning": "After breakfast, embark on a comprehensive city tour visiting iconic landmarks.", "afternoon": "Wander through the famous streets and enjoy shopping.", "evening": "Experience the local nightlife or enjoy a relaxed fine-dining experience."}, {"title": "Day 4 - City Sightseeing", "summary": "Highlights of Dubai", "morning": "After breakfast, embark on a comprehensive city tour visiting iconic landmarks.", "afternoon": "Wander through the famous streets and enjoy shopping.", "evening": "Experience the local nightlife or enjoy a relaxed fine-dining experience."}, {"title": "Day 5 - City Sightseeing", "summary": "Highlights of Dubai", "morning": "After breakfast, embark on a comprehensive city tour visiting iconic landmarks.", "afternoon": "Wander through the famous streets and enjoy shopping.", "evening": "Experience the local nightlife or enjoy a relaxed fine-dining experience."}, {"title": "Departure", "summary": "Journey Home", "morning": "Enjoy your final breakfast at the hotel.", "afternoon": "Transfer to the airport or station for your journey back from Dubai.", "evening": "Onward journey with incredible memories."}]', true),
    'packages' => json_decode('[{"name": "Dubai Explorer", "price": "From \u20b965,000", "nights": "5N/6D", "featured": false, "includes": ["4-Star Hotel", "Daily Breakfast", "Airport Transfers", "City Tour"]}, {"name": "Premium Dubai Experience", "price": "Contact Us", "nights": "5N/6D", "featured": true, "includes": ["Luxury Resort", "All Meals", "Private Guide", "Special Dinners"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>