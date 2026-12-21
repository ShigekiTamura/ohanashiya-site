/* おはなし屋 テーマ：動きと操作 */
(function () {
	'use strict';
	var d = document, html = d.documentElement;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* 文字サイズ（標準／大）。選んだ大きさは次回も使う */
	var sizeBtns = d.querySelectorAll('[data-textsize]');
	function applySize(v) {
		html.classList.toggle('is-large', v === 'large');
		sizeBtns.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-textsize') === v ? 'true' : 'false'); });
	}
	try { applySize(localStorage.getItem('ohTextSize') || 'normal'); } catch (e) { applySize('normal'); }
	sizeBtns.forEach(function (b) {
		b.addEventListener('click', function () {
			var v = b.getAttribute('data-textsize');
			applySize(v);
			try { localStorage.setItem('ohTextSize', v); } catch (e) {}
		});
	});

	/* ヘッダー：スクロールで小さく */
	var header = d.querySelector('.site-header');
	function onScroll() { if (header) header.classList.toggle('is-scrolled', window.scrollY > 10); }
	window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

	/* スマホのメニュー */
	var drawer = d.getElementById('drawer'), openBtn = d.querySelector('[data-drawer-open]'), lastFocus = null;
	function setDrawer(open) {
		if (!drawer) return;
		drawer.classList.toggle('is-open', open);
		drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
		if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		d.body.style.overflow = open ? 'hidden' : '';
		if (open) { lastFocus = d.activeElement; var f = drawer.querySelector('a,button'); if (f) setTimeout(function () { f.focus(); }, 50); }
		else if (lastFocus) { lastFocus.focus(); }
	}
	if (openBtn) openBtn.addEventListener('click', function () { setDrawer(true); });
	d.querySelectorAll('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(false); }); });
	if (drawer) drawer.addEventListener('click', function (e) { if (e.target.closest('a[href*="#"]')) setDrawer(false); });
	d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) setDrawer(false); });

	/* 幕が開く演出（トップページ、そのタブで最初の1回だけ） */
	var curtain = d.querySelector('.curtain-intro');
	if (curtain) {
		var seen = false;
		try { seen = sessionStorage.getItem('ohCurtain') === '1'; } catch (e) {}
		if (reduce || seen) { curtain.remove(); }
		else {
			try { sessionStorage.setItem('ohCurtain', '1'); } catch (e) {}
			var open = function () { curtain.classList.add('is-open'); setTimeout(function () { curtain.remove(); }, 1500); };
			setTimeout(open, 700);
			curtain.addEventListener('click', open);
		}
	}

	/* スクロールで現れる */
	var targets = d.querySelectorAll('.reveal, .reveal-stagger');
	if ('IntersectionObserver' in window && !reduce) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		targets.forEach(function (t) { io.observe(t); });
	} else {
		targets.forEach(function (t) { t.classList.add('is-in'); });
	}

	/* スマホの固定ボタン：募集の欄とフッターでは隠す */
	var sticky = d.querySelector('.sticky-cta');
	var hideZones = d.querySelectorAll('#join, .site-footer');
	if (sticky && hideZones.length && 'IntersectionObserver' in window) {
		var visible = new Set();
		var zio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { en.isIntersecting ? visible.add(en.target) : visible.delete(en.target); });
			sticky.classList.toggle('is-hidden', visible.size > 0);
		});
		hideZones.forEach(function (z) { zio.observe(z); });
	}

	/* 写真を大きく見る */
	var links = d.querySelectorAll('[data-lightbox]');
	if (links.length) {
		var box = d.createElement('div');
		box.className = 'lightbox'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true'); box.setAttribute('aria-label', '写真を拡大');
		box.innerHTML = '<img alt=""><button type="button" aria-label="閉じる">×</button>';
		d.body.appendChild(box);
		var img = box.querySelector('img'), close = box.querySelector('button'), back = null;
		var hide = function () { box.classList.remove('is-open'); if (back) back.focus(); };
		links.forEach(function (a) {
			a.addEventListener('click', function (e) {
				e.preventDefault(); back = a;
				img.src = a.getAttribute('href'); img.alt = (a.querySelector('img') || {}).alt || '';
				box.classList.add('is-open'); close.focus();
			});
		});
		box.addEventListener('click', function (e) { if (e.target === box || e.target === close) hide(); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && box.classList.contains('is-open')) hide(); });
	}
})();
