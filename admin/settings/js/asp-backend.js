// Adds color picker to input
(function( $ ) {

    // Add Color Picker to all inputs that have 'color-field' class
    $(function() {
        $('.color-field').wpColorPicker();
    });

})( jQuery );


// Copy shortcodes to clipboard
function aspCopyToClipboard(containerid) {
    var copyText = document.getElementById(containerid);
    copyText.select();
    copyText.setSelectionRange(0, 99999)
    document.execCommand("copy");

    // [asp-sermons]
    var aspSermonsTip = document.getElementById('aspSermonsTip');
    aspSermonsTip.innerHTML = "Copied to clipboard";
    // [asp-series]
    var aspSeriesTip = document.getElementById('aspSeriesTip');
    aspSeriesTip.innerHTML = "Copied to clipboard";
    // [asp-speakers]
    var aspSpeakersTip = document.getElementById('aspSpeakersTip');
    aspSpeakersTip.innerHTML = "Copied to clipboard";
    // [asp-widgets]
    var aspWidgetsTip = document.getElementById('aspWidgetsTip');
    aspWidgetsTip.innerHTML = "Copied to clipboard";
}

function aspClipboardOut() {
    // [asp-sermons]
    var aspSermonsTip = document.getElementById('aspSermonsTip');
    aspSermonsTip.innerHTML = "Copy to clipboard";
    // [asp-series]
    var aspSeriesTip = document.getElementById('aspSeriesTip');
    aspSeriesTip.innerHTML = "Copy to clipboard";
    // [asp-speakers]
    var aspSpeakersTip = document.getElementById('aspSpeakersTip');
    aspSpeakersTip.innerHTML = "Copy to clipboard";
    // [asp-widgets]
    var aspWidgetsTip = document.getElementById('aspWidgetsTip');
    aspWidgetsTip.innerHTML = "Copy to clipboard";
}
