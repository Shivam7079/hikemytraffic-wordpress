<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<!-- Col 1: Brand Info & Contact -->
			<div>
				<div class="footer-logo">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/logo/logo-primary-dark.svg" alt="HikeMyTraffic" style="height: 32px; width: auto; display: block; filter: drop-shadow(0 0 8px rgba(0, 242, 153, 0.12));">
					</a>
				</div>
				<p style="margin-bottom: 20px; color: var(--text-secondary); max-width: 280px; font-size: 14px; line-height: 1.6;">
					We engineer organic visibility, user acquisition funnels, and conversion assets for hyper-growth brands.
				</p>
				<div class="footer-contact" style="display: flex; flex-direction: column; gap: 8px; font-size: 14px; color: var(--text-secondary); margin-bottom: 24px;">
					<a href="mailto:info@hikemytraffic.com" style="display: flex; align-items: center; gap: 8px; color: #cbd5e1; transition: var(--transition-fast);">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
						info@hikemytraffic.com
					</a>
					<a href="tel:+919876543210" style="display: flex; align-items: center; gap: 8px; color: #cbd5e1; transition: var(--transition-fast);">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
						+91 98765 43210
					</a>
				</div>
			</div>

			<!-- Col 2: Services Links -->
			<div>
				<h3 class="footer-title">Services</h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/seo-services/' ) ); ?>">SEO</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">PPC</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">WordPress Development</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Content Marketing</a></li>
				</ul>
			</div>

			<!-- Col 3: Company Links -->
			<div>
				<h3 class="footer-title">Quick Links</h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/seo-services/' ) ); ?>">SEO Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
				</ul>
			</div>

			<!-- Col 4: Newsletter & Socials -->
			<div>
				<h3 class="footer-title">Get Growth Insights</h3>
				<p style="margin-bottom: 20px; font-size: 14px; line-height: 1.5; color: var(--text-secondary);">
					Subscribe to our newsletter for exclusive traffic scaling playbooks.
				</p>
				<form style="display: flex; gap: 8px; position: relative; margin-bottom: 24px;">
					<input type="email" class="form-control" placeholder="name@company.com" required style="padding-right: 50px;">
					<button type="submit" class="btn btn-primary" style="position: absolute; right: 4px; top: 4px; bottom: 4px; padding: 0 16px; border-radius: 8px; font-size: 16px;">➔</button>
				</form>
				<div class="social-links">
					<!-- LinkedIn -->
					<a href="#" class="social-icon" aria-label="LinkedIn">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
						</svg>
					</a>
					<!-- Facebook -->
					<a href="#" class="social-icon" aria-label="Facebook">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.8c4.56-.93 8-4.96 8-9.8z"/>
						</svg>
					</a>
					<!-- Instagram -->
					<a href="#" class="social-icon" aria-label="Instagram">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051C.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/>
						</svg>
					</a>
					<!-- YouTube -->
					<a href="#" class="social-icon" aria-label="YouTube">
						<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.108C19.524 3.545 12 3.545 12 3.545s-7.525 0-9.388.51C.75 4.56.545 6.163.545 6.163S0 8.653 0 11.143v2.714c0 2.492.545 4.98.545 4.98a2.986 2.986 0 0 0 2.11 2.102c1.863.516 9.388.516 9.388.516s7.524 0 9.388-.516a3.011 3.011 0 0 0 2.11-2.102s.502-2.488.502-4.98v-2.714c0-2.49-.502-4.98-.502-4.98zM9.545 15.568V7.718l6.909 3.925-6.909 3.925z"/>
						</svg>
					</a>
				</div>
			</div>
		</div>

		<!-- Footer Bottom -->
		<div class="footer-bottom">
			<p>&copy; <?php echo date( 'Y' ); ?> HikeMyTraffic. All rights reserved.</p>
			<div class="footer-status">
				<span class="status-indicator"></span>
				<span>Performance Engine: Active</span>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>

<!-- Javascript for interactions -->
<script>
document.addEventListener('DOMContentLoaded', function() {
	// Sticky Header on Scroll
	const header = document.getElementById('site-header');
	if (header) {
		const toggleHeader = () => {
			if (window.scrollY > 50) {
				header.classList.add('scrolled');
			} else {
				header.classList.remove('scrolled');
			}
		};
		window.addEventListener('scroll', toggleHeader);
		toggleHeader(); // Run once initially
	}

	// Mobile Navigation Toggle
	const mobileToggle = document.querySelector('.mobile-toggle');
	const navMenu = document.querySelector('.nav-menu');
	if (mobileToggle && navMenu) {
		mobileToggle.addEventListener('click', function(e) {
			e.stopPropagation();
			navMenu.classList.toggle('mobile-active');
			mobileToggle.textContent = navMenu.classList.contains('mobile-active') ? '✕' : '☰';
		});
		
		// Close mobile menu when clicking outside
		document.addEventListener('click', function(e) {
			if (navMenu.classList.contains('mobile-active') && !navMenu.contains(e.target) && e.target !== mobileToggle) {
				navMenu.classList.remove('mobile-active');
				mobileToggle.textContent = '☰';
			}
		});
	}

	// Testimonial Carousel Slider logic
	const track = document.querySelector('.carousel-track');
	const slides = Array.from(document.querySelectorAll('.carousel-slide'));
	const nextButton = document.querySelector('.carousel-nav-btn.next');
	const prevButton = document.querySelector('.carousel-nav-btn.prev');
	const dotsContainer = document.querySelector('.carousel-dots');
	
	if (track && slides.length > 0) {
		let currentIndex = 0;
		
		// Create dots
		slides.forEach((slide, index) => {
			const dot = document.createElement('div');
			dot.classList.add('carousel-dot');
			if (index === 0) dot.classList.add('active');
			dot.addEventListener('click', () => {
				moveToSlide(index);
			});
			dotsContainer.appendChild(dot);
		});
		
		const dots = Array.from(dotsContainer.querySelectorAll('.carousel-dot'));
		
		function moveToSlide(index) {
			if (index < 0) index = slides.length - 1;
			if (index >= slides.length) index = 0;
			
			track.style.transform = `translateX(-${index * 100}%)`;
			
			dots[currentIndex].classList.remove('active');
			dots[index].classList.add('active');
			
			currentIndex = index;
		}
		
		if (nextButton && prevButton) {
			nextButton.addEventListener('click', () => moveToSlide(currentIndex + 1));
			prevButton.addEventListener('click', () => moveToSlide(currentIndex - 1));
		}
		
		// Auto play every 6 seconds
		let autoPlay = setInterval(() => moveToSlide(currentIndex + 1), 6000);
		
		// Pause auto play on hover
		const container = document.querySelector('.carousel-container');
		if (container) {
			container.addEventListener('mouseenter', () => clearInterval(autoPlay));
			container.addEventListener('mouseleave', () => {
				autoPlay = setInterval(() => moveToSlide(currentIndex + 1), 6000);
			});
		}
	}
});
</script>

</body>
</html>
