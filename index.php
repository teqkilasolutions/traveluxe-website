
<!DOCTYPE html>
<html lang="zxx">
   <head>
      <!-- Meta Tags -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
      <meta name="description" content="Mrittik is a Modern Architecture Theme">
      <meta name="author" content="">
       <?php include "header.php"; ?>
      <main class="wrapper">
         <style>
            section.banner-content {
            overflow: unset;
            }
            section.banner-content {
            /* background-image: url(images/slide4.jpg); */
            background-size: cover;
            background-repeat: no-repeat;
            position: relative;
            padding-bottom: 20vh;
            overflow: hidden;
            padding-top:0;
            height:100vh;
            }
            .mui-style-1aoi7ae {
            background: linear-gradient(#000 3%, rgba(0, 0, 0, 0.7), #000 95%);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: auto;
            z-index: 1;
            overflow: hidden;
            height: 100%;
            opacity: 0.7;
            }
            #video-bg {
            width: 100vw;
            min-width: 100%;
            height: 100vh;
            -o-object-fit: cover;
            object-fit: cover;
            }
            .v-middle {
            padding-top: 100px;
            position: absolute;
            width: 100%;
            top: 50%;
            left: 50%; 
            -webkit-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
            z-index: 9;
            }
            .videoBanner .inputparent{
            position: relative; width: 65%; margin: 0 auto;
            }
            .videoBanner input{
            margin-top: 30px;
            background: #fff;
            border-radius: 40px;
            height: 50px;
            width: 100%; /* Adjusted to fit container */
            border: 2px solid #a6a182;
            padding-left: 40px; /* Space for the icon */
            position: relative;
            }
            .search-icon {
            position: absolute;
            top: 50%;
            left: 15px; /* Icon's position inside the input */
            transform: translateY(-50%);
            color: #a6a182; /* Match your design color */
            font-size: 16px;
            z-index: 1;
            }
            .akuSecond{
            color:#a6a182 !important
            }
            body.bg-dark.bg-white p {
            color: #54595f;
            }
         </style>
         <section class="videoBanner bg-black banner-content">
            <div class="MuiBox-root mui-style-1aoi7ae"></div>
            <div>
               <video autoplay muted loop id="video-bg">
                  <source src="video.mp4" type="video/mp4">
               </video>
            </div>
            <div class="v-middle">
               <div class="container">
                  <div class="row justify-content-center">
                     <div class="col-lg-8 col-md-8 mt-30 text-center">
                        <div>
                           <h1 class="text-white">Plan a <span class="akuSecond"> Hassle-free</span> holiday </h1>
                        </div>
                        <div class="inputparent" style="cursor:pointer;" onclick="window.location.href='search.php'">
                           <i class="bi bi-search search-icon"></i>
                           <input class="form-control form-control-lg" id="heroSearch" type="text"
                               placeholder="Search countries, cities, destinations..."
                               readonly style="cursor:pointer;"
                               onfocus="window.location.href='search.php'">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- WHY CHOOSE TRAVELUXE -->
         <section class="why-us-section">
            <style>
               .why-us-section {
                  background: #0a0a0a;
                  padding: 80px 0 60px;
                  position: relative;
                  overflow: hidden;
               }
               .why-us-section::before {
                  content: '';
                  position: absolute;
                  inset: 0;
                  background: radial-gradient(ellipse at 50% 0%, rgba(166,161,130,0.07) 0%, transparent 65%);
                  pointer-events: none;
               }
               .why-us-title {
                  text-align: center;
                  font-size: clamp(1.6rem, 3vw, 2.4rem);
                  font-weight: 800;
                  color: #fff;
                  letter-spacing: 1px;
                  margin-bottom: 55px;
               }
               .why-us-title span { color: #a6a182; }
               .why-us-grid {
                  display: grid;
                  grid-template-columns: 1fr auto 1fr;
                  gap: 0 30px;
                  align-items: center;
               }
               .why-us-stats {
                  display: flex;
                  flex-direction: column;
                  gap: 30px;
               }
               .why-stat-card {
                  display: flex;
                  align-items: center;
                  gap: 18px;
                  background: rgba(255,255,255,0.03);
                  border: 1px solid rgba(255,255,255,0.07);
                  border-radius: 12px;
                  padding: 20px 24px;
                  transition: border-color 0.3s, transform 0.3s;
               }
               .why-stat-card:hover {
                  border-color: rgba(166,161,130,0.4);
                  transform: translateX(6px);
               }
               .why-stats-right .why-stat-card:hover { transform: translateX(-6px); }
               .why-stat-icon {
                  width: 52px; height: 52px;
                  background: rgba(166,161,130,0.1);
                  border-radius: 50%;
                  display: flex; align-items: center; justify-content: center;
                  font-size: 1.4rem;
                  flex-shrink: 0;
               }
               .why-stat-num {
                  font-size: 2rem;
                  font-weight: 800;
                  color: #a6a182;
                  line-height: 1;
                  margin-bottom: 3px;
               }
               .why-stat-label {
                  font-size: 0.82rem;
                  color: #888;
                  text-transform: uppercase;
                  letter-spacing: 1px;
               }
               /* Center Award */
               .why-award-center {
                  text-align: center;
                  padding: 20px;
               }
               .award-laurel {
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  gap: 10px;
                  margin-bottom: 12px;
               }
               .award-laurel svg { width: 60px; height: 80px; opacity: 0.85; }
               .award-inner {
                  display: flex;
                  flex-direction: column;
                  align-items: center;
               }
               .award-tag {
                  font-size: 10px;
                  letter-spacing: 3px;
                  font-weight: 700;
                  color: #a6a182;
                  text-transform: uppercase;
                  margin-bottom: 10px;
               }
               .award-text {
                  font-size: 1.15rem;
                  font-weight: 700;
                  color: #fff;
                  line-height: 1.4;
               }
               /* Google Rating Row */
               .why-rating-row {
                  margin-top: 50px;
                  text-align: center;
                  border-top: 1px solid rgba(255,255,255,0.07);
                  padding-top: 40px;
               }
               .google-rating-badge {
                  display: inline-flex;
                  align-items: center;
                  gap: 10px;
                  background: rgba(255,255,255,0.04);
                  border: 1px solid rgba(255,255,255,0.1);
                  border-radius: 40px;
                  padding: 10px 24px;
                  margin-bottom: 24px;
               }
               .google-g {
                  width: 28px; height: 28px;
                  background: #fff;
                  border-radius: 50%;
                  display: flex; align-items: center; justify-content: center;
                  font-weight: 800;
                  font-size: 14px;
                  color: #4285f4;
                  flex-shrink: 0;
               }
               .rating-num { font-size: 1.3rem; font-weight: 700; color: #fff; }
               .rating-star { color: #fbbc04; font-size: 1rem; }
               .rating-count { font-size: 0.85rem; color: #888; }
               /* Review Strip */
               .review-strip-wrap {
                  overflow: hidden;
                  margin-top: 28px;
                  -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
                  mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
               }
               .review-strip-track {
                  display: flex;
                  gap: 18px;
                  width: max-content;
                  animation: reviewScroll 40s linear infinite;
               }
               .review-strip-track:hover { animation-play-state: paused; }
               @keyframes reviewScroll {
                  0%   { transform: translateX(0); }
                  100% { transform: translateX(-50%); }
               }
               .review-card {
                  background: rgba(255,255,255,0.04);
                  border: 1px solid rgba(255,255,255,0.08);
                  border-radius: 14px;
                  padding: 20px 22px;
                  width: 300px;
                  flex-shrink: 0;
                  text-align: left;
                  transition: border-color 0.3s;
               }
               .review-card:hover { border-color: rgba(166,161,130,0.35); }
               .review-stars { color: #fbbc04; font-size: 0.85rem; margin-bottom: 10px; }
               .review-text {
                  font-size: 0.83rem;
                  color: #bbb;
                  line-height: 1.65;
                  font-style: italic;
                  margin-bottom: 14px;
               }
               .review-author {
                  font-size: 0.78rem;
                  color: #a6a182;
                  font-weight: 700;
               }
               .review-dest { font-size: 0.72rem; color: #666; font-weight: 400; }
               @media (max-width: 991px) {
                  .why-us-grid { grid-template-columns: 1fr; }
                  .why-award-center { order: -1; border-bottom: 1px solid rgba(255,255,255,0.07); padding-bottom: 30px; margin-bottom: 10px; }
                  .why-stat-card:hover, .why-stats-right .why-stat-card:hover { transform: none; }
               }
            </style>
            <div class="container">
               <h2 class="why-us-title" data-aos="fade-up" data-aos-duration="600">Why Choose <span>Traveluxe?</span></h2>
               <div class="why-us-grid">
                  <!-- LEFT STATS -->
                  <div class="why-us-stats" data-aos="fade-right" data-aos-duration="700">
                     <div class="why-stat-card">
                        <div class="why-stat-icon">🧳</div>
                        <div>
                           <div class="why-stat-num">100%</div>
                           <div class="why-stat-label">Customisation</div>
                        </div>
                     </div>
                     <div class="why-stat-card">
                        <div class="why-stat-icon">🤝</div>
                        <div>
                           <div class="why-stat-num">24×7</div>
                           <div class="why-stat-label">Concierge Support</div>
                        </div>
                     </div>
                  </div>
                  <!-- CENTER AWARD -->
                  <div class="why-award-center" data-aos="zoom-in" data-aos-duration="800">
                     <div class="award-laurel">
                        <!-- Left laurel SVG -->
                        <svg viewBox="0 0 60 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M30 90 Q15 70 10 50 Q5 30 18 15 Q22 25 20 38 Q25 20 35 12 Q32 28 28 40 Q35 22 45 18 Q38 32 32 45 Q40 30 50 28 Q42 40 34 52 Q42 38 52 38 Q44 50 35 60 Q43 48 52 50 Q44 62 35 70 Q40 60 48 62 Q40 74 30 80Z" fill="#a6a182"/>
                        </svg>
                        <div class="award-inner">
                           <span class="award-tag">Awarded</span>
                           <div class="award-text">The Best International<br>Holiday Brand in India</div>
                        </div>
                        <!-- Right laurel SVG (mirrored) -->
                        <svg viewBox="0 0 60 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="transform:scaleX(-1)">
                           <path d="M30 90 Q15 70 10 50 Q5 30 18 15 Q22 25 20 38 Q25 20 35 12 Q32 28 28 40 Q35 22 45 18 Q38 32 32 45 Q40 30 50 28 Q42 40 34 52 Q42 38 52 38 Q44 50 35 60 Q43 48 52 50 Q44 62 35 70 Q40 60 48 62 Q40 74 30 80Z" fill="#a6a182"/>
                        </svg>
                     </div>
                  </div>
                  <!-- RIGHT STATS -->
                  <div class="why-us-stats why-stats-right" data-aos="fade-left" data-aos-duration="700">
                     <div class="why-stat-card">
                        <div class="why-stat-icon">👍</div>
                        <div>
                           <div class="why-stat-num">95%</div>
                           <div class="why-stat-label">Visa Success Rate</div>
                        </div>
                     </div>
                     <div class="why-stat-card">
                        <div class="why-stat-icon">👥</div>
                        <div>
                           <div class="why-stat-num">150k+</div>
                           <div class="why-stat-label">Happy Travellers</div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- GOOGLE RATING + TESTIMONIAL -->
               <div class="why-rating-row" data-aos="fade-up" data-aos-duration="700">
                  <div class="google-rating-badge">
                     <div class="google-g">G</div>
                     <span class="rating-num">4.6/5</span>
                     <span class="rating-star">★★★★★</span>
                     <span class="rating-count">8,250+ reviews</span>
                  </div>
                  <!-- SCROLLING REVIEWS -->
                  <div class="review-strip-wrap">
                     <div class="review-strip-track" id="reviewTrack">
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"No words can express how amazing our Maldives trip was! Traveluxe made every single detail absolutely flawless — from the seaplane to the overwater villa."</p>
                           <div class="review-author">Priya Sharma <span class="review-dest">· Maldives Honeymoon</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"Bali was beyond our dreams. The jungle villa, the private Tanah Lot sunset tour — every moment felt curated just for us. Will book again for our anniversary!"</p>
                           <div class="review-author">Rahul & Sneha Verma <span class="review-dest">· Bali Honeymoon</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"Switzerland in winter is magical. Jungfraujoch in the snow, the Matterhorn at sunrise — Traveluxe planned every train, every hotel, every surprise. Perfection."</p>
                           <div class="review-author">Amit Kapoor <span class="review-dest">· Switzerland Tour</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"Dubai exceeded every expectation. The desert safari with private dinner under the stars was the highlight. Our visa was sorted in 2 days. Absolutely seamless."</p>
                           <div class="review-author">Kavya & Rohan Nair <span class="review-dest">· Dubai Package</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"The Europe Grand Tour was everything we hoped for. Paris to Rome in 10 days — Traveluxe handled every train, hotel check-in, and city guide. Zero stress, 100% romance."</p>
                           <div class="review-author">Deepika Mehta <span class="review-dest">· Europe Grand Tour</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"Santorini at sunset from our cave villa terrace. That is all I need to say. Traveluxe booked us the best room with the best view. We will be back."</p>
                           <div class="review-author">Arjun & Pooja Singh <span class="review-dest">· Greece Honeymoon</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"Thailand with Traveluxe was incredible value. The Phi Phi Islands longtail boat, the Phang Nga Bay kayaking — all perfectly organised. Best trip of our lives."</p>
                           <div class="review-author">Shreya Pillai <span class="review-dest">· Thailand Package</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"We were nervous first-time international travellers. Traveluxe held our hand through every step — visas, transfers, hotels. We felt like VIPs the entire trip."</p>
                           <div class="review-author">Manish & Asha Gupta <span class="review-dest">· Singapore Trip</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"The Ella train ride through Sri Lanka's tea country is something we will never forget. Traveluxe got us the best seats and the best itinerary. Unreal experience."</p>
                           <div class="review-author">Vikram Rajan <span class="review-dest">· Sri Lanka Honeymoon</span></div>
                        </div>
                        <div class="review-card">
                           <div class="review-stars">★★★★★</div>
                           <p class="review-text">"Sleeping under the Northern Lights in a glass igloo in Finland was a bucket list dream. Traveluxe made it happen. The husky safari was the cherry on top!"</p>
                           <div class="review-author">Neha & Suresh Iyer <span class="review-dest">· Finland Honeymoon</span></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <section class="funfacts bg_1" id="funfacts">
            <div class="container">
               <div class="row">
                  <div class="col">
                     <div class="funfacts_inner">
                        <div class="funfact2 d-flex align-items-center">
                           <div class="fun_img">
                              <img src="assets/img/fact-1.png" alt="img">
                           </div>
                           <div class="funfact_content">
                              <p>LUXURY ESCAPES</p>
                              <div class="d-flex align-items-center">
                                 <h2 class="fun-number" data-target="60" data-suffix="+">0</h2>
                              </div>
                           </div>
                        </div>
                        <div class="funfact2 d-flex align-items-center">
                           <div class="fun_img">
                              <img src="assets/img/fact-2.png" alt="img">
                           </div>
                           <div class="funfact_content">
                              <p>BRANCHES</p>
                              <div class="d-flex align-items-center">
                                 <h2 class="fun-number" data-target="1" data-suffix="">0</h2>
                              </div>
                           </div>
                        </div>
                        <div class="funfact2 d-flex align-items-center">
                           <div class="fun_img">
                              <img src="assets/img/fact-3.png" alt="img">
                           </div>
                           <div class="funfact_content">
                              <p>VISA SUCCESS RATE</p>
                              <div class="d-flex align-items-center">
                                 <h2 class="fun-number" data-target="96" data-suffix="%">0</h2>
                              </div>
                           </div>
                        </div>
                        <div class="funfact2 d-flex align-items-center">
                           <div class="fun_img">
                              <img src="assets/img/fact-4.png" alt="img">
                           </div>
                           <div class="funfact_content">
                              <p>HAPPY CLIENTS</p>
                              <div class="d-flex align-items-center">
                                 <h2 class="fun-number" data-target="1111" data-suffix="+">0</h2>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- TRAVELUXE DESTINATIONS -->
         <section id="destinations" style="background:#080808;padding:80px 0 60px;position:relative;">
            <style>
            .txd-row-wrap { overflow:hidden; margin-bottom:10px; }
            .txd-row-track { display:flex; gap:10px; width:max-content; }
            .txd-row-track:hover { animation-play-state:paused; }
            .txd-row-ltr { animation:txdLTR 70s linear infinite; }
            .txd-row-rtl { animation:txdRTL 70s linear infinite; }
            @keyframes txdLTR { 0%{transform:translateX(-50%)} 100%{transform:translateX(0)} }
            @keyframes txdRTL { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
            .txd-sc:hover img { transform:scale(1.07) !important; }
            </style>
            <div class="container">
               <div style="text-align:center;margin-bottom:40px;">
                  <h2 style="font-size:clamp(1.6rem,3vw,2.6rem);font-weight:800;color:#fff;letter-spacing:2px;text-transform:uppercase;margin-bottom:8px;">TRAVELUXE <span style="color:#a6a182;">DESTINATIONS</span></h2>
                  <p style="font-size:0.88rem;color:#555;letter-spacing:1.5px;text-transform:uppercase;margin:0;">Handpicked escapes, curated for the discerning traveller</p>
               </div>
            </div>
            <!-- Row 1 — left to right -->
            <div class="txd-row-wrap" style="margin-bottom:10px;">
               <div class="txd-row-track txd-row-ltr" id="txdR1">
                  <a href="destinations/maldives.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=500&q=80" alt="Maldives" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Maldives</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 90,000</div></div></a>
                  <a href="destinations/bali.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=500&q=80" alt="Bali" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Bali</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 70,000</div></div></a>
                  <a href="destinations/thailand.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=500&q=80" alt="Thailand" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Thailand</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 55,000</div></div></a>
                  <a href="destinations/singapore.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=500&q=80" alt="Singapore" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Singapore</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 65,000</div></div></a>
                  <a href="destinations/vietnam.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=500&q=80" alt="Vietnam" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Vietnam</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 45,000</div></div></a>
                  <a href="destinations/malaysia.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=500&q=80" alt="Malaysia" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Malaysia</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 50,000</div></div></a>
                  <a href="destinations/sri-lanka.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=500&q=80" alt="Sri Lanka" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Sri Lanka</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 40,000</div></div></a>
                  <a href="destinations/dubai.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1518684079-3c830dcef090?w=500&q=80" alt="Dubai" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Dubai</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 85,000</div></div></a>
                  <a href="destinations/abu-dhabi.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1602191571073-f2d42caaf9e5?w=500&q=80" alt="Abu Dhabi" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Abu Dhabi</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 80,000</div></div></a>
               </div>
            </div>
            <!-- Row 2 — right to left -->
            <div class="txd-row-wrap" style="margin-bottom:10px;">
               <div class="txd-row-track txd-row-rtl" id="txdR2">
                  <a href="destinations/turkey.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?w=500&q=80" alt="Turkey" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Turkey</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 75,000</div></div></a>
                  <a href="destinations/switzerland.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=500&q=80" alt="Switzerland" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Switzerland</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,20,000</div></div></a>
                  <a href="destinations/paris.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=500&q=80" alt="Paris" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Paris</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,10,000</div></div></a>
                  <a href="destinations/greece.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?w=500&q=80" alt="Greece" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Greece</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 95,000</div></div></a>
                  <a href="destinations/italy.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=500&q=80" alt="Italy" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Italy</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,05,000</div></div></a>
                  <a href="destinations/spain.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1543785734-4b6e564642f8?w=500&q=80" alt="Spain" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Spain</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,00,000</div></div></a>
                  <a href="destinations/finland.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1565026765220-d3af452d7a4a?w=500&q=80" alt="Finland" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Finland</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,15,000</div></div></a>
                  <a href="destinations/mauritius.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?w=500&q=80" alt="Mauritius" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Mauritius</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 85,000</div></div></a>
                  <a href="destinations/australia.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?w=500&q=80" alt="Australia" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Australia</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,50,000</div></div></a>
               </div>
            </div>
            <!-- Row 3 — left to right -->
            <div class="txd-row-wrap">
               <div class="txd-row-track txd-row-ltr" id="txdR3">
                  <a href="destinations/new-zealand.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1507699622108-4be3abd695ad?w=500&q=80" alt="New Zealand" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">New Zealand</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 1,40,000</div></div></a>
                  <a href="domestic/goa.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=500&q=80" alt="Goa" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Goa</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 18,000</div></div></a>
                  <a href="domestic/manali.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?w=500&q=80" alt="Manali" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Manali</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 22,000</div></div></a>
                  <a href="domestic/leh-ladakh.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1469521669194-babb45599def?w=500&q=80" alt="Leh-Ladakh" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Leh-Ladakh</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 28,000</div></div></a>
                  <a href="domestic/andaman.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=500&q=80" alt="Andaman" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Andaman</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 30,000</div></div></a>
                  <a href="domestic/darjeeling.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1597074866923-dc0589150358?w=500&q=80" alt="Darjeeling" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Darjeeling</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 15,000</div></div></a>
                  <a href="domestic/shimla.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1579722820308-d74e571900a9?w=500&q=80" alt="Shimla" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Shimla</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 18,000</div></div></a>
                  <a href="domestic/gulmarg.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=500&q=80" alt="Gulmarg" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Gulmarg</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 24,000</div></div></a>
                  <a href="domestic/nainital.php" class="txd-sc" style="width:280px;height:185px;flex-shrink:0;border-radius:10px;overflow:hidden;position:relative;text-decoration:none;display:block;"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=500&q=80" alt="Nainital" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s;"><div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8),transparent 55%);"></div><div style="position:absolute;bottom:0;left:0;right:0;padding:12px 14px;"><div style="font-size:.82rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;">Nainital</div><div style="font-size:.68rem;color:#a6a182;font-weight:600;">From INR 14,000</div></div></a>
               </div>
            </div>
            <script>
            // Duplicate each row for seamless infinite scroll
            [‘txdR1’,’txdR2’,’txdR3’,’reviewTrack’].forEach(function(id){
               var el=document.getElementById(id); if(el) el.innerHTML+=el.innerHTML;
            });
            </script>
         </section>
         <section class="contact_us bg-dark-200">
            <div class="container">
               <div class="row justify-content-between">
                  <div class="col-lg-5">
                     <div class="section-header">
                        <h2 class="text-white text-uppercase mb-4">Let US KNOW !</h2>
                        <p class="$gray-600">Thank you for considering Traveluxe for your travel needs. We are here to assist you in creating unforgettable travel experiences. Feel free to contact us using the information below, and our dedicated team will be delighted to help.</p>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="home_contact">
                        <form action="contact.php" method="POST">
                           <input class="form-control form-control-lg" name="name" id="name" type="text" placeholder="Your Name*" required aria-label=".form-control-lg example">
                           <input class="form-control form-control-lg" name="phone" id="phone" type="number" placeholder="Your Phone No" aria-label=".form-control-lg example">
                           <input class="form-control form-control-lg" name="email" id="email" type="email" placeholder="Your Email*" required aria-label=".form-control-lg example">
                           <textarea class="form-control pt-4" name="message" id="message" placeholder="Your Message" rows="3"></textarea>
                           <div class="btn_group">
                              <button type="submit" class="btn olive">Send Mail</button>  
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
               <!-- Clients Logo -->
               <div class="partner_flex">
                  <div class="partner_content">
                     <img src="assets/img/hotels/hil2.png" alt="img">
                     <img src="assets/img/hotels/hil1.png" alt="img">
                  </div>
                  <div class="partner_content">
                     <img src="assets/img/hotels/rad2.png" alt="img">
                     <img src="assets/img/hotels/rad1.png" alt="img">
                  </div>
                  <div class="partner_content">
                     <img src="assets/img/hotels/hyat2.png" alt="img">
                     <img src="assets/img/hotels/hyat1.png" alt="img">
                  </div>
                  <div class="partner_content">
                     <img src="assets/img/hotels/cen2.png" alt="img">
                     <img src="assets/img/hotels/cen1.png" alt="img">
                  </div>
                  <div class="partner_content">
                     <img src="assets/img/hotels/mar2.png" alt="img">
                     <img src="assets/img/hotels/mar1.png" alt="img">
                  </div>
               </div>
            </div>
            <!-- Section Grid Lines -->
            <ul class="grid_lines d-none d-md-flex justify-content-between">
               <li class="grid_line"></li>
               <li class="grid_line"></li>
               <li class="grid_line"></li>
               <li class="grid_line"></li>
               <li class="grid_line"></li>
               <li class="grid_line"></li>
               <li class="grid_line"></li>
            </ul>
         </section>
      </main>
     <?php include "footer.php"; ?>
<style>
/* Keep all 4 funfacts in one row */
#funfacts .funfacts_inner {
    flex-wrap: nowrap;
    justify-content: space-between;
    gap: 0;
}
#funfacts .funfact2 {
    flex: 1 1 0;
    min-width: 0;
}
@media (max-width: 576px) {
    #funfacts .funfacts_inner { flex-wrap: wrap; }
    #funfacts .funfact2 { flex: 0 0 50%; }
}
</style>
