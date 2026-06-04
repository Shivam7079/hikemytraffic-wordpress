<?php
/**
 * Template Name: Services Page
 *
 * @package hello-elementor-child
 */

get_header();
?>

<style>
/* Encapsulated Services Layout & Responsiveness */
.services-grid-wrapper {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 32px;
	margin-top: -60px; /* Pull slightly into hero gradient overlap */
	position: relative;
	z-index: 10;
}

/* Card custom styles */
.service-tagline {
	font-size: 13px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.08em;
	margin-bottom: 16px;
	display: inline-block;
}

.service-description {
	color: var(--text-secondary);
	font-size: 15px;
	line-height: 1.65;
	margin-bottom: 28px;
}

.benefits-list {
	list-style: none;
	padding: 0;
	margin: 0 0 36px 0;
	display: flex;
	flex-direction: column;
	gap: 14px;
}

.benefits-list li {
	display: flex;
	align-items: center;
	gap: 12px;
	font-size: 14.5px;
	color: var(--text-secondary) !important;
}

.benefits-list li svg.check-icon {
	width: 16px;
	height: 16px;
	flex-shrink: 0;
}

.service-card-cta {
	margin-top: auto;
	padding-top: 24px;
	border-top: 1px solid rgba(255, 255, 255, 0.06);
}

.service-card-cta .cta-question {
	display: block;
	font-size: 13px;
	color: var(--text-muted) !important;
	margin-bottom: 8px;
	font-style: italic;
}

.service-card-cta .read-more {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	font-weight: 600;
	font-size: 14.5px;
	transition: var(--transition-fast);
}

.service-card-cta .read-more svg {
	width: 16px;
	height: 16px;
	transition: transform 0.25s ease;
}

.service-card-cta:hover .read-more svg {
	transform: translateX(4px);
}

@media (max-width: 1024px) {
	.services-grid-wrapper {
		grid-template-columns: repeat(2, 1fr);
		gap: 28px;
		margin-top: -30px;
	}
}

@media (max-width: 768px) {
	.services-grid-wrapper {
		grid-template-columns: 1fr;
		gap: 24px;
		margin-top: 0px;
	}
	
	.hero-section {
		padding-top: 140px !important;
		padding-bottom: 60px !important;
		min-height: auto !important;
	}
}
</style>

<!-- Services Hero -->
<section class="hero-section" style="min-height: 55vh; padding-top: 180px; padding-bottom: 120px;">
	<div class="grid-overlay"></div>
	<div class="spotlight spotlight-2" style="top: -10%; left: 10%;"></div>
	<div class="container" style="position: relative; z-index: 2; text-align: center;">
		<span class="section-tag">Our Services</span>
		<h1 class="mb-24" style="font-size: 56px; line-height: 1.15; font-weight: 800; letter-spacing: -0.03em;">
			Accelerate Your Digital Growth with<br><span class="gradient-growth-text">Proven Marketing Solutions</span>
		</h1>
		<p style="color: var(--text-secondary); max-width: 750px; margin: 0 auto; font-size: 18px; line-height: 1.65;">
			At HikeMyTraffic, we help businesses increase visibility, generate qualified leads, and maximize revenue through data-driven digital marketing strategies. Our team combines creativity, technology, and performance marketing to deliver measurable business results.
		</p>
	</div>
</section>

