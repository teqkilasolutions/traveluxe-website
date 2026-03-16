<?php
$dest = [
    'title' => 'Nainital',
    'subtitle' => 'City of Lakes',
    'tagline' => 'Boat rides and mountain breezes in Kumaon.',
    'hero_img' => 'https://images.unsplash.com/photo-1601899958826-4b9c19c2fdbe?w=1600&q=80',
    'price' => '₹9,000',
    'duration' => '3N/4D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'Set in a valley containing a mango-shaped lake, Nainital is a Himalayan resort town in the Kumaon region of India’s Uttarakhand state.

Enjoy romantic boat rides on Naini Lake, take a cable car to Snow View observation point, and shop for local crafts along the bustling Mall Road.',
    'highlights' => json_decode('[["bi-water", "Main Attraction", "Naini Lake"], ["bi-camera", "Views", "Snow View Point"], ["bi-brightness-high", "Climate", "Pleasant"], ["bi-calendar3", "Best Time", "Mar \u2013 Jun"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1601899958826-4b9c19c2fdbe?w=800&q=80", "https://images.unsplash.com/photo-1620612450390-3fb2e3794ca7?w=800&q=80", "https://images.unsplash.com/photo-1590117079555-d36cfa1e0bca?w=800&q=80", "https://images.unsplash.com/photo-1626240292888-293627d0cf0c?w=800&q=80", "https://images.unsplash.com/photo-1627889745161-0fcf008ff775?w=800&q=80", "https://images.unsplash.com/photo-1582424888127-14e39ec2fbd8?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival & Lake", "summary": "Welcome to Nainital", "morning": "Arrive at Kathgodam, drive up to Nainital.", "afternoon": "Check-in. Enjoy a relaxing boat ride on Naini Lake.", "evening": "Visit Naina Devi Temple and walk on Mall Road."}, {"title": "High Altitude Zoo & Snow View", "summary": "Wildlife and panoramas", "morning": "Visit the GB Pant High Altitude Zoo.", "afternoon": "Take the aerial ropeway to Snow View Point for Himalayan vistas.", "evening": "Relax at a lake-facing cafe."}, {"title": "Lake Tour", "summary": "Exploring the Kumaon lakes", "morning": "Drive to Bhimtal, Sattal, and Naukuchiatal.", "afternoon": "Enjoy kayaking, paragliding, or zip-lining near Bhimtal.", "evening": "Return to Nainital for a quiet dinner."}, {"title": "Departure", "summary": "Heading home", "morning": "Leisurely breakfast.", "afternoon": "Drive back down to Kathgodam for onward journey.", "evening": "Journey home with lovely memories."}]', true),
    'packages' => json_decode('[{"name": "Nainital Lake Retreat", "price": "\u20b99,000", "nights": "3 Nights", "featured": false, "includes": ["3-Star Hotel", "Breakfast", "Lake Tour"]}, {"name": "Kumaon Heritage Lux", "price": "\u20b916,000", "nights": "3 Nights", "featured": true, "includes": ["Heritage Resort", "All Meals", "Private Boat Ride"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>