<!DOCTYPE html>
<html>
<head><meta charset='utf-8'><title>Add RSS Feed</title></head>
	<body>
	<a href="<?= site_url('posts') ?>">Go to Posts</a> | <a href="<?= site_url('dashboard') ?>">Dashboard</a>
	<h2>Add Post</h2>
	<?php if ($this->session->flashdata('error')) echo '<p style="color:red">'.$this->session->flashdata('error').'</p>'; ?>
	<form method="post" action="<?= site_url('feeds/import') ?>">
		<label>Enter URL </label><br>
		<input type="text" name="feed_url" style="width:400px"><br><br>
		
		<label>Sort Mode</label><br>
		<select name="sort_mode"><option value="DESC">DESC (Newest first)</option><option value="ASC">ASC (Oldest first)</option></select><br><br>
		
		<button type="submit">Import</button>
	</form>
	<p><a href="<?= site_url('posts') ?>">Go to posts</a></p>
	</body>
</html>
