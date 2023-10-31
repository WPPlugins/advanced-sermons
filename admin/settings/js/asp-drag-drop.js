jQuery( document ).ready(() => {
    const OrderableTable = '#the-list';

    jQuery( OrderableTable ).sortable( {
        placeholder: {
            element: Element => {
                const Columns = Element.children( 'td:visible' ).length + 1;

                return jQuery(`<tr class="ui-sortable-placeholder"><td colspan="${Columns}"></td></tr>`);
            },
            update: () => false,
        },
        'items': 'tr',
        'axis': 'y',
        'handle': '.asp-draggable',
        'update': () => {
            const Order = jQuery( OrderableTable ).sortable( 'serialize' );

            const Query = {
                'action': 'asp_archive_order',
                '_nonce': window.asp_ajax._nonce,
                'post_type': window.asp_ajax.post_type,
                'taxonomy': window.asp_ajax.taxonomy,
                'order': Order,
            };

            const Data = new FormData();

            for( let Key in Query ) {
                Data.append( Key, Query[ Key ] );
            }

            // send the data through ajax
            fetch( window.asp_ajax.url, {
                method: 'POST',
                body: Data
            } ).then( ( Response ) => Response.json() );
        }
    });
});
