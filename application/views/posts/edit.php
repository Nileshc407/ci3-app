<!DOCTYPE html>
<html>
<head><meta charset='utf-8'><title>Edit Post</title></head>
	<body>
	<a href="<?= site_url('posts') ?>">Go to Posts</a> | <a href="<?= site_url('dashboard') ?>">Dashboard</a>
	<h2>Edit Post</h2>
	<?php if ($this->session->flashdata('error')) echo '<p style="color:red">'.$this->session->flashdata('error').'</p>'; ?>
		<form method="post" action="<?= site_url('posts/update/'.$post->id) ?>">
			<label>Title</label><br>
			<input type="text" name="title" value="<?= htmlspecialchars($post->title) ?>" style="width:600px"><br><br>
		   
			<label>Content</label><br>
			<textarea name="content" rows="6" style="width:600px"><?= htmlspecialchars($post->content) ?></textarea><br><br>
		   
		   <label>Assign Platforms (check):</label><br>
			<?php foreach($platforms as $key => $pl): ?>
			
				<?php $checked = in_array($pl, $assigned) ? 'checked' : ''; ?>
				
				<label>
					<input type="checkbox" name="platforms[]" value="<?= $pl ?>" <?= $checked ?>> <?= ucfirst($key) ?>
				</label><br>
				
			<?php endforeach; ?>
			
			<br><button type="submit">Save</button>
			<button type="button" onclick="closeEditPopup()">Close</button>
		</form>
	</body>
</html>