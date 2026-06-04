<?php
/**
 * Template Name: About Page
 *
 * @package hello-elementor-child
 */

get_header();
?>

<style>
/* Custom About Page Layouts & Media Queries */
.about-mission-grid {
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	gap: 32px;
}

.about-values-container {
	display: flex;
	flex-wrap: wrap;
	justify-content: center;
	gap: 32px;
}

.about-value-card {
	width: calc(33.333% - 22px);
	min-width: 300px;
	padding: 36px;
	display: flex;
	flex-direction: column;
}

.about-industries-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 24px;
}

.about-promise-grid {
	display: grid;
	grid-template-columns: 1fr 1.2fr;
	gap: 60px;
	align-items: center;
}

@media (max-width: 991px) {
	.about-mission-grid {
		grid-template-columns: 1fr;
	}
	
	.about-values-container {
		gap: 24px;
	}

	.about-value-card {
		width: calc(50% - 12px);
		min-width: 280px;
	}

	.about-industries-grid {
		grid-template-columns: repeat(2, 1fr);
		gap: 20px;
	}

	.about-promise-grid {
		grid-template-columns: 1fr;
		gap: 32px;
	}
}

@media (max-width: 767px) {
	.about-value-card {
		width: 100%;
	}

	.about-industries-grid {
		grid-template-columns: 1fr;
		gap: 16px;
	}
	
	.hero-section {
		padding-top: 140px !important;
		padding-bottom: 60px !important;
	}
}
</style>

