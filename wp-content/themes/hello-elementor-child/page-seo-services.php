<?php
/**
 * Template Name: SEO Services Page
 *
 * @package hello-elementor-child
 */

get_header();
?>

<style>
/* Encapsulated SEO Page Layout & Components */
.seo-services-grid {
	display: grid;
	grid-template-columns: repeat(6, 1fr);
	gap: 32px;
	margin-top: 48px;
}

.seo-service-card {
	grid-column: span 2;
	display: flex;
	flex-direction: column;
	background: rgba(15, 23, 42, 0.85) !important;
	border: 1px solid rgba(0, 242, 153, 0.25) !important;
	border-radius: 20px;
	padding: 40px;
	transition: var(--transition-smooth);
	position: relative;
	overflow: hidden;
}

.seo-service-card::before {
	content: "";
	position: absolute;
	inset: 0;
	border-radius: 20px;
	padding: 1.5px;
	background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.02));
	-webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
	-webkit-mask-composite: xor;
	mask-composite: exclude;
	pointer-events: none;
	transition: var(--transition-smooth);
}

.seo-service-card:hover::before {
	background: linear-gradient(135deg, var(--accent-growth), var(--accent-cyan), var(--accent-indigo));
}

.seo-service-card:hover {
	background: rgba(15, 23, 42, 0.95) !important;
	transform: translateY(-8px);
	box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 30px rgba(0, 242, 153, 0.12);
}

/* Row-based layout adjustments for 5 cards */
.seo-service-card:nth-child(4) {
	grid-column-start: 2;
}

.seo-service-card:nth-child(5) {
	grid-column-start: 4;
}

.seo-service-title {
	font-size: 24px;
	font-weight: 700;
	margin-bottom: 20px;
	color: var(--text-primary);
}

.seo-sub-header {
	font-size: 14px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: 0.1em;
	margin-bottom: 12px;
	color: var(--text-primary);
}

.seo-list-items {
	margin-bottom: 24px;
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.seo-list-items li {
	display: flex;
	align-items: center;
	gap: 10px;
	font-size: 14.5px;
	color: var(--text-secondary) !important;
}

.seo-list-items li svg {
	width: 16px;
	height: 16px;
	flex-shrink: 0;
}

/* Pricing Layout */
.pricing-grid {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 32px;
	margin-top: 48px;
	align-items: stretch;
}

.pricing-card {
	background: rgba(11, 15, 25, 0.6);
	border: 1px solid var(--border-color);
	border-radius: 24px;
	padding: 48px 36px;
	display: flex;
	flex-direction: column;
	transition: var(--transition-smooth);
	position: relative;
	overflow: hidden;
}

.pricing-card.popular {
	border-color: var(--accent-growth) !important;
	background: rgba(11, 15, 25, 0.85);
	box-shadow: 0 20px 40px rgba(0, 242, 153, 0.1);
}

.pricing-card:hover {
	transform: translateY(-8px);
	border-color: rgba(0, 242, 153, 0.35) !important;
	box-shadow: var(--shadow-premium);
}

.popular-badge {
	position: absolute;
	top: 24px;
	right: 24px;
	background: var(--accent-growth);
	color: #030712;
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	padding: 4px 12px;
	border-radius: 99px;
	letter-spacing: 1px;
}

.pricing-header {
	margin-bottom: 28px;
}

.pricing-title {
	font-size: 26px;
	font-weight: 800;
	margin-bottom: 8px;
	color: var(--text-primary);
}

.pricing-subtitle {
	font-size: 14px;
	color: var(--text-muted);
}

.pricing-rate {
	margin-bottom: 32px;
}

.pricing-price {
	font-family: var(--font-headings);
	font-size: 40px;
	font-weight: 900;
	color: var(--text-primary);
	line-height: 1.1;
}

.pricing-price span {
	font-size: 15px;
	font-weight: 500;
	color: var(--text-muted) !important;
}

.pricing-features {
	margin-bottom: 40px;
	display: flex;
	flex-direction: column;
	gap: 14px;
	flex-grow: 1;
}

.pricing-features li {
	display: flex;
	align-items: center;
	gap: 12px;
	font-size: 15px;
	color: var(--text-secondary) !important;
}

.pricing-features li svg {
	width: 16px;
	height: 16px;
	flex-shrink: 0;
	color: var(--accent-growth);
}

/* Why SEO Matters & Benefits Grid */
.benefits-business-grid {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 32px;
	margin-top: 48px;
}

.why-seo-list {
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	gap: 24px 40px;
	margin-top: 36px;
}

.why-seo-item {
	display: flex;
	align-items: flex-start;
	gap: 16px;
}

.why-seo-icon {
	width: 24px;
	height: 24px;
	background: rgba(0, 242, 153, 0.1);
	border: 1px solid rgba(0, 242, 153, 0.2);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--accent-growth);
	flex-shrink: 0;
	margin-top: 2px;
}

