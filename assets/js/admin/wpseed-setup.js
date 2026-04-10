/*global evolvewp_core_setup_params */
jQuery( function( $ ) {

    $( '.button-next' ).on( 'click', function() {
        $('.evolvewp-core-setup-content').block({
            message: null,
            overlayCSS: {
                background: '#fff',
                opacity: 0.6
            }
        });
        return true;
    } );

    $( '.evolvewp-core-wizard-plugin-extensions' ).on( 'change', '.evolvewp-core-wizard-extension-enable input', function() {
        if ( $( this ).is( ':checked' ) ) {
            $( this ).closest( 'li' ).addClass( 'checked' );
        } else {
            $( this ).closest( 'li' ).removeClass( 'checked' );
        }
    } );

    $( '.evolvewp-core-wizard-plugin-extensions' ).on( 'click', 'li.evolvewp-core-wizard-extension', function() {
        var $enabled = $( this ).find( '.evolvewp-core-wizard-extension-enable input' );

        $enabled.prop( 'checked', ! $enabled.prop( 'checked' ) ).change();
    } );

    $( '.evolvewp-core-wizard-plugin-extensions' ).on( 'click', 'li.evolvewp-core-wizard-extension table, li.evolvewp-core-wizard-extension a', function( e ) {
        e.stopPropagation();
    } );
} );
