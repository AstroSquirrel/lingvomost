/**
 * Скрипты темы «Лингвомост»: мобильное меню и смена приветствий на главной.
 */
(function () {
	'use strict';

	// Кнопка «Меню» на узких экранах раскрывает навигацию.
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('main-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// Приветствия на первом экране подсвечиваются по очереди.
	// При настройке «уменьшить движение» остаётся одно активное приветствие.
	var items = document.querySelectorAll('.greetings li');
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (items.length > 1 && !reduce) {
		var current = 0;
		window.setInterval(function () {
			items[current].classList.remove('is-active');
			current = (current + 1) % items.length;
			items[current].classList.add('is-active');
		}, 2400);
	}
})();
