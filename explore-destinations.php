<?php
$page_title = "Explore Destinations - Traveluxe";
$page_desc = "Explore the world's most breathtaking destinations — from Asia-Pacific to Europe — with Traveluxe's expertly curated travel packages.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="description" content="<?php echo $page_desc; ?>">
    <title><?php echo $page_title; ?></title>
    <?php include "header.php"; ?>
    <style>
        .explore-hero {
            position: relative;
            height: 80vh;
            min-height: 500px;
            background: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1600&q=80') center/cover no-repeat;
            display: flex; align-items: flex-end; padding-bottom: 60px;
        }
        .explore-hero::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.85) 100%);
        }
        .explore-hero .hero-text { position: relative; z-index: 2; }
        .explore-hero h1 { font-size: clamp(2.5rem, 6vw, 5rem); font-weight: 800; text-transform: uppercase; letter-spacing: 2px; }
        .explore-hero .subtitle { color: rgba(255,255,255,0.75); font-size: 1.1rem; max-width: 550px; }

        .region-section { padding: 70px 0 30px; }
        .region-label {
            display: flex; align-items: center; gap: 16px; margin-bottom: 30px;
        }
        .region-label h3 { font-size: 1.4rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #fff; margin: 0; }
        .region-label::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.1); }

        /* Destination cards same as itinerary.css dest-card but with slightly different sizing */
        .exp-card {
            background: #0d0d0d;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            margin-bottom: 24px;
            text-decoration: none;
            display: block;
        }
        .exp-card:hover { border-color: #a6a182; transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,0.5); text-decoration: none; }
        .exp-card .ecard-img { width: 100%; height: 180px; object-fit: cover; display: block; transition: transform 0.5s; }
        .exp-card:hover .ecard-img { transform: scale(1.07); }
        .exp-card .ecard-img-wrap { overflow: hidden; }
        .exp-card .ecard-body { padding: 16px 18px 18px; }
        .exp-card .ecard-title { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 5px; }
        .exp-card .ecard-desc { font-size: 0.82rem; color: #888; line-height: 1.55; margin-bottom: 12px; }
        .exp-card .ecard-footer { display: flex; justify-content: space-between; align-items: center; }
        .exp-card .ecard-price { color: #a6a182; font-weight: 700; font-size: 0.95rem; }
        .exp-card .ecard-link { color: #a6a182; font-size: 1rem; }
    </style>
</head>
<main class="wrapper">

    <!-- HERO -->
    <section class="explore-hero">
        <div class="container">
            <div class="hero-text col-lg-8">
                <span style="display:inline-block;border:1px solid #a6a182;color:#a6a182;font-size:11px;letter-spacing:3px;text-transform:uppercase;padding:6px 16px;margin-bottom:20px;">International Travel</span>
                <h1 class="text-white">Explore<br><span style="color:#a6a182">The World</span></h1>
                <p class="subtitle">21 Iconic destinations across Asia, Middle East, Europe, Oceania & beyond — all crafted by Traveluxe.</p>
            </div>
        </div>
    </section>

    <!-- ASIA PACIFIC -->
    <section class="region-section">
        <div class="container">
            <div class="region-label">
                <h3>🌏 Asia Pacific</h3>
            </div>
            <div class="row">
                <?php
                $asia = [
                    ['maldives','Maldives','Overwater bungalows, coral reefs and the clearest lagoons on earth.','From ₹70,000','6N/7D','https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=400&q=75'],
                    ['bali','Bali','Temples, terraced rice fields and a spiritual energy like no other island.','From ₹55,000','6N/7D','https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=75'],
                    ['thailand','Thailand','Vibrant Bangkok streets, turquoise islands and ancient Buddhist temples.','From ₹45,000','6N/7D','https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=400&q=75'],
                    ['vietnam','Vietnam','Halong Bay, lantern-lit Hoi An and the flavours of Southeast Asia\'s finest cuisine.','From ₹55,000','7N/8D','https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=400&q=75'],
                    ['singapore','Singapore','Futuristic gardens, world-class food and Asia\'s most thrilling urban experience.','From ₹60,000','5N/6D','https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=400&q=75'],
                    ['malaysia','Malaysia','Petronas Towers, rainforests and the most diverse street food culture in Asia.','From ₹50,000','6N/7D','https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=400&q=75'],
                    ['sri-lanka','Sri Lanka','Ancient ruins, safari elephants, misty highlands and pristine beaches.','From ₹48,000','6N/7D','https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=400&q=75'],
                    ['bhutan','Bhutan','The last Shangri-La. Fortress monasteries, Himalayan peaks and pure happiness.','From ₹65,000','6N/7D','https://images.unsplash.com/photo-1553856622-d1b352e9a211?w=400&q=75'],
                ];
                foreach ($asia as $d) {
                    echo "<div class='col-lg-3 col-md-4 col-sm-6'>
                    <a href='destinations/{$d[0]}.php' class='exp-card'>
                        <div class='ecard-img-wrap'><img src='{$d[5]}' class='ecard-img' alt='{$d[1]}' loading='lazy'></div>
                        <div class='ecard-body'>
                            <div class='ecard-title'>{$d[1]}</div>
                            <div class='ecard-desc'>{$d[2]}</div>
                            <div class='ecard-footer'><span class='ecard-price'>{$d[3]}</span><i class='bi bi-arrow-right ecard-link'></i></div>
                        </div>
                    </a></div>";
                }
                ?>
            </div>

            <!-- MIDDLE EAST -->
            <div class="region-label mt-5">
                <h3>🕌 Middle East</h3>
            </div>
            <div class="row">
                <?php
                $me = [
                    ['dubai','Dubai','Burj Khalifa, desert safaris and unrivalled luxury in the heart of the Gulf.','From ₹65,000','5N/6D','https://images.unsplash.com/photo-1518684079-3c830dcef090?w=400&q=75'],
                    ['abu-dhabi','Abu Dhabi','Sheikh Zayed Mosque, Ferrari World and the cultural soul of the Emirates.','From ₹60,000','5N/6D','https://images.unsplash.com/photo-1602191571073-f2d42caaf9e5?w=400&q=75'],
                    ['turkey','Turkey','Where Europe meets Asia. Cappadocia ballooons, Bosphorus and the Blue Mosque.','From ₹75,000','7N/8D','https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?w=400&q=75'],
                    ['armenia','Armenia','Ancient monasteries, lavender fields and Yerevan\'s café culture.','From ₹58,000','6N/7D','https://images.unsplash.com/photo-1605106702734-205df224ecce?w=400&q=75'],
                    ['azerbaijan','Azerbaijan','Mud volcanoes, fire temples and Baku\'s Flame Towers — a truly unique destination.','From ₹55,000','5N/6D','https://images.unsplash.com/photo-1580675292855-2d4516b46f2b?w=400&q=75'],
                ];
                foreach ($me as $d) {
                    echo "<div class='col-lg-3 col-md-4 col-sm-6'>
                    <a href='destinations/{$d[0]}.php' class='exp-card'>
                        <div class='ecard-img-wrap'><img src='{$d[5]}' class='ecard-img' alt='{$d[1]}' loading='lazy'></div>
                        <div class='ecard-body'>
                            <div class='ecard-title'>{$d[1]}</div>
                            <div class='ecard-desc'>{$d[2]}</div>
                            <div class='ecard-footer'><span class='ecard-price'>{$d[3]}</span><i class='bi bi-arrow-right ecard-link'></i></div>
                        </div>
                    </a></div>";
                }
                ?>
            </div>

            <!-- EUROPE -->
            <div class="region-label mt-5">
                <h3>🏰 Europe</h3>
            </div>
            <div class="row">
                <?php
                $eu = [
                    ['europe','Europe','Multi-country grand tour — Paris, Rome, Barcelona, Amsterdam and beyond.','From ₹1,20,000','10N/11D','https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=400&q=75'],
                    ['switzerland','Switzerland','Swiss Alps, emerald lakes and chocolate-box villages.','From ₹1,30,000','7N/8D','https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=400&q=75'],
                    ['italy','Italy','Rome, Tuscany, Venice and the Mediterranean coast — art, food and passion.','From ₹1,10,000','8N/9D','https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=400&q=75'],
                    ['spain','Spain','Sagrada Familia, flamenco, siestas and the finest tapas in the world.','From ₹1,05,000','7N/8D','https://images.unsplash.com/photo-1543785734-4b6e564642f8?w=400&q=75'],
                    ['paris','Paris','The City of Light. Eiffel Tower, Louvre and the most romantic streets on earth.','From ₹95,000','6N/7D','https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=75'],
                ];
                foreach ($eu as $d) {
                    echo "<div class='col-lg-3 col-md-4 col-sm-6'>
                    <a href='destinations/{$d[0]}.php' class='exp-card'>
                        <div class='ecard-img-wrap'><img src='{$d[5]}' class='ecard-img' alt='{$d[1]}' loading='lazy'></div>
                        <div class='ecard-body'>
                            <div class='ecard-title'>{$d[1]}</div>
                            <div class='ecard-desc'>{$d[2]}</div>
                            <div class='ecard-footer'><span class='ecard-price'>{$d[3]}</span><i class='bi bi-arrow-right ecard-link'></i></div>
                        </div>
                    </a></div>";
                }
                ?>
            </div>

            <!-- OCEANIA / AFRICA -->
            <div class="region-label mt-5">
                <h3>🌊 Oceania & Indian Ocean</h3>
            </div>
            <div class="row">
                <?php
                $oc = [
                    ['new-zealand','New Zealand','Hobbiton, Milford Sound, Maori culture and the greatest adventure on earth.','From ₹1,50,000','9N/10D','https://images.unsplash.com/photo-1507699622108-4be3abd695ad?w=400&q=75'],
                    ['australia','Australia','Sydney Opera House, the Great Barrier Reef and Uluru — a continent like no other.','From ₹1,40,000','8N/9D','https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?w=400&q=75'],
                    ['mauritius','Mauritius','Volcanic island paradise with turquoise lagoons and luxury beach resorts.','From ₹80,000','6N/7D','https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?w=400&q=75'],
                ];
                foreach ($oc as $d) {
                    echo "<div class='col-lg-3 col-md-4 col-sm-6'>
                    <a href='destinations/{$d[0]}.php' class='exp-card'>
                        <div class='ecard-img-wrap'><img src='{$d[5]}' class='ecard-img' alt='{$d[1]}' loading='lazy'></div>
                        <div class='ecard-body'>
                            <div class='ecard-title'>{$d[1]}</div>
                            <div class='ecard-desc'>{$d[2]}</div>
                            <div class='ecard-footer'><span class='ecard-price'>{$d[3]}</span><i class='bi bi-arrow-right ecard-link'></i></div>
                        </div>
                    </a></div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="dest-cta">
        <div class="container">
            <h2 class="text-white">Your Dream Destination Awaits</h2>
            <p>Talk to our travel experts for a personalised international itinerary tailored just for you.</p>
            <a href="../index.php#contact" class="btn olive">Plan My Trip</a>
        </div>
    </section>

</main>
<?php include "footer.php"; ?>