<!-- About Hero Section (Split Layout) -->
<section class="hero-section" style="padding-top: 180px; padding-bottom: 100px; position: relative; overflow: hidden;">
	<div class="grid-overlay"></div>
	<div class="spotlight spotlight-1" style="top: -10%; right: -5%;"></div>
	<div class="spotlight spotlight-2" style="bottom: -10%; left: -5%;"></div>
	<div class="container hero-grid" style="position: relative; z-index: 1;">
		<!-- Left: Core Text -->
		<div class="hero-content">
			<span class="section-tag">About HikeMyTraffic</span>
			<h1 class="mb-24" style="font-size: 56px; line-height: 1.15; font-weight: 800; font-family: var(--font-headings); letter-spacing: -0.03em;">
				Scale Smarter.<br>Grow Faster.<br><span class="gradient-growth-text">Dominate Search.</span>
			</h1>
			<p class="mb-32" style="color: var(--text-secondary); max-width: 580px; font-size: 18px; line-height: 1.65; font-family: var(--font-body);">
				At HikeMyTraffic, we help businesses unlock sustainable growth through data-driven digital marketing strategies. From SEO and website development to paid advertising and conversion optimization, we transform online visibility into measurable business results.
			</p>
			<div class="hero-ctas" style="display: flex; gap: 16px; flex-wrap: wrap;">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Get Your Free Digital Marketing Audit</a>
				<a href="#why-choose" class="btn btn-secondary">Learn Why Choose Us</a>
			</div>
		</div>
		
		<!-- Right: Visual Statistics Dashboard Illustration -->
		<div class="hero-visual" style="position: relative;">
			<div class="dashboard-mockup" style="width: 100%; max-width: 480px; background: rgba(8, 11, 20, 0.85); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; box-shadow: var(--shadow-premium); overflow: hidden; backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
				<div class="db-header" style="height: 48px; background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid rgba(255, 255, 255, 0.06); display: flex; align-items: center; justify-content: space-between; padding: 0 20px;">
					<div class="db-dots" style="display: flex; gap: 6px;">
						<div class="db-dot" style="width: 10px; height: 10px; border-radius: 50%; background: #ff5f56;"></div>
						<div class="db-dot" style="width: 10px; height: 10px; border-radius: 50%; background: #ffbd2e;"></div>
						<div class="db-dot" style="width: 10px; height: 10px; border-radius: 50%; background: #27c93f;"></div>
					</div>
					<span class="db-title" style="font-family: var(--font-headings); font-size: 11px; font-weight: 600; color: var(--text-muted); letter-spacing: 1.5px; text-transform: uppercase;">Growth Telemetry</span>
					<span style="background: rgba(0, 242, 153, 0.1); color: var(--accent-growth); padding: 4px 10px; border-radius: 99px; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Live Audit</span>
				</div>
				<div class="db-body" style="padding: 24px;">
					<div class="db-metrics" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 20px;">
						<div class="db-metric-card" style="background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(0, 242, 153, 0.2); border-radius: 12px; padding: 16px;">
							<div class="db-metric-label" style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; letter-spacing: 0.5px; margin-bottom: 4px;">Organic Visibility</div>
							<div class="db-metric-value" style="font-family: var(--font-headings); font-size: 24px; font-weight: 700; color: var(--text-primary); display: flex; align-items: baseline; gap: 8px;">
								+328.4%
								<span class="db-trend-up" style="font-size: 12px; color: var(--accent-growth); font-weight: 600;">↑ Live</span>
							</div>
						</div>
						<div class="db-metric-card" style="background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(0, 212, 255, 0.2); border-radius: 12px; padding: 16px;">
							<div class="db-metric-label" style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; letter-spacing: 0.5px; margin-bottom: 4px;">Avg Rank Position</div>
							<div class="db-metric-value" style="font-family: var(--font-headings); font-size: 24px; font-weight: 700; color: var(--text-primary); display: flex; align-items: baseline; gap: 8px;">
								#1.8
								<span style="font-size: 12px; color: var(--accent-cyan); font-weight: 600;">Page 1</span>
							</div>
						</div>
					</div>
					
					<!-- Custom SVG line chart -->
					<div class="db-chart-container" style="height: 160px; position: relative; margin-bottom: 20px; background: rgba(255, 255, 255, 0.01); border-radius: 12px; padding: 16px; border: 1px solid rgba(255,255,255,0.03);">
						<svg class="db-svg-chart" viewBox="0 0 400 150" xmlns="http://www.w3.org/2000/svg" style="width:100%; height:100%;">
							<defs>
								<linearGradient id="chart-glow" x1="0" y1="0" x2="0" y2="1">
									<stop offset="0%" stop-color="var(--accent-growth)" stop-opacity="0.3"/>
									<stop offset="100%" stop-color="var(--accent-growth)" stop-opacity="0.0"/>
								</linearGradient>
								<linearGradient id="line-grad" x1="0" y1="0" x2="1" y2="0">
									<stop offset="0%" stop-color="var(--accent-indigo)"/>
									<stop offset="50%" stop-color="var(--accent-cyan)"/>
									<stop offset="100%" stop-color="var(--accent-growth)"/>
								</linearGradient>
							</defs>
							<!-- Grid Lines -->
							<line x1="0" y1="30" x2="400" y2="30" stroke="rgba(255,255,255,0.03)" stroke-width="1" />
							<line x1="0" y1="75" x2="400" y2="75" stroke="rgba(255,255,255,0.03)" stroke-width="1" />
							<line x1="0" y1="120" x2="400" y2="120" stroke="rgba(255,255,255,0.03)" stroke-width="1" />
							
							<!-- Area under the curve -->
							<path d="M 0 130 Q 80 125 150 80 T 300 40 T 400 10 L 400 150 L 0 150 Z" fill="url(#chart-glow)" />
							
							<!-- The line path -->
							<path d="M 0 130 Q 80 125 150 80 T 300 40 T 400 10" fill="none" stroke="url(#line-grad)" stroke-width="4.5" stroke-linecap="round" />
							
							<!-- Pulsing indicator point -->
							<circle cx="400" cy="10" r="6" fill="var(--accent-growth)">
								<animate attributeName="r" values="6;10;6" dur="2s" repeatCount="indefinite" />
							</circle>
						</svg>
					</div>

					<div style="font-size: 11px; color: var(--text-muted); text-align: center;">
						Performance data refresh cycle: Real-time via Google Search Console API
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Who We Are Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.1); position: relative;">
	<div class="spotlight spotlight-3" style="top: 20%; right: -10%;"></div>
	<div class="container" style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 80px; align-items: center; position: relative; z-index: 1;">
		<!-- Left: Core Text -->
		<div>
			<span class="section-tag">Who We Are</span>
			<h2 class="mb-24" style="font-size: 40px; font-family: var(--font-headings); line-height: 1.2;">
				A structured collective of technical SEO specialists and digital growth engineers.
			</h2>
			<div style="display: flex; flex-direction: column; gap: 20px; color: var(--text-secondary); font-size: 16px; line-height: 1.7; font-family: var(--font-body);">
				<p>
					HikeMyTraffic is a full-service digital marketing agency focused on helping startups, small businesses, and growing enterprises increase their online presence, generate qualified leads, and maximize revenue.
				</p>
				<p>
					Our team combines technical expertise, creative thinking, and performance-driven strategies to build powerful digital experiences that deliver real business impact.
				</p>
				<p>
					Whether you're looking to improve search rankings, launch high-converting campaigns, or build a modern website, we provide customized solutions designed around your growth goals.
				</p>
			</div>
		</div>
		
		<!-- Right: Visual Code API Mockup -->
		<div>
			<div class="glass-card" style="padding: 32px; background: rgba(8, 11, 20, 0.8); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; font-family: monospace; font-size: 13px; line-height: 1.6; color: #a5b4fc; box-shadow: var(--shadow-premium);">
				<div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.06);">
					<div style="display:flex; align-items:center; gap:8px;">
						<span style="display:inline-block; width:12px; height:12px; border-radius:50%; background:var(--accent-indigo);"></span>
						<span style="color:var(--text-primary); font-weight:600;">hikemytraffic_engine.json</span>
					</div>
					<span style="color: var(--text-muted); font-size: 11px;">JSON Payload</span>
				</div>
				<div>
					<span style="color:#6366f1;">{</span><br>
					&nbsp;&nbsp;<span style="color:#38bdf8;">"agency"</span>: <span style="color:#00f299;">"HikeMyTraffic"</span>,<br>
					&nbsp;&nbsp;<span style="color:#38bdf8;">"mission"</span>: <span style="color:#cbd5e1;">"Empower businesses with digital solutions"</span>,<br>
					&nbsp;&nbsp;<span style="color:#38bdf8;">"core_focus"</span>: <span style="color:#cbd5e1;">[</span><br>
					&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#e0f2fe;">"Technical SEO"</span>,<br>
					&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#e0f2fe;">"Website Engineering"</span>,<br>
					&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#e0f2fe;">"Paid Advertising"</span>,<br>
					&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#e0f2fe;">"Conversion CRO"</span><br>
					&nbsp;&nbsp;<span style="color:#cbd5e1;">]</span>,<br>
					&nbsp;&nbsp;<span style="color:#38bdf8;">"methodology"</span>: <span style="color:#00d4ff;">"Data-Driven Growth"</span>,<br>
					&nbsp;&nbsp;<span style="color:#38bdf8;">"transparency_factor"</span>: <span style="color:#a855f7;">1.00</span>,<br>
					&nbsp;&nbsp;<span style="color:#38bdf8;">"roi_focused"</span>: <span style="color:#00f299;">true</span><br>
					<span style="color:#6366f1;">}</span>
				</div>
				<div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.06); display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: var(--text-muted);">
					<span>HTTP/2 200 OK</span>
					<span style="color: var(--accent-growth); font-weight: 700;">● Active Connection</span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Mission & Vision Section -->
