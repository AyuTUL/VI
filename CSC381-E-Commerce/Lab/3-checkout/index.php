<?php
require __DIR__ . '/config/functions.php';

$products = $pdo->query('SELECT * FROM products ORDER BY product_id')->fetchAll();
page_top('Pokémon Trading Card Store');
?>
<h1>Product Catalog</h1>
<section class="products">
    <?php foreach ($products as $p): ?>
        <article class="card">
            <img src="images/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
            <h2><?= e($p['name']) ?></h2>
            <p><?= e($p['description']) ?></p>
            <strong><?= money($p['price']) ?></strong>
            <form action="add_to_cart.php" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $p['product_id'] ?>">
                <button>Add to Cart</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>
<?php page_bottom(); ?>
