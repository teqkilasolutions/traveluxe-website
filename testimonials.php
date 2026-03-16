<?php
$page_title = "Testimonials - Traveluxe";
$page_desc = "Read what our happy travellers say about their Traveluxe experiences — real stories, real memories, real journeys.";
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
</head>
<main class="wrapper">

    <!-- HERO -->
    <section class="testimonials-hero">
        <div class="container">
            <span style="display:inline-block;border:1px solid #a6a182;color:#a6a182;font-size:11px;letter-spacing:3px;text-transform:uppercase;padding:6px 16px;margin-bottom:20px;">Happy Travellers</span>
            <h1 class="text-white">Real Stories,<br><span style="color:#a6a182">Real Memories</span></h1>
            <p>Thousands of travellers have turned their travel dreams into lifelong memories with Traveluxe. Here are some of their stories.</p>
        </div>
    </section>

    <!-- MASONRY COLLAGE -->
    <section style="background:#0a0a0a; padding-bottom: 80px;">
        <div class="container">
            <div class="masonry-grid">

                <?php
                $testimonials = [
                    ['https://images.unsplash.com/photo-1539037116277-4db20889f2d4?w=400&q=75','Priya Sharma','Maldives','The overwater villa was absolutely breathtaking. Traveluxe handled every detail perfectly — from transfers to sunset dinners.'],
                    ['https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&q=75','Rahul & Kavya','Goa Honeymoon','Our honeymoon was magical! The beach villa, couples spa and candlelit dinner were beyond our expectations.'],
                    ['https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=400&q=75','Sanjay Mathur','Vietnam Adventure','From Halong Bay to Hoi An, every moment was perfectly curated. I\'m already planning my next trip with Traveluxe!'],
                    ['https://images.unsplash.com/photo-1518684079-3c830dcef090?w=400&q=75','Aisha Khan','Dubai & Abu Dhabi','The desert safari at sunset was the highlight of my life. Traveluxe made Dubai feel personal and intimate.'],
                    ['https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=75','Meera Iyer','Paris Romance','Walking along the Seine with my husband, with a Traveluxe surprise cruise waiting — simply unforgettable.'],
                    ['https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=75','Karthik Nair','Bali Spiritual Tour','The Traveluxe team arranged a private sunrise temple tour in Bali. Spiritually transformative.'],
                    ['https://images.unsplash.com/photo-1589793907316-f94025b46850?w=400&q=75','Rajesh & Family','Leh-Ladakh','Travelling to Ladakh with kids seemed impossible — Traveluxe made it seamless, safe and spectacular.'],
                    ['https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=400&q=75','Ananya Desai','Goa Girls Trip','Six friends, five days, zero stress. Traveluxe organised everything from beach huts to club nights!'],
                    ['https://images.unsplash.com/photo-1477587458883-47145ed31805?w=400&q=75','Vikram Singh','Rajasthan Royal Tour','The Jaipur-Udaipur-Jodhpur circuit was pure gold. Heritage hotels, camel rides and royal dinners.'],
                    ['https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=400&q=75','Deepa & Suresh','Switzerland','Snow-covered Alps and cheese fondue — our silver anniversary trip was beyond perfect.'],
                    ['https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=400&q=75','Pallavi Joshi','Italy Solo','Traveluxe gave me the confidence to travel solo through Italy. The itinerary was spot on.'],
                    ['https://images.unsplash.com/photo-1564507592333-c60657eea523?w=400&q=75','Ravi Kumar','Agra & the Taj','An early morning Taj visit with Traveluxe\'s guide — I\'ve never seen anything more beautiful in my life.'],
                ];

                foreach ($testimonials as $t) {
                    echo "
                    <div class='masonry-item'>
                        <img src='{$t[0]}' alt='{$t[1]} at {$t[2]}' loading='lazy'>
                        <div class='masonry-overlay'>
                            <div class='overlay-content'>
                                <div class='client-name'>{$t[1]}</div>
                                <div class='client-dest'><i class='bi bi-geo-alt-fill' style='font-size:0.7rem'></i> {$t[2]}</div>
                                <div class='client-quote'>\"{$t[3]}\"</div>
                            </div>
                        </div>
                    </div>";
                }
                ?>

            </div>
        </div>
    </section>

    <!-- TEXT TESTIMONIALS -->
    <section class="contact_us bg-dark-200" style="padding: 70px 0;">
        <div class="container">
            <div class="section-header text-center has_line mb-5">
                <h2 class="text-white">WHAT OUR TRAVELLERS SAY</h2>
            </div>
            <div class="row">
                <?php
                $quotes = [
                    ['Sanjay Mathur','New Delhi','Vietnam Adventure','"Booking my Adventure trip with Traveluxe was a game-changer! From the bustling markets to the serene landscapes of Vietnam, every detail was flawlessly arranged."'],
                    ['Koyal Saxena','Punjab','Maldives Honeymoon','"Thanks to Traveluxe, our dream honeymoon became a reality. From the romantic scenes to the sunsets in Maldives, every moment was picture-perfect."'],
                    ['Rajendran Gowda','Karnataka','UAE Family Trip','"Traveling with kids can be challenging, but Traveluxe made it a breeze. Our family Adventure to UAE was expertly curated, with accommodations and activities suitable for all ages."'],
                    ['Ajit Kumar','New Delhi','Southeast Asia Solo','"As a solo traveler, safety and support are paramount. Traveluxe not only took care of the logistics but also provided insider tips and local insights that made my solo journey incredibly enriching."'],
                    ['Meera Pillai','Kochi','Kerala Backwaters','"The houseboat experience in Kerala arranged by Traveluxe was the most peaceful and luxurious holiday I\'ve ever had. Highly recommended!"'],
                    ['Arun Sharma','Mumbai','Europe Grand Tour','"10 days, 5 countries, zero hiccups. That\'s Traveluxe for you. The whole Europe trip was planned beautifully with great hotels and guides at each stop."'],
                ];
                foreach ($quotes as $q) {
                    echo "
                    <div class='col-lg-4 col-md-6 mb-4'>
                        <div style='background:#0d0d0d;border:1px solid rgba(255,255,255,0.07);border-radius:10px;padding:28px;height:100%;'>
                            <div style='color:#a6a182;font-size:2rem;margin-bottom:10px;'>&ldquo;</div>
                            <p style='color:#bbb;font-size:0.9rem;line-height:1.7;margin-bottom:20px;font-style:italic;'>{$q[3]}</p>
                            <div style='border-top:1px solid rgba(255,255,255,0.07);padding-top:16px;'>
                                <div style='font-weight:700;color:#fff;font-size:0.95rem;'>{$q[0]}</div>
                                <div style='color:#a6a182;font-size:0.78rem;letter-spacing:1px;text-transform:uppercase;margin-top:3px;'>{$q[2]} &middot; {$q[1]}</div>
                            </div>
                        </div>
                    </div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- SHARE YOUR STORY CTA -->
    <section class="dest-cta">
        <div class="container">
            <h2 class="text-white">Share Your Traveluxe Story</h2>
            <p>Travelled with us? We'd love to hear about your experience and feature your journey.</p>
            <a href="index.php#contact" class="btn olive">Write to Us</a>
        </div>
    </section>

</main>
<?php include "footer.php"; ?>