<section id="values-section" class="section-padding" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); background: rgba(3,7,18,0.3); position: relative;">
	<div class="spotlight spotlight-2" style="bottom: 10%; left: -5%;"></div>
	<div class="container" style="position: relative; z-index: 1;">
		<div class="text-center mb-64">
			<span class="section-tag">Directives</span>
			<h2 class="mb-24" style="font-size: 44px; font-family: var(--font-headings);">Our Mission & Vision</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px; font-family: var(--font-body);">
				The values and targets that guide our performance roadmaps and client partnerships.
			</p>
		</div>

		<div class="about-mission-grid">
			<!-- Mission Card -->
			<div class="gradient-border-card" style="padding: 48px; display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(0, 242, 153, 0.25) !important;">
				<div>
					<div class="service-icon-box" style="margin-bottom: 24px; border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<h3 class="mb-16" style="font-size: 26px; color: var(--text-primary); font-family: var(--font-headings);">Our Mission</h3>
					<p style="color: var(--text-secondary); font-size: 16px; line-height: 1.7; margin-bottom: 20px; font-family: var(--font-body);">
						Our mission is to empower businesses with innovative digital marketing solutions that drive visibility, engagement, and long-term growth.
					</p>
					<p style="color: var(--text-secondary); font-size: 16px; line-height: 1.7; font-family: var(--font-body);">
						We believe every business deserves the opportunity to compete online using transparent strategies, measurable results, and industry-leading technology.
					</p>
				</div>
			</div>
			
			<!-- Vision Card -->
			<div class="gradient-border-card" style="padding: 48px; display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(0, 212, 255, 0.25) !important;">
				<div>
					<div class="service-icon-box" style="margin-bottom: 24px; border-color: rgba(0, 212, 255, 0.2); background: rgba(0, 212, 255, 0.05); color: var(--accent-cyan);">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<h3 class="mb-16" style="font-size: 26px; color: var(--text-primary); font-family: var(--font-headings);">Our Vision</h3>
					<p style="color: var(--text-secondary); font-size: 16px; line-height: 1.7; margin-bottom: 20px; font-family: var(--font-body);">
						Our vision is to become a trusted global digital growth partner for businesses seeking sustainable online success.
					</p>
					<p style="color: var(--text-secondary); font-size: 16px; line-height: 1.7; font-family: var(--font-body);">
						We aim to help brands build stronger digital footprints, reach the right audiences, and create lasting customer relationships through intelligent marketing strategies.
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Our Core Values Section -->
<section class="section-padding" style="position: relative;">
	<div class="spotlight spotlight-1" style="top: 10%; right: -5%;"></div>
	<div class="container" style="position: relative; z-index: 1;">
		<div class="text-center mb-64">
			<span class="section-tag">Our Culture</span>
			<h2 class="mb-24" style="font-size: 44px; font-family: var(--font-headings);">Our Core Values</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px; font-family: var(--font-body);">
				The core standards that drive our strategy construction, communications, and client results.
			</p>
		</div>

		<!-- Responsive Grid wrapping layout -->
		<div class="about-values-container">
			<!-- Value 1 -->
			<div class="gradient-border-card about-value-card" style="border-color: rgba(0, 242, 153, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M18 20V10M12 20V4M6 20v-6" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 22px; font-family: var(--font-headings); color: var(--text-primary);">Results First</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.65; font-family: var(--font-body);">
					Every strategy we create is focused on delivering measurable outcomes and business growth.
				</p>
			</div>

			<!-- Value 2 -->
			<div class="gradient-border-card about-value-card" style="border-color: rgba(0, 212, 255, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 212, 255, 0.2); background: rgba(0, 212, 255, 0.05); color: var(--accent-cyan);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12 16a4 4 0 100-8 4 4 0 000 8z" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 22px; font-family: var(--font-headings); color: var(--text-primary);">Transparency</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.65; font-family: var(--font-body);">
					We maintain honest communication, detailed reporting, and complete visibility into every campaign.
				</p>
			</div>

			<!-- Value 3 -->
			<div class="gradient-border-card about-value-card" style="border-color: rgba(99, 102, 241, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(99, 102, 241, 0.2); background: rgba(99, 102, 241, 0.05); color: var(--accent-indigo);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 22px; font-family: var(--font-headings); color: var(--text-primary);">Innovation</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.65; font-family: var(--font-body);">
					We continuously explore new technologies, tools, and strategies to stay ahead of digital trends.
				</p>
			</div>

			<!-- Value 4 -->
			<div class="gradient-border-card about-value-card" style="border-color: rgba(168, 85, 247, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(168, 85, 247, 0.2); background: rgba(168, 85, 247, 0.05); color: var(--accent-purple);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke-linecap="round" stroke-linejoin="round"/>
						<circle cx="9" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 22px; font-family: var(--font-headings); color: var(--text-primary);">Customer Success</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.65; font-family: var(--font-body);">
					Our clients' success is our success. We build long-term partnerships based on trust and performance.
				</p>
			</div>

			<!-- Value 5 -->
			<div class="gradient-border-card about-value-card" style="border-color: rgba(236, 72, 153, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(236, 72, 153, 0.2); background: rgba(236, 72, 153, 0.05); color: var(--accent-pink);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<circle cx="12" cy="8" r="7" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 22px; font-family: var(--font-headings); color: var(--text-primary);">Excellence</h3>
				<p style="color: var(--text-secondary); font-size: 15px; line-height: 1.65; font-family: var(--font-body);">
					We are committed to delivering high-quality work and exceptional customer experiences.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Why Choose HikeMyTraffic Section -->
