<?php
/**
 * The main template file (Blog Index)
 *
 * @package hello-elementor-child
 */

get_header();
?>

<!-- Blog Hero -->
<section class="hero-section" style="min-height: 50vh; padding-top: 180px; padding-bottom: 80px;">
	<div class="grid-overlay"></div>
	<div class="spotlight spotlight-1"></div>
	<div class="container" style="position: relative; z-index: 1; text-align: center;">
		<span class="section-tag">Hike Insights</span>
		<h1 class="mb-24" style="font-size: 56px; line-height: 1.1;">Search Optimization &<br><span class="gradient-growth-text">Growth Playbooks</span></h1>
		<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px; line-height: 1.6;">
			Read our technical diagnostics, performance marketing analyses, and case study breakdowns written by our lead engineers.
		</p>
	</div>
</section>

<!-- Blog Grid Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.2);">
	<div class="spotlight spotlight-2"></div>
	<div class="container">
		<div class="blog-grid">
			
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					?>
					<article class="post-card">
						<div class="post-thumb" style="background-image: linear-gradient(135deg, var(--secondary-bg), var(--primary-bg));"></div>
						<div class="post-info">
							<div class="post-meta">
								<span>By <?php the_author(); ?></span>
								<span>•</span>
								<span><?php echo get_the_date(); ?></span>
							</div>
							<h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="post-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></div>
							<a href="<?php the_permalink(); ?>" class="read-more">
								Read Strategy
								<svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
							</a>
						</div>
					</article>
					<?php
				endwhile;
			else :
				// Fallback Mock Articles if no posts exist yet
				?>
				<!-- Mock Post 1 -->
				<article class="post-card">
					<div class="post-thumb" style="background: linear-gradient(135deg, rgba(0, 242, 153, 0.08), var(--secondary-bg));"></div>
					<div class="post-info">
						<div class="post-meta">
							<span>SEO Strategy</span>
							<span>•</span>
							<span>June 2, 2026</span>
						</div>
						<h2 class="post-title"><a href="#">The Technical Crawl Budget Checklist: How We Increased Indexing Speeds by 310%</a></h2>
						<p class="post-excerpt">How to structure rendering paths, clean server responses, and optimize XML schema allocations for faster indexing rates.</p>
						<a href="#" class="read-more" onclick="event.preventDefault(); alert('Mock post: Detailed strategy is available in active WordPress posts.');">
							Read Strategy
							<svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
						</a>
					</div>
				</article>

				<!-- Mock Post 2 -->
				<article class="post-card">
					<div class="post-thumb" style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.08), var(--secondary-bg));"></div>
					<div class="post-info">
						<div class="post-meta">
							<span>Content SEO</span>
							<span>•</span>
							<span>May 28, 2026</span>
						</div>
						<h2 class="post-title"><a href="#">Topical Content Mapping: Why Traditional Keywords Fail in Modern Search Engines</a></h2>
						<p class="post-excerpt">Stop writing isolated blog posts. Learn how to map dynamic semantic clusters that prove topical expertise to AI-based search systems.</p>
						<a href="#" class="read-more" onclick="event.preventDefault(); alert('Mock post: Detailed strategy is available in active WordPress posts.');">
							Read Strategy
							<svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
						</a>
					</div>
				</article>

				<!-- Mock Post 3 -->
				<article class="post-card">
					<div class="post-thumb" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), var(--secondary-bg));"></div>
					<div class="post-info">
						<div class="post-meta">
							<span>Conversion CRO</span>
							<span>•</span>
							<span>May 15, 2026</span>
						</div>
						<h2 class="post-title"><a href="#">The Conversion Blueprint: 5 Checkout Changes That Doubled SaaS Form Completions</a></h2>
						<p class="post-excerpt">A breakdown of field validation, layout grid scaling, and CTA placement changes that doubled click-to-lead ratios.</p>
						<a href="#" class="read-more" onclick="event.preventDefault(); alert('Mock post: Detailed strategy is available in active WordPress posts.');">
							Read Strategy
							<svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
						</a>
					</div>
				</article>
				<?php
			endif;
			?>

		</div>
	</div>
</section>

<?php get_footer(); ?>
