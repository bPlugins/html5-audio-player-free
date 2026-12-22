/**
 * Classic editor: the "HTML5 Audio Player" button opens a dialog with the saved players
 * and inserts the chosen player's shortcode.
 */
(function ($) {
	'use strict';

	var config = window.h5apTinymce || {};
	var text = config.i18n || {};

	function fillList(players) {
		var $select = $('#h5ap_tinymce_select').empty();
		$select.append($('<option/>').val('').text(text.choose));
		$.each(players || [], function (index, player) {
			$select.append($('<option/>').val(player.id).text(player.title));
		});
	}

	function loadPlayers() {
		$('#h5ap_tinymce_select').empty().append($('<option/>').val('').text(text.loading));
		$.post(window.ajaxurl, { action: 'h5ap_tinymce_player_list', nonce: config.nonce }, null, 'json')
			.done(fillList)
			.fail(function () {
				fillList([]);
			});
	}

	function insert(shortcode) {
		if (typeof window.send_to_editor === 'function') {
			// Core helper: inserts into the active editor (visual or text) and closes ThickBox.
			window.send_to_editor(shortcode);
			return;
		}
		var editor = window.tinymce && window.tinymce.get(window.wpActiveEditor || 'content');
		if (editor && !editor.isHidden()) {
			editor.execCommand('mceInsertContent', false, shortcode);
		} else {
			var $area = $('#' + (window.wpActiveEditor || 'content'));
			$area.val($area.val() + shortcode);
		}
		if (typeof window.tb_remove === 'function') {
			window.tb_remove();
		}
	}

	$(document).on('click', '#h5ap_tinymce_button', function (event) {
		event.preventDefault();
		window.wpActiveEditor = $(this).data('editor') || 'content';
		window.tb_show(text.title, '#TB_inline?width=480&height=180&inlineId=h5ap_tinymce_modal');
		loadPlayers();
	});

	$(document).on('click', '#h5ap_tinymce_insert', function () {
		var id = parseInt($('#h5ap_tinymce_select').val(), 10);
		if (!id) {
			window.alert(text.none);
			return;
		}
		insert('[h5ap_player id=' + id + ']');
	});
})(jQuery);
