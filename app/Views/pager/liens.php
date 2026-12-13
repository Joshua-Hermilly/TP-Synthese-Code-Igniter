<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * Pagination en liens : les numéros de page entourés de « << » (première page)
 * et « >> » (dernière page), affichés seulement quand ces pages ne sont pas déjà visibles.
 *
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>

<nav aria-label="<?= lang('Pager.pageNavigation') ?>">
	<ul class="pagination">
		<?php if ($pager->hasPrevious()) : ?>
			<li>
				<a href="<?= $pager->getFirst() ?>" aria-label="<?= lang('Pager.first') ?>" title="<?= lang('Pager.first') ?>">
					<span aria-hidden="true">&lt;&lt;</span>
				</a>
			</li>
		<?php endif ?>

		<?php foreach ($pager->links() as $link) : ?>
			<li <?= $link['active'] ? 'class="active"' : '' ?>>
				<a href="<?= $link['uri'] ?>">
					<?= $link['title'] ?>
				</a>
			</li>
		<?php endforeach ?>

		<?php if ($pager->hasNext()) : ?>
			<li>
				<a href="<?= $pager->getLast() ?>" aria-label="<?= lang('Pager.last') ?>" title="<?= lang('Pager.last') ?>">
					<span aria-hidden="true">&gt;&gt;</span>
				</a>
			</li>
		<?php endif ?>
	</ul>
</nav>
