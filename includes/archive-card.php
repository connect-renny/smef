<?php
// One story card in the news archive. Expects $item (a story from
// content/<lang>/archive.php) and $c (that page's copy).
$href = url('archive.php?story=' . $item['slug']);
?>
            <article class="archive-card" data-aos="fade-up">
              <a class="archive-card__media" href="<?= $href ?>" tabindex="-1" aria-hidden="true">
                <img src="<?= asset($item['image']) ?>" alt="" loading="lazy" />
              </a>
              <div class="archive-card__body">
                <p class="archive-card__meta">
                  <span class="archive-tag"><?= $item['year'] ?></span>
                  <?php if ($item['source']): ?><span><?= $item['source'] ?></span><?php endif; ?>
                </p>
                <h3 class="archive-card__title">
                  <a href="<?= $href ?>"><?= archiveTitle($item['title']) ?></a>
                </h3>
                <p class="archive-card__text"<?= enAttr($item['text'][0] ?? '') ?>><?= archiveExcerpt($item['text']) ?></p>
                <a class="archive-card__more" href="<?= $href ?>" aria-hidden="true" tabindex="-1">
                  <?= $c['read_story'] ?>
                  <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
              </div>
            </article>
