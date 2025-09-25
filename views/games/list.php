<?php require 'views/layout/header.php'; ?>

<div class="container">
  <h1>Nossos Jogos</h1>

  <?php
  // O loop de fora percorre as CATEGORIAS (ex: 'Ação', 'RPG')
  foreach ($groupedGames as $categoryName => $gamesInCategory):
  ?>

    <section class="category-section">
      <h2 class="category-title"><?php echo htmlentities($categoryName); ?></h2>

      <div class="games-row">
        <?php
        // O loop de dentro percorre os JOGOS de cada categoria
        foreach ($gamesInCategory as $game):
        ?>

          <a href="index.php?route=games&action=view&id=<?php echo $game['id']; ?>" class="card-link">
            <div class="game-card">
              <header class="card-header">
                <img src="uploads/<?php echo htmlspecialchars($game['image']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="card-img">
                <div class="steam-tag">
                  <i class="fa-brands fa-steam"></i> Steam
                </div>
              </header>
              <div class="card-body">
                <h3 class="card-title"><?php echo htmlspecialchars($game['title']); ?></h3>
                <div class="card-pricing-simple">
                  <span class="final-price">R$ <?php echo number_format($game['price'], 2, ',', '.'); ?></span>
                </div>
              </div>
            </div>
          </a>

        <?php endforeach; ?>
      </div>
    </section>

  <?php endforeach; ?>
</div>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a class="btn btn-primary" href="index.php?route=games&action=create">Adicionar jogo</a>
  <?php endif; ?>

<?php require 'views/layout/footer.php'; ?>