.why-seo-text {
	font-size: 17px;
	font-weight: 600;
	color: var(--text-primary) !important;
}

/* Responsive Overrides */
@media (max-width: 1024px) {
	.seo-services-grid {
		grid-template-columns: repeat(4, 1fr);
	}
	.seo-service-card {
		grid-column: span 2;
	}
	.seo-service-card:nth-child(4) {
		grid-column-start: auto;
	}
	.seo-service-card:nth-child(5) {
		grid-column-start: auto;
	}
	.pricing-grid {
		grid-template-columns: repeat(2, 1fr);
	}
	.pricing-card.enterprise {
		grid-column: span 2;
		max-width: 500px;
		margin: 0 auto;
		width: 100%;
	}
	.benefits-business-grid {
		grid-template-columns: repeat(2, 1fr);
	}
}

@media (max-width: 768px) {
	.seo-services-grid {
		display: flex;
		flex-direction: column;
		gap: 24px;
	}
	.pricing-grid {
		display: flex;
		flex-direction: column;
		gap: 24px;
		max-width: 450px;
		margin: 48px auto 0;
	}
	.pricing-card.enterprise {
		max-width: 100%;
	}
	.benefits-business-grid {
		grid-template-columns: 1fr;
	}
	.why-seo-list {
		grid-template-columns: 1fr;
		gap: 16px;
	}
}
</style>

