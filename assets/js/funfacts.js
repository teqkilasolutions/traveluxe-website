
(function () {
	'use strict';

	var done = false;

	function runCounters() {
		if (done) return;
		var section = document.getElementById('funfacts');
		if (!section) return;
		var rect = section.getBoundingClientRect();
		if (rect.top > window.innerHeight || rect.bottom < 0) return;

		done = true;

		document.querySelectorAll('.fun-number[data-target]').forEach(function (el) {
			var target   = parseInt(el.getAttribute('data-target'), 10);
			var suffix   = el.getAttribute('data-suffix') || '';
			var duration = 2000;
			var startTs  = null;

			function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

			function step(ts) {
				if (!startTs) startTs = ts;
				var progress = Math.min((ts - startTs) / duration, 1);
				el.textContent = Math.ceil(easeOut(progress) * target) + suffix;
				if (progress < 1) {
					requestAnimationFrame(step);
				} else {
					el.textContent = target + suffix;
				}
			}

			requestAnimationFrame(step);
		});
	}

	window.addEventListener('scroll', runCounters, { passive: true });

	document.addEventListener('DOMContentLoaded', function () {
		runCounters();            // in case section already visible
		setTimeout(runCounters, 500); // fallback after full render
	});

})();