<section id="why-choose" class="section-padding" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); background: rgba(11,15,25,0.2); position: relative;">
	<div class="spotlight spotlight-2" style="top: 20%; left: -10%;"></div>
	<div class="container" style="position: relative; z-index: 1;">
		<div class="text-center mb-64">
			<span class="section-tag">Value Proposition</span>
			<h2 class="mb-24" style="font-size: 44px; font-family: var(--font-headings);">Why Choose HikeMyTraffic</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px; font-family: var(--font-body);">
				How our data-backed methodologies and expert optimizations separate us from standard agencies.
			</p>
		</div>

		<div class="services-grid">
			<!-- Advantage 1 -->
			<div class="gradient-border-card" style="border-color: rgba(0, 242, 153, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 20px; font-family: var(--font-headings); color: var(--text-primary);">Proven Growth Strategies</h3>
				<p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; font-family: var(--font-body);">
					We use data-backed methodologies to increase traffic, leads, and conversions.
				</p>
			</div>

			<!-- Advantage 2 -->
			<div class="gradient-border-card" style="border-color: rgba(0, 212, 255, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 212, 255, 0.2); background: rgba(0, 212, 255, 0.05); color: var(--accent-cyan);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<circle cx="11" cy="11" r="8" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M21 21l-4.35-4.35" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M8 11h6" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 20px; font-family: var(--font-headings); color: var(--text-primary);">SEO Experts</h3>
				<p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; font-family: var(--font-body);">
					Our team specializes in technical SEO, content optimization, and authority-building campaigns.
				</p>
			</div>

			<!-- Advantage 3 -->
			<div class="gradient-border-card" style="border-color: rgba(99, 102, 241, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(99, 102, 241, 0.2); background: rgba(99, 102, 241, 0.05); color: var(--accent-indigo);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M12 2L2 7l10 5 10-5-10-5z" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M2 17l10 5 10-5M2 12l10 5 10-5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 20px; font-family: var(--font-headings); color: var(--text-primary);">Custom Solutions</h3>
				<p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; font-family: var(--font-body);">
					Every business is unique. We create personalized marketing plans tailored to your goals.
				</p>
			</div>

			<!-- Advantage 4 -->
			<div class="gradient-border-card" style="border-color: rgba(168, 85, 247, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(168, 85, 247, 0.2); background: rgba(168, 85, 247, 0.05); color: var(--accent-purple);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M14 2v6h6" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M16 13H8M16 17H8M10 9H8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 20px; font-family: var(--font-headings); color: var(--text-primary);">Transparent Reporting</h3>
				<p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; font-family: var(--font-body);">
					Track campaign performance through detailed reports and actionable insights.
				</p>
			</div>

			<!-- Advantage 5 -->
			<div class="gradient-border-card" style="border-color: rgba(236, 72, 153, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(236, 72, 153, 0.2); background: rgba(236, 72, 153, 0.05); color: var(--accent-pink);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 20px; font-family: var(--font-headings); color: var(--text-primary);">Dedicated Support</h3>
				<p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; font-family: var(--font-body);">
					Our specialists work closely with clients to ensure consistent communication and ongoing optimization.
				</p>
			</div>

			<!-- Advantage 6 -->
			<div class="gradient-border-card" style="border-color: rgba(0, 242, 153, 0.2) !important;">
				<div class="service-icon-box" style="border-color: rgba(0, 242, 153, 0.2); background: rgba(0, 242, 153, 0.05); color: var(--accent-growth);">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<circle cx="12" cy="12" r="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12 8v8M8 12h8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<h3 class="mb-16" style="font-size: 20px; font-family: var(--font-headings); color: var(--text-primary);">ROI-Focused Approach</h3>
				<p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; font-family: var(--font-body);">
					We focus on generating measurable returns and sustainable growth rather than vanity metrics.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Industries We Serve Section -->