<!-- SEO Services Hero -->
<section class="hero-section">
	<div class="grid-overlay"></div>
	<div class="spotlight spotlight-1"></div>
	<div class="spotlight spotlight-2"></div>
	<div class="container hero-grid">
		<div class="hero-content">
			<span class="section-tag">Search Domination Engine</span>
			<h1 class="mb-24">Drive More Traffic.<br>Generate More Leads.<br><span class="gradient-growth-text">Grow Faster.</span></h1>
			<p class="mb-32" style="font-size: 18px; line-height: 1.65; color: var(--text-secondary);">
				Professional SEO Services by HikeMyTraffic. At HikeMyTraffic, we help businesses increase online visibility, attract qualified customers, and achieve sustainable growth through data-driven SEO strategies. Our team combines technical expertise, content optimization, and advanced search marketing techniques to improve rankings and deliver measurable business results.
			</p>
			<div class="hero-ctas">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>?audit=true" class="btn btn-primary">Get Free SEO Audit</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary">Schedule Consultation</a>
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
					<div class="db-title">Hike SEO Tracker</div>
					<div style="width: 42px;"></div> <!-- Spacer -->
				</div>
				<div class="db-body">
					<div class="db-metrics">
						<div class="db-metric-card">
							<div class="db-metric-label">Organic Traffic</div>
							<div class="db-metric-value">
								48.6k
								<span class="db-trend-up">+54%</span>
							</div>
						</div>
						<div class="db-metric-card">
							<div class="db-metric-label font-size:11px">Ranking Growth</div>
							<div class="db-metric-value">
								1.92k
								<span class="db-trend-up">+32%</span>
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
							<path d="M0,140 Q40,120 90,130 T180,70 T280,60 T380,15 L400,15 L400,150 L0,150 Z" fill="url(#chart-fill)" />
							
							<!-- Chart Path Line -->
							<path class="db-svg-path" d="M0,140 Q40,120 90,130 T180,70 T280,60 T380,15" />
							
							<!-- Glowing Dot -->
							<circle cx="380" cy="15" r="4.5" fill="#00f299" />
							<circle cx="380" cy="15" r="10" fill="#00f299" fill-opacity="0.3" style="animation: pulse 1.5s infinite;" />
						</svg>
					</div>
					
					<!-- Live Activities -->
					<div class="db-activities">
						<div class="db-activity-item">
							<div class="db-act-left">
								<span class="db-act-indicator"></span>
								<span class="db-act-name">Keyword Gain</span>
								<span class="db-act-query">"professional SEO audit"</span>
							</div>
							<div class="db-act-gain">Rank #1</div>
						</div>
						<div class="db-activity-item">
							<div class="db-act-left">
								<span class="db-act-indicator cyan"></span>
								<span class="db-act-name">Technical Crawl</span>
								<span class="db-act-query">Speed Index optimized</span>
							</div>
							<div class="db-act-gain" style="color: var(--accent-cyan);">98 Score</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Why SEO Matters Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.15);">
	<div class="spotlight spotlight-3" style="top: 20%; left: -10%;"></div>
	<div class="container">
		<div class="text-center mb-64" style="max-width: 800px; margin-left: auto; margin-right: auto;">
			<span class="section-tag">Value Proposition</span>
			<h2 class="mb-24" style="font-size: 48px; line-height: 1.15;">Why SEO Matters</h2>
			<p style="color: var(--text-secondary); font-size: 19px; line-height: 1.65;">
				More than 90% of online experiences begin with a search engine. If your website isn't appearing on the first page of Google, you're losing valuable traffic and potential customers to competitors.
			</p>
		</div>

		<div class="why-seo-list">
			<div class="why-seo-item">
				<div class="why-seo-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px;"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
				<div>
					<h3 class="why-seo-text">Improve search engine rankings</h3>
				</div>
			</div>
			<div class="why-seo-item">
				<div class="why-seo-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px;"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
				<div>
					<h3 class="why-seo-text">Increase organic traffic</h3>
				</div>
			</div>
			<div class="why-seo-item">
				<div class="why-seo-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px;"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
				<div>
					<h3 class="why-seo-text">Generate qualified leads</h3>
				</div>
			</div>
			<div class="why-seo-item">
				<div class="why-seo-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px;"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
				<div>
					<h3 class="why-seo-text">Enhance user experience</h3>
				</div>
			</div>
			<div class="why-seo-item">
				<div class="why-seo-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px;"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
				<div>
					<h3 class="why-seo-text">Build long-term online authority</h3>
				</div>
			</div>
			<div class="why-seo-item">
				<div class="why-seo-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px;"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
				<div>
					<h3 class="why-seo-text">Maximize marketing ROI</h3>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Our SEO Services Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.25);">
	<div class="spotlight spotlight-1" style="top: 10%; right: -5%;"></div>
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Core Capabilities</span>
			<h2 class="mb-24" style="font-size: 48px;">Our SEO Services</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Custom strategies crafted to scale traffic channels and accelerate user acquisition.
			</p>
		</div>

		<div class="seo-services-grid">
			<!-- 1. On-Page SEO -->
			<div class="seo-service-card">
				<div class="service-icon-box" style="border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
				</div>
				<h3 class="seo-service-title">On-Page SEO</h3>
				<p style="color: var(--text-secondary); font-size: 15px; margin-bottom: 28px; line-height: 1.65;">
					Optimize every page for maximum visibility and performance.
				</p>
				
				<h4 class="seo-sub-header">What We Do</h4>
				<ul class="seo-list-items" style="margin-bottom: 28px;">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Title tag optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Meta description optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Internal linking strategy</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>URL structure optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Header tag implementation</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Image optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>User experience improvements</span>
					</li>
				</ul>
				
				<h4 class="seo-sub-header" style="color: var(--accent-growth);">Benefits</h4>
				<ul class="seo-list-items">
					<li>
						<span style="color: var(--accent-growth); font-weight: bold; margin-right: 4px;">✔</span> Better keyword rankings
					</li>
					<li>
						<span style="color: var(--accent-growth); font-weight: bold; margin-right: 4px;">✔</span> Improved click-through rates
					</li>
					<li>
						<span style="color: var(--accent-growth); font-weight: bold; margin-right: 4px;">✔</span> Enhanced user engagement
					</li>
					<li>
						<span style="color: var(--accent-growth); font-weight: bold; margin-right: 4px;">✔</span> Increased organic traffic
					</li>
				</ul>
			</div>

			<!-- 2. Technical SEO -->
			<div class="seo-service-card">
				<div class="service-icon-box" style="border-color: rgba(0, 212, 255, 0.2); background: rgba(0, 212, 255, 0.05); color: var(--accent-cyan);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
				</div>
				<h3 class="seo-service-title">Technical SEO</h3>
				<p style="color: var(--text-secondary); font-size: 15px; margin-bottom: 28px; line-height: 1.65;">
					Build a strong technical foundation that search engines love.
				</p>
				
				<h4 class="seo-sub-header">What We Do</h4>
				<ul class="seo-list-items" style="margin-bottom: 28px;">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Website speed optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Core Web Vitals improvement</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Mobile responsiveness</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>XML sitemap setup</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Robots.txt optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Schema markup implementation</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Crawl error fixes</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-cyan)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Website security enhancements</span>
					</li>
				</ul>
				
				<h4 class="seo-sub-header" style="color: var(--accent-cyan);">Benefits</h4>
				<ul class="seo-list-items">
					<li>
						<span style="color: var(--accent-cyan); font-weight: bold; margin-right: 4px;">✔</span> Faster website performance
					</li>
					<li>
						<span style="color: var(--accent-cyan); font-weight: bold; margin-right: 4px;">✔</span> Better indexing by Google
					</li>
					<li>
						<span style="color: var(--accent-cyan); font-weight: bold; margin-right: 4px;">✔</span> Improved user experience
					</li>
					<li>
						<span style="color: var(--accent-cyan); font-weight: bold; margin-right: 4px;">✔</span> Higher search visibility
					</li>
				</ul>
			</div>

			<!-- 3. Keyword Research & Strategy -->
			<div class="seo-service-card">
				<div class="service-icon-box" style="border-color: rgba(99, 102, 241, 0.2); background: rgba(99, 102, 241, 0.05); color: var(--accent-indigo);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
				</div>
				<h3 class="seo-service-title">Keyword Research & Strategy</h3>
				<p style="color: var(--text-secondary); font-size: 15px; margin-bottom: 28px; line-height: 1.65;">
					Target the right audience with high-value keywords.
				</p>
				
				<h4 class="seo-sub-header">What We Do</h4>
				<ul class="seo-list-items" style="margin-bottom: 28px;">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Competitor analysis</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Search intent research</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Long-tail keyword targeting</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Commercial keyword discovery</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Content opportunity analysis</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-indigo)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Keyword mapping strategy</span>
					</li>
				</ul>
				
				<h4 class="seo-sub-header" style="color: var(--accent-indigo);">Benefits</h4>
				<ul class="seo-list-items">
					<li>
						<span style="color: var(--accent-indigo); font-weight: bold; margin-right: 4px;">✔</span> Better quality traffic
					</li>
					<li>
						<span style="color: var(--accent-indigo); font-weight: bold; margin-right: 4px;">✔</span> Higher conversion potential
					</li>
					<li>
						<span style="color: var(--accent-indigo); font-weight: bold; margin-right: 4px;">✔</span> Stronger market positioning
					</li>
					<li>
						<span style="color: var(--accent-indigo); font-weight: bold; margin-right: 4px;">✔</span> Improved ROI
					</li>
				</ul>
			</div>

			<!-- 4. Local SEO -->
			<div class="seo-service-card">
				<div class="service-icon-box" style="border-color: rgba(168, 85, 247, 0.2); background: rgba(168, 85, 247, 0.05); color: var(--accent-purple);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
				</div>
				<h3 class="seo-service-title">Local SEO</h3>
				<p style="color: var(--text-secondary); font-size: 15px; margin-bottom: 28px; line-height: 1.65;">
					Dominate local search results and attract nearby customers.
				</p>
				
				<h4 class="seo-sub-header">What We Do</h4>
				<ul class="seo-list-items" style="margin-bottom: 28px;">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Google Business Profile optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Local citation management</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Location page optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Local keyword targeting</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Review management strategy</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-purple)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Map Pack optimization</span>
					</li>
				</ul>
				
				<h4 class="seo-sub-header" style="color: var(--accent-purple);">Benefits</h4>
				<ul class="seo-list-items">
					<li>
						<span style="color: var(--accent-purple); font-weight: bold; margin-right: 4px;">✔</span> More local customers
					</li>
					<li>
						<span style="color: var(--accent-purple); font-weight: bold; margin-right: 4px;">✔</span> Better Google Maps visibility
					</li>
					<li>
						<span style="color: var(--accent-purple); font-weight: bold; margin-right: 4px;">✔</span> Increased calls and inquiries
					</li>
					<li>
						<span style="color: var(--accent-purple); font-weight: bold; margin-right: 4px;">✔</span> Improved local reputation
					</li>
				</ul>
			</div>

			<!-- 5. Content Optimization -->
			<div class="seo-service-card">
				<div class="service-icon-box" style="border-color: rgba(236, 72, 153, 0.2); background: rgba(236, 72, 153, 0.05); color: var(--accent-pink);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
				</div>
				<h3 class="seo-service-title">Content Optimization</h3>
				<p style="color: var(--text-secondary); font-size: 15px; margin-bottom: 28px; line-height: 1.65;">
					Turn content into a powerful traffic-generating asset.
				</p>
				
				<h4 class="seo-sub-header">What We Do</h4>
				<ul class="seo-list-items" style="margin-bottom: 28px;">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>SEO content audits</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Content gap analysis</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Blog optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Landing page optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Topic cluster development</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-pink)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Content strategy planning</span>
					</li>
				</ul>
				
				<h4 class="seo-sub-header" style="color: var(--accent-pink);">Benefits</h4>
				<ul class="seo-list-items">
					<li>
						<span style="color: var(--accent-pink); font-weight: bold; margin-right: 4px;">✔</span> Higher rankings
					</li>
					<li>
						<span style="color: var(--accent-pink); font-weight: bold; margin-right: 4px;">✔</span> Increased organic traffic
					</li>
					<li>
						<span style="color: var(--accent-pink); font-weight: bold; margin-right: 4px;">✔</span> Better user engagement
					</li>
					<li>
						<span style="color: var(--accent-pink); font-weight: bold; margin-right: 4px;">✔</span> Improved authority and trust
					</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- SEO Benefits for Your Business -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(3, 7, 18, 0.4);">
	<div class="spotlight spotlight-2" style="bottom: 20%; left: -10%;"></div>
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Value Proposition</span>
			<h2 class="mb-24" style="font-size: 48px;">SEO Benefits for Your Business</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Drive consistent customer acquisition and market value without relying solely on paid ads.
			</p>
		</div>

		<div class="benefits-business-grid">
			<!-- Benefit 1 -->
			<div class="glass-card">
				<div class="service-icon-box" style="margin-bottom: 24px; color: var(--accent-growth); border-color: rgba(0, 242, 153, 0.15); background: rgba(0, 242, 153, 0.03);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
				</div>
				<h3 class="mb-12" style="font-size: 22px; color: var(--text-primary);">Increased Visibility</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.6;">
					Appear where your customers are searching. Secure key rankings that place your brand at the center of critical buyer queries.
				</p>
			</div>

			<!-- Benefit 2 -->
			<div class="glass-card">
				<div class="service-icon-box" style="margin-bottom: 24px; color: var(--accent-cyan); border-color: rgba(0, 212, 255, 0.15); background: rgba(0, 212, 255, 0.03);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
				</div>
				<h3 class="mb-12" style="font-size: 22px; color: var(--text-primary);">More Qualified Leads</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.6;">
					Attract users actively looking for your products or services. High search intent translates directly to higher conversion performance.
				</p>
			</div>

			<!-- Benefit 3 -->
			<div class="glass-card">
				<div class="service-icon-box" style="margin-bottom: 24px; color: var(--accent-indigo); border-color: rgba(99, 102, 241, 0.15); background: rgba(99, 102, 241, 0.03);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><path d="M2 20h20"/></svg>
				</div>
				<h3 class="mb-12" style="font-size: 22px; color: var(--text-primary);">Long-Term Growth</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.6;">
					Build sustainable traffic that continues delivering results. Unlike paid ads, organic visibility is a compound asset that keeps performing.
				</p>
			</div>

			<!-- Benefit 4 -->
			<div class="glass-card">
				<div class="service-icon-box" style="margin-bottom: 24px; color: var(--accent-purple); border-color: rgba(168, 85, 247, 0.15); background: rgba(168, 85, 247, 0.03);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
				</div>
				<h3 class="mb-12" style="font-size: 22px; color: var(--text-primary);">Higher ROI</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.6;">
					Generate consistent leads without relying solely on paid advertising. Drive down customer acquisition costs (CAC) and increase margins.
				</p>
			</div>

			<!-- Benefit 5 -->
			<div class="glass-card">
				<div class="service-icon-box" style="margin-bottom: 24px; color: var(--accent-pink); border-color: rgba(236, 72, 153, 0.15); background: rgba(236, 72, 153, 0.03);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
				</div>
				<h3 class="mb-12" style="font-size: 22px; color: var(--text-primary);">Stronger Brand Authority</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.6;">
					Establish your business as an industry leader. Claiming premium resource positions shapes industry perception and locks client trust.
				</p>
			</div>

			<!-- Benefit 6 -->
			<div class="glass-card">
				<div class="service-icon-box" style="margin-bottom: 24px; color: var(--accent-growth); border-color: rgba(0, 242, 153, 0.15); background: rgba(0, 242, 153, 0.03);">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
				</div>
				<h3 class="mb-12" style="font-size: 22px; color: var(--text-primary);">Competitive Advantage</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.6;">
					Outrank competitors and capture market share. Intercept traffic at all stages of the search funnel before competitors can reach them.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- SEO Pricing Plans Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.2);">
	<div class="spotlight spotlight-1" style="top: 20%; right: -10%;"></div>
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Pricing Options</span>
			<h2 class="mb-24" style="font-size: 48px;">SEO Pricing Plans</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Transparent, ROI-focused investment tiers for scaling search performance.
			</p>
		</div>

		<div class="pricing-grid">
			<!-- Starter SEO -->
			<div class="pricing-card">
				<div class="pricing-header">
					<h3 class="pricing-title">Starter SEO</h3>
					<p class="pricing-subtitle">Ideal for small businesses and startups.</p>
				</div>
				<div class="pricing-rate">
					<div class="pricing-price">$299<span>/month</span></div>
				</div>
				<ul class="pricing-features">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Website Audit</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>On-Page SEO</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Keyword Research</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Monthly Reporting</span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary" style="width: 100%; text-align: center;">Get Started</a>
			</div>

			<!-- Growth SEO -->
			<div class="pricing-card popular">
				<span class="popular-badge">Popular</span>
				<div class="pricing-header">
					<h3 class="pricing-title">Growth SEO</h3>
					<p class="pricing-subtitle">Perfect for growing businesses.</p>
				</div>
				<div class="pricing-rate">
					<div class="pricing-price">$699<span>/month</span></div>
				</div>
				<ul class="pricing-features">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Everything in Starter</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Technical SEO</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Content Optimization</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Local SEO</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Competitor Analysis</span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary" style="width: 100%; text-align: center;">Get Started</a>
			</div>

			<!-- Enterprise SEO -->
			<div class="pricing-card enterprise">
				<div class="pricing-header">
					<h3 class="pricing-title">Enterprise SEO</h3>
					<p class="pricing-subtitle">Designed for established brands & sites.</p>
				</div>
				<div class="pricing-rate">
					<div class="pricing-price">Custom Pricing</div>
				</div>
				<ul class="pricing-features">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Complete SEO Management</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Advanced Technical SEO</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Authority Link Building</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Content Strategy</span>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<span>Dedicated SEO Consultant</span>
					</li>
				</ul>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary" style="width: 100%; text-align: center;">Contact Us</a>
			</div>
		</div>
	</div>
