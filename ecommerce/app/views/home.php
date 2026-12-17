<section class="hero-section">

    <div class="hero-content">

        <span class="hero-subtitle">
            Boutique en ligne · Mode femme, homme, enfant
        </span>

        <h1 class="hero-title">
            Les détails font
            <em>toute la différence.</em>
        </h1>

        <p class="hero-description">
            Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.
        </p>

        <div class="hero-actions">
            <a href="/produits" class="btn-primary">
                Découvrir la collection
            </a>

            <a href="#nouveautes" class="btn-link">
                Voir les nouveautés
            </a>
        </div>

    </div>
    <?php foreach($listeProduit as $pro) ?>
    <div class="hero-images">

        <img src="assets/images/left-banner-image.jpg"
             alt="Femme en robe bordeaux avec des sacs de shopping"
             class="hero-image-main">

        <img src="assets/images/baner-right-image-01.jpg"
             alt="Femme avec lunettes et sac"
             class="hero-image-round">

        <img src="assets/images/explore-image-01.jpg"
             alt="Sac matelassé et accessoires"
             class="hero-image-small">

        <div class="hero-badge">
            Nouvelle collection
        </div>

    </div>

</section>
<div class="div-bande-categorie-home">
    <div class="bande-categorie-home">
    <?php foreach ($categories as $categorie) { ?>
        <span><?= htmlspecialchars($categorie['nom']) ?></span>
    <?php } ?>
    </div>
 </div>
<!-- Univers -->

<section class="univers-section">

    <div class="section-header">

        <h2>
            Quatre façons<br>
            de s'habiller.
        </h2>

        <p>
            Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.
        </p>

    </div>

    <div class="univers-grid">

        <a href="#femmes" class="univers-card">
            <img src="assets/images/women-01.jpg" alt="Femmes">

            <span class="univers-infos">
                <span>Femmes</span>
                <small>01</small>
            </span>
        </a>

        <a href="#hommes" class="univers-card univers-card-offset">
            <img src="assets/images/men-02.jpg" alt="Hommes">

            <span class="univers-infos">
                <span>Hommes</span>
                <small>02</small>
            </span>
        </a>

        <a href="#enfants" class="univers-card">
            <img src="assets/images/kid-01.jpg" alt="Enfants">

            <span class="univers-infos">
                <span>Enfants</span>
                <small>03</small>
            </span>
        </a>

        <a href="#" class="univers-card univers-card-offset">
            <img src="assets/images/baner-right-image-04.jpg" alt="Accessoires">

            <span class="univers-infos">
                <span>Accessoires</span>
                <small>04</small>
            </span>
        </a>

    </div>

</section>

<!-- Nouveautés -->

<section class="nouveautes-section" id="nouveautes">
<h2 class="section-title">Les nouveautés</h2>

<!-- Femmes -->
<div class="nouveautes-grid" id="femmes">

    <div class="nouveautes-intro">
        <h3>Femmes</h3>
        <p>Des détails soignés, du jour au soir.</p>
        <a href="#" class="section-link">Tout voir</a>
    </div>

    <a href="#" class="nouveau-card">
        <img src="assets/images/women-01.jpg" alt="New Green Jacket">

        <span class="nouveau-infos">
            <span>New Green Jacket</span>
            <strong>$75.00</strong>
        </span>
    </a>

    <a href="#" class="nouveau-card">
        <img src="assets/images/women-02.jpg" alt="Classic Dress">

        <span class="nouveau-infos">
            <span>Classic Dress</span>
            <strong>$45.00</strong>
        </span>
    </a>

    <a href="#" class="nouveau-card">
        <img src="assets/images/women-03.jpg" alt="Spring Collection">

        <span class="nouveau-infos">
            <span>Spring Collection</span>
            <strong>$130.00</strong>
        </span>
    </a>

</div>

<!-- Hommes -->
<div class="nouveautes-grid" id="hommes">

    <div class="nouveautes-intro">
        <h3>Hommes</h3>
        <p>Des basiques solides et quelques audaces.</p>
        <a href="#" class="section-link">Tout voir</a>
    </div>

    <a href="#" class="nouveau-card">
        <img src="assets/images/men-01.jpg" alt="Classic Spring">

        <span class="nouveau-infos">
            <span>Classic Spring</span>
            <strong>$120.00</strong>
        </span>
    </a>

    <a href="#" class="nouveau-card">
        <img src="assets/images/men-02.jpg" alt="Air Force 1 X">

        <span class="nouveau-infos">
            <span>Air Force 1 X</span>
            <strong>$90.00</strong>
        </span>
    </a>

    <a href="#" class="nouveau-card">
        <img src="assets/images/men-03.jpg" alt="Love Nana '20">

        <span class="nouveau-infos">
            <span>Love Nana ‘20</span>
            <strong>$150.00</strong>
        </span>
    </a>

</div>

<!-- Enfants -->
<div class="nouveautes-grid nouveautes-grid-last" id="enfants">

    <div class="nouveautes-intro">
        <h3>Enfants</h3>
        <p>Confortable, résistant, prêt pour la récré.</p>
        <a href="#" class="section-link">Tout voir</a>
    </div>

    <a href="#" class="nouveau-card">
        <img src="assets/images/kid-01.jpg" alt="School Collection">

        <span class="nouveau-infos">
            <span>School Collection</span>
            <strong>$80.00</strong>
        </span>
    </a>

    <a href="#" class="nouveau-card">
        <img src="assets/images/kid-02.jpg" alt="Summer Cap">

        <span class="nouveau-infos">
            <span>Summer Cap</span>
            <strong>$12.00</strong>
        </span>
    </a>

    <a href="#" class="nouveau-card">
        <img src="assets/images/kid-03.jpg" alt="Classic Kid">

        <span class="nouveau-infos">
            <span>Classic Kid</span>
            <strong>$30.00</strong>
        </span>
    </a>

</div>

</section>

<!-- Collection maroquinerie -->

<section class="maroquinerie-section">

<div class="maroquinerie-content">

    <div class="maroquinerie-text">
        <span class="maroquinerie-subtitle">Maroquinerie</span>

        <h2>
            Sacs en cuir,
            <em>nouvelle collection.</em>
        </h2>

        <p>
            Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.
        </p>

        <a href="#" class="btn-light">Découvrir</a>
    </div>

    <div class="maroquinerie-images">
        <img src="assets/images/explore-image-01.jpg"
             alt="Sac matelassé noir et accessoires">

        <img src="assets/images/explore-image-02.jpg"
             alt="Femme en combinaison bleue avec un sac">
    </div>

</div>

</section>

<!-- Newsletter -->

<section class="newsletter-section">

<h2>
    Abonnez-vous et recevez
    <em>30 % de réduction.</em>
</h2>

<p>
    Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.
</p>

<form class="newsletter-form">

    <label for="mail-a" class="visually-hidden">
        Adresse e-mail
    </label>

    <input
        id="mail-a"
        type="email"
        placeholder="votre@email.com"
    >

    <button type="button">Je m'abonne</button>

</form>

</section>
