<?php $pager->setSurroundCount(2); ?>

<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination pagination-md shadow-sm rounded-pill overflow-hidden border">
        
        <!-- Tombol First -->
        <?php if ($pager->hasPrevious()): ?>
            <li class="page-item">
                <a href="<?= $pager->getFirst() ?>" class="page-link border-0 text-dark px-3 py-2 bg-white" aria-label="<?= lang('Pager.first') ?>">
                    <span aria-hidden="true"><i class="fas fa-angle-double-left"></i></span>
                </a>
            </li>
        <?php endif ?>

        <!-- Tombol Previous -->
        <?php if ($pager->hasPreviousPage()): ?>
            <li class="page-item">
                <a href="<?= $pager->getPreviousPage() ?>" class="page-link border-0 text-dark px-3 py-2 bg-white" aria-label="<?= lang('Pager.previous') ?>">
                    <span aria-hidden="true"><i class="fas fa-angle-left me-1"></i> Prev</span>
                </a>
            </li>
        <?php endif ?>

        <!-- Daftar Nomor Halaman -->
        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a href="<?= $link['uri'] ?>" class="page-link border-0 px-3 py-2 <?= $link['active'] ? 'bg-primary text-white fw-bold shadow-sm' : 'text-dark bg-white' ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <!-- Tombol Next -->
        <?php if ($pager->hasNextPage()): ?>
            <li class="page-item">
                <a href="<?= $pager->getNextPage() ?>" class="page-link border-0 text-dark px-3 py-2 bg-white" aria-label="<?= lang('Pager.next') ?>">
                    <span aria-hidden="true">Next <i class="fas fa-angle-right ms-1"></i></span>
                </a>
            </li>
        <?php endif ?>

        <!-- Tombol Last -->
        <?php if ($pager->hasNext()): ?>
            <li class="page-item">
                <a href="<?= $pager->getLast() ?>" class="page-link border-0 text-dark px-3 py-2 bg-white" aria-label="<?= lang('Pager.last') ?>">
                    <span aria-hidden="true"><i class="fas fa-angle-double-right"></i></span>
                </a>
            </li>
        <?php endif ?>

    </ul>
</nav>