</section>

<!-- Why Choose HikeMyTraffic Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(3, 7, 18, 0.3);">
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Our Credentials</span>
			<h2 class="mb-24" style="font-size: 48px;">Why Choose HikeMyTraffic?</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Our agency leverages technical architectures and editorial link authority to guarantee growth.
			</p>
		</div>

		<div class="features-grid" style="margin-top: 48px;">
			<!-- Core Point 1 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Proven SEO Methodologies</h3>
				<p class="feature-desc">We follow strict white-hat industry optimization frameworks that drive sustainable search indexing growth.</p>
			</div>

			<!-- Core Point 2 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Data-Driven Decision Making</h3>
				<p class="feature-desc">No guesswork. We base our organic search planning on real rank data, competitor gaps, and query tracking analytics.</p>
			</div>

			<!-- Core Point 3 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Transparent Reporting</h3>
				<p class="feature-desc">Direct access to rank positions, index reports, and search visibility changes through live agency dashboards.</p>
			</div>

			<!-- Core Point 4 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Experienced SEO Specialists</h3>
				<p class="feature-desc">Direct pair-programming and deployment consulting with professional SEO architects and engineers.</p>
			</div>

			<!-- Core Point 5 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">White-Hat Optimization</h3>
				<p class="feature-desc">Zero black-hat techniques or indexing risk. We safeguard search channel value with compliant integrations.</p>
			</div>

			<!-- Core Point 6 -->
			<div class="feature-card">
				<div class="feature-icon-wrapper">
					<svg class="feature-check" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="feature-title">Measurable Business Growth</h3>
				<p class="feature-desc">Aligning organic impressions directly with lead funnels, sales pipelines, and long-term user retention.</p>
			</div>
		</div>
	</div>
