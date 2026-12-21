/* TrueNorth - static site helpers */
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

	// Home intro: words fade up one by one as you scroll to them
	var words = document.querySelectorAll('#fade-in-text .fade-word');
	if (words.length && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) return;
				words.forEach(function (w, i) { setTimeout(function () { w.classList.add('is-in'); }, i * 70); });
				io.disconnect();
			});
		}, { threshold: 0.3 });
		io.observe(document.getElementById('fade-in-text'));
	} else { words.forEach(function (w) { w.classList.add('is-in'); }); }
});

/* Parallax: add data-parallax to a section with a background-image, or to an <img uk-cover>/<video uk-cover>.
   Optional strength: data-parallax="0.15" (0.05 = subtle, 0.2 = strong). Remove the attribute to turn it off. */
(function () {
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	var items = [];
	function setup() {
		document.querySelectorAll('[data-parallax]').forEach(function (el) {
			var k = parseFloat(el.getAttribute('data-parallax')) || 0.12;
			if (el.hasAttribute('uk-cover')) {
				el.style.setProperty('--plx-scale', (1 + k * 2 + 0.04).toFixed(3));
				items.push({ el: el, box: el.parentElement, k: k, img: true });
			} else {
				var bg = getComputedStyle(el).backgroundImage;
				if (!bg || bg === 'none') return;
				var layer = document.createElement('div');
				layer.className = 'plx-layer';
				layer.style.backgroundImage = bg;
				el.style.backgroundImage = 'none';
				el.setAttribute('data-parallax-host', '');
				el.insertBefore(layer, el.firstChild);
				items.push({ el: layer, box: el, k: k, img: false });
			}
		});
	}
	var ticking = false;
	function update() {
		ticking = false;
		var vh = window.innerHeight;
		items.forEach(function (it) {
			var r = it.box.getBoundingClientRect();
			if (r.bottom < -100 || r.top > vh + 100) return;
			// -1 when the box is entering at the bottom, +1 when leaving at the top
			var p = ((vh / 2) - (r.top + r.height / 2)) / (vh / 2 + r.height / 2);
			p = Math.max(-1, Math.min(1, p));
			var y = (p * it.k * r.height).toFixed(1) + 'px';
			if (it.img) it.el.style.setProperty('--plx-y', y);
			else it.el.style.transform = 'translate3d(0,' + y + ',0)';
		});
	}
	function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
	document.addEventListener('DOMContentLoaded', function () {
		setup();
		update();
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);
		window.addEventListener('load', update);
	});
})();
