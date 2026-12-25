<?php
/**
 * Карточка преподавателя. Данные передаются в $args.
 *
 * @package lingvomost
 */
?>
<li class="teacher">
	<span class="teacher-avatar" aria-hidden="true"><?php echo esc_html( lingvomost_initials( $args['name'] ) ); ?></span>
	<div>
		<h3><?php echo esc_html( $args['name'] ); ?></h3>
		<div class="teacher-role"><?php echo esc_html( $args['role'] ); ?></div>
		<p><?php echo esc_html( $args['about'] ); ?></p>
	</div>
</li>
