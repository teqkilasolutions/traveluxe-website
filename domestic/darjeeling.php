<?php
$dest = [
    'title' => 'Darjeeling',
    'subtitle' => 'Tea Garden Paradise',
    'tagline' => 'Views of Kanchenjunga and emerald tea estates.',
    'hero_img' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=1600&q=80',
    'price' => '₹11,000',
    'duration' => '4N/5D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'Famous for its vast tea estates and the spectacular backdrop of Mt. Kanchenjunga, Darjeeling is West Bengal\'s premier hill station.

Take a ride on the historic Himalayan Railway, sip world-class tea, and watch the sunrise over the world\'s third-highest peak.',
    'highlights' => json_decode('[["bi-cup-hot", "Specialty", "World-renowned Tea"], ["bi-train", "Transport", "Himalayan Toy Train"], ["bi-mountain", "Views", "Mt. Kanchenjunga"], ["bi-calendar3", "Best Time", "Feb \u2013 May, Sep \u2013 Nov"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=800&q=80", "https://images.unsplash.com/photo-1627889745161-0fcf008ff775?w=800&q=80", "https://images.unsplash.com/photo-1630410741639-50eb81ccfb98?w=800&q=80", "https://images.unsplash.com/photo-1582424888127-14e39ec2fbd8?w=800&q=80", "https://images.unsplash.com/photo-1510443093121-6d7c71e22dd7?w=800&q=80", "https://images.unsplash.com/photo-1585642646633-90eedd3897d1?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Darjeeling", "summary": "Check-in and relax", "morning": "Arrive at Bagdogra Airport, transfer to Darjeeling.", "afternoon": "Check into your hotel facing the mountains.", "evening": "Walk around Chowrasta and the Mall."}, {"title": "Tiger Hill Sunrise", "summary": "Golden peaks", "morning": "Early morning visit to Tiger Hill for sunrise over Kanchenjunga.", "afternoon": "Visit Batasia Loop and Ghoom Monastery.", "evening": "Relax at a local tea lounge."}, {"title": "Tea Estate & Zoo", "summary": "Nature and Wildlife", "morning": "Tour a historic tea estate and enjoy a tea tasting session.", "afternoon": "Visit the Himalayan Mountaineering Institute and Padmaja Naidu Zoo.", "evening": "Explore the Tibetan Refugee Self Help Center."}, {"title": "Toy Train & Peace Pagoda", "summary": "Heritage ride", "morning": "Take the Joy Ride on the Darjeeling Himalayan Railway.", "afternoon": "Visit the Japanese Peace Pagoda.", "evening": "Final shopping for tea and handicrafts."}, {"title": "Departure", "summary": "Until next time", "morning": "Enjoy breakfast with a view.", "afternoon": "Drive back to Bagdogra for departure.", "evening": "Onward journey."}]', true),
    'packages' => json_decode('[{"name": "Darjeeling Tea Trail", "price": "\u20b911,000", "nights": "4 Nights", "featured": false, "includes": ["3-Star Hotel", "Breakfast", "Tea Estate Tour"]}, {"name": "Himalayan Luxury", "price": "\u20b924,000", "nights": "4 Nights", "featured": true, "includes": ["Premium Resort", "All Meals", "Private Transport"]}, {"name": "Darjeeling & Gangtok", "price": "\u20b918,000", "nights": "5 Nights", "featured": false, "includes": ["4-Star Hotel", "Breakfast & Dinner", "Multi-city Tour"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>