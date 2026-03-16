<?php
$page_title = "Honeymoon Theme Packages - Traveluxe";
$page_desc = "Celebrate your love with Traveluxe's curated honeymoon packages to the world's most romantic destinations — Maldives, Bali, Paris, Switzerland and more.";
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
        .hm-hero {
            position: relative;
            height: 80vh;
            min-height: 500px;
            background: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1800&q=80') center/cover no-repeat;
            display: flex; align-items: flex-end; padding-bottom: 70px;
        }
        .hm-hero::before {
            content:''; position:absolute; inset:0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(30,10,20,0.92));
        }
        .hm-hero .hero-text { position:relative; z-index:2; }
        .hm-hero h1 { font-size: clamp(2.5rem,6vw,5rem); font-weight:800; text-transform:uppercase; letter-spacing:2px; }
        .hm-hero p { color:rgba(255,255,255,0.75); font-size:1.1rem; max-width:550px; }

        /* Feature strip */
        .hm-features { background:#0a0a0a; border-bottom:1px solid rgba(255,255,255,0.07); padding:30px 0; }
        .hm-feature-item { display:flex; align-items:center; gap:14px; padding:10px 0; }
        .hm-feature-item i { font-size:1.5rem; color:#a6a182; flex-shrink:0; }
        .hm-feature-item h6 { color:#fff; font-size:0.9rem; font-weight:600; margin:0; }
        .hm-feature-item p { color:#888; font-size:0.78rem; margin:0; }

        /* Heart badge */
        .heart-badge {
            position:absolute; top:12px; left:12px;
            background: rgba(180,30,60,0.85);
            color:#fff; font-size:9px; font-weight:700;
            letter-spacing:1.5px; text-transform:uppercase;
            padding:4px 10px; border-radius:30px;
        }
    </style>
</head>
<main class="wrapper">

    <!-- HERO -->
    <section class="hm-hero">
        <div class="container">
            <div class="hero-text col-lg-7">
                <span style="display:inline-block;border:1px solid #c77ca0;color:#c77ca0;font-size:11px;letter-spacing:3px;text-transform:uppercase;padding:6px 16px;margin-bottom:20px;">❤ Honeymoon Specials</span>
                <h1 class="text-white">Begin Your<br><span style="color:#c77ca0">Forever</span></h1>
                <p>Celebrate love at the world's most romantic destinations. Traveluxe crafts intimate honeymoon escapes that become your favourite memory.</p>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="hm-features">
        <div class="container">
            <div class="row justify-content-around">
                <div class="col-lg-3 col-md-6">
                    <div class="hm-feature-item">
                        <i class="bi bi-heart-fill"></i>
                        <div><h6>Romantic Surprises</h6><p>Flower beds, candles & private setups</p></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="hm-feature-item">
                        <i class="bi bi-shield-check"></i>
                        <div><h6>Priority Service</h6><p>Dedicated honeymoon concierge team</p></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="hm-feature-item">
                        <i class="bi bi-camera-fill"></i>
                        <div><h6>Couple Photoshoot</h6><p>Professional photographer on request</p></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="hm-feature-item">
                        <i class="bi bi-gem"></i>
                        <div><h6>Luxury Properties</h6><p>Handpicked romantic resorts & villas</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINATIONS GRID -->
    <section class="cities-section">
        <div class="container">
            <div class="section-header text-center has_line mb-5">
                <h2 class="text-white">ROMANTIC DESTINATIONS</h2>
                <p class="text-gray-600">From tropical islands to mountain retreats — find your perfect honeymoon escape.</p>
            </div>

            <?php
            $honeymoon_dests = [
                ['maldives','Maldives','Overwater bungalows floating above crystal lagoons. The world\'s most iconic honeymoon destination.','From ₹1,10,000','7N/8D','https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=400&q=75'],
                ['bali','Bali','Cliffside villas, sunset kecak dances and rice terrace walks for two.','From ₹80,000','6N/7D','https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=75'],
                ['paris','Paris, France','The Eiffel Tower lit up at night, river cruises and champagne breakfasts.','From ₹1,20,000','7N/8D','https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=75'],
                ['switzerland','Switzerland','Snow-dusted Alps, cozy chalets and romantic lake reflections.','From ₹1,40,000','7N/8D','https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=400&q=75'],
                ['dubai','Dubai','Luxury suite, desert sky dinner and the most spectacular city views.','From ₹90,000','5N/6D','https://images.unsplash.com/photo-1518684079-3c830dcef090?w=400&q=75'],
                ['thailand','Thailand','Koh Samui beach villas, couples spa & private island dinners.','From ₹65,000','6N/7D','https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=400&q=75'],
                ['singapore','Singapore','Rooftop infinity pools, Gardens by the Bay and fine dining for two.','From ₹85,000','5N/6D','https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=400&q=75'],
                ['vietnam','Vietnam','Halong Bay cruises, lantern festivals and romantic beachside bungalows.','From ₹75,000','7N/8D','https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=400&q=75'],
                ['greece','Greece','Santorini sunsets, white-washed villas with infinity pools and Aegean bliss.','From ₹1,50,000','8N/9D','https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=400&q=75'],
                ['mauritius','Mauritius','Lagoon villas, coral snorkelling and the most romantic sunsets in the Indian Ocean.','From ₹1,00,000','6N/7D','https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?w=400&q=75'],
                ['sri-lanka','Sri Lanka','Tea estates, whale watching and intimate beach chalets on the Emerald Isle.','From ₹65,000','6N/7D','https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=400&q=75'],
                ['italy','Italy','Rome by Vespa, Venice canal gondolas and Tuscan vineyard picnics.','From ₹1,30,000','8N/9D','https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=400&q=75'],
                ['finland','Finland','Dance under the Northern Lights in a glass igloo —  the world\'s most magical honeymoon.','From ₹1,60,000','7N/8D','https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=400&q=75'],
                ['europe','Europe Tour','A Grand Romance — Paris, Venice, Santorini and the Swiss Alps in one journey.','From ₹1,80,000','11N/12D','https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=400&q=75'],
                ['spain','Spain','Flamenco nights, Barcelona rooftops and the Alhambra at golden hour.','From ₹1,20,000','7N/8D','https://images.unsplash.com/photo-1543785734-4b6e564642f8?w=400&q=75'],
                ['azerbaijan','Azerbaijan','Baku city fairy lights, mud volcano landscapes and charming old city walks.','From ₹70,000','5N/6D','https://images.unsplash.com/photo-1580675292855-2d4516b46f2b?w=400&q=75'],
                ['armenia','Armenia','Mountain monasteries, lavender fields and Yerevan\'s romantic cafés.','From ₹65,000','6N/7D','https://images.unsplash.com/photo-1605106702734-205df224ecce?w=400&q=75'],
                ['uk','United Kingdom','Hyde Park strolls, Scottish Highland retreats and iconic London glamour.','From ₹1,40,000','8N/9D','https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=400&q=75'],
                ['usa','United States','New York city nights, Niagara Falls and Pacific Coast Highway drives.','From ₹1,70,000','10N/11D','https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=400&q=75'],
                ['france','South France','Provence lavender fields, Côte d\'Azur and the most intimate wine country.','From ₹1,25,000','7N/8D','https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=400&q=75'],
            ];
            ?>

            <div class="row">
                <?php foreach ($honeymoon_dests as $d): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="honeymoon/<?php echo $d[0]; ?>.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="<?php echo $d[5]; ?>" class="city-img" alt="<?php echo $d[1]; ?> Honeymoon" loading="lazy">
                                <span class="heart-badge">❤ Honeymoon</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name"><?php echo $d[1]; ?></div>
                                <div class="city-desc"><?php echo $d[2]; ?></div>
                                <div class="city-meta">
                                    <span class="city-price"><?php echo $d[3]; ?></span>
                                    <span class="city-nights"><?php echo $d[4]; ?></span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="dest-cta" style="background: linear-gradient(135deg, rgba(180,30,60,0.15), rgba(0,0,0,0.5));">
        <div class="container">
            <h2 class="text-white">❤ Let Us Plan Your Perfect Honeymoon</h2>
            <p>Our dedicated honeymoon specialists will craft a bespoke itinerary with romantic surprises built in.</p>
            <a href="index.php#contact" class="btn olive">Talk to a Specialist</a>
        </div>
    </section>

</main>
<?php include "footer.php"; ?>
