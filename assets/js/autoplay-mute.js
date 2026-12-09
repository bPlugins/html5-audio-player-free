/* Edit Player screen: AutoPlay needs the sound off to start by itself, so Muted is switched on and locked while AutoPlay is on. */
(function ($) {
	'use strict';
	$(function () {
		var $auto = $('input[name="_h5ap_plyr[autoplay]"]').closest('.csf--switcher');
		var $mute = $('input[name="_h5ap_plyr[muted]"]').closest('.csf--switcher');
		if (!$auto.length || !$mute.length) {
			return;
		}
		var isOn = function ($s) {
			return $s.hasClass('csf--active');
		};
		var sync = function () {
			if (isOn($auto)) {
				if (!isOn($mute)) {
					$mute.trigger('click');
				}
				$mute.addClass('h5ap-switch-locked');
			} else {
				$mute.removeClass('h5ap-switch-locked');
			}
		};
		// Capture phase: block clicks on the locked Muted switch before the framework handles them.
		$mute[0].addEventListener('click', function (event) {
			if ($mute.hasClass('h5ap-switch-locked')) {
				event.stopImmediatePropagation();
				event.preventDefault();
			}
		}, true);
		$auto.on('click', function () {
			setTimeout(sync, 0);
		});
		sync();
	});
})(jQuery);
