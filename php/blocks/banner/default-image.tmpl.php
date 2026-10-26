<?php

/**
 * default-image.tmpl.php - Default template for the Lyquix Banner block, image sub-template
 *
 * @version     3.4.0
 * @package     wp_theme_lyquix
 * @author      Lyquix
 * @copyright   Copyright (C) 2015 - 2024 Lyquix
 * @license     GNU General Public License version 2 or later
 * @link        https://github.com/Lyquix/wp_theme_lyquix
 */

//    .d8888b. 88888888888 .d88888b.  8888888b.   888
//   d88P  Y88b    888    d88P" "Y88b 888   Y88b  888
//   Y88b.         888    888     888 888    888  888
//    "Y888b.      888    888     888 888   d88P  888
//       "Y88b.    888    888     888 8888888P"   888
//         "888    888    888     888 888         Y8P
//   Y88b  d88P    888    Y88b. .d88P 888          "
//    "Y8888P"     888     "Y88888P"  888         888
//
//  DO NOT MODIFY THIS FILE!
//  Instead, copy it to /php/custom/blocks/banner/default-image.tmpl.php to override it
//  You may also create overrides for specific presets, by copying this file to /php/custom/blocks/banner/{preset}-image.tmpl.php

?>
<div class="image" <?= $video_attrs ?>>
	<?php if ($c['video']['type'] == 'upload' && $c['video']['upload']) :
		$video_classes = [];
		if ($s['lazy_load'] == 'y') {
			$video_classes[] = 'lazyload-video';
		}
		if ($s['hover_play'] == 'y') {
			$video_classes[] = 'video-hover-play';
		}
		if ($s['viewport_play'] == 'y') {
			$video_classes[] = 'video-viewport-play';
		}
		?>
		<video class="<?= esc_attr(implode(' ', $video_classes)) ?>" preload="auto"
			loop muted playsinline autoplay
			poster="<?= esc_url($c['image']['sizes']['medium'] ?? '') ?>"
			data-src="<?= esc_attr($c['video']['upload']['url']) ?>"
			type="<?= esc_attr($c['video']['mime_type'] ?? '') ?>">
			<source
				src="<?= esc_attr($c['video']['upload']['url']) ?>"
				type="<?= esc_attr($c['video']['upload']['mime_type']) ?>"/>
		</video>
	<?php else: ?>
		<img
			<?= \lqx\util\get_src_srcset_sizes_attribs($c['image']) ?>
			<?= \lqx\util\get_alt_attribs($c['image']['alt'] ?? '') ?>
			class="<?= esc_attr(array_key_exists('url', $c['image_mobile']) ? 'xs:hidden md:block' : '') ?>"
			<?= $s['lazy_load'] != 'y' ? 'loading="eager" data-no-lazy="1"' : '' ?> />
		<?php if (array_key_exists('url', $c['image_mobile'])) : ?>
			<img
				<?= \lqx\util\get_src_srcset_sizes_attribs($c['image_mobile'], 'small') ?>
				<?= \lqx\util\get_alt_attribs($c['image_mobile']['alt'] ?? '') ?>
				class="xs:block md:hidden"
				<?= $s['lazy_load'] != 'y' ? 'loading="eager" data-no-lazy="1"' : '' ?> />
		<?php endif; ?>
	<?php endif; ?>
</div>
