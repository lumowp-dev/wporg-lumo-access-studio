/**
 * Lumo Content Restriction - Meta Box JavaScript
 *
 * Handles meta box interactions
 *
 * @package LumoContentRestrictor
 * @since 1.0.0
 */

(function($) {
    'use strict';

    const LUMOCR_MetaBox = {
        /**
         * Initialize
         */
        init: function() {
            this.handleVisibilityChange();
        },

        /**
         * Handle visibility dropdown change
         */
        handleVisibilityChange: function() {
            const $visibility = $('#lumocr_visibility');
            const $rolesSection = $('#lumocr-roles-section');
            const $usersSection = $('#lumocr-users-section');

            $visibility.on('change', function() {
                const value = $(this).val();

                // Hide all conditional sections
                $rolesSection.hide();
                $usersSection.hide();

                // Show relevant section
                if (value === 'roles') {
                    $rolesSection.show();
                } else if (value === 'users') {
                    $usersSection.show();
                }
            }).trigger('change');
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        LUMOCR_MetaBox.init();
    });

})(jQuery);

