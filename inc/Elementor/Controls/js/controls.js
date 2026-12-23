// Wrapped in a function so the control view is not a global variable.
(function () {
var fileselectItemView = elementor.modules.controls.BaseData.extend({
  onReady: function () {
    var file_input_id = this.$el.find(".h5ap-selected-file-url").attr("id");

    this.$el.find(".h5ap-select-file-button").click(function () {
      var tnc_file_uploader = wp
        .media({
          title: (window.h5apSelectFile && window.h5apSelectFile.title) || "Upload File",
          button: {
            text: (window.h5apSelectFile && window.h5apSelectFile.button) || "Get Link",
          },
          multiple: false,
          // type: 'audio'
        })
        .on("select", function () {
          var attachment = tnc_file_uploader.state().get("selection").first().toJSON();
          jQuery("#" + file_input_id).val(attachment.url);
          jQuery("#" + file_input_id).trigger("input");
        })
        .open();
    });
  },
});

elementor.addControlView("h5ap-select-file", fileselectItemView);
})();
