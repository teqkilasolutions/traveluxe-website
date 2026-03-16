<?php
$dest = [
    'title' => 'Goa',
    'subtitle' => 'Pearl of the Orient',
    'tagline' => 'Beaches, Portugal heritage and legendary nightlife.',
    'hero_img' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=1600&q=80',
    'price' => '₹14,000',
    'duration' => '5N/6D',
    'type' => 'domestic',
    'type_tag' => 'Beach',
    'description' => 'Goa is India\'s pocket-sized paradise, famous for its golden beaches, vibrant nightlife, and rich Portuguese-Indian heritage.

From the bustling shacks of North Goa to the serene, palm-fringed shores of the South, Goa offers the perfect tropical escape for hippies, party-goers, and luxury seekers alike.',
    'highlights' => json_decode('[["bi-brightness-alt-high", "Main Attraction", "Beaches & Nightlife"], ["bi-building", "Heritage", "Old Goa Churches"], ["bi-cup-straw", "Food", "Goan Seafood & Feni"], ["bi-calendar3", "Best Time", "Oct \u2013 Mar"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=800&q=80", "https://images.unsplash.com/photo-1514222134-b57fbb8ce116?w=800&q=80", "https://images.unsplash.com/photo-1522810842777-afee044dfb20?w=800&q=80", "https://images.unsplash.com/photo-1555024441-2b0e6e736a44?w=800&q=80", "https://images.unsplash.com/photo-1614082242765-7c98ca0f3df3?w=800&q=80", "https://images.unsplash.com/photo-1590483259881-2c092c7d9a16?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in North Goa", "summary": "Beach vibes", "morning": "Arrive at Dabolim or Mopa airport. Transfer to hotel.", "afternoon": "Relax by the pool or head to Baga Beach.", "evening": "Enjoy dinner and live music at a beach shack like Tito\'s or Britto\'s."}, {"title": "Forts & Sunsets", "summary": "North Goa Tour", "morning": "Visit the historic Aguada Fort and lighthouse.", "afternoon": "Lunch at Vagator Beach. See the Chapora Fort (Dil Chahta Hai fort).", "evening": "Catch a spectacular sunset at Anjuna or Thalassa."}, {"title": "South Goa Serenity", "summary": "Churches and quiet sands", "morning": "Drive south. Visit the UNESCO churches of Old Goa (Basilica of Bom Jesus).", "afternoon": "Check into South Goa resort. Relax on Palolem or Colva beach.", "evening": "Peaceful candle-lit dinner by the shore."}, {"title": "Dudhsagar & Plantations", "summary": "Nature\'s bounty", "morning": "Excursion to the magnificent Dudhsagar Waterfalls (via jeep safari).", "afternoon": "Visit a tropical spice plantation. Enjoy a traditional Goan lunch.", "evening": "Return to the resort for a spa session."}, {"title": "Watersports & Cruise", "summary": "Adventure on the waves", "morning": "Indulge in parasailing, jet-skiing, or scuba diving.", "afternoon": "Relax and shop at local flea markets.", "evening": "Enjoy a sunset cruise on the Mandovi River with music and dance."}, {"title": "Departure", "summary": "Until next time", "morning": "Final dip in the ocean.", "afternoon": "Transfer to the airport.", "evening": "Fly home with sun-kissed memories."}]', true),
    'packages' => json_decode('[{"name": "Goa Party Break", "price": "\u20b914,000", "nights": "5 Nights", "featured": false, "includes": ["North Goa Hotel", "Breakfast", "Airport Transfers"]}, {"name": "Luxury South Goa Retreat", "price": "\u20b928,000", "nights": "5 Nights", "featured": true, "includes": ["Taj / Leela Resort", "All Meals", "Private Transfers", "Spa"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>