<!-- <?php var_dump($listeProduits); ?> -->
<section class="produits-intro">

    <div class="produits-breadcrumb">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <span>Produits</span>
    </div>

    <div class="produits-heading">
        <h1>
            Tous nos <em>produits.</em>
        </h1>

        <p>
            Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.
        </p>
    </div>

    <div class="produits-filtres">
        <a href="/produits" class="filtre-actif">Tout</a>
        <?php foreach ($categories as $categorie) { ?>
            <a href="/categorie/<?= htmlspecialchars($categorie['id']) ?>"><?= htmlspecialchars($categorie['nom']) ?></a>
        <?php } ?>
    </div>

</section>

<section class="produits-catalogue">

    <div class="produits-grid">

        <?php foreach ($listeProduits as $p){ ?>

            <a href="/produit/<?=$p['id']?>" class="produits-card">

                <img
                    src="<?=$p['photo']?>"
                    alt="<?=$p['nom']?>"
                    class="produits-image"
                >

                <span class="produits-infos">
                    <span class="produits-nom">
                        <?=$p['nom']?>
                    </span>

                    <span class="produits-prix">
                        <?=$p['prix']?> $
                    </span>
                </span>

            </a>

        <?php } ?>

    </div>

    <nav class="produits-pagination" aria-label="Pagination">

        <a href="#" class="page-active">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#">4</a>
        <a href="#" aria-label="Page suivante">→</a>

    </nav>

</section>