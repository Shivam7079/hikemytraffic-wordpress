<?php
/**
 * Template Name: Home Page
 *
 * @package hello-elementor-child
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
	<div class="grid-overlay"></div>
	<div class="spotlight spotlight-1"></div>
	<div class="spotlight spotlight-2"></div>
	<div class="container hero-grid">
		<div class="hero-content">
			<span class="section-tag">Search Domination Engine</span>
			<h1>Scale Organic Traffic. <br><span class="gradient-growth-text">Generate More Leads. <br>Grow Faster.</span></h1>
			<p>We help businesses dominate search engines through data-driven SEO, high-converting websites, and performance marketing strategies that deliver measurable growth.</p>
			<div class="hero-ctas">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Get Free Traffic Audit</a>
				<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-secondary">View Case Studies</a>
			</div>
		</div>
		<div class="hero-visual">
			<!-- High Fidelity Dashboard Mockup -->
			<div class="dashboard-mockup">
				<div class="db-header">
					<div class="db-dots">
						<div class="db-dot"></div>
						<div class="db-dot"></div>
						<div class="db-dot"></div>
					</div>
					<div class="db-title">Hike Tracker Dashboard</div>
					<div style="width: 42px;"></div> <!-- Spacer -->
				</div>
				<div class="db-body">
					<div class="db-metrics">
						<div class="db-metric-card">
							<div class="db-metric-label">Organic Visits</div>
							<div class="db-metric-value">
								124.5k
								<span class="db-trend-up">+38%</span>
							</div>
						</div>
						<div class="db-metric-card">
							<div class="db-metric-label">Conversion Rate</div>
							<div class="db-metric-value">
								3.82%
								<span class="db-trend-up">+14%</span>
							</div>
						</div>
					</div>
					
					<!-- Chart Component -->
					<div class="db-chart-container">
						<svg class="db-svg-chart" viewBox="0 0 400 150">
							<defs>
								<linearGradient id="chart-gradient" x1="0" y1="0" x2="1" y2="0">
									<stop offset="0%" stop-color="#00f299" />
									<stop offset="50%" stop-color="#00d4ff" />
									<stop offset="100%" stop-color="#6366f1" />
								</linearGradient>
								<linearGradient id="chart-fill" x1="0" y1="0" x2="0" y2="1">
									<stop offset="0%" stop-color="#00f299" stop-opacity="0.15" />
									<stop offset="100%" stop-color="#00f299" stop-opacity="0" />
								</linearGradient>
							</defs>
							<!-- Grid Lines -->
							<line x1="0" y1="30" x2="400" y2="30" stroke="rgba(255,255,255,0.03)" stroke-width="1" />
							<line x1="0" y1="70" x2="400" y2="70" stroke="rgba(255,255,255,0.03)" stroke-width="1" />
							<line x1="0" y1="110" x2="400" y2="110" stroke="rgba(255,255,255,0.03)" stroke-width="1" />
							
							<!-- Chart Path Fill -->
							<path d="M0,130 Q50,110 100,120 T200,60 T300,50 T380,20 L400,20 L400,150 L0,150 Z" fill="url(#chart-fill)" />
							
							<!-- Chart Path Line -->
							<path class="db-svg-path" d="M0,130 Q50,110 100,120 T200,60 T300,50 T380,20" />
							
							<!-- Glowing Dot -->
							<circle cx="380" cy="20" r="4.5" fill="#00f299" />
							<circle cx="380" cy="20" r="10" fill="#00f299" fill-opacity="0.3" style="animation: pulse 1.5s infinite;" />
						</svg>
					</div>
					
					<!-- Live Activities -->
					<div class="db-activities">
						<div class="db-activity-item">
							<div class="db-act-left">
								<span class="db-act-indicator"></span>
								<span class="db-act-name">SEO Scale</span>
								<span class="db-act-query">"SaaS workflow tools"</span>
							</div>
							<div class="db-act-gain">Rank #1</div>
						</div>
						<div class="db-activity-item">
							<div class="db-act-left">
								<span class="db-act-indicator cyan"></span>
								<span class="db-act-name">Indexing Lift</span>
								<span class="db-act-query">48 pages crawled</span>
							</div>
							<div class="db-act-gain" style="color: var(--accent-cyan);">Success</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Trust Section & Partner Logos -->
<section class="trust-section">
	<div class="container text-center">
		<h2 class="trust-heading">Trusted by Growth-Focused Brands</h2>
		<p class="trust-paragraph">Helping startups and businesses improve visibility, conversions, and online authority.</p>
		
		<div class="logo-scroll-container">
			<div class="logo-scroll-track">
				<!-- Google Partner -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 120 30" width="120" height="30">
						<path d="M12.2 15c0-1 .1-1.9-.4-2.8H6.5v4.5h3.2c-.1.7-.5 1.3-1.1 1.7v2.8h1.8c2.1-2 3.8-5 3.8-6.2z" fill="#4285F4"/>
						<path d="M6.5 21c1.5 0 2.8-.5 3.8-1.4l-1.8-2.8c-.5.4-1.2.6-2 .6-1.5 0-2.8-1-3.2-2.3H1.4v3c1 2 3.1 3 5.1 3z" fill="#34A853"/>
						<path d="M3.3 15.1c-.2-.5-.3-1-.3-1.6s.1-1.1.3-1.6v-3H1.4C.5 10.4 0 12.1 0 13.5s.5 3.1 1.4 4.6l1.9-3z" fill="#FBBC05"/>
						<path d="M6.5 9c1.2 0 2.3.4 3.1 1.2l2.3-2.3C10.5 6.5 8.7 5.7 6.5 5.7c-2 0-4.1 1-5.1 3l1.9 3c.4-1.3 1.7-2.7 3.2-2.7z" fill="#EA4335"/>
						<text x="18" y="20" fill="currentColor" font-family="Outfit" font-size="12" font-weight="700" letter-spacing="0.5">Google Partner</text>
					</svg>
				</div>
				<!-- HubSpot -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 110 30" width="110" height="30">
						<circle cx="8" cy="15" r="3.5" fill="currentColor"/>
						<line x1="8" y1="15" x2="16" y2="15" stroke="currentColor" stroke-width="2.5"/>
						<circle cx="16" cy="15" r="2" fill="currentColor"/>
						<line x1="8" y1="15" x2="12" y2="9" stroke="currentColor" stroke-width="2.5"/>
						<circle cx="12" cy="9" r="2" fill="currentColor"/>
						<line x1="8" y1="15" x2="4" y2="21" stroke="currentColor" stroke-width="2.5"/>
						<circle cx="4" cy="21" r="2" fill="currentColor"/>
						<text x="24" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">HubSpot</text>
					</svg>
				</div>
				<!-- Meta Ads -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 110 30" width="110" height="30">
						<path d="M12.5 10c-1.5 0-2.8 1.1-3.5 2.5-.7-1.4-2-2.5-3.5-2.5C3.3 10 1.5 12.2 1.5 15s1.8 5 4 5c1.5 0 2.8-1.1 3.5-2.5.7 1.4 2 2.5 3.5 2.5 2.2 0 4-2.2 4-5s-1.8-5-4-5zm-7 7.5c-1.4 0-2.5-1.1-2.5-2.5s1.1-2.5 2.5-2.5 2.5 1.1 2.5 2.5-1.1 2.5-2.5 2.5zm7 0c-1.4 0-2.5-1.1-2.5-2.5s1.1-2.5 2.5-2.5 2.5 1.1 2.5 2.5-1.1 2.5-2.5 2.5z" fill="currentColor"/>
						<text x="26" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">Meta Ads</text>
					</svg>
				</div>
				<!-- WordPress -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 120 30" width="120" height="30">
						<circle cx="8" cy="15" r="7.5" fill="none" stroke="currentColor" stroke-width="2"/>
						<path d="M4.5 10.5l2.2 6 1.8-5 1.8 5 2.2-6" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
						<text x="22" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">WordPress</text>
					</svg>
				</div>
				<!-- SEMrush -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 110 30" width="110" height="30">
						<path d="M2.5 20c0-4 3.5-7 5.5-9s5.5 0 5.5 4-3.5 7-5.5 9-5.5 0-5.5-4z" fill="currentColor" opacity="0.8"/>
						<circle cx="8" cy="15" r="2.5" fill="currentColor"/>
						<text x="22" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">SEMrush</text>
					</svg>
				</div>
				<!-- Ahrefs -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 100 30" width="100" height="30">
						<path d="M2 20l7-12 7 12H2z" fill="currentColor" opacity="0.9"/>
						<path d="M6 14h6" stroke="currentColor" stroke-width="2" fill="none"/>
						<text x="22" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">ahrefs</text>
					</svg>
				</div>
				
				<!-- Duplicate list for infinite scrolling -->
				<!-- Google Partner -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 120 30" width="120" height="30">
						<path d="M12.2 15c0-1 .1-1.9-.4-2.8H6.5v4.5h3.2c-.1.7-.5 1.3-1.1 1.7v2.8h1.8c2.1-2 3.8-5 3.8-6.2z" fill="#4285F4"/>
						<path d="M6.5 21c1.5 0 2.8-.5 3.8-1.4l-1.8-2.8c-.5.4-1.2.6-2 .6-1.5 0-2.8-1-3.2-2.3H1.4v3c1 2 3.1 3 5.1 3z" fill="#34A853"/>
						<path d="M3.3 15.1c-.2-.5-.3-1-.3-1.6s.1-1.1.3-1.6v-3H1.4C.5 10.4 0 12.1 0 13.5s.5 3.1 1.4 4.6l1.9-3z" fill="#FBBC05"/>
						<path d="M6.5 9c1.2 0 2.3.4 3.1 1.2l2.3-2.3C10.5 6.5 8.7 5.7 6.5 5.7c-2 0-4.1 1-5.1 3l1.9 3c.4-1.3 1.7-2.7 3.2-2.7z" fill="#EA4335"/>
						<text x="18" y="20" fill="currentColor" font-family="Outfit" font-size="12" font-weight="700" letter-spacing="0.5">Google Partner</text>
					</svg>
				</div>
				<!-- HubSpot -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 110 30" width="110" height="30">
						<circle cx="8" cy="15" r="3.5" fill="currentColor"/>
						<line x1="8" y1="15" x2="16" y2="15" stroke="currentColor" stroke-width="2.5"/>
						<circle cx="16" cy="15" r="2" fill="currentColor"/>
						<line x1="8" y1="15" x2="12" y2="9" stroke="currentColor" stroke-width="2.5"/>
						<circle cx="12" cy="9" r="2" fill="currentColor"/>
						<line x1="8" y1="15" x2="4" y2="21" stroke="currentColor" stroke-width="2.5"/>
						<circle cx="4" cy="21" r="2" fill="currentColor"/>
						<text x="24" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">HubSpot</text>
					</svg>
				</div>
				<!-- Meta Ads -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 110 30" width="110" height="30">
						<path d="M12.5 10c-1.5 0-2.8 1.1-3.5 2.5-.7-1.4-2-2.5-3.5-2.5C3.3 10 1.5 12.2 1.5 15s1.8 5 4 5c1.5 0 2.8-1.1 3.5-2.5.7 1.4 2 2.5 3.5 2.5 2.2 0 4-2.2 4-5s-1.8-5-4-5zm-7 7.5c-1.4 0-2.5-1.1-2.5-2.5s1.1-2.5 2.5-2.5 2.5 1.1 2.5 2.5-1.1 2.5-2.5 2.5zm7 0c-1.4 0-2.5-1.1-2.5-2.5s1.1-2.5 2.5-2.5 2.5 1.1 2.5 2.5-1.1 2.5-2.5 2.5z" fill="currentColor"/>
						<text x="26" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">Meta Ads</text>
					</svg>
				</div>
				<!-- WordPress -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 120 30" width="120" height="30">
						<circle cx="8" cy="15" r="7.5" fill="none" stroke="currentColor" stroke-width="2"/>
						<path d="M4.5 10.5l2.2 6 1.8-5 1.8 5 2.2-6" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
						<text x="22" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">WordPress</text>
					</svg>
				</div>
				<!-- SEMrush -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 110 30" width="110" height="30">
						<path d="M2.5 20c0-4 3.5-7 5.5-9s5.5 0 5.5 4-3.5 7-5.5 9-5.5 0-5.5-4z" fill="currentColor" opacity="0.8"/>
						<circle cx="8" cy="15" r="2.5" fill="currentColor"/>
						<text x="22" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">SEMrush</text>
					</svg>
				</div>
				<!-- Ahrefs -->
				<div class="scroll-logo-item">
					<svg viewBox="0 0 100 30" width="100" height="30">
						<path d="M2 20l7-12 7 12H2z" fill="currentColor" opacity="0.9"/>
						<path d="M6 14h6" stroke="currentColor" stroke-width="2" fill="none"/>
						<text x="22" y="20" fill="currentColor" font-family="Outfit" font-size="14" font-weight="800">ahrefs</text>
					</svg>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Services Section -->
<section class="section-padding services-section" id="services">
	<div class="spotlight spotlight-3"></div>
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Core Offerings</span>
			<h2 class="mb-24" style="font-size: 48px;">Our Core Services</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Comprehensive digital marketing solutions designed to increase traffic and revenue.
			</p>
		</div>

		<div class="services-grid">
			<!-- Service 1: SEO Optimization -->
			<div class="gradient-border-card">
				<div class="service-icon-box">
					<svg viewBox="0 0 24 24">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						<path d="M8 11h6" stroke-linecap="round"/>
					</svg>
				</div>
				<h3 class="mb-24" style="font-size: 24px; color: var(--text-primary);">SEO Optimization</h3>
				<p style="color: var(--text-secondary); margin-bottom: 28px; font-size: 15px; line-height: 1.6;">
					Technical SEO, On-page SEO, Link Building
				</p>
			</div>

			<!-- Service 2: PPC Advertising -->
			<div class="gradient-border-card">
				<div class="service-icon-box">
					<svg viewBox="0 0 24 24">
						<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
						<line x1="8" y1="21" x2="16" y2="21"></line>
						<line x1="12" y1="17" x2="12" y2="21"></line>
						<path d="M12 7v6M9 10h6" stroke-linecap="round"/>
					</svg>
				</div>
				<h3 class="mb-24" style="font-size: 24px; color: var(--text-primary);">PPC Advertising</h3>
				<p style="color: var(--text-secondary); margin-bottom: 28px; font-size: 15px; line-height: 1.6;">
					Google Ads, Meta Ads, Retargeting
				</p>
			</div>

			<!-- Service 3: Website Development -->
			<div class="gradient-border-card">
				<div class="service-icon-box">
					<svg viewBox="0 0 24 24">
						<polyline points="16 18 22 12 16 6"></polyline>
						<polyline points="8 6 2 12 8 18"></polyline>
						<line x1="14" y1="4" x2="10" y2="20"></line>
					</svg>
				</div>
				<h3 class="mb-24" style="font-size: 24px; color: var(--text-primary);">Website Development</h3>
				<p style="color: var(--text-secondary); margin-bottom: 28px; font-size: 15px; line-height: 1.6;">
					WordPress, Elementor, Landing Pages
				</p>
			</div>

			<!-- Service 4: CRO -->
			<div class="gradient-border-card">
				<div class="service-icon-box">
					<svg viewBox="0 0 24 24">
						<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
					</svg>
				</div>
				<h3 class="mb-24" style="font-size: 24px; color: var(--text-primary);">Conversion Rate Optimization</h3>
				<p style="color: var(--text-secondary); margin-bottom: 28px; font-size: 15px; line-height: 1.6;">
					Funnels, A/B Testing, Heatmaps
				</p>
			</div>

			<!-- Service 5: Content Marketing -->
			<div class="gradient-border-card">
				<div class="service-icon-box">
					<svg viewBox="0 0 24 24">
						<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
						<polyline points="14 2 14 8 20 8"></polyline>
						<line x1="16" y1="13" x2="8" y2="13"></line>
						<line x1="16" y1="17" x2="8" y2="17"></line>
						<polyline points="10 9 9 9 8 9"></polyline>
					</svg>
				</div>
				<h3 class="mb-24" style="font-size: 24px; color: var(--text-primary);">Content Marketing</h3>
				<p style="color: var(--text-secondary); margin-bottom: 28px; font-size: 15px; line-height: 1.6;">
					Blogs, SEO Content, Authority Building
				</p>
			</div>

			<!-- Service 6: Website Maintenance -->
			<div class="gradient-border-card">
				<div class="service-icon-box">
					<svg viewBox="0 0 24 24">
						<rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
						<rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
						<line x1="6" y1="6" x2="6.01" y2="6"></line>
						<line x1="6" y1="18" x2="6.01" y2="18"></line>
					</svg>
				</div>
				<h3 class="mb-24" style="font-size: 24px; color: var(--text-primary);">Website Maintenance</h3>
				<p style="color: var(--text-secondary); margin-bottom: 28px; font-size: 15px; line-height: 1.6;">
					Hosting, Security, Backups
				</p>
			</div>
		</div>

		<!-- Explore Services Button -->
		<div class="text-center" style="margin-top: 48px;">
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-primary">Explore Services</a>
		</div>
	</div>
</section>

<!-- About Us Section -->
<section class="section-padding about-us-section" id="about">
	<div class="container about-grid">
		<div class="about-content">
			<span class="section-tag">About Our Agency</span>
			<h2 class="mb-24" style="font-size: 48px; line-height: 1.15;">Growth Strategies Backed by Data</h2>
			<p style="color: var(--text-secondary); font-size: 18px; line-height: 1.65; margin-bottom: 36px; max-width: 580px;">
				Our team combines SEO expertise, technical implementation, and performance marketing to help businesses achieve sustainable growth.
			</p>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-secondary">Learn More</a>
		</div>
		<div class="about-stats-grid">
			<div class="stat-card">
				<div class="stat-num gradient-growth-text">500+</div>
				<div class="stat-label">Projects Completed</div>
			</div>
			<div class="stat-card">
				<div class="stat-num gradient-growth-text">150+</div>
				<div class="stat-label">Clients Served</div>
			</div>
			<div class="stat-card">
				<div class="stat-num gradient-growth-text">98%</div>
				<div class="stat-label">Client Satisfaction</div>
			</div>
			<div class="stat-card">
				<div class="stat-num gradient-growth-text">10M+</div>
				<div class="stat-label">Organic Visits Generated</div>
			</div>
		</div>
	</div>
</section>

<!-- Why Choose Us Section -->
<section class="section-padding why-choose-us-section">
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Our Edge</span>
			<h2 class="mb-24" style="font-size: 48px;">Why Businesses Choose HikeMyTraffic</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				We deliver custom solutions backed by clear reporting, high conversion rates, and fast rendering architectures.
			</p>
		</div>

		<div class="features-grid">
			<!-- Feature 1 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Proven SEO Framework</h3>
				<p class="feature-desc">Our battle-tested workflows scale organic positions and capture high-intent buyers.</p>
			</div>

			<!-- Feature 2 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Transparent Reporting</h3>
				<p class="feature-desc">Real-time keyword tracking and conversion analytics with zero smoke and mirrors.</p>
			</div>

			<!-- Feature 3 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Dedicated Support</h3>
				<p class="feature-desc">Direct access to SEO architects and developers who proactively manage your campaigns.</p>
			</div>

			<!-- Feature 4 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Conversion-Focused Strategy</h3>
				<p class="feature-desc">We align traffic strategies with user experience design to convert visits to revenue.</p>
			</div>

			<!-- Feature 5 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Fast Website Performance</h3>
				<p class="feature-desc">High-speed architectures optimizing Core Web Vitals to keep bounce rates minimal.</p>
			</div>

			<!-- Feature 6 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Measurable ROI</h3>
				<p class="feature-desc">We track organic outcomes back to leads, sales, and total customer lifetime value.</p>
			</div>
		</div>
	</div>
</section>

<!-- Timeline / Methodology -->
<section class="section-padding methodology-section" id="process">
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Our Process</span>
			<h2 class="mb-24" style="font-size: 48px;">How We Deliver Results</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Our structured 4-step workflow removes visibility blockers and speeds up client search engine indexing limits.
			</p>
		</div>

		<div class="timeline-grid">
			<div class="timeline-step">
				<div class="step-num-glow">01</div>
				<h3 class="step-title">Audit & Research</h3>
				<p class="step-desc">We examine response cycles, rendering pipelines, competitor strategies, and search gaps to build a baseline roadmap.</p>
			</div>
			<div class="timeline-step">
				<div class="step-num-glow">02</div>
				<h3 class="step-title">Strategy Planning</h3>
				<p class="step-desc">Targeting highly lucrative search categories based on buyer journey queries, rather than empty search volume numbers.</p>
			</div>
			<div class="timeline-step">
				<div class="step-num-glow">03</div>
				<h3 class="step-title">Implementation</h3>
				<p class="step-desc">Executing speed optimizations, link integrations, high-converting layouts, and structured search markup.</p>
			</div>
			<div class="timeline-step">
				<div class="step-num-glow">04</div>
				<h3 class="step-title">Optimization & Scaling</h3>
				<p class="step-desc">Accelerating authoritative reference building, content scheduling, and campaign scaling to lock down market keywords.</p>
			</div>
		</div>
	</div>
</section>

<!-- Testimonials Carousel Section -->
<section class="section-padding testimonial-section">
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Client Reviews</span>
			<h2 class="mb-24" style="font-size: 48px;">What Our Clients Say</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Hear directly from the marketing leaders and founders who scaled their search traffic with us.
			</p>
		</div>

		<div class="carousel-container">
			<div class="carousel-track">
				<div class="carousel-slide">
					<div class="testimonial-premium-card">
						<div class="testimonial-avatar-gradient">
							<div style="width:100%; height:100%; border-radius:50%; background:linear-gradient(135deg, #10b981, #3b82f6); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:22px;">SJ</div>
						</div>
						<div class="testimonial-stars">★★★★★</div>
						<blockquote class="testimonial-quote">"HikeMyTraffic increased our organic leads by 300% within six months."</blockquote>
						<div class="client-name" style="margin-top:20px;">Sarah Jenkins</div>
						<div class="client-company">VP of Marketing, Vertex Inc.</div>
					</div>
				</div>
				<div class="carousel-slide">
					<div class="testimonial-premium-card">
						<div class="testimonial-avatar-gradient">
							<div style="width:100%; height:100%; border-radius:50%; background:linear-gradient(135deg, #6366f1, #06b6d4); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:22px;">DT</div>
						</div>
						<div class="testimonial-stars">★★★★★</div>
						<blockquote class="testimonial-quote">"Our website traffic doubled after implementing their SEO strategy."</blockquote>
						<div class="client-name" style="margin-top:20px;">David Thorne</div>
						<div class="client-company">Founder, Aura.io</div>
					</div>
				</div>
				<div class="carousel-slide">
					<div class="testimonial-premium-card">
						<div class="testimonial-avatar-gradient">
							<div style="width:100%; height:100%; border-radius:50%; background:linear-gradient(135deg, #f59e0b, #ec4899); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:22px;">MV</div>
						</div>
						<div class="testimonial-stars">★★★★★</div>
						<blockquote class="testimonial-quote">"Excellent communication, reporting, and measurable growth."</blockquote>
						<div class="client-name" style="margin-top:20px;">Marcus Vance</div>
						<div class="client-company">CEO, Caliber Platform</div>
					</div>
				</div>
			</div>
			
			<!-- Carousel Navigation Arrows -->
			<button class="carousel-nav-btn prev" aria-label="Previous testimonial">‹</button>
			<button class="carousel-nav-btn next" aria-label="Next testimonial">›</button>
			
			<!-- Carousel Indicators (dots) -->
			<div class="carousel-dots"></div>
		</div>
	</div>
</section>

<!-- Call to Action Banner -->
<section class="container section-padding">
	<div class="cta-banner">
		<span class="section-tag" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: var(--text-primary);">Ready to Scale?</span>
		<h2 class="mb-24" style="font-size: 52px; line-height: 1.15; font-weight: 800;">Ready To Grow Your Business?</h2>
		<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto 36px; font-size: 18px;">
			Get a free website and SEO audit today and discover hidden growth opportunities.
		</p>
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Book Free Consultation</a>
	</div>
</section>

<?php get_footer(); ?>