</section>

<!-- Integrated ROI Calculator -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); background: rgba(11,15,25,0.3);">
	<div class="container">
		<div class="text-center mb-64">
			<span class="section-tag">Search Revenue Forecast</span>
			<h2 class="mb-24" style="font-size: 48px;">Forecast Your Search ROI</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px;">
				Input your target search traffic goals below to estimate monthly conversion performance.
			</p>
		</div>

		<div class="calculator-box">
			<div class="calc-grid">
				<div class="calc-inputs">
					<div>
						<div class="calc-label">
							<span>Monthly SEO Traffic</span>
							<span id="traffic-val">25,000 Users</span>
						</div>
						<input type="range" id="traffic-slider" min="1000" max="100000" step="1000" value="25000" aria-label="Monthly SEO Traffic">
					</div>
					<div>
						<div class="calc-label">
							<span>Target Organic Conversion</span>
							<span id="conversion-val">2.5%</span>
						</div>
						<input type="range" id="conversion-slider" min="0.5" max="10" step="0.1" value="2.5" aria-label="Target Organic Conversion">
					</div>
				</div>
				<div class="calc-results">
					<div class="calc-result-title">Estimated Monthly Revenue</div>
					<div class="calc-result-value" id="monthly-revenue">$75,000</div>
					<p style="font-size: 12px; color: var(--text-muted); margin-bottom: 28px; line-height: 1.5;">
						*Based on average client customer value estimation of $120.
					</p>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary" style="width: 100%;">Schedule Free Traffic Audit</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Ready to Grow Section (Final CTA) -->
