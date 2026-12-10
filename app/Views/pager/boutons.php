<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * Pagination en boutons : changer de page envoie le formulaire qui l'entoure,
 * ce qui permet au contrôleur de mémoriser les cases cochées avant d'afficher la page demandée.
 *
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>

<nav aria-label="<?= lang('Pager.pageNavigation') ?>">
	<ul class="pagination">
		<?php if ($pager->hasPreviousPage()) : ?>
			<li>
				<button type="submit" name="page" value="<?= $pager->getFirstPageNumber() ?>" formnovalidate><?= lang('Pager.first') ?></button>
			</li>
			<li>
				<button type="submit" name="page" value="<?= $pager->getPreviousPageNumber() ?>" formnovalidate><?= lang('Pager.previous') ?></button>
			</li>
		<?php endif ?>

		<?php foreach ($pager->links() as $link) : ?>
			<?php if ($link['active']) : ?>
				<li class="active"><span><?= $link['title'] ?></span></li>
			<?php else : ?>
				<li>
					<button type="submit" name="page" value="<?= $link['title'] ?>" formnovalidate><?= $link['title'] ?></button>
				</li>
			<?php endif ?>
		<?php endforeach ?>

		<?php if ($pager->hasNextPage()) : ?>
			<li>
				<button type="submit" name="page" value="<?= $pager->getNextPageNumber() ?>" formnovalidate><?= lang('Pager.next') ?></button>
			</li>
			<li>
				<button type="submit" name="page" value="<?= $pager->getLastPageNumber() ?>" formnovalidate><?= lang('Pager.last') ?></button>
			</li>
		<?php endif ?>
	</ul>
</nav>
