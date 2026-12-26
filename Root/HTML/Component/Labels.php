<?php
$labels_path = dirname(__DIR__, 3).'/Config/Labels.json';
$labels_raw = file_get_contents($labels_path);
$labels = json_decode($labels_raw, true);
if(!is_array($labels)) $labels = [];

function label_slugify($value) {
	$value = strtolower(trim((string)$value));
	$value = preg_replace('/[^a-z0-9]+/', '-', $value);
	return trim($value ?? '', '-');
}

function label_asset_stem($label) {
	$slug = (string)($label['slug'] ?? '');
	$title = label_slugify((string)($label['title'] ?? ''));
	if($title === '') $title = 'untitled';
	$variant = (string)($label['variant'] ?? 'minimalist');
	return $slug.'-'.$title.'-'.$variant;
}

function label_asset_stem_variant($label, $variant) {
	$copy = $label;
	$copy['variant'] = $variant;
	return label_asset_stem($copy);
}

function label_dynamic_url($label) {
	$params = [];
	$title = trim((string)($label['title'] ?? ''));
	if($title !== '') $params['title'] = $title;
	$city = trim((string)($label['city'] ?? ''));
	if($city !== '') $params['city'] = $city;
	$section = trim((string)($label['section'] ?? $label['segment'] ?? ''));
	if($section !== '') $params['section'] = $section;
	$params['address1'] = (string)($label['address1'] ?? '');
	$params['address2'] = (string)($label['address2'] ?? '');
	$params['code'] = (string)($label['code'] ?? '');
	$params['variant'] = (string)($label['variant'] ?? 'minimalist');
	return '/label?'.http_build_query($params);
}

