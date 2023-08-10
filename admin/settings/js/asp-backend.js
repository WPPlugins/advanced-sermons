
// ASP settings javascript

jQuery(document).ready(function($){
    $('#upload-btn').click(function(e) {
        e.preventDefault();
        var image = wp.media({
            title: 'Upload Image',
            // mutiple: true if you want to upload multiple files at once
            multiple: false
        }).open()
        .on('select', function(e){
            // This will return the selected image from the Media Uploader, the result is an object
            var uploaded_image = image.state().get('selection').first();
            // We convert uploaded_image to a JSON object to make accessing it easier
            // Output to the console uploaded_image
            console.log(uploaded_image);
            var image_url = uploaded_image.toJSON().url;
            // Let's assign the url value to the input field
            $('#image_url').val(image_url);
        });
    });
});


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