<section class="container section-padding">
	<div class="cta-banner" style="padding: 80px 48px;">
		<span class="section-tag">Ready to Grow Your Organic Traffic?</span>
		<h2 class="mb-24" style="font-size: 48px; line-height: 1.15; font-weight: 800;">Ready to Grow Your Organic Traffic?</h2>
		<p style="color: var(--text-secondary); max-width: 650px; margin: 0 auto 36px; font-size: 18px;">
			Get a free SEO consultation and discover opportunities to improve rankings, increase traffic, and generate more leads.
		</p>
		
		<div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); border-radius: 18px; max-width: 550px; margin: 0 auto 40px; padding: 28px 36px; text-align: left;">
			<h4 style="font-size: 18px; font-weight: 700; margin-bottom: 18px; color: var(--text-primary); text-align: center;">Free SEO Audit Includes:</h4>
			<ul style="display: flex; flex-direction: column; gap: 12px; font-size: 15px; color: var(--text-secondary);">
				<li style="display: flex; align-items: center; gap: 12px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
					<span>Technical Website Analysis</span>
				</li>
				<li style="display: flex; align-items: center; gap: 12px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
					<span>Keyword Opportunity Report</span>
				</li>
				<li style="display: flex; align-items: center; gap: 12px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
					<span>Competitor Analysis</span>
				</li>
				<li style="display: flex; align-items: center; gap: 12px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
					<span>SEO Performance Review</span>
				</li>
				<li style="display: flex; align-items: center; gap: 12px;">
					<svg viewBox="0 0 24 24" fill="none" stroke="var(--accent-growth)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
					<span>Growth Recommendations</span>
				</li>
			</ul>
		</div>

		<div style="display: flex; gap: 20px; justify-content: center; align-items: center; flex-wrap: wrap;">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>?audit=true" class="btn btn-primary">Get My Free SEO Audit</a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary">Talk To An SEO Expert</a>
		</div>
	</div>
</section>

<!-- Calculator Logic JS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
	const trafficSlider = document.getElementById('traffic-slider');
	const conversionSlider = document.getElementById('conversion-slider');
	const trafficVal = document.getElementById('traffic-val');
	const conversionVal = document.getElementById('conversion-val');
	const monthlyRevenue = document.getElementById('monthly-revenue');

	const customerValue = 120; // Average customer value in USD

	function formatNumber(num) {
		return new Intl.NumberFormat('en-US').format(num);
	}

	function calculateROI() {
		const traffic = parseInt(trafficSlider.value, 10);
		const conversion = parseFloat(conversionSlider.value);
		
		// Update UI values
		trafficVal.textContent = formatNumber(traffic) + ' Users';
		conversionVal.textContent = conversion.toFixed(1) + '%';
		
		// Calculate estimated revenue
		const revenue = Math.round(traffic * (conversion / 100) * customerValue);
		monthlyRevenue.textContent = '$' + formatNumber(revenue);
	}

	if (trafficSlider && conversionSlider) {
		trafficSlider.addEventListener('input', calculateROI);
		conversionSlider.addEventListener('input', calculateROI);
		calculateROI(); // Initial run
	}
});
</script>

<?php get_footer(); ?>

