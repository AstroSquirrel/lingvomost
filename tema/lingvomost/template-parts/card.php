<?php
/**
 * Карточка записи в списках блога и новостей.
 *
 * @package lingvomost
 */

$lm_cats = get_the_category();
?>
<li class="post-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'lingvomost-card', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="post-meta">
		<?php if ( $lm_cats ) : ?>
			<a href="<?php echo esc_url( get_category_link( $lm_cats[0] ) ); ?>"><?php echo esc_html( $lm_cats[0]->name ); ?></a>,
		<?php endif; ?>
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( lingvomost_date() ); ?></time>
	</div>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
</li>
