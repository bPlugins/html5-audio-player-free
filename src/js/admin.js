(function ($) {
  $(document).ready(function () {
    // copy to clipboard
    $(".h5ap_front_shortcode input").on("click", function (e) {
      e.preventDefault();

      let shortcode = $(this).parent().find("input")[0];
      shortcode.select();
      shortcode.setSelectionRange(0, 30);
      document.execCommand("copy");
      $(this).parent().find(".htooltip").text("Copied Successfully!");
    });

    $(".h5ap_front_shortcode input").on("mouseout", function () {
      $(this).parent().find(".htooltip").text("Copy To Clipboard");
    });

    // Transcript: "Import SRT / VTT file" button next to every transcript box in the player settings
    // (the Standard/Sticky player's box and each playlist track's box).
    const toolsDone = typeof WeakSet !== "undefined" ? new WeakSet() : null;
    const addTranscriptTools = function () {
      // Skip Codestar's hidden row template: new rows are copied from it.
      if ((toolsDone && toolsDone.has(this)) || $(this).closest(".csf-cloneable-hidden").length) {
        return;
      }
      toolsDone?.add(this);
      const textarea = $(this);
      // A row made with Codestar's "Clone" copies the toolbar of the row it came from; replace it.
      textarea.prevAll(".h5ap-transcript-tools").remove();
      const i18n = window.h5apAdmin?.transcript || {};
      const fileInput = $('<input type="file" accept=".srt,.vtt,text/vtt,application/x-subrip" hidden>');
      const button = $('<button type="button" class="button h5ap-transcript-import"></button>').text(i18n.import || "Import SRT / VTT file");
      const message = $('<span class="h5ap-transcript-import__msg" role="status"></span>');

      button.on("click", () => fileInput.trigger("click"));
      fileInput.on("change", function () {
        const file = this.files && this.files[0];
        this.value = "";
        if (!file) {
          return;
        }
        if (file.size > 2 * 1024 * 1024) {
          message.text(i18n.tooBig || "This file is larger than 2 MB.");
          return;
        }
        const reader = new FileReader();
        reader.onload = () => {
          textarea.val(reader.result).trigger("change");
          message.text(i18n.imported || "Imported. Click Update to save.");
        };
        reader.readAsText(file);
      });

      const tools = $('<div class="h5ap-transcript-tools"></div>');
      $('<div class="h5ap-transcript-import"></div>').append(button, message, fileInput).appendTo(tools);

      // AI transcripts are part of the Pro version: only a short text note, no button.
      if (i18n.proUrl && i18n.aiNote) {
        $('<p class="h5ap-transcript-import__msg"></p>')
          .text(i18n.aiNote + " ")
          .append($('<a target="_blank" rel="noopener"></a>').attr("href", i18n.proUrl).text(i18n.aiNoteLink || "Learn more"))
          .appendTo(tools);
      }
      tools.insertBefore(textarea);
      // The Pro AI script fills new slots too.
      document.dispatchEvent(new CustomEvent("h5ap:transcript-tools", { detail: { tools: tools[0] } }));
    };
    $(".h5ap-transcript-textarea").each(addTranscriptTools);

    // Playlist tracks added later (Codestar "Add" / "Clone") get the buttons too.
    const metabox = document.getElementById("_h5ap_plyr") || document.querySelector(".csf-metabox");
    if (metabox && typeof MutationObserver !== "undefined") {
      new MutationObserver(() => $(metabox).find(".h5ap-transcript-textarea").each(addTranscriptTools)).observe(metabox, { childList: true, subtree: true });
    }

  });
})(jQuery);
