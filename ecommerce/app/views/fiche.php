
<section class="fiche-section">
    <div class="breadcrumb">
        <a href="../">Accueil</a> &nbsp;/&nbsp;
        <a href="../produits">Produits</a> &nbsp;/&nbsp;
        <span class="breadcrumb-current"><?=$produit['nom']?></span>
    </div>

    <div class="divSP">

        <div class="fiche-images">
            <img src="<?=$produit['image2']?>" alt="Basket blanche à talon noir, vue de profil" class="fiche-image-main">

            <div class="fiche-images-grid">
                <img src="<?=$produit['image3']?>" alt="Basket portée avec un pantalon beige">
                <img src="<?=$produit['image1']?>" alt="Homme en veste en jean et baskets blanches">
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
                <?=$produit['descriptionProduit']?>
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

        <a href="single-product.html" class="suggestion-card">
            <img src="assets/images/men-01.jpg" alt="Classic Spring">

            <span class="suggestion-infos">
                <span class="suggestion-nom">Classic Spring</span>
                <span class="suggestion-prix">$120.00</span>
            </span>
        </a>

        <a href="single-product.html" class="suggestion-card">
            <img src="assets/images/men-03.jpg" alt="Love Nana '20">

            <span class="suggestion-infos">
                <span class="suggestion-nom">Love Nana ‘20</span>
                <span class="suggestion-prix">$150.00</span>
            </span>
        </a>

        <a href="single-product.html" class="suggestion-card">
            <img src="assets/images/women-01.jpg" alt="New Green Jacket">

            <span class="suggestion-infos">
                <span class="suggestion-nom">New Green Jacket</span>
                <span class="suggestion-prix">$75.00</span>
            </span>
        </a>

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