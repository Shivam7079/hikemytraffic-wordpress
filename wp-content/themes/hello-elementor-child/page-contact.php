<?php
/**
 * Template Name: Contact Page
 *
 * @package hello-elementor-child
 */

get_header();
?>

<!-- Contact Hero -->
<section class="hero-section" style="min-height: 50vh; padding-top: 180px; padding-bottom: 80px;">
	<div class="grid-overlay"></div>
	<div class="spotlight spotlight-1"></div>
	<div class="container" style="position: relative; z-index: 1; text-align: center;">
		<span class="section-tag">Get In Touch</span>
		<h1 class="mb-24" style="font-size: 56px; line-height: 1.1;">Ready to Hike Your<br><span class="gradient-growth-text">Search Rankings?</span></h1>
		<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px; line-height: 1.6;">
			Reach out to our engineering team today. Let's discuss your search volume targets, conversion bottlenecks, and domain authority roadmap.
		</p>
	</div>
</section>

<!-- Split Layout -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.2);">
	<div class="spotlight spotlight-2"></div>
	<div class="container" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px; align-items: start;">
		
		<!-- Contact details (Left) -->
		<div>
			<h2 class="mb-24" style="font-size: 36px; color: var(--text-primary);">Agency Details</h2>
			<p style="color: var(--text-secondary); margin-bottom: 44px; font-size: 16px; line-height: 1.65;">
				Have questions about our traffic scaling frameworks or timeline estimates? Send us a message or find our headquarters location details below.
			</p>
			
			<div style="display: flex; flex-direction: column; gap: 36px; margin-bottom: 48px;">
				<div style="display: flex; gap: 20px; align-items: center;">
					<div style="width: 52px; height: 52px; border-radius: 50%; background: rgba(0, 242, 153, 0.08); border: 1px solid rgba(0, 242, 153, 0.15); color: var(--accent-growth); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; flex-shrink: 0;">✉</div>
					<div>
						<div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 1px; margin-bottom: 4px;">Direct Email</div>
						<div style="font-size: 17px; font-weight: 600; color: var(--text-primary);">growth@hikemytraffic.com</div>
					</div>
				</div>

				<div style="display: flex; gap: 20px; align-items: center;">
					<div style="width: 52px; height: 52px; border-radius: 50%; background: rgba(0, 212, 255, 0.08); border: 1px solid rgba(0, 212, 255, 0.15); color: var(--accent-cyan); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; flex-shrink: 0;">☎</div>
					<div>
						<div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 1px; margin-bottom: 4px;">Call Agency</div>
						<div style="font-size: 17px; font-weight: 600; color: var(--text-primary);">+1 (800) 458-HIKE</div>
					</div>
				</div>

				<div style="display: flex; gap: 20px; align-items: center;">
					<div style="width: 52px; height: 52px; border-radius: 50%; background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.15); color: var(--accent-indigo); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; flex-shrink: 0;">☉</div>
					<div>
						<div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 1px; margin-bottom: 4px;">Headquarters</div>
						<div style="font-size: 17px; font-weight: 600; color: var(--text-primary);">100 Growth Ave, Suite 400, San Francisco, CA</div>
					</div>
				</div>
			</div>

			<!-- Mock dark map widget -->
			<div class="glass-card" style="padding: 32px; text-align: center; background: rgba(11, 15, 25, 0.4); height: 220px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
				<div style="font-size: 48px; margin-bottom: 16px; filter: grayscale(1);">🗺️</div>
				<h3 style="font-size: 18px; margin-bottom: 8px; color: var(--text-primary);">Map Display: San Francisco HQ</h3>
				<p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">
					Interactive Map loading disabled in Local Environment.
				</p>
			</div>
		</div>

		<!-- Interactive Form (Right) -->
		<div class="gradient-border-card" style="padding: 56px;">
			<h2 class="mb-24" style="font-size: 32px; color: var(--text-primary);">Request Free Audit</h2>
			
			<?php echo do_shortcode('[fluentform id="4"]'); ?>
		</div>

	</div>
</section>

<?php get_footer(); ?>
