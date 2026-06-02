(function(wp) {
    var registerBlockType = wp.blocks.registerBlockType;
    var el = wp.element.createElement;
    var ServerSideRender = wp.serverSideRender;

    var blocks = [
        'hero-banner',
        'explore-stations',
        'live-lineup',
        'app-banner',
        'logo',
        'header-navigation',
        'user-navigation',
        'listen-live-button',
        'radio-scale',
        'footer-logo-socials',
        'footer-quick-links',
        'footer-support-links',
        'newsletter-form',
        'footer-bottom',
        'mobile-menu',
        'auth-modals',
        'about-page-content',
        'contact-page-content',
        'stations-search-list',
        'my-stations-list',
        'user-profile',
        'post-meta',
        'blog-sidebar',
        'blog-feed'
    ];

    blocks.forEach(function(block) {
        var title = 'AVAVA ' + block.split('-').map(function(word) {
            return word.charAt(0).toUpperCase() + word.slice(1);
        }).join(' ');

        registerBlockType('avava-core/' + block, {
            title: title,
            category: 'avava',
            icon: 'format-audio',
            edit: function(props) {
                return el(ServerSideRender, {
                    block: 'avava-core/' + block,
                    attributes: props.attributes
                });
            },
            save: function() {
                return null;
            }
        });
    });
})(window.wp);
