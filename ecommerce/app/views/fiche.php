
<section class="fiche-section">
    <div class="breadcrumb">
        <a href="../">Accueil</a> &nbsp;/&nbsp;
        <a href="../produits">Produits</a> &nbsp;/&nbsp;
        <span class="breadcrumb-current"><?=$produit['nom']?></span>
    </div>

    <div class="divSP">
        <div class="fiche-images">
            <img src="<?=$produit['photo']?>" alt="Basket blanche à talon noir, vue de profil" class="fiche-image-main">

            <div class="fiche-images-grid">
                <img src="<?=$produit['photo']?>" alt="Basket portée avec un pantalon beige">
                <img src="<?=$produit['photo']?>" alt="Homme en veste en jean et baskets blanches">
            </div>
        </div>

        <div class="fiche-infos">
            <span class="fiche-categorie">Hommes</span>

            <h1 class="fiche-titre">
                <?=$produit['nom']?>
            </h1>

            <span class="fiche-prix" id="prix" data-prix="<?=$produit['prix']?>">
                <?=$produit['prix']?> $
            </span>

            <p class="fiche-description">
                <?=$produit['description']?>
            </p>

            <div class="fiche-commande">

                <div class="quantite-container">
                    <span class="quantite-label">Quantité</span>

                    <div class="quantite-controle">
                        <button type="button" id="dec" aria-label="Diminuer la quantiteuantité" class="quantite-btn">−</button>

                        <span id="qty" class="quantite-valeur">1</span>

                        <button type="button" id="inc" aria-label="Augmenter la quantiteuantité" class="quantite-btn">+</button>
                    </div>
                </div>

                <div class="fiche-total">
                    <span>Total</span>
                    <b id="total"><?=$produit['prix']?></b>
                </div>

                <button type="button" class="btn-panier">
                    Ajouter au panier
                </button>

            </div>
        </div>

    </div>
</section>


<section class="suggestions-section">

    <div class="suggestions-header">
        <h2>
            Vous aimerez <em>aussi.</em>
        </h2>

        <a href="products.html" class="suggestions-link">
            Tous les produits
        </a>
    </div>

    <div class="suggestions-grid">

    <?php foreach($autreProduit as $produit){?>
        <a href="/produit/<?=$produit['id']?>" class="suggestion-card">
            <img src="<?=$produit['photo']?>" alt="Classic Spring">

            <span class="suggestion-infos">
                <span class="suggestion-nom"><?=$produit['nom']?></span>
                <span class="suggestion-prix">$<?=$produit['prix']?>/span>
            </span>
        </a>
    <?php } ?>
    </div>
</section>

<script>
(function(){
    var quantite = 1;
    var prix = parseFloat(document.getElementById('prix').dataset.prix);

    var quantitety = document.getElementById('qty');
    var total = document.getElementById('total');

    function maj(){
        quantitety.textContent = quantite;
        total.textContent = (prix * quantite).toFixed(2) + ' $';
    }

    document.getElementById('dec').addEventListener('click', function(){
        quantite = Math.max(1, quantite - 1);
        maj();
    });

    document.getElementById('inc').addEventListener('click', function(){
        quantite = Math.min(99, quantite + 1);
        maj();
    });
})();
</script>