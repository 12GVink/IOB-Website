export function menuToggler($) {
	var menuToggle = $('.js-menu-toggle');
	var menu = $('.primary-menu');
	var body = $('body');

	if (!menuToggle.length || !menu.length) {
		return;
	}

	function setOpen(isOpen) {
		menu.toggleClass('opened', isOpen);
		menuToggle.toggleClass('opened', isOpen);
		menuToggle.attr('aria-expanded', isOpen ? 'true' : 'false');
		body.toggleClass('menu-open', isOpen);
	}

	menuToggle.on('click', function () {
		setOpen(!menu.hasClass('opened'));
	});

	$(document).on('keydown', function (e) {
		if (e.key === 'Escape' && menu.hasClass('opened')) {
			setOpen(false);
		}
	});
}

export function menuSticky($) {
	var header = $('.bies');
	var menu = $('.primary-menu');
	var biesImage = $('.bies__image');

	if (!header.length) {
		return;
	}

	function updateHeader() {
		var isScrolled = $(window).scrollTop() > 24;
		header.toggleClass('bies--scrolled', isScrolled);
		menu.toggleClass('primary-menu--sticky', isScrolled);
		biesImage.toggleClass('bies__image--sticky', isScrolled);
	}

	updateHeader();
	$(window).on('scroll', updateHeader);
}
