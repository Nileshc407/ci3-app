<div class="post-row" data-id="<?= $post->id ?>">

    <strong><?= $post->priority ?>.</strong> <?= htmlspecialchars($post->title) ?>
	
    <a href="<?= site_url('posts/delete/'.$post->id) ?>" style="float:right">Delete</a><br>
	
    <a href="<?= site_url('posts/edit/'.$post->id) ?>">Edit Platforms</a>
</div>
