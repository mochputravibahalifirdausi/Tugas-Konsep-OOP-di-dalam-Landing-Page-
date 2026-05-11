<?php $albums = $albums ?? []; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Ariana Grande Album Store</h1>
        <p>Choose your favorite album collection</p>
        <a href="#albums" class="btn-secondary">Buy Album</a>
    </div>
</section>

<section class="menu" id="albums">
    <h2>Available Albums</h2>

    <div class="grid">
        <?php foreach($albums as $a): ?>
        <div class="card">
            <div class="card-img">
                <img src="assets/images/<?= $a['gambar']; ?>">
            </div>
            <div class="card-body">
                <h3><?= $a['nama']; ?></h3>
                <p><?= $a['harga']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>