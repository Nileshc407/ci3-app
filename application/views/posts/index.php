<!DOCTYPE html>
<html>
<head><meta charset='utf-8'><title>Posts</title>
	<style>
		body{font-family:Arial} 
		table{width:100%;border-collapse:collapse} 
		th,td{border:1px solid #ddd;padding:8px}
	</style>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
</head>
<body>
	<h2>Posts</h2>
	<?php if ($this->session->flashdata('success')) echo '<p style="color:green">'.$this->session->flashdata('success').'</p>'; ?>
	<p><a href="<?= site_url('feeds/add') ?>">Add Post</a> | <a href="<?= site_url('dashboard') ?>">Dashboard</a></p>
	<table>
		<thead>
			<tr><th></th><th>Priority</th><th>Title</th><th>Char Count</th><th>Platforms</th><th>Actions</th></tr>
		</thead>
		<tbody id="sortable">
		<?php foreach($posts as $p): ?>
			<tr data-id="<?= $p->id ?>"><td class="handle">⇅</td><td class="prio"><?= $p->priority ?></td>
			<?php 
				$html = $p->content;

				if (preg_match('/<img[^>]+src=\"([^\"]+)\"/i', $html, $matches)) {
					$image_url = $matches[1];
					$image = "<img src='$image_url' width='100'>";
				}
			?>
			<td><?= @$image.' '.htmlspecialchars($p->title) ?></td>
			<td><?= $p->char_count ?></td>
			
			<td><?= htmlspecialchars($p->platforms) ?></td>
			
			<td><a href="javascript:void(0)" onclick="openEditPopup(<?= $p->id ?>)">Edit</a> | <a href="<?= site_url('posts/delete/'.$p->id) ?>" onclick="return confirm('Delete?')">Delete</a></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<div style="margin-top:12px"> <?= $pagination.' '; ?> </div>

	<div id="editModal" style="
		display:none; 
		position:fixed; top:0; left:0; right:0; bottom:0; 
		background:rgba(0,0,0,0.5); z-index:9999;">
		<div id="editContent" style="
			background:#fff; width:650px; 
			margin:80px auto; padding:20px; 
			border-radius:6px;">
		</div>
	</div>
</body>
</html>

<script>
$(function(){
	$('#sortable').sortable({
		handle: '.handle',
		update: function(e, ui){
			var order = [];
			$('#sortable tr').each(function(){ order.push($(this).data('id')); });
			$.post('<?= site_url('posts/reorder') ?>', {order: order}, function(res){  }, 'json');
			
			$('#sortable tr').each(function(i){ $(this).find('.prio').text(i+1); });
		}
	});
});
function openEditPopup(postId) {
    fetch("<?= site_url('posts/edit/') ?>"+postId)
        .then(res => res.text())
        .then(html => {
            document.getElementById('editContent').innerHTML = html;
            document.getElementById('editModal').style.display = 'block';
    });
}

function closeEditPopup() {
    document.getElementById('editModal').style.display = 'none';
}
$(window).on("click", function(e){
    if($(e.target).hasClass("modal")){
        $(".modal").hide();
    }
});
</script>