<?php $q = isset($_GET['q']) ? trim($_GET['q']) : ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="description" content="Search destinations — Traveluxe">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <?php include "header.php"; ?>
    <style>
    /* ── HERO ───────────────────────────────────────── */
    .search-hero {
        padding: 120px 0 60px;
        text-align: center;
        background: #080808;
        position: relative;
        overflow: hidden;
    }
    #heroCanvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }
    .search-hero .container {
        position: relative;
        z-index: 1;
    }
    .search-hero h1 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(2.4rem, 5vw, 4rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.5px;
        line-height: 1.1;
        margin-bottom: 10px;
    }
    .search-hero h1 em {
        font-style: italic;
        color: #a6a182;
    }
    .search-hero .sub {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.15rem;
        color: #666;
        letter-spacing: 1px;
        margin-bottom: 36px;
    }

    /* ── SEARCH BAR ─────────────────────────────────── */
    .sw { position: relative; max-width: 560px; margin: 0 auto; }
    .sw input {
        width: 100%;
        height: 54px;
        background: #111;
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 54px;
        padding: 0 54px 0 52px;
        color: #fff;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.25s, box-shadow 0.25s;
    }
    .sw input::placeholder { color: #555; }
    .sw input:focus {
        border-color: #a6a182;
        box-shadow: 0 0 0 3px rgba(166,161,130,0.12);
    }
    .sw .si { position: absolute; left: 19px; top: 50%; transform: translateY(-50%); color: #a6a182; font-size: 1rem; pointer-events: none; }
    .sw .sc { position: absolute; right: 19px; top: 50%; transform: translateY(-50%); color: #555; font-size: 1rem; cursor: pointer; display: none; }

    /* ── AUTOSUGGEST ────────────────────────────────── */
    .sug-box {
        position: absolute; top: calc(100% + 8px); left: 0; right: 0;
        background: #141414; border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 16px 48px rgba(0,0,0,0.6);
        z-index: 9999; display: none;
    }
    .sug-box.open { display: block; }
    .sug-row {
        display: flex; align-items: center; gap: 12px;
        padding: 10px 16px; text-decoration: none; transition: background 0.15s;
    }
    .sug-row:hover, .sug-row.kf { background: rgba(255,255,255,0.05); }
    .sug-row img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .sug-row .sn { color: #fff; font-size: 0.86rem; font-weight: 600; }
    .sug-row .sn strong { color: #a6a182; }
    .sug-row .sc2 { color: #555; font-size: 0.7rem; }
    .sug-empty { padding: 16px; text-align: center; color: #555; font-size: 0.82rem; }

    /* ── CAROUSEL SECTION ───────────────────────────── */
    .carousel-section {
        padding: 50px 0 80px;
        background: #080808;
        overflow: hidden;
    }
    .carousel-label {
        text-align: center;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: #444;
        margin-bottom: 32px;
    }
    .carousel-wrap { overflow: hidden; width: 100%; cursor: grab; }
    .carousel-wrap:active { cursor: grabbing; }
    .carousel-track {
        display: flex;
        gap: 16px;
        width: max-content;
        animation: roll 130s linear infinite;
        padding: 20px 0 28px;
    }
    .carousel-track:hover { animation-play-state: paused; }
    @keyframes roll {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* ── BOARDING PASS TICKET CARD ──────────────────── */
    .tk-card {
        width: 220px;
        flex-shrink: 0;
        border-radius: 14px;
        overflow: visible; /* allow tear-line cutouts to show */
        background: transparent;
        text-decoration: none;
        display: block;
        position: relative;
        transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1),
                    box-shadow 0.4s ease,
                    filter 0.3s;
        filter: drop-shadow(0 6px 20px rgba(0,0,0,0.55));
    }
    .tk-card:hover {
        transform: translateY(-18px) scale(1.05) rotate(-1deg);
        filter: drop-shadow(0 28px 50px rgba(0,0,0,0.75)) drop-shadow(0 0 1px #a6a182);
        z-index: 10;
    }

    /* Main body */
    .tk-body {
        background: #151515;
        border-radius: 14px 14px 0 0;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.09);
        border-bottom: none;
    }
    /* Top airline header */
    .tk-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px 8px;
        background: #1c1c1c;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .tk-airline {
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: #a6a182;
    }
    .tk-bp-label {
        font-size: 8px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #444;
    }
    /* Destination image */
    .tk-img-wrap {
        position: relative;
        height: 148px;
        overflow: hidden;
    }
    .tk-img-wrap img {
        width: 100%; height: 100%; object-fit: cover; display: block;
        transition: transform 0.6s ease;
    }
    .tk-card:hover .tk-img-wrap img { transform: scale(1.07); }
    .tk-img-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.72) 0%, transparent 50%);
    }
    .tk-dest-on-img {
        position: absolute; bottom: 10px; left: 14px; right: 14px;
    }
    .tk-dest-big {
        font-size: 1.15rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: 0.5px;
        text-shadow: 0 1px 6px rgba(0,0,0,0.5);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tk-dest-tag-sm {
        font-size: 0.68rem;
        color: rgba(255,255,255,0.6);
        margin-top: 2px;
    }
    /* Route row */
    .tk-route {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px 10px;
        border-top: 1px solid rgba(255,255,255,0.06);
    }
    .tk-endpoint { text-align: center; }
    .tk-iata {
        font-size: 1.3rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.5px;
        line-height: 1;
    }
    .tk-city-name {
        font-size: 7.5px;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-top: 3px;
        white-space: nowrap;
    }
    .tk-plane-line {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 0;
        padding: 0 6px;
    }
    .tk-line { flex: 1; height: 1px; background: rgba(255,255,255,0.15); }
    .tk-plane-icon {
        font-size: 14px;
        color: #a6a182;
        flex-shrink: 0;
        margin: 0 4px;
    }

    /* ── TEAR / PERFORATION LINE ─────────────────────── */
    .tk-tear {
        position: relative;
        height: 0;
        border-top: 2px dashed rgba(255,255,255,0.12);
        margin: 0;
        background: transparent;
    }
    /* Semicircle cutouts — same colour as page bg */
    .tk-tear::before,
    .tk-tear::after {
        content: '';
        position: absolute;
        width: 18px; height: 18px;
        background: #080808;
        border-radius: 50%;
        top: -10px;
        border: 1px solid rgba(255,255,255,0.09);
    }
    .tk-tear::before { left: -10px; }
    .tk-tear::after  { right: -10px; }
    /* Side-border continuations for tear section */
    .tk-tear-border {
        height: 0;
        border-left:  1px solid rgba(255,255,255,0.09);
        border-right: 1px solid rgba(255,255,255,0.09);
    }

    /* Stub section */
    .tk-stub {
        background: #111;
        border-radius: 0 0 14px 14px;
        border: 1px solid rgba(255,255,255,0.09);
        border-top: none;
        padding: 10px 14px 12px;
    }
    .tk-stub-fields {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .tk-field { }
    .tk-flabel {
        font-size: 7px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #444;
        margin-bottom: 3px;
    }
    .tk-fval {
        font-size: 10px;
        font-weight: 700;
        color: #bbb;
        letter-spacing: 0.3px;
    }
    /* Barcode */
    .tk-barcode {
        height: 24px;
        background: repeating-linear-gradient(
            90deg,
            rgba(255,255,255,0.35) 0px,  rgba(255,255,255,0.35) 2px,
            transparent             2px,  transparent             4px,
            rgba(255,255,255,0.2)  4px,  rgba(255,255,255,0.2)  5px,
            transparent             5px,  transparent             9px,
            rgba(255,255,255,0.35) 9px,  rgba(255,255,255,0.35) 11px,
            transparent             11px, transparent             13px,
            rgba(255,255,255,0.15) 13px, rgba(255,255,255,0.15) 14px,
            transparent             14px, transparent             17px,
            rgba(255,255,255,0.35) 17px, rgba(255,255,255,0.35) 19px,
            transparent             19px, transparent             22px
        );
        border-radius: 2px;
        margin-bottom: 8px;
    }
    .tk-stub-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .tk-seq {
        font-size: 9px;
        color: #333;
        letter-spacing: 1px;
        font-family: monospace;
    }
    .tk-badge {
        font-size: 7.5px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 2px 7px;
        border-radius: 3px;
        letter-spacing: 0.5px;
    }
    .b-trending { background: #ff6b35; color: #fff; }
    .b-hot      { background: #e63946; color: #fff; }
    .b-popular  { background: #4361ee; color: #fff; }
    .b-budget   { background: #2a9d5c; color: #fff; }
    </style>
</head>
<main class="wrapper">

    <!-- HERO -->
    <section class="search-hero">
        <canvas id="heroCanvas"></canvas>
        <h1>Pick your <em>Destination.</em></h1>
        <p class="sub">50+ destinations — international &amp; domestic</p>
        <div class="sw">
            <i class="bi bi-search si"></i>
            <input type="text" id="ms" placeholder="Search countries, cities..."
                value="<?php echo htmlspecialchars($q); ?>"
                autocomplete="off" spellcheck="false">
            <i class="bi bi-x-circle sc" id="clrBtn"></i>
            <div class="sug-box" id="sugBox"></div>
        </div>
    </section>

    <!-- CAROUSEL -->
    <section class="carousel-section">
        <p class="carousel-label">All Destinations</p>
        <div class="carousel-wrap" id="carouselWrap">
            <div class="carousel-track" id="carouselTrack"></div>
        </div>
    </section>

</main>
<?php include "footer.php"; ?>

<script>
const DESTS = [
    {n:'Maldives',   u:'destinations/maldives.php',   r:'Asia Pacific', b:'trending', t:'Overwater paradise',        i:'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=400&q=80', e:'🏝️', code:'MLE'},
    {n:'Bali',       u:'destinations/bali.php',       r:'Asia Pacific', b:'trending', t:'Island of the Gods',        i:'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=80', e:'🌺', code:'DPS'},
    {n:'Thailand',   u:'destinations/thailand.php',   r:'Asia Pacific', b:'hot',      t:'Land of Smiles',            i:'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=400&q=80', e:'🛕', code:'BKK'},
    {n:'Vietnam',    u:'destinations/vietnam.php',    r:'Asia Pacific', b:'budget',   t:'Ha Long Bay & lanterns',    i:'https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=400&q=80', e:'🌿', code:'HAN'},
    {n:'Singapore',  u:'destinations/singapore.php',  r:'Asia Pacific', b:'popular',  t:'City in a Garden',          i:'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=400&q=80', e:'🌃', code:'SIN'},
    {n:'Malaysia',   u:'destinations/malaysia.php',   r:'Asia Pacific', b:'budget',   t:'Truly Asia',                i:'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=400&q=80', e:'🌇', code:'KUL'},
    {n:'Sri Lanka',  u:'destinations/sri-lanka.php',  r:'Asia Pacific', b:'budget',   t:'Pearl of the Indian Ocean', i:'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=400&q=80', e:'🐘', code:'CMB'},
    {n:'Bhutan',     u:'destinations/bhutan.php',     r:'Asia Pacific', b:'',         t:'Last Shangri-La',           i:'https://images.unsplash.com/photo-1553856622-d1b352e9a211?w=400&q=80', e:'⛰️', code:'PBH'},
    {n:'Dubai',      u:'destinations/dubai.php',      r:'Middle East',  b:'trending', t:'City of the future',        i:'https://images.unsplash.com/photo-1518684079-3c830dcef090?w=400&q=80', e:'🏙️', code:'DXB'},
    {n:'Abu Dhabi',  u:'destinations/abu-dhabi.php',  r:'Middle East',  b:'',         t:'Soul of the Emirates',      i:'https://images.unsplash.com/photo-1602191571073-f2d42caaf9e5?w=400&q=80', e:'🕌', code:'AUH'},
    {n:'Turkey',     u:'destinations/turkey.php',     r:'Middle East',  b:'hot',      t:'Where East meets West',     i:'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?w=400&q=80', e:'🎈', code:'IST'},
    {n:'Armenia',    u:'destinations/armenia.php',    r:'Middle East',  b:'budget',   t:'Ancient monasteries',       i:'https://images.unsplash.com/photo-1605106702734-205df224ecce?w=400&q=80', e:'🏔️', code:'EVN'},
    {n:'Azerbaijan', u:'destinations/azerbaijan.php', r:'Middle East',  b:'budget',   t:'Land of Fire',              i:'https://images.unsplash.com/photo-1580675292855-2d4516b46f2b?w=400&q=80', e:'🔥', code:'GYD'},
    {n:'Europe',     u:'destinations/europe.php',     r:'Europe',       b:'popular',  t:'Grand European Tour',       i:'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=400&q=80', e:'🏰', code:'EUR'},
    {n:'Switzerland',u:'destinations/switzerland.php',r:'Europe',       b:'popular',  t:'Alps & emerald lakes',      i:'https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=400&q=80', e:'🏔️', code:'ZRH'},
    {n:'Italy',      u:'destinations/italy.php',      r:'Europe',       b:'',         t:'Art, food, passion',        i:'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=400&q=80', e:'🍕', code:'FCO'},
    {n:'Spain',      u:'destinations/spain.php',      r:'Europe',       b:'',         t:'Flamenco & Sagrada',        i:'https://images.unsplash.com/photo-1543785734-4b6e564642f8?w=400&q=80', e:'💃', code:'BCN'},
    {n:'Paris',      u:'destinations/paris.php',      r:'Europe',       b:'popular',  t:'City of Light',             i:'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=80', e:'🗼', code:'CDG'},
    {n:'Greece',     u:'destinations/greece.php',     r:'Europe',       b:'',         t:'Aegean dreams',             i:'https://images.unsplash.com/photo-1533105079780-92b9be482077?w=400&q=80', e:'🏛️', code:'ATH'},
    {n:'France',     u:'destinations/france.php',     r:'Europe',       b:'',         t:'Vineyards & châteaux',      i:'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=400&q=80', e:'🥂', code:'CDG'},
    {n:'UK',         u:'destinations/uk.php',         r:'Europe',       b:'',         t:'London & the Highlands',    i:'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=400&q=80', e:'🎡', code:'LHR'},
    {n:'Finland',    u:'destinations/finland.php',    r:'Europe',       b:'',         t:'Northern Lights magic',     i:'https://images.unsplash.com/photo-1565026765220-d3af452d7a4a?w=400&q=80', e:'🌌', code:'HEL'},
    {n:'New Zealand',u:'destinations/new-zealand.php',r:'Oceania',      b:'',         t:'Hobbiton to Milford Sound', i:'https://images.unsplash.com/photo-1507699622108-4be3abd695ad?w=400&q=80', e:'🌿', code:'AKL'},
    {n:'Australia',  u:'destinations/australia.php',  r:'Oceania',      b:'',         t:'Great Barrier Reef & beyond',i:'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?w=400&q=80',e:'🦘',code:'SYD'},
    {n:'Mauritius',  u:'destinations/mauritius.php',  r:'Oceania',      b:'',         t:'Indian Ocean gem',          i:'https://images.unsplash.com/photo-1533587851505-d119e13fa0d7?w=400&q=80', e:'🌊', code:'MRU'},
    {n:'Manali',     u:'domestic/manali.php',         r:'Mountains',    b:'trending', t:'Himalayan heaven',          i:'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?w=400&q=80', e:'🏔️', code:'KUU'},
    {n:'Shimla',     u:'domestic/shimla.php',         r:'Mountains',    b:'popular',  t:'Queen of Hill Stations',    i:'https://images.unsplash.com/photo-1579722820308-d74e571900a9?w=400&q=80', e:'🌲', code:'SLV'},
    {n:'Mussoorie',  u:'domestic/mussoorie.php',      r:'Mountains',    b:'',         t:'Queen of the Hills',        i:'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?w=400&q=80', e:'🌫️', code:'DED'},
    {n:'Nainital',   u:'domestic/nainital.php',       r:'Mountains',    b:'',         t:'Lake District of India',    i:'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80', e:'🏞️', code:'PGH'},
    {n:'Leh-Ladakh', u:'domestic/leh-ladakh.php',     r:'Mountains',    b:'hot',      t:'Land of High Passes',       i:'https://images.unsplash.com/photo-1469521669194-babb45599def?w=400&q=80', e:'🛤️', code:'IXL'},
    {n:'Auli',       u:'domestic/auli.php',           r:'Mountains',    b:'',         t:'Skiing in the Himalayas',   i:'https://images.unsplash.com/photo-1551632811-561732d1e306?w=400&q=80', e:'⛷️', code:'GHB'},
    {n:'Gulmarg',    u:'domestic/gulmarg.php',        r:'Mountains',    b:'',         t:'Meadow of Flowers',         i:'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=400&q=80', e:'🌸', code:'SXR'},
    {n:'Darjeeling', u:'domestic/darjeeling.php',     r:'Mountains',    b:'popular',  t:'Tea & Toy Trains',          i:'https://images.unsplash.com/photo-1597074866923-dc0589150358?w=400&q=80', e:'🍵', code:'GAY'},
    {n:'Goa',        u:'domestic/goa.php',            r:'Beaches',      b:'trending', t:'Sun, sand & vibes',         i:'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=400&q=80', e:'🌴', code:'GOI'},
    {n:'Andaman',    u:'domestic/andaman.php',        r:'Beaches',      b:'popular',  t:'Pristine island paradise',  i:'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=400&q=80', e:'🐠', code:'IXZ'},
    {n:'Kovalam',    u:'domestic/kovalam.php',        r:'Beaches',      b:'',         t:"Kerala's golden crescent",  i:'https://images.unsplash.com/photo-1519046904884-53103b34b206?w=400&q=80', e:'🌅', code:'TRV'},
    {n:'Varkala',    u:'domestic/varkala.php',        r:'Beaches',      b:'',         t:'Cliff beach of Kerala',     i:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&q=80', e:'🏄', code:'TRV'},
    {n:'Tarkarli',   u:'domestic/tarkarli.php',       r:'Beaches',      b:'budget',   t:'Hidden gem',                i:'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=400&q=80', e:'🐚', code:'RJA'},
    {n:'Diu',        u:'domestic/diu.php',            r:'Beaches',      b:'budget',   t:'Portuguese heritage coast', i:'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=400&q=80', e:'⛵', code:'DIU'},
    {n:'Gokarna',    u:'domestic/gokarna.php',        r:'Beaches',      b:'budget',   t:'Sacred sands',              i:'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=400&q=80', e:'🙏', code:'IXE'},
    {n:'Delhi',      u:'domestic/delhi.php',          r:'Heritage',     b:'',         t:'Capital of contrasts',      i:'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=400&q=80', e:'🏛️', code:'DEL'},
    {n:'Agra',       u:'domestic/agra.php',           r:'Heritage',     b:'popular',  t:'City of the Taj Mahal',     i:'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=400&q=80', e:'🕌', code:'AGR'},
    {n:'Jaipur',     u:'domestic/jaipur.php',         r:'Heritage',     b:'popular',  t:'The Pink City',             i:'https://images.unsplash.com/photo-1599661046289-e31897846e41?w=400&q=80', e:'🏯', code:'JAI'},
    {n:'Varanasi',   u:'domestic/varanasi.php',       r:'Heritage',     b:'',         t:"World's oldest city",       i:'https://images.unsplash.com/photo-1561361513-2d000a50f0dc?w=400&q=80', e:'🪔', code:'VNS'},
    {n:'Udaipur',    u:'domestic/udaipur.php',        r:'Heritage',     b:'trending', t:'City of Lakes',             i:'https://images.unsplash.com/photo-1568976139-49f8e3e74e84?w=400&q=80', e:'🏰', code:'UDR'},
    {n:'Amritsar',   u:'domestic/amritsar.php',       r:'Heritage',     b:'',         t:'Golden Temple',             i:'https://images.unsplash.com/photo-1609609803140-3ddd5e5f5a25?w=400&q=80', e:'✨', code:'ATQ'},
    {n:'Puducherry', u:'domestic/puducherry.php',     r:'Heritage',     b:'',         t:'French Riviera of the East',i:'https://images.unsplash.com/photo-1597211684565-dca8b4cdec23?w=400&q=80', e:'🇫🇷',code:'PNY'},
    {n:'Chennai',    u:'domestic/chennai.php',        r:'Heritage',     b:'',         t:'Gateway to South India',    i:'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=400&q=80', e:'🌊', code:'MAA'},
    {n:'Kolkata',    u:'domestic/kolkata.php',        r:'Heritage',     b:'',         t:'City of Joy',               i:'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80', e:'🎭', code:'CCU'},
];

const BL = {trending:'Trending', hot:'Hot', popular:'Popular', budget:'Budget'};
const BC = {trending:'b-trending', hot:'b-hot', popular:'b-popular', budget:'b-budget'};

/* ── BUILD CAROUSEL ─────────────────────────── */
function makeCard(d) {
    const a = document.createElement('a');
    a.href = d.u;
    a.className = 'tk-card';
    const seq = 'TX' + Math.floor(1000 + Math.random() * 9000);
    a.innerHTML = `
        <div class="tk-body">
            <div class="tk-header">
                <span class="tk-airline">Traveluxe</span>
                <span class="tk-bp-label">Boarding Pass</span>
            </div>
            <div class="tk-img-wrap">
                <img src="${d.i}" alt="${d.n}" loading="lazy">
                <div class="tk-img-overlay"></div>
                <div class="tk-dest-on-img">
                    <div class="tk-dest-big">${d.n}</div>
                    <div class="tk-dest-tag-sm">${d.t}</div>
                </div>
            </div>
            <div class="tk-route">
                <div class="tk-endpoint">
                    <div class="tk-iata">DEL</div>
                    <div class="tk-city-name">New Delhi</div>
                </div>
                <div class="tk-plane-line">
                    <div class="tk-line"></div>
                    <span class="tk-plane-icon">✈</span>
                    <div class="tk-line"></div>
                </div>
                <div class="tk-endpoint" style="text-align:right">
                    <div class="tk-iata">${d.code}</div>
                    <div class="tk-city-name">${d.n}</div>
                </div>
            </div>
        </div>
        <div class="tk-tear"></div>
        <div class="tk-stub">
            <div class="tk-stub-fields">
                <div class="tk-field">
                    <div class="tk-flabel">Passenger</div>
                    <div class="tk-fval">TRAVELLER</div>
                </div>
                <div class="tk-field" style="text-align:center">
                    <div class="tk-flabel">Class</div>
                    <div class="tk-fval">LUXURY</div>
                </div>
                <div class="tk-field" style="text-align:right">
                    <div class="tk-flabel">Region</div>
                    <div class="tk-fval">${d.r.split(' ')[0].toUpperCase()}</div>
                </div>
            </div>
            <div class="tk-barcode"></div>
            <div class="tk-stub-bottom">
                <span class="tk-seq">${seq}</span>
                ${d.b ? `<span class="tk-badge ${BC[d.b]}">${BL[d.b]}</span>` : `<span class="tk-seq">${d.e}</span>`}
            </div>
        </div>`;
    return a;
}

const track = document.getElementById('carouselTrack');
// Render twice for seamless loop
[...DESTS, ...DESTS].forEach(d => track.appendChild(makeCard(d)));

/* ── SEARCH / AUTOSUGGEST ───────────────────── */
const ms  = document.getElementById('ms');
const clr = document.getElementById('clrBtn');
const sb  = document.getElementById('sugBox');

function sugRow(d, q) {
    const e = q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&');
    const h = d.n.replace(new RegExp('('+e+')','gi'),'<strong>$1</strong>');
    return `<a href="${d.u}" class="sug-row">
        <img src="${d.i}" alt="${d.n}" loading="lazy">
        <div><div class="sn">${h}</div><div class="sc2">${d.r}</div></div>
    </a>`;
}

ms.addEventListener('input', function() {
    const q = this.value.trim();
    clr.style.display = q ? 'block' : 'none';
    if (q.length >= 1) {
        const st = DESTS.filter(d => d.n.toLowerCase().startsWith(q.toLowerCase()));
        const co = DESTS.filter(d => !d.n.toLowerCase().startsWith(q.toLowerCase()) && d.n.toLowerCase().includes(q.toLowerCase()));
        const all = [...st, ...co].slice(0, 8);
        sb.innerHTML = all.length ? all.map(d => sugRow(d, q)).join('') : `<div class="sug-empty">No matches for "${q}"</div>`;
        sb.classList.add('open');
    } else { sb.classList.remove('open'); }
});

clr.addEventListener('click', function() {
    ms.value = ''; this.style.display = 'none';
    sb.classList.remove('open'); ms.focus();
});

document.addEventListener('click', e => { if (!e.target.closest('.sw')) sb.classList.remove('open'); });

ms.addEventListener('keydown', function(e) {
    const items = sb.querySelectorAll('.sug-row');
    const foc   = sb.querySelector('.sug-row.kf');
    if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (!foc) { items[0] && items[0].classList.add('kf'); }
        else { foc.classList.remove('kf'); (foc.nextElementSibling || items[0]).classList.add('kf'); }
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (!foc) { items[items.length-1] && items[items.length-1].classList.add('kf'); }
        else { foc.classList.remove('kf'); (foc.previousElementSibling || items[items.length-1]).classList.add('kf'); }
    } else if (e.key === 'Enter' && foc) { window.location.href = foc.href; }
    else if (e.key === 'Escape') { sb.classList.remove('open'); }
});

// Pre-fill from ?q= param
(function() {
    const v = ms.value.trim();
    if (v) { clr.style.display = 'block'; ms.dispatchEvent(new Event('input')); }
})();

/* ── HERO CANVAS — constellation network ────── */
(function() {
    const canvas = document.getElementById('heroCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const NODE_COUNT = 60, MAX_DIST = 150, GOLD = '201,168,76';
    let W, H, nodes = [];

    function resize() {
        W = canvas.width  = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }

    function init() {
        nodes = [];
        for (let i = 0; i < NODE_COUNT; i++) {
            nodes.push({
                x:  Math.random() * W,
                y:  Math.random() * H,
                vx: (Math.random() - 0.5) * 0.28,
                vy: (Math.random() - 0.5) * 0.28,
                r:  Math.random() * 1.8 + 0.8,
                pulse: Math.random() * Math.PI * 2
            });
        }
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);

        /* lines */
        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                const dx = nodes[i].x - nodes[j].x;
                const dy = nodes[i].y - nodes[j].y;
                const d  = Math.sqrt(dx * dx + dy * dy);
                if (d < MAX_DIST) {
                    const alpha = (1 - d / MAX_DIST) * 0.3;
                    ctx.strokeStyle = `rgba(${GOLD},${alpha})`;
                    ctx.lineWidth   = 0.6;
                    ctx.beginPath();
                    ctx.moveTo(nodes[i].x, nodes[i].y);
                    ctx.lineTo(nodes[j].x, nodes[j].y);
                    ctx.stroke();
                }
            }
        }

        /* dots */
        nodes.forEach(n => {
            n.x += n.vx; n.y += n.vy; n.pulse += 0.018;
            if (n.x < 0 || n.x > W) n.vx *= -1;
            if (n.y < 0 || n.y > H) n.vy *= -1;
            const p = Math.sin(n.pulse) * 0.5 + 0.5;
            const r = n.r + p * 1.6;
            const a = 0.35 + p * 0.6;

            /* glow */
            const g = ctx.createRadialGradient(n.x, n.y, 0, n.x, n.y, r * 4);
            g.addColorStop(0, `rgba(${GOLD},${a})`);
            g.addColorStop(1, `rgba(${GOLD},0)`);
            ctx.fillStyle = g;
            ctx.beginPath();
            ctx.arc(n.x, n.y, r * 4, 0, Math.PI * 2);
            ctx.fill();

            /* core dot */
            ctx.fillStyle = `rgba(${GOLD},${Math.min(a + 0.2, 1)})`;
            ctx.beginPath();
            ctx.arc(n.x, n.y, r, 0, Math.PI * 2);
            ctx.fill();
        });

        requestAnimationFrame(draw);
    }

    resize(); init(); draw();
    window.addEventListener('resize', () => { resize(); init(); });
})();
</script>
