<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <?php foreach ($this->uri->segments as $segment): ?>
            <li class="breadcrumb-item"><?= ucfirst($segment) ?></li>
        <?php endforeach; ?>
    </ol>
</nav>
