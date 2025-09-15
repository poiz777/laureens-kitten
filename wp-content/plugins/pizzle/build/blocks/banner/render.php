<?php
	$attributes = get_block_wrapper_attributes([
		'class' => 'cs-django align-full'
	]);
//	wp_send_json(get_block_wrapper_attributes());
//	wp_send_json($attributes);
?>

<div <?php echo $attributes; ?> >
	<h1 style="font-size:10rem; color: red;">HELLO DJANGO!!!!</h1>
</div>