<!-- Detailed Grid -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11, 15, 25, 0.25); padding-top: 100px;">
	<div class="spotlight spotlight-1" style="top: 10%; right: -5%;"></div>
	<div class="spotlight spotlight-3" style="bottom: 10%; left: -5%;"></div>
	<div class="container services-container">
		
		<div class="services-grid-wrapper">
			
			<!-- Service 1: SEO Optimization -->
			<div class="gradient-border-card" style="display: flex; flex-direction: column; border-color: rgba(0, 242, 153, 0.25) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<line x1="18" y1="20" x2="18" y2="10"></line>
						<line x1="12" y1="20" x2="12" y2="4"></line>
						<line x1="6" y1="20" x2="6" y2="14"></line>
						<path d="M2 20h20"></path>
					</svg>
				</div>
				<h2 class="mb-12" style="font-size: 26px; color: var(--text-primary);">SEO Optimization</h2>
				<span class="service-tagline" style="color: var(--accent-growth);">Rank Higher. Get More Traffic. Generate More Leads.</span>
				<p class="service-description">
					Our SEO services are designed to improve your website's search engine rankings, increase organic traffic, and attract high-intent customers. We use advanced keyword research, technical SEO, content optimization, and link-building strategies to help your business dominate search results.
				</p>
				
				<ul class="benefits-list">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Higher Google rankings</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Increased organic traffic</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Better brand visibility</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>More qualified leads</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Long-term marketing ROI</span>
					</li>
				</ul>
				
				<div class="service-card-cta">
					<span class="cta-question">Ready to grow your organic traffic?</span>
					<a href="<?php echo esc_url( home_url( '/seo-services/' ) ); ?>" class="read-more" style="color: var(--accent-growth) !important;">
						<span>Let's build your SEO strategy today.</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
				</div>
			</div>

			<!-- Service 2: WordPress Website Development -->
			<div class="gradient-border-card" style="display: flex; flex-direction: column; border-color: rgba(0, 212, 255, 0.25) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 212, 255, 0.2); background: rgba(0, 212, 255, 0.05); color: var(--accent-cyan);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
						<line x1="2" y1="10" x2="22" y2="10"></line>
						<line x1="8" y1="21" x2="16" y2="21"></line>
						<line x1="12" y1="17" x2="12" y2="21"></line>
					</svg>
				</div>
				<h2 class="mb-12" style="font-size: 26px; color: var(--text-primary);">WordPress Website Development</h2>
				<span class="service-tagline" style="color: var(--accent-cyan);">Fast, Responsive & Conversion-Focused Websites</span>
				<p class="service-description">
					We build professional WordPress websites that are visually appealing, mobile-friendly, secure, and optimized for performance. Whether you need a business website, portfolio, landing page, or eCommerce store, we create websites that help convert visitors into customers.
				</p>
				
				<ul class="benefits-list">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Mobile-responsive design</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Fast loading speed</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>SEO-friendly structure</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Easy content management</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Secure and scalable solutions</span>
					</li>
				</ul>
				
				<div class="service-card-cta">
					<span class="cta-question">Ready for a high-converting website?</span>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="read-more" style="color: var(--accent-cyan) !important;">
						<span>Let's create a powerful website that drives business growth.</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
				</div>
			</div>

			<!-- Service 3: Google Ads -->
			<div class="gradient-border-card" style="display: flex; flex-direction: column; border-color: rgba(99, 102, 241, 0.25) !important;">
				<div class="service-icon-box" style="border-color: rgba(99, 102, 241, 0.2); background: rgba(99, 102, 241, 0.05); color: var(--accent-indigo);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="12" cy="12" r="10"></circle>
						<circle cx="12" cy="12" r="6"></circle>
						<circle cx="12" cy="12" r="2"></circle>
					</svg>
				</div>
				<h2 class="mb-12" style="font-size: 26px; color: var(--text-primary);">Google Ads</h2>
				<span class="service-tagline" style="color: var(--accent-indigo);">Reach Customers When They Need You Most</span>
				<p class="service-description">
					Our Google Ads experts create highly targeted campaigns that generate quality leads and maximize return on investment. From Search Ads to Display and Remarketing campaigns, we help businesses achieve measurable results quickly.
				</p>
				
				<ul class="benefits-list">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Instant online visibility</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>High-quality lead generation</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Better ROI tracking</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Precise audience targeting</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Increased sales opportunities</span>
					</li>
				</ul>
				
				<div class="service-card-cta">
					<span class="cta-question">Ready to scale your inquiries?</span>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="read-more" style="color: var(--accent-indigo) !important;">
						<span>Launch high-performing Google Ads campaigns with HikeMyTraffic.</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
				</div>
			</div>

			<!-- Service 4: Social Media Marketing -->
			<div class="gradient-border-card" style="display: flex; flex-direction: column; border-color: rgba(168, 85, 247, 0.25) !important;">
				<div class="service-icon-box" style="border-color: rgba(168, 85, 247, 0.2); background: rgba(168, 85, 247, 0.05); color: var(--accent-purple);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="18" cy="5" r="3"></circle>
						<circle cx="6" cy="12" r="3"></circle>
						<circle cx="18" cy="19" r="3"></circle>
						<line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
						<line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
					</svg>
				</div>
				<h2 class="mb-12" style="font-size: 26px; color: var(--text-primary);">Social Media Marketing</h2>
				<span class="service-tagline" style="color: var(--accent-purple);">Build Your Brand & Engage Your Audience</span>
				<p class="service-description">
					We help businesses grow their social presence across platforms such as Facebook, Instagram, LinkedIn, and Twitter. Our strategies focus on engagement, brand awareness, audience growth, and lead generation.
				</p>
				
				<ul class="benefits-list">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Stronger brand awareness</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Increased customer engagement</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Higher website traffic</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Better customer relationships</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Improved lead generation</span>
					</li>
				</ul>
				
				<div class="service-card-cta">
					<span class="cta-question">Looking to expand your brand reach?</span>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="read-more" style="color: var(--accent-purple) !important;">
						<span>Turn your social media presence into a powerful growth engine.</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
				</div>
			</div>

			<!-- Service 5: Website Maintenance -->
			<div class="gradient-border-card" style="display: flex; flex-direction: column; border-color: rgba(236, 72, 153, 0.25) !important;">
				<div class="service-icon-box" style="border-color: rgba(236, 72, 153, 0.2); background: rgba(236, 72, 153, 0.05); color: var(--accent-pink);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
					</svg>
				</div>
				<h2 class="mb-12" style="font-size: 26px; color: var(--text-primary);">Website Maintenance</h2>
				<span class="service-tagline" style="color: var(--accent-pink);">Keep Your Website Secure, Updated & Performing</span>
				<p class="service-description">
					A successful website requires continuous maintenance. We ensure your website remains secure, updated, optimized, and fully functional through regular monitoring and technical support.
				</p>
				
				<ul class="benefits-list">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Improved website security</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Regular updates and backups</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Better website performance</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Reduced downtime</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Peace of mind for business owners</span>
					</li>
				</ul>
				
				<div class="service-card-cta">
					<span class="cta-question">Need a professional support team?</span>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="read-more" style="color: var(--accent-pink) !important;">
						<span>Focus on your business while we manage your website.</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
				</div>
			</div>

			<!-- Service 6: Hosting and Backup Management -->
			<div class="gradient-border-card" style="display: flex; flex-direction: column; border-color: rgba(0, 242, 153, 0.25) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<ellipse cx="12" cy="5" r="9" rx="9" ry="3"></ellipse>
						<path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
						<path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"></path>
					</svg>
				</div>
				<h2 class="mb-12" style="font-size: 26px; color: var(--text-primary);">Hosting and Backup Management</h2>
				<span class="service-tagline" style="color: var(--accent-growth);">Reliable Hosting with Complete Data Protection</span>
				<p class="service-description">
					Our hosting and backup management solutions ensure your website remains accessible, secure, and protected against unexpected issues. We provide reliable hosting infrastructure and automated backup systems for maximum uptime.
				</p>
				
				<ul class="benefits-list">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>High website uptime</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Secure hosting environment</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Automated backups</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Quick recovery options</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="check-icon">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
						<span>Improved website reliability</span>
					</li>
				</ul>
				
				<div class="service-card-cta">
					<span class="cta-question">Want complete backup protection?</span>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="read-more" style="color: var(--accent-growth) !important;">
						<span>Protect your business with reliable hosting and backup solutions.</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
					</a>
				</div>
			</div>

		</div>
	</div>
</section>

<!-- Final Call to Action -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(3, 7, 18, 0.4); position: relative; text-align: center; overflow: hidden;">
	<div class="spotlight spotlight-2" style="bottom: -15%; right: 10%;"></div>
	<div class="container" style="position: relative; z-index: 2;">
		<span class="section-tag">Partner with HikeMyTraffic</span>
		<h2 class="mb-24" style="font-size: 52px; font-family: var(--font-headings); line-height: 1.15; font-weight: 800;">
			Ready to Grow Your Business Online?
		</h2>
		<p class="mb-48" style="color: var(--text-secondary); max-width: 700px; margin: 0 auto 48px; font-size: 19px; line-height: 1.65;">
			Partner with HikeMyTraffic and gain access to expert digital marketing solutions designed to increase traffic, generate leads, and drive long-term business growth.
		</p>
		
		<div style="display: flex; gap: 20px; justify-content: center; align-items: center; flex-wrap: wrap;">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary" style="font-size: 16px; padding: 16px 36px;">
				<span>Get Free Consultation</span>
				<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 4px; vertical-align: middle;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
			</a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>?audit=true" class="btn btn-secondary" style="font-size: 16px; padding: 16px 36px;">
				<span>Request Free Website Audit</span>
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
