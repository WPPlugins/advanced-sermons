// Adds color picker to input
(function( $ ) {

    // Add Color Picker to all inputs that have 'color-field' class
    $(function() {
        $('.color-field').wpColorPicker();
    });

})( jQuery );

// Copy shortcodes to clipboard
function aspCopyToClipboard(Container) {
    const Copy = document.getElementById(Container);
    Copy.select();
    Copy.setSelectionRange(0, 99999)
    document.execCommand("copy");

    // [asp-sermons]
    const aspSermonsTip = document.getElementById('aspSermonsTip');
    aspSermonsTip.innerHTML = "Copied to clipboard";
    // [asp-series]
    const aspSeriesTip = document.getElementById('aspSeriesTip');
    aspSeriesTip.innerHTML = "Copied to clipboard";
    // [asp-speakers]
    const aspSpeakersTip = document.getElementById('aspSpeakersTip');
    aspSpeakersTip.innerHTML = "Copied to clipboard";
    // [asp-widgets]
    const aspWidgetsTip = document.getElementById('aspWidgetsTip');
    aspWidgetsTip.innerHTML = "Copied to clipboard";
}

function aspClipboardOut() {
    // [asp-sermons]
    const aspSermonsTip = document.getElementById('aspSermonsTip');
    aspSermonsTip.innerHTML = "Copy to clipboard";
    // [asp-series]
    const aspSeriesTip = document.getElementById('aspSeriesTip');
    aspSeriesTip.innerHTML = "Copy to clipboard";
    // [asp-speakers]
    const aspSpeakersTip = document.getElementById('aspSpeakersTip');
    aspSpeakersTip.innerHTML = "Copy to clipboard";
    // [asp-widgets]
    const aspWidgetsTip = document.getElementById('aspWidgetsTip');
    aspWidgetsTip.innerHTML = "Copy to clipboard";
}

function aspDisableSortType( Event ) {
    const Target = Event.target;
    const Option = document.querySelector(`[name=asp_archive_${Target.dataset.taxonomy}_dropdown_order]`);
    Option.disabled = Target.name === `asp_archive_${Target.dataset.taxonomy}_dropdown_orderby` && Target.value === 'custom_order';
}

function aspSelectVideoType( Event ) {
    const Select = Event.target.value;

    const VideoInputFields = document.querySelectorAll('.asp-single-video-type');

    if (!VideoInputFields) {
        return;
    }

    VideoInputFields.forEach((VideoInputField) => {
        VideoInputField.classList.add('asp-single-video-type-hidden');

        const data = VideoInputField.getAttribute('data-asp-video-type');

        if (data === Select) {
            VideoInputField.classList.remove('asp-single-video-type-hidden');
        }
    });

}
