<!DOCTYPE html><html><head><meta charset='utf-8'><title>Dashboard</title></head><body>
<p><a href="<?= site_url('feeds/add') ?>">Add Post</a> | <a href="<?= site_url('posts') ?>">Go to Posts</a></p>
<h2>Dashboard</h2>
<form method="get" action="<?= site_url('dashboard') ?>">
    <select name="platform">
        <option value="">-- All --</option>
        <?php foreach($platforms as $p): ?>
            <option value="<?= $p ?>" <?= ($selected == $p)?'selected':'' ?>><?= ucfirst($p) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
</form>
<hr>
<?php foreach($posts as $p): ?>
    <div style="padding:8px;border:1px solid #ddd;margin-bottom:8px">
	<?php // fetch only image from content
			$html = $p->content;
			if (preg_match('/<img[^>]+src=\"([^\"]+)\"/i', $html, $matches)) {
				$image_url = $matches[1];
				$image = "<img src='$image_url' width='100'>";
			}?>
			<!-- show title with image -->
        <strong><?= @$image.' '.htmlspecialchars($p->title) ?></strong><br>
        <small><?= $p->pub_date ?> | Priority: <?= $p->priority ?></small><br>
		<small>Platforms: <?= htmlspecialchars( (isset($p->platforms)?$p->platforms:'') ) ?></small>
		
    </div>
<?php endforeach; ?>
</body></html>