<section class="section-padding" style="position: relative;">
	<div class="spotlight spotlight-3" style="bottom: 10%; right: -5%;"></div>
	<div class="container" style="position: relative; z-index: 1;">
		<div class="text-center mb-64">
			<span class="section-tag">Target Sectors</span>
			<h2 class="mb-24" style="font-size: 44px; font-family: var(--font-headings);">Industries We Serve</h2>
			<p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 18px; font-family: var(--font-body);">
				Customized performance marketing frameworks constructed for diverse markets.
			</p>
		</div>

		<!-- Responsive badges grid -->
		<div class="about-industries-grid">
			<!-- Tech -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">💻</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Technology & SaaS</h3>
			</div>
			<!-- E-Com -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">🛒</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">E-Commerce</h3>
			</div>
			<!-- Health -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">🏥</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Healthcare</h3>
			</div>
			<!-- Edu -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">🎓</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Education</h3>
			</div>
			<!-- Real estate -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">🏢</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Real Estate</h3>
			</div>
			<!-- Finance -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">🏦</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Finance</h3>
			</div>
			<!-- Services -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">💼</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Professional Services</h3>
			</div>
			<!-- Local -->
			<div class="glass-card" style="padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; border-color: rgba(255,255,255,0.06) !important;">
				<span style="font-size: 32px;">📍</span>
				<h3 style="font-size: 16px; font-family: var(--font-headings); color: var(--text-primary); margin: 0;">Local Businesses</h3>
			</div>
		</div>
	</div>
