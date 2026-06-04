<?php
/**
 * The template for displaying all single posts
 *
 * @package hello-elementor-child
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<!-- Post Header Hero -->
	<section class="hero-section" style="min-height: 45vh; padding-top: 180px; padding-bottom: 60px; border-bottom: 1px solid var(--border-color);">
		<div class="grid-overlay"></div>
		<div class="spotlight spotlight-1"></div>
		<div class="container" style="position: relative; z-index: 1;">
			<div class="post-meta" style="margin-bottom: 20px; justify-content: start; font-size: 14px;">
				<span>By <?php the_author(); ?></span>
				<span>•</span>
				<span><?php echo get_the_date(); ?></span>
			</div>
			<h1 style="font-size: 48px; max-width: 850px; margin-bottom: 24px; line-height: 1.2; color: #ffffff !important;"><?php the_title(); ?></h1>
		</div>
	</section>

	<!-- Post Content -->
	<section class="section-padding" style="background: rgba(11,15,25,0.15);">
		<div class="spotlight spotlight-2"></div>
		<div class="container" style="max-width: 800px; position: relative; z-index: 1;">
			<div class="post-content-body" style="font-size: 18px; line-height: 1.85; color: rgba(255, 255, 255, 0.85);">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
?>

<!-- CTA banner fallback -->
<section class="container mb-64" style="position: relative; z-index: 10;">
	<div class="cta-banner">
		<span class="section-tag" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: var(--text-primary);">Ready to Scale?</span>
		<h2 class="mb-24" style="font-size: 48px; line-height: 1.2; font-weight: 800;">Accelerate Your Search Revenue</h2>
		<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto 32px; font-size: 18px;">
			Request a free traffic diagnostics audit. We'll identify rank bottlenecks and indexing loops.
		</p>
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Start My Traffic Audit</a>
	</div>
</section>

<?php get_footer(); ?>
