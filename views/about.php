<?php
$extraHead = '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">'
           . '<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>';
require __DIR__ . '/header.php'; ?>
<h2>About Ember Grill</h2>
<section class="panel">
    <p>Ember Grill has traded on Pitt Street in the Sydney CBD since 2014. We cook over a
    wood-fired grill: steaks, barramundi, chicken and a small set of pizzas and pasta for
    the lunch crowd. The dining room seats 64 and we turn roughly 180 covers on a Friday night.</p>
    <p>Until now the website was a brochure: a PDF menu, an email address and a phone number.
    Every order was taken by hand at the counter or over the phone, which is where most of
    our mistakes happened &mdash; wrong dishes, missed items and no record of what was sold.</p>
    <p>This site replaces that: a live menu, a cart, online checkout, order tracking and a
    staff back office for stock, the kitchen queue and daily revenue.</p>
</section>

<div class="grid two">
    <section class="panel">
        <h3>Find us</h3>
        <p>88 Pitt Street, Sydney NSW 2000<br>
        Open Monday to Saturday, 11:30 am &ndash; 10:00 pm<br>
        Phone (02) 9123 4567</p>
        <div id="map" class="map" role="img" aria-label="Map of Ember Grill, 88 Pitt Street Sydney"></div>
        <p class="muted">Ember Grill sits between Pitt Street and George Street, two blocks from Wynyard station.
            <a href="https://www.openstreetmap.org/?mlat=-33.8715&amp;mlon=151.2070#map=17/-33.8715/151.2070"
               target="_blank" rel="noopener">Open the map in a new tab</a></p>
    </section>
    <section class="panel">
        <h3>How we work</h3>
        <ul>
            <li>Wood-fired grill, no gas boosters &mdash; the flavour comes from the coals.</li>
            <li>Pick-up in about 20 minutes; delivery within 3 km of the CBD.</li>
            <li>Allergen list available on request; ask staff before ordering.</li>
            <li>Card and phone payments only &mdash; we no longer handle cash at the counter.</li>
        </ul>
    </section>
</div>

<script>
(function () {
    var map = L.map('map', { scrollWheelZoom: false }).setView([-33.8715, 151.2070], 15);
    L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    L.marker([-33.8715, 151.2070]).addTo(map)
        .bindPopup('Ember Grill<br>88 Pitt Street, Sydney').openPopup();
})();
</script>
<?php require __DIR__ . '/footer.php'; ?>
