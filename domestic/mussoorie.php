<?php
$dest = [
    'title' => 'Mussoorie',
    'subtitle' => 'Queen of the Hills',
    'tagline' => 'Misty walks and cascading waterfalls.',
    'hero_img' => 'https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?w=1600&q=80',
    'price' => '₹9,500',
    'duration' => '3N/4D',
    'type' => 'domestic',
    'type_tag' => 'Mountain',
    'description' => 'Perched on a ridge in the Garhwal Himalayas, Mussoorie offers stunning views of the Doon Valley and the snow-capped Shivalik ranges.

Take a cable car to Gun Hill, walk through Camel\'s Back Road, or get drenched at Kempty Falls. Mussoorie is a postcard-perfect weekend getaway.',
    'highlights' => json_decode('[["bi-water", "Main Attraction", "Kempty Falls"], ["bi-binoculars", "Views", "Doon Valley"], ["bi-cloud-haze", "Vibe", "Misty & Romantic"], ["bi-calendar3", "Best Time", "Sep \u2013 Jun"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?w=800&q=80", "https://images.unsplash.com/photo-1626293962635-f094da54e0c4?w=800&q=80", "https://images.unsplash.com/photo-1628045642928-87abe4fe04db?w=800&q=80", "https://images.unsplash.com/photo-1605650119330-22c608f1b621?w=800&q=80", "https://images.unsplash.com/photo-1580211976008-8df0c3b86cb4?w=800&q=80", "https://images.unsplash.com/photo-1562912555-5207905fbbd2?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival via Dehradun", "summary": "Up the winding roads", "morning": "Arrive in Dehradun and scenic drive to Mussoorie.", "afternoon": "Check-in and relax.", "evening": "Stroll along the lively Mall Road."}, {"title": "Kempty Falls & Gun Hill", "summary": "Waterfalls and views", "morning": "Visit the famous Kempty Falls for a refreshing dip.", "afternoon": "Take the ropeway to Gun Hill for panoramas.", "evening": "Walk along Camel\'s Back Road at sunset."}, {"title": "Landour & Lal Tibba", "summary": "Quiet pines", "morning": "Drive up to Landour and visit Char Dukan.", "afternoon": "Enjoy views from Lal Tibba, the highest point.", "evening": "Visit Sir George Everest\'s House."}, {"title": "Departure", "summary": "Heading home", "morning": "Breakfast overlooking the Doon Valley.", "afternoon": "Drive down to Dehradun airport/station.", "evening": "Onward journey."}]', true),
    'packages' => json_decode('[{"name": "Mussoorie Quick Escape", "price": "\u20b99,500", "nights": "3 Nights", "featured": false, "includes": ["3-Star Hotel", "Breakfast", "Sightseeing Cab"]}, {"name": "Luxury Cloud Nine", "price": "\u20b918,000", "nights": "3 Nights", "featured": true, "includes": ["JW Marriott / Similar", "Breakfast & Dinner", "Couples Spa"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>