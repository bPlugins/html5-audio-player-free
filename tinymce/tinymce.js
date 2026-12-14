jQuery(document).ready(function ($) {
  var sliderList = jQuery("#h5ap_tinymce_select");

  // END LOAD MEDIA

  jQuery("body").delegate("#h5ap_tinymce_button", "click", function () {
    var mg_H = 300;
    var mg_W = 550;
    sliderList.find("option").remove();
    jQuery("<option/>").val(0).text("Loading...").appendTo(sliderList);

    setTimeout(function () {
      tb_show("Insert Html5 Audio Player", "#TB_inline?height=" + mg_H + "&width=" + mg_W + "&inlineId=h5ap_tinymce_modal");
      jQuery("#TB_window").css("height", mg_H);
      jQuery("#TB_window").css("width", mg_W);
      jQuery("#TB_window").css("top", (jQuery(window).height() - mg_H) / 6 + "px");
      jQuery("#TB_window").css("left", (jQuery(window).width() - mg_W) / 4 + "px");
      jQuery("#TB_window").css("margin-top", (jQuery(window).height() - mg_H) / 6 + "px");
      jQuery("#TB_window").css("margin-left", (jQuery(window).width() - mg_W) / 4 + "px");
      jQuery("#TB_window").css("height", "auto");
      jQuery("#TB_ajaxContent").css("height", "auto");
      jQuery("select#h5ap_tinymce_select").val("select");

      //load ajax to grab slider list ( we need this methode to avoid conflict in media editor with another plugin )
      grabslider();
    }, 300);
  });

  // add the shortcode to the post editor
  jQuery("#h5ap_tinymce_insert").on("click", function () {
    if (jQuery("#h5ap_tinymce_select").val() != "select") {
      var sccode;
      sccode = "[h5ap_player id=" + jQuery("#h5ap_tinymce_select option:selected").val() + "]";

      if (jQuery("#wp-content-editor-container > textarea").is(":visible")) {
        var val = jQuery("#wp-content-editor-container > textarea").val() + sccode;
        jQuery("#wp-content-editor-container > textarea").val(val);
      } else {
        tinyMCE.activeEditor.execCommand("mceInsertContent", 0, sccode);
      }

      tb_remove();
    } else {
      alert("Please select slider first!");
      //tb_remove();
    }
  });

  function grabslider() {
    jQuery.ajax({
      url: ajaxurl,
      data: {
        action: "h5ap_tinymce_player_list",
        grabslider: "yes",
        nonce: h5apTinymce.nonce,
      },
      dataType: "JSON",
      type: "POST",
      success: function (response) {
        sliderList.find("option").remove();
        jQuery("<option/>").val("select").text("- Select Player -").appendTo(sliderList);
        jQuery.each(response, function (i, option) {
          jQuery("<option/>").val(option.val).text(option.title).appendTo(sliderList);
        });
      },
      error: function (errorThrown) {
        jQuery("<option/>").val("select").text("- Select Player -").appendTo(sliderList);
      },
    }); // End Grab
  }
});
