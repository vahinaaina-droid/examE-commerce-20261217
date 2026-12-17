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
    <?php foreach ($catFemme as $proF) { ?>
        <a href="/produit/<?=$proF['id']?>" class="nouveau-card">
            <img src="<?= htmlspecialchars($proF['photo']) ?>" alt="New Green Jacket">
    
            <span class="nouveau-infos">
                <span><?= htmlspecialchars($proF['nom']) ?></span>
                <strong><?= htmlspecialchars($proF['prix']) ?></strong>
            </span>
        </a>
    <?php } ?>

</div>

<!-- Hommes -->
<div class="nouveautes-grid" id="hommes">

    <div class="nouveautes-intro">
        <h3>Hommes</h3>
        <p>Des basiques solides et quelques audaces.</p>
        <a href="#" class="section-link">Tout voir</a>
    </div>

    <?php foreach ($catHomme as $proH) { ?>
        <a href="/produit/<?=$proH['id']?>" class="nouveau-card">
            <img src="<?= htmlspecialchars($proH['photo']) ?>" alt="New Green Jacket">
    
            <span class="nouveau-infos">
                <span><?= htmlspecialchars($proH['nom']) ?></span>
                <strong><?= htmlspecialchars($proH['prix']) ?></strong>
            </span>
        </a>
    <?php } ?>

</div>

<!-- Enfants -->
<div class="nouveautes-grid nouveautes-grid-last" id="enfants">

    <div class="nouveautes-intro">
        <h3>Enfants</h3>
        <p>Confortable, résistant, prêt pour la récré.</p>
        <a href="#" class="section-link">Tout voir</a>
    </div>

    <?php foreach ($catEnfant as $proE) { ?>
        <a href="/produit/<?=$proE['id']?>" class="nouveau-card">
            <img src="<?= htmlspecialchars($proE['photo']) ?>" alt="New Green Jacket">
    
            <span class="nouveau-infos">
                <span><?= htmlspecialchars($proE['nom']) ?></span>
                <strong><?= htmlspecialchars($proE['prix']) ?></strong>
            </span>
        </a>
    <?php } ?>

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