</section>

<!-- Our Promise Section -->
<section class="section-padding" style="border-top: 1px solid var(--border-color); background: rgba(11,15,25,0.3); position: relative;">
	<div class="spotlight spotlight-1" style="top: -10%; left: -5%;"></div>
	<div class="container" style="position: relative; z-index: 1;">
		<div class="gradient-border-card" style="padding: 56px; border-color: rgba(0, 242, 153, 0.25) !important; background: rgba(11, 15, 25, 0.9); box-shadow: var(--shadow-premium);">
			<div class="about-promise-grid">
				<div>
					<span class="section-tag" style="margin-bottom: 16px;">Our Promise</span>
					<h2 style="font-size: 36px; font-family: var(--font-headings); line-height: 1.2; color: var(--text-primary); margin-bottom: 24px;">
						At HikeMyTraffic, we don't just generate traffic—we create growth opportunities that drive real business results.
					</h2>
				</div>
				<div style="color: var(--text-secondary); font-size: 16px; line-height: 1.7; font-family: var(--font-body); display: flex; flex-direction: column; gap: 16px;">
					<p>
						We don't believe in one-size-fits-all marketing.
					</p>
					<p>
						Every strategy, campaign, and website we build is designed to help businesses attract the right audience, improve customer engagement, and achieve long-term success.
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Ready To Grow Section (CTA) -->
<section id="audit-section" class="section-padding" style="border-top: 1px solid var(--border-color); position: relative; text-align: center;">
	<div class="spotlight spotlight-2" style="bottom: -10%; right: -5%;"></div>
	<div class="container" style="position: relative; z-index: 1;">
		<span class="section-tag">Let's Collaborate</span>
		<h2 class="mb-24" style="font-size: 52px; font-family: var(--font-headings); line-height: 1.1;">Ready To Grow Your Business?</h2>
		<p class="mb-48" style="color: var(--text-secondary); max-width: 600px; margin: 0 auto 40px; font-size: 19px; line-height: 1.6; font-family: var(--font-body);">
			Let's build a powerful digital strategy that increases visibility, generates qualified leads, and accelerates revenue growth.
		</p>
		<div>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary" style="font-size: 17px; padding: 18px 44px; box-shadow: 0 10px 40px rgba(0, 242, 153, 0.3);">
				Get Your Free Digital Marketing Audit
				<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 8px; vertical-align: middle;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
