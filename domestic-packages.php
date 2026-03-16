<?php
$page_title = "Domestic Packages - Traveluxe";
$page_desc = "Explore 20 top Indian destinations across Mountains, Beaches, and Plains with Traveluxe's curated domestic packages.";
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
        /* DOMESTIC PAGE - HERO CATEGORY TILES */
        .domestic-hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            overflow: hidden;
            background: #000;
        }
        .domestic-hero-bg {
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1600&q=80') center/cover no-repeat;
            transform: scale(1.05);
            transition: transform 8s ease;
        }
        .domestic-hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.85) 100%);
        }
        .domestic-hero:hover .domestic-hero-bg { transform: scale(1); }
        .domestic-hero-content {
            position: relative;
            z-index: 2;
            padding: 60px 0 0;
        }
        .domestic-hero-content .hero-label {
            display: inline-block;
            border: 1px solid #a6a182;
            color: #a6a182;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            padding: 6px 16px;
            margin-bottom: 20px;
        }
        .domestic-hero-content h1 {
            font-size: clamp(2.5rem, 6vw, 5rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .domestic-hero-content p {
            color: rgba(255,255,255,0.75);
            font-size: 1.1rem;
            max-width: 550px;
            margin-bottom: 40px;
        }

        /* THREE CATEGORY TILES */
        .category-tiles {
            position: relative;
            z-index: 2;
            padding: 0 0 0;
            margin-top: -2px;
        }
        .category-tiles .row { margin: 0; }
        .category-tile {
            position: relative;
            height: 420px;
            overflow: hidden;
            cursor: pointer;
            text-decoration: none;
            display: block;
            padding: 0;
        }
        .category-tile .tile-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform 0.7s ease;
        }
        .category-tile:hover .tile-bg { transform: scale(1.08); }
        .category-tile .tile-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.1) 60%);
            transition: background 0.4s;
        }
        .category-tile:hover .tile-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(166,161,130,0.15) 100%);
        }
        .tile-content {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 36px 32px;
            z-index: 2;
        }
        .tile-icon {
            font-size: 2.2rem;
            color: #a6a182;
            margin-bottom: 10px;
            display: block;
            transition: transform 0.3s;
        }
        .category-tile:hover .tile-icon { transform: scale(1.2); }
        .tile-content h3 {
            font-size: 2rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #fff;
            margin-bottom: 6px;
        }
        .tile-content p {
            color: rgba(255,255,255,0.7);
            font-size: 0.88rem;
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .tile-cities {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 18px;
        }
        .tile-cities span {
            background: rgba(166,161,130,0.2);
            border: 1px solid rgba(166,161,130,0.4);
            color: #a6a182;
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 30px;
        }
        .tile-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transform: translateY(10px);
            opacity: 0;
            transition: all 0.3s;
        }
        .category-tile:hover .tile-cta { transform: translateY(0); opacity: 1; }
        .tile-cta i { color: #a6a182; }

        /* CITIES GRID SECTION */
        .cities-section { padding: 80px 0; }
        .cities-section .section-filter {
            margin-bottom: 50px;
        }
        .filter-label {
            display: block;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #a6a182;
            margin-bottom: 16px;
        }
        /* City card hover line */
        .city-card-link { text-decoration: none; }
        .city-card {
            background: #0d0d0d;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.35s;
            margin-bottom: 24px;
        }
        .city-card:hover {
            border-color: #a6a182;
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }
        .city-card .city-img-wrap { overflow: hidden; position: relative; }
        .city-card .city-img {
            width: 100%; height: 190px;
            object-fit: cover;
            transition: transform 0.5s;
            display: block;
        }
        .city-card:hover .city-img { transform: scale(1.07); }
        .city-card .city-category-badge {
            position: absolute;
            top: 12px; left: 12px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 30px;
        }
        .badge-mountain { background: #3d6b5b; color: #a8d5c2; }
        .badge-beach { background: #2e5c7a; color: #a8d5e8; }
        .badge-plains { background: #6b4c1e; color: #d5b88c; }
        .city-card .city-body { padding: 18px 20px 20px; }
        .city-card .city-name { font-size: 1.15rem; font-weight: 700; color: #fff; margin-bottom: 5px; }
        .city-card .city-desc { font-size: 0.82rem; color: #888; line-height: 1.6; margin-bottom: 14px; }
        .city-card .city-meta { display: flex; align-items: center; justify-content: space-between; }
        .city-card .city-price { color: #a6a182; font-weight: 700; font-size: 1rem; }
        .city-card .city-nights { color: #666; font-size: 0.78rem; }
        .city-card .city-arrow {
            width: 34px; height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(166,161,130,0.3);
            display: flex; align-items: center; justify-content: center;
            color: #a6a182; font-size: 0.9rem;
            transition: all 0.3s;
        }
        .city-card:hover .city-arrow { background: #a6a182; color: #000; border-color: #a6a182; }

        /* Hidden by default filter */
        .city-item { display: none; }
        .city-item.show { display: block; }
    </style>
</head>
<main class="wrapper">

    <!-- HERO -->
    <section class="domestic-hero">
        <div class="domestic-hero-bg"></div>
        <div class="domestic-hero-content">
            <div class="container">
                <div class="col-lg-7">
                    <span class="hero-label">Domestic Travel</span>
                    <h1 class="text-white">Discover<br><span style="color:#a6a182">India</span></h1>
                    <p>From snow-capped peaks to sun-kissed shores and royal plains — explore 20 incredible Indian destinations, curated by Traveluxe.</p>
                </div>
            </div>
        </div>
        <!-- CATEGORY TILES -->
        <div class="category-tiles">
            <div class="row g-0">
                <div class="col-lg-4 col-md-4">
                    <a href="#mountains" class="category-tile smooth-tile" data-filter="mountain">
                        <div class="tile-bg" style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80');"></div>
                        <div class="tile-overlay"></div>
                        <div class="tile-content">
                            <i class="bi bi-snow tile-icon"></i>
                            <h3>Mountains</h3>
                            <p>Alpine meadows, snow trails & misty valleys</p>
                            <div class="tile-cities">
                                <span>Manali</span><span>Shimla</span><span>Gulmarg</span><span>Leh-Ladakh</span><span>+4 more</span>
                            </div>
                            <div class="tile-cta">Explore Mountains <i class="bi bi-arrow-right"></i></div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-4">
                    <a href="#beaches" class="category-tile smooth-tile" data-filter="beach">
                        <div class="tile-bg" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80');"></div>
                        <div class="tile-overlay"></div>
                        <div class="tile-content">
                            <i class="bi bi-water tile-icon"></i>
                            <h3>Beaches</h3>
                            <p>Turquoise waters, white sands & coastal bliss</p>
                            <div class="tile-cities">
                                <span>Goa</span><span>Andaman</span><span>Varkala</span><span>Gokarna</span><span>+4 more</span>
                            </div>
                            <div class="tile-cta">Explore Beaches <i class="bi bi-arrow-right"></i></div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-4">
                    <a href="#plains" class="category-tile smooth-tile" data-filter="plains">
                        <div class="tile-bg" style="background-image: url('https://images.unsplash.com/photo-1548013146-72479768bada?w=800&q=80');"></div>
                        <div class="tile-overlay"></div>
                        <div class="tile-content">
                            <i class="bi bi-building tile-icon"></i>
                            <h3>Plains</h3>
                            <p>Royal forts, Mughal grandeur & cultural gems</p>
                            <div class="tile-cities">
                                <span>Jaipur</span><span>Agra</span><span>Varanasi</span><span>Delhi</span><span>+4 more</span>
                            </div>
                            <div class="tile-cta">Explore Plains <i class="bi bi-arrow-right"></i></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CITIES GRID -->
    <section class="cities-section" id="cities-grid">
        <div class="container">
            <div class="section-header text-center has_line mb-5">
                <h2 class="text-white">ALL DESTINATIONS</h2>
                <p class="text-gray-600">Select a category below or browse all 20 hand-picked Indian destinations</p>
            </div>

            <!-- Filter Tabs -->
            <div class="section-filter">
                <span class="filter-label">Filter by category</span>
                <div class="filter-tabs" id="domesticFilter">
                    <button class="tab-btn active" data-filter="all">All Destinations</button>
                    <button class="tab-btn" data-filter="mountain">🏔 Mountains</button>
                    <button class="tab-btn" data-filter="beach">🏖 Beaches</button>
                    <button class="tab-btn" data-filter="plains">🏛 Plains</button>
                </div>
            </div>

            <div class="row" id="citiesGrid">

                <!-- MOUNTAINS -->
                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain" id="mountains">
                    <a href="domestic/manali.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=400&q=75" class="city-img" alt="Manali" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Manali</div>
                                <div class="city-desc">Gateway to Rohtang & Solang Valley. Snow adventures await in Himachal Pradesh's crown jewel.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹12,000</span>
                                    <span class="city-nights">5N/6D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/shimla.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1597074866923-dc0589150358?w=400&q=75" class="city-img" alt="Shimla" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Shimla</div>
                                <div class="city-desc">The Queen of Hills. Colonial charm, cedar forests and panoramic Himalayan views.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹10,000</span>
                                    <span class="city-nights">4N/5D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/darjeeling.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=400&q=75" class="city-img" alt="Darjeeling" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Darjeeling</div>
                                <div class="city-desc">Tea gardens, toy trains & Kanchenjunga views. Bengal's mountain jewel at 7000 ft.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹11,000</span>
                                    <span class="city-nights">4N/5D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/mussoorie.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?w=400&q=75" class="city-img" alt="Mussoorie" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Mussoorie</div>
                                <div class="city-desc">The Queen of the Hills in Uttarakhand. Mall Road walks, Kempty Falls & misty mornings.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹9,500</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/nainital.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1601899958826-4b9c19c2fdbe?w=400&q=75" class="city-img" alt="Nainital" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Nainital</div>
                                <div class="city-desc">The City of Lakes. Boat rides on Naini Lake with the Kumaon Himalaya as backdrop.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹9,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/gulmarg.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1609766418204-94aae0ecfdfc?w=400&q=75" class="city-img" alt="Gulmarg" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Gulmarg</div>
                                <div class="city-desc">Asia's best ski resort. Cable car rides & blankets of snow in Kashmir's paradise meadow.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹18,000</span>
                                    <span class="city-nights">5N/6D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/leh-ladakh.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1589793907316-f94025b46850?w=400&q=75" class="city-img" alt="Leh Ladakh" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Leh-Ladakh</div>
                                <div class="city-desc">The Land of High Passes. Pangong Lake, monasteries & one of the world's greatest road trips.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹22,000</span>
                                    <span class="city-nights">7N/8D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="mountain">
                    <a href="domestic/auli.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1590496794008-383c8070b257?w=400&q=75" class="city-img" alt="Auli" loading="lazy">
                                <span class="city-category-badge badge-mountain">Mountain</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Auli</div>
                                <div class="city-desc">Uttarakhand's skiing bowl. Panoramic views of Nanda Devi peak from the slopes.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹14,000</span>
                                    <span class="city-nights">4N/5D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- BEACHES -->
                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach" id="beaches">
                    <a href="domestic/goa.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=400&q=75" class="city-img" alt="Goa" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Goa</div>
                                <div class="city-desc">India's beach capital. Vibrant nightlife, Portuguese heritage and golden sands.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹14,000</span>
                                    <span class="city-nights">5N/6D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/gokarna.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1582291473958-b36fa0da06f5?w=400&q=75" class="city-img" alt="Gokarna" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Gokarna</div>
                                <div class="city-desc">Secret beaches and ancient temples. Karnataka's laid-back coastal paradise.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹9,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/puducherry.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=400&q=75" class="city-img" alt="Puducherry" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Puducherry</div>
                                <div class="city-desc">The French Riviera of the East. Colourful villas, promenades and pristine beaches.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹10,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/andaman.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=400&q=75" class="city-img" alt="Andaman" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Andaman</div>
                                <div class="city-desc">Crystal waters, coral reefs & white sand beaches. India's tropical island paradise.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹25,000</span>
                                    <span class="city-nights">6N/7D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/varkala.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=400&q=75" class="city-img" alt="Varkala" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Varkala</div>
                                <div class="city-desc">Cliff-top cafes, sunset views and Ayurvedic spas on Kerala's dramatic shoreline.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹11,000</span>
                                    <span class="city-nights">4N/5D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/kovalam.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&q=75" class="city-img" alt="Kovalam" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Kovalam</div>
                                <div class="city-desc">Kerala's crescent beaches with lighthouse walks, catamaran rides and fresh seafood.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹12,000</span>
                                    <span class="city-nights">4N/5D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/diu.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1621544402532-78e858b96424?w=400&q=75" class="city-img" alt="Diu" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Diu</div>
                                <div class="city-desc">The hidden gem. Portuguese forts, calm beaches and a unique blend of cultures.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹8,500</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="beach">
                    <a href="domestic/tarkarli.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?w=400&q=75" class="city-img" alt="Tarkarli" loading="lazy">
                                <span class="city-category-badge badge-beach">Beach</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Tarkarli</div>
                                <div class="city-desc">Maharashtra's best-kept secret. Scuba diving in India's clearest waters.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹8,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- PLAINS -->
                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains" id="plains">
                    <a href="domestic/delhi.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1587474260584-136574528ed5?w=400&q=75" class="city-img" alt="Delhi" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Delhi</div>
                                <div class="city-desc">India's capital — Red Fort, Qutub Minar and the most diverse food scene in the country.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹8,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/agra.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1564507592333-c60657eea523?w=400&q=75" class="city-img" alt="Agra" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Agra</div>
                                <div class="city-desc">Home of the Taj Mahal — love immortalised in marble, a UNESCO World Heritage wonder.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹7,500</span>
                                    <span class="city-nights">2N/3D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/jaipur.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1477587458883-47145ed31805?w=400&q=75" class="city-img" alt="Jaipur" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Jaipur</div>
                                <div class="city-desc">The Pink City. Amber Fort, bazaars bursting with colour and royal Rajput heritage.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹9,500</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/udaipur.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1585136917228-c2d9c9e22beb?w=400&q=75" class="city-img" alt="Udaipur" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Udaipur</div>
                                <div class="city-desc">The City of Lakes. Palace on water, romantic sunsets and Rajasthan's finest cuisine.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹11,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/varanasi.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1561361513-2d000a50f0dc?w=400&q=75" class="city-img" alt="Varanasi" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Varanasi</div>
                                <div class="city-desc">The spiritual heart of India. Ganga Aarti, ancient ghats and thousand-year-old temples.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹9,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/amritsar.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1588416936097-41850ab3d86d?w=400&q=75" class="city-img" alt="Amritsar" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Amritsar</div>
                                <div class="city-desc">Golden Temple, Wagah border ceremony and the finest Punjabi culinary treasures.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹8,500</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/kolkata.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=75" class="city-img" alt="Kolkata" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Kolkata</div>
                                <div class="city-desc">City of Joy. Howrah Bridge, Victoria Memorial and the intellectual soul of India.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹9,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 city-item show" data-cat="plains">
                    <a href="domestic/chennai.php" class="city-card-link">
                        <div class="city-card">
                            <div class="city-img-wrap">
                                <img src="https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=400&q=75" class="city-img" alt="Chennai" loading="lazy">
                                <span class="city-category-badge badge-plains">Plains</span>
                            </div>
                            <div class="city-body">
                                <div class="city-name">Chennai</div>
                                <div class="city-desc">Gateway to South India. Classical temples, Marina Beach and Dravidian culture.</div>
                                <div class="city-meta">
                                    <span class="city-price">From ₹10,000</span>
                                    <span class="city-nights">3N/4D</span>
                                    <span class="city-arrow"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div><!-- /row -->
        </div>
    </section>

    <!-- CTA -->
    <section class="dest-cta">
        <div class="container">
            <h2 class="text-white">Can't Decide? Let Us Plan For You.</h2>
            <p>Our travel experts craft personalised domestic itineraries that fit your budget, timeline & interests.</p>
            <a href="index.php#contact" class="btn olive">Get a Custom Quote</a>
        </div>
    </section>

</main>

<?php include "footer.php"; ?>

<script>
// Category tile smooth scroll to filter
document.querySelectorAll('.smooth-tile').forEach(function(tile) {
    tile.addEventListener('click', function(e) {
        e.preventDefault();
        var filter = this.getAttribute('data-filter');
        // activate tab
        document.querySelectorAll('#domesticFilter .tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
            if (btn.getAttribute('data-filter') === filter) btn.classList.add('active');
        });
        // filter cards
        filterCities(filter);
        // smooth scroll to grid
        document.getElementById('cities-grid').scrollIntoView({ behavior: 'smooth' });
    });
});

// Filter tab logic
document.querySelectorAll('#domesticFilter .tab-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('#domesticFilter .tab-btn').forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');
        filterCities(this.getAttribute('data-filter'));
    });
});

function filterCities(filter) {
    var items = document.querySelectorAll('.city-item');
    items.forEach(function(item) {
        if (filter === 'all' || item.getAttribute('data-cat') === filter) {
            item.classList.add('show');
        } else {
            item.classList.remove('show');
        }
    });
}

// Show all on load
filterCities('all');
</script>
