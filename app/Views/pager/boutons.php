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
		<?php if ($pager->hasPrevious()) : ?>
			<li>
				<button type="submit" name="page" value="<?= $pager->getFirstPageNumber() ?>" formnovalidate title="<?= lang('Pager.first') ?>">&lt;&lt;</button>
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

		<?php if ($pager->hasNext()) : ?>
			<li>
				<button type="submit" name="page" value="<?= $pager->getLastPageNumber() ?>" formnovalidate title="<?= lang('Pager.last') ?>">&gt;&gt;</button>
			</li>
		<?php endif ?>
	</ul>
</nav>