function label_code_words($label) {
	$code = trim((string)($label['code'] ?? ''));
	if($code === '') {
		$source = (string)($label['url'] ?? '');
		$path = (string)parse_url($source, PHP_URL_PATH);
		$code = trim($path, '/');
	}
	$code = strtolower(preg_replace('/[^a-z0-9.\-\s]/', '', $code) ?? '');
	$code = preg_replace('/\s+/', '', $code) ?? '';
	$parts = array_values(array_filter(explode('.', $code), static fn($item) => $item !== ''));
	if(count($parts) >= 3) {
		return implode(' ', array_slice($parts, -3));
	}
	return trim(str_replace('.', ' ', $code));
}
?>
<div id='message' class='labels-gallery'>
	<p class='labels-intro'>
		Explore print-ready Wolo Code labels and their code-only variants.
	</p>
	<?php if($labels): ?>
	<div class='label-toolbar'>
		<button type='button' class='label-toggle-all' aria-label='Collapse All' title='Collapse All'>
			<svg width='22' height='22' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>
				<path d='M6 4l6 5 6-5M6 20l6-5 6 5'/>
			</svg>
		</button>
	</div>
	<?php endif; ?>
	<?php foreach($labels as $label):
		$slug = htmlspecialchars($label['slug'] ?? '', ENT_QUOTES, 'UTF-8');
		$title = htmlspecialchars($label['title'] ?? '', ENT_QUOTES, 'UTF-8');
		$variant = htmlspecialchars($label['variant'] ?? 'minimalist', ENT_QUOTES, 'UTF-8');
		$city = htmlspecialchars($label['city'] ?? '', ENT_QUOTES, 'UTF-8');
		$section = htmlspecialchars($label['section'] ?? $label['segment'] ?? '', ENT_QUOTES, 'UTF-8');
		$address1 = htmlspecialchars($label['address1'] ?? '', ENT_QUOTES, 'UTF-8');
		$url = htmlspecialchars($label['url'] ?? '', ENT_QUOTES, 'UTF-8');
		$address2 = htmlspecialchars($label['address2'] ?? '', ENT_QUOTES, 'UTF-8');
		$code_words = htmlspecialchars(label_code_words($label), ENT_QUOTES, 'UTF-8');
		$live_label_url = htmlspecialchars(label_dynamic_url($label), ENT_QUOTES, 'UTF-8');
		$asset_stem = htmlspecialchars(label_asset_stem($label), ENT_QUOTES, 'UTF-8');
		$code_asset_stem = htmlspecialchars(label_asset_stem_variant($label, 'code'), ENT_QUOTES, 'UTF-8');
		$has_code_variant = !empty($label['extra_variants']) && is_array($label['extra_variants']) && in_array('code', $label['extra_variants'], true);
		$live_code_url = $has_code_variant ? htmlspecialchars(label_dynamic_url(array_merge($label, ['variant' => 'code'])), ENT_QUOTES, 'UTF-8') : '';
		$code = trim(($city !== '' ? $city.' ' : '').$code_words);
	?>
	<article class='label-card' id='<?php echo $slug ?>' aria-labelledby='label-title-<?php echo $slug ?>'>
		<details class='label-disclosure' open>
			<summary class='label-header'>
				<h2 id='label-title-<?php echo $slug ?>'><?php echo ($title !== '' ? $title : 'Untitled label') ?></h2>
				<span class='label-disclosure-icon' aria-hidden='true'></span>
			</summary>
			<div class='label-card-body'>
				<div class='label-previews' aria-label='Label Previews' role='group'>
					<?php if($has_code_variant): ?>
						<button type='button' class='label-action label-cycle' aria-label='Previous Label Style' title='Previous Label Style'>
							<svg width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'><path d='M15 5l-7 7 7 7'/></svg>
						</button>
					<?php endif; ?>
					<figure data-variant='<?php echo $variant ?>'>
						<img class='label-image' src='/labels/<?php echo $asset_stem ?>.png'
							alt='Wolo Code label for <?php echo ($title ?: 'untitled sample') ?>: <?php echo $code ?> at <?php echo $address2 ?>'
							loading='lazy'>
					</figure>
					<?php if($has_code_variant): ?>
					<figure data-variant='code' aria-hidden='true'>
						<img class='label-image label-image-code' src='/labels/<?php echo $code_asset_stem ?>.png'
							alt='Code-only Wolo Code label for <?php echo ($title ?: 'sample') ?>'
							loading='lazy'>
						<button type='button' class='label-action label-copy-code' data-code='<?php echo $code ?>' aria-label='Copy Wolo Code' title='Copy Wolo Code'>
							<svg width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'><rect x='8' y='8' width='13' height='13' rx='2'/><path d='M5 16H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1'/></svg>
						</button>
					</figure>
						<button type='button' class='label-action label-cycle' aria-label='Next Label Style' title='Next Label Style'>
							<svg width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'><path d='M9 5l7 7-7 7'/></svg>
						</button>
					<?php endif; ?>
				</div>
				<div class='label-information'>
					<div class='label-details-heading'>
						<h3>Label Details</h3>
						<span class='label-copy-status' role='status'></span>
						<button type='button' class='label-action label-copy' aria-label='Copy Label Details' title='Copy Label Details'>
							<svg width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'><rect x='8' y='8' width='13' height='13' rx='2'/><path d='M5 16H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1'/></svg>
						</button>
						<button type='button' class='label-action label-show-urls' aria-label='Dynamic URLs' title='Dynamic URLs' aria-pressed='false' aria-controls='label-urls-<?php echo $slug ?>'>
							<svg width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'><path d='M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7'/></svg>
						</button>
					</div>
					<div class='label-summary'>
						<dl class='label-meta'>
							<dt>Variant</dt><dd class='label-variant'><?php echo $variant ?></dd>
							<?php if($section !== ''): ?>
							<dt>Section</dt><dd><?php echo $section ?></dd>
							<?php endif; ?>
							<dt>City / Territory</dt><dd><?php echo $city ?></dd>
							<dt>Wolo Code words</dt><dd><?php echo $code_words ?></dd>
							<dt>Address line 1</dt><dd><?php echo $address1 ?></dd>
							<dt>Address line 2</dt><dd><?php echo $address2 ?></dd>
						</dl>
						<h3>Label Links</h3>
						<ul class='label-links'>
							<li><a class='content-link label-permalink' href='#<?php echo $slug ?>'>#<?php echo $slug ?></a></li>
							<li><a class='content-link' href='<?php echo $url ?>' title='<?php echo $url ?>'>Open location</a></li>
							<li><a class='content-link' href='<?php echo $live_label_url ?>'>Open dynamic label</a></li>
							<?php if($has_code_variant): ?>
							<li><a class='content-link' href='<?php echo $live_code_url ?>'>Open code-only variant</a></li>
							<?php endif; ?>
						</ul>
					</div>
					<div class='label-urls' id='label-urls-<?php echo $slug ?>' aria-hidden='true'>
						<dl>
							<dt>Dynamic label URL</dt>
							<dd><a class='content-link' href='<?php echo $live_label_url ?>'><?php echo $live_label_url ?></a></dd>
							<?php if($has_code_variant): ?>
							<dt>Dynamic code variant URL</dt>
							<dd><a class='content-link' href='<?php echo $live_code_url ?>'><?php echo $live_code_url ?></a></dd>
							<?php endif; ?>
						</dl>
					</div>
				</div>
			</div>
		</details>
	</article>
	<?php endforeach; ?>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
