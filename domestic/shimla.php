<?php
$dest = [
    'title' => 'Shimla',
    'subtitle' => 'Queen of Hills',
    'tagline' => 'Colonial charm and pine-scented air.',
    'hero_img' => 'https://images.unsplash.com/photo-1597074866923-dc0589150358?w=1600&q=80',
    'price' => '₹10,000',
    'duration' => '4N/5D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'The former summer capital of British India, Shimla retains its colonial heritage with grand old buildings, pedestrian-friendly Mall Road, and the scenic ridge.

Surrounded by pine and oak forests, it offers spectacular views of the Himalayas and a relaxing, majestic atmosphere.',
    'highlights' => json_decode('[["bi-calendar3", "Best Time", "Mar \u2013 Jun, Nov \u2013 Jan"], ["bi-train", "Transport", "Kalka-Shimla Toy Train"], ["bi-tree", "Landscape", "Pine & Oak Forests"], ["bi-compass", "Activities", "Heritage Walks, Shopping"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1597074866923-dc0589150358?w=800&q=80", "https://images.unsplash.com/photo-1595815771614-ade9d652a65d?w=800&q=80", "https://images.unsplash.com/photo-1626500724805-4f36a469f697?w=800&q=80", "https://images.unsplash.com/photo-1562912555-5207905fbbd2?w=800&q=80", "https://images.unsplash.com/photo-1580211976008-8df0c3b86cb4?w=800&q=80", "https://images.unsplash.com/photo-1605650119330-22c608f1b621?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival & The Ridge", "summary": "Welcome to Shimla", "morning": "Arrive in Shimla and check into your heritage hotel.", "afternoon": "Walk up to the famous Ridge and visit Christ Church.", "evening": "Enjoy sunset views from Scandal Point."}, {"title": "Kufri Excursion", "summary": "Snow and Yaks", "morning": "Drive to Kufri for snow activities and horseback riding.", "afternoon": "Visit the Himalayan Nature Park.", "evening": "Return to Shimla and explore local markets."}, {"title": "Colonial Heritage Walk", "summary": "Step back in time", "morning": "Visit the Viceregal Lodge (Indian Institute of Advanced Study).", "afternoon": "Explore the State Museum and Annandale ground.", "evening": "Leisure walk through the winding pine trails."}, {"title": "Jakhu Temple & Mall Road", "summary": "Spiritual and Shopping", "morning": "Hike up to Jakhu Temple to see the giant Hanuman statue.", "afternoon": "Shop for woolens and handicrafts on Mall Road.", "evening": "Farewell dinner at a cozy cafe."}, {"title": "Departure", "summary": "Toy Train farewell", "morning": "Optional ride on the UNESCO Kalka-Shimla Toy Train.", "afternoon": "Transfer to Chandigarh/Delhi airport.", "evening": "Journey home."}]', true),
    'packages' => json_decode('[{"name": "Classic Shimla", "price": "\u20b910,000", "nights": "4 Nights", "featured": false, "includes": ["3-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Shimla Heritage Luxury", "price": "\u20b922,000", "nights": "4 Nights", "featured": true, "includes": ["Oberoi Cecil / Taj", "Breakfast & Dinner", "Heritage Guide"]}, {"name": "Shimla & Kufri Delight", "price": "\u20b913,000", "nights": "4 Nights", "featured": false, "includes": ["4-Star Hotel", "All Meals", "Kufri Excursion"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>