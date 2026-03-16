<?php
/**
 * TRAVELUXE — Shared Destination Page Template
 * Used by all individual destination/city/honeymoon pages.
 * The calling page must set $dest array before including this file.
 *
 * $dest keys:
 *   title, subtitle, tagline, description, hero_img, price, duration, type (explore|domestic|honeymoon)
 *   highlights: [['icon','label','value'], ...]
 *   itinerary: [['day','title','summary','morning','afternoon','evening'], ...]
 *   packages: [['name','price','nights','includes'=>[...], 'featured'=>bool], ...]
 *   gallery: [url, url, ...] (6 urls)
 *   root: relative path to root, e.g. '../' or '../../'
 */

$root = isset($dest['root']) ? $dest['root'] : '../';
$type_label = ['explore'=>'International Destination','domestic'=>'Domestic Package','honeymoon'=>'Honeymoon Package'];
$label = $type_label[$dest['type'] ?? 'explore'] ?? 'Travel Package';

// Default highlights if not set
if (empty($dest['highlights'])) {
    $dest['highlights'] = [
        ['bi-calendar3','Best Time','Oct – Mar'],
        ['bi-airplane','Nearest Airport',$dest['airport'] ?? 'Check with us'],
        ['bi-clock','Duration',$dest['duration'] ?? '6N/7D'],
        ['bi-currency-rupee','Starting Price',$dest['price'] ?? 'Contact Us'],
        ['bi-thermometer-sun','Climate',$dest['climate'] ?? 'Pleasant'],
        ['bi-translate','Language',$dest['language'] ?? 'Local'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="description" content="Book <?php echo htmlspecialchars($dest['title']); ?> packages with Traveluxe — <?php echo htmlspecialchars($dest['tagline'] ?? ''); ?>">
    <title><?php echo htmlspecialchars($dest['title']); ?> Packages - Traveluxe</title>
    <link rel="stylesheet" href="<?php echo $root; ?>assets/fonts/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/menu/ma5-menu.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/select2/css/select2.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/jquery_ui/style.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/cursor-effect/cursor-effect.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/aos/aos.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/plugins/fancybox/jquery.fancybox.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $root; ?>assets/css/itinerary.css">
    <link rel="icon" href="<?php echo $root; ?>assets/img/favicon.png" type="image/png">
    <title>TRAVELUXE - Travel With Luxury</title>
</head>
<?php
// Manually output body start + header since include paths differ in subdirs
// We include header.php from root which has hard-coded relative paths
ob_start();
include($root . 'header.php');
$header_html = ob_get_clean();
// Fix relative asset/page paths that header.php outputs (written for root-level context)
$header_html = preg_replace('/(href|src)="(?!https?:\/\/|\/\/|#|\/|mailto:)/', '$1="' . $root, $header_html);
echo $header_html;
?>
<main class="wrapper">

    <!-- HERO BANNER -->
    <section class="destination-hero" style="background-image: url('<?php echo htmlspecialchars($dest['hero_img']); ?>');">
        <div class="container hero-content">
            <nav class="dest-breadcrumb mb-3" style="background:transparent;padding:0;">
                <a href="<?php echo $root; ?>index.php">Home</a>
                <span>/</span>
                <a href="<?php echo $root; ?><?php echo $dest['type']==='domestic'?'domestic-packages':($dest['type']==='honeymoon'?'honeymoon-packages':'explore-destinations'); ?>.php"><?php echo $label; ?></a>
                <span>/</span>
                <span style="color:#fff;"><?php echo htmlspecialchars($dest['title']); ?></span>
            </nav>
            <span style="display:inline-block;border:1px solid #a6a182;color:#a6a182;font-size:10px;letter-spacing:3px;text-transform:uppercase;padding:4px 12px;margin-bottom:14px;"><?php echo $label; ?></span>
            <h1 class="text-white"><?php echo htmlspecialchars($dest['title']); ?></h1>
            <p style="color:rgba(255,255,255,0.8);font-size:1rem;max-width:500px;margin-top:8px;"><?php echo htmlspecialchars($dest['tagline'] ?? ''); ?></p>
            <div class="hero-meta mt-3">
                <span><i class="bi bi-currency-rupee"></i><?php echo htmlspecialchars($dest['price']); ?></span>
                <span><i class="bi bi-clock"></i><?php echo htmlspecialchars($dest['duration']); ?></span>
                <?php if (!empty($dest['type_tag'])): ?>
                <span><i class="bi bi-tag"></i><?php echo htmlspecialchars($dest['type_tag']); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- HIGHLIGHTS STRIP -->
    <section class="dest-highlights">
        <div class="container">
            <div class="row justify-content-center">
                <?php foreach ($dest['highlights'] as $h): ?>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="highlight-item">
                        <i class="bi <?php echo $h[0]; ?>"></i>
                        <h5><?php echo htmlspecialchars($h[1]); ?></h5>
                        <p><?php echo htmlspecialchars($h[2]); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- OVERVIEW -->
    <section class="dest-overview">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-7">
                    <span class="overview-badge"><?php echo $label; ?></span>
                    <h2 class="text-white">About <?php echo htmlspecialchars($dest['title']); ?></h2>
                    <?php foreach (explode("\n", $dest['description']) as $para): ?>
                        <?php if (trim($para)): ?><p><?php echo htmlspecialchars(trim($para)); ?></p><?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <div class="col-lg-5 ps-lg-5 pt-4 pt-lg-0">
                    <!-- Quick Enquiry Card -->
                    <div style="background:#0d0d0d;border:1px solid rgba(166,161,130,0.3);border-radius:10px;padding:30px;">
                        <h5 class="text-white mb-3">Quick Enquiry</h5>
                        <p style="color:#888;font-size:0.85rem;margin-bottom:20px;">Interested in <?php echo htmlspecialchars($dest['title']); ?>? Drop us your details and we'll get back within 2 hours.</p>
                        <form action="<?php echo $root; ?>contact.php" method="POST">
                            <input type="hidden" name="destination" value="<?php echo htmlspecialchars($dest['title']); ?>">
                            <input class="form-control form-control-lg mb-3" name="name" type="text" placeholder="Your Name*" required>
                            <input class="form-control form-control-lg mb-3" name="phone" type="tel" placeholder="Phone Number*" required>
                            <input class="form-control form-control-lg mb-3" name="email" type="email" placeholder="Email Address">
                            <select class="form-control form-control-lg mb-3" name="budget" style="background:#1a1a1a;color:#fff;border:1px solid rgba(255,255,255,0.15);">
                                <option value="">Select Budget (per person)</option>
                                <option>Under ₹30,000</option>
                                <option>₹30,000 – ₹60,000</option>
                                <option>₹60,000 – ₹1,00,000</option>
                                <option>₹1,00,000 – ₹2,00,000</option>
                                <option>Above ₹2,00,000</option>
                            </select>
                            <div class="btn_group">
                                <button type="submit" class="btn olive w-100">Get Free Quote</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PACKAGES -->
    <?php if (!empty($dest['packages'])): ?>
    <section class="package-cards-section" style="background:rgba(255,255,255,0.02);border-top:1px solid rgba(255,255,255,0.06);">
        <div class="container">
            <div class="section-header text-center has_line mb-5">
                <h2 class="text-white">CHOOSE YOUR PACKAGE</h2>
                <p class="text-gray-600">All packages include flights, accommodation, transfers and daily breakfast.</p>
            </div>
            <div class="row justify-content-center">
                <?php foreach ($dest['packages'] as $pkg): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="package-card <?php echo !empty($pkg['featured']) ? 'featured' : ''; ?>">
                        <?php if (!empty($pkg['featured'])): ?>
                        <div class="featured-badge">Most Popular</div>
                        <?php endif; ?>
                        <h4><?php echo htmlspecialchars($pkg['name']); ?></h4>
                        <div class="price"><?php echo htmlspecialchars($pkg['price']); ?> <span>/ per person</span></div>
                        <ul>
                            <?php foreach ($pkg['includes'] as $inc): ?>
                            <li><i class="bi bi-check-circle-fill"></i><?php echo htmlspecialchars($inc); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?php echo $root; ?>index.php#contact" class="btn <?php echo !empty($pkg['featured']) ? 'olive' : 'gray'; ?> w-100">Book This Package</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ITINERARY -->
    <?php if (!empty($dest['itinerary'])): ?>
    <section class="itinerary-section">
        <div class="container">
            <span class="section-badge">Day by Day</span>
            <h2>Your <?php echo htmlspecialchars($dest['title']); ?> Itinerary</h2>
            <p class="section-desc">A carefully crafted journey — every day planned to perfection.</p>

            <div class="itinerary-accordion">
                <?php foreach ($dest['itinerary'] as $i => $day): ?>
                <div class="itin-day <?php echo $i === 0 ? 'active' : ''; ?>">
                    <div class="itin-day-header" onclick="toggleDay(this)">
                        <div class="day-number">Day <?php echo $i+1; ?></div>
                        <div class="day-title">
                            <h5><?php echo htmlspecialchars($day['title']); ?></h5>
                            <p><?php echo htmlspecialchars($day['summary']); ?></p>
                        </div>
                        <i class="bi bi-chevron-down toggle-icon"></i>
                    </div>
                    <div class="itin-day-body">
                        <div class="time-slot">
                            <div class="slot-icon"><i class="bi bi-sunrise"></i></div>
                            <div class="slot-content">
                                <h6>Morning</h6>
                                <p><?php echo htmlspecialchars($day['morning']); ?></p>
                            </div>
                        </div>
                        <div class="time-slot">
                            <div class="slot-icon"><i class="bi bi-sun"></i></div>
                            <div class="slot-content">
                                <h6>Afternoon</h6>
                                <p><?php echo htmlspecialchars($day['afternoon']); ?></p>
                            </div>
                        </div>
                        <div class="time-slot">
                            <div class="slot-icon"><i class="bi bi-moon-stars"></i></div>
                            <div class="slot-content">
                                <h6>Evening</h6>
                                <p><?php echo htmlspecialchars($day['evening']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- GALLERY -->
    <?php if (!empty($dest['gallery'])): ?>
    <section class="dest-gallery" style="background:rgba(255,255,255,0.02);border-top:1px solid rgba(255,255,255,0.06);">
        <div class="container">
            <div class="section-header text-center has_line mb-5">
                <h2 class="text-white"><?php echo strtoupper(htmlspecialchars($dest['title'])); ?> IN PICTURES</h2>
            </div>
            <div class="gallery-grid">
                <?php foreach (array_slice($dest['gallery'], 0, 6) as $gi => $gimg): ?>
                <div class="gallery-item <?php echo $gi === 0 || $gi === 3 ? 'wide' : ''; ?>">
                    <img src="<?php echo htmlspecialchars($gimg); ?>" alt="<?php echo htmlspecialchars($dest['title']); ?> Gallery" loading="lazy">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="dest-cta">
        <div class="container">
            <h2 class="text-white">Ready to Visit <?php echo htmlspecialchars($dest['title']); ?>?</h2>
            <p>Our travel experts are here to help you create the perfect <?php echo htmlspecialchars($dest['title']); ?> experience.</p>
            <a href="<?php echo $root; ?>index.php#contact" class="btn olive">Plan My Trip</a>
        </div>
    </section>

</main>
<?php
ob_start();
include($root . 'footer.php');
$footer_html = ob_get_clean();
// Fix relative asset paths in footer.php
$footer_html = preg_replace('/(href|src)="(?!https?:\/\/|\/\/|#|\/|mailto:)/', '$1="' . $root, $footer_html);
echo $footer_html;
?>
<script>
function toggleDay(header) {
    var day = header.parentElement;
    var isActive = day.classList.contains('active');
    document.querySelectorAll('.itin-day').forEach(function(d) { d.classList.remove('active'); });
    if (!isActive) day.classList.add('active');
}
// Smooth scroll for nav links
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.smooth-scroll-nav').forEach(function(link) {
        link.addEventListener('click', function(e) {
            var href = this.getAttribute('href');
            if (href.indexOf('#') !== -1) {
                var parts = href.split('#');
                if (parts[0] === '' || parts[0] === window.location.pathname.split('/').pop()) {
                    e.preventDefault();
                    var el = document.getElementById(parts[1]);
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
});
</script>
