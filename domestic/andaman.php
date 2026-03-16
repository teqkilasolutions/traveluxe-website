<?php
$dest = [
    'title' => 'Andaman',
    'subtitle' => 'Tropical Paradise',
    'tagline' => 'Crystal waters, coral reefs and white sands.',
    'hero_img' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1600&q=80',
    'price' => '₹25,000',
    'duration' => '6N/7D',
    'type' => 'domestic',
    'type_tag' => 'Beach',
    'description' => 'The Andaman Islands are an Indian archipelago in the Bay of Bengal, famous for their palm-lined, white-sand beaches, mangroves, and tropical rainforests.

Havelock Island offers some of the best scuba diving and snorkeling in South Asia, while Radhanagar Beach consistently ranks among the best beaches in the world.',
    'highlights' => json_decode('[["bi-water", "Main Attraction", "Scuba Diving"], ["bi-sun", "Beaches", "Radhanagar Beach"], ["bi-compass", "Vibe", "Remote & Pristine"], ["bi-calendar3", "Best Time", "Oct \u2013 May"]]', true),
    'gallery' => json_decode('["https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80", "https://images.unsplash.com/photo-1620803515082-f54e60155b9a?w=800&q=80", "https://images.unsplash.com/photo-1522810842777-afee044dfb20?w=800&q=80", "https://images.unsplash.com/photo-1614082242765-7c98ca0f3df3?w=800&q=80", "https://images.unsplash.com/photo-1506512423351-460a8b982181?w=800&q=80", "https://images.unsplash.com/photo-1534008897995-27a23e859048?w=800&q=80"]', true),
    'itinerary' => json_decode('[{"title": "Arrival in Port Blair", "summary": "History and sunsets", "morning": "Arrive in Port Blair. Transfer to hotel.", "afternoon": "Visit the historic Cellular Jail.", "evening": "Watch the Light and Sound show at Cellular Jail."}, {"title": "Ferry to Havelock Island", "summary": "Island hopping", "morning": "Take a high-speed catamaran cruise to Havelock Island.", "afternoon": "Check into your beach resort.", "evening": "Relax at the world-famous Radhanagar Beach until sunset."}, {"title": "Elephant Beach Snorkeling", "summary": "Under the sea", "morning": "Boat trip to Elephant Beach for snorkeling and water sports.", "afternoon": "Enjoy glass-bottom boat rides or sea walking.", "evening": "Return to the resort for a seafood dinner."}, {"title": "Neil Island Transfer", "summary": "The quiet island", "morning": "Ferry to Neil Island (Shaheed Dweep).", "afternoon": "Visit the Natural Bridge formation and Laxmanpur Beach.", "evening": "Watch the sunset at Bharatpur Beach."}, {"title": "Return to Port Blair", "summary": "Back to the capital", "morning": "Ferry back to Port Blair.", "afternoon": "Visit the Anthropological Museum and Corbyn\'s Cove beach.", "evening": "Shopping for shell artifacts at Aberdeen Bazaar."}, {"title": "Ross & North Bay", "summary": "Ruins and corals", "morning": "Half-day trip to Ross Island (Paris of the East ruins).", "afternoon": "Visit North Bay for more aquatic adventures.", "evening": "Final leisure evening on the islands."}, {"title": "Departure", "summary": "Farewell", "morning": "Breakfast at the hotel.", "afternoon": "Transfer to Veer Savarkar Airport.", "evening": "Fly home."}]', true),
    'packages' => json_decode('[{"name": "Andaman Island Hopper", "price": "\u20b925,000", "nights": "6 Nights", "featured": false, "includes": ["3-Star Hotels", "Breakfast", "Ferry Tickets", "Snorkeling"]}, {"name": "Luxury Havelock Escape", "price": "\u20b942,000", "nights": "6 Nights", "featured": true, "includes": ["Taj Exotica/Similar", "All Meals", "Private Cabs", "Scuba Intro"]}]', true),
    'root' => '../'
];
include '../assets/dest-template.php';
?>