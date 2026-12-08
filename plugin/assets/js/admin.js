/**
 * Lumo Content Restriction - Admin JavaScript
 *
 * Handles admin interface interactions
 *
 * @package LumoContentRestrictor
 * @since 2.5.0
 */

(function($) {
    'use strict';

    const LUMOCR_Admin = {
        /**
         * Initialize
         */
        init: function() {
            this.handleSaveSettings();
            this.handleVisibilityToggle();
            this.handleConditionalFields();
            this.handleGuidePopup();
        },

        /**
         * Handle settings save via AJAX
         */
        handleSaveSettings: function() {
            $('#lumocr-save-settings').on('click', function(e) {
                e.preventDefault();

                const $button = $(this);
                const $form = $('#lumocr-settings-form');
                const originalText = $button.html();

                // Disable button and show loading state
                $button.prop('disabled', true).html(
                    '<span class="dashicons dashicons-update lumocr-spin"></span> ' +
                    lumocrAdmin.i18n.loading
                );

                const formData = $form.serialize();

                // Send AJAX request
                $.ajax({
                    url: lumocrAdmin.ajaxUrl,
                    type: 'POST',
                    data: formData + '&action=lumocr_save_settings&nonce=' + encodeURIComponent(lumocrAdmin.nonce),
                    success: function(response) {
                        if (response.success) {
                            LUMOCR_Admin.showNotice('success', response.data.message);
                        } else {
                            LUMOCR_Admin.showNotice('error', response.data.message || lumocrAdmin.i18n.error);
                        }
                    },
                    error: function() {
                        LUMOCR_Admin.showNotice('error', lumocrAdmin.i18n.error);
                    },
                    complete: function() {
                        $button.prop('disabled', false).html(originalText);
                    }
                });
            });
        },

        /**
         * Handle visibility toggle for roles
         */
        handleVisibilityToggle: function() {
            // Global settings visibility
            $('select[name="lumocr_settings[global_restrictions][visibility]"]').on('change', function() {
                const showRoles = $(this).val() === 'roles';
                $('#lumocr-global-roles-group').toggle(showRoles);
            }).trigger('change');

            // Post type settings visibility
            $('.lumocr-pt-visibility-select').each(function() {
                const $select = $(this);
                const $card = $select.closest('.lumocr-post-type-card');
                const $rolesGroup = $card.find('.lumocr-pt-roles-group');

                $select.on('change', function() {
                    const showRoles = $(this).val() === 'roles';
                    $rolesGroup.toggle(showRoles);
                }).trigger('change');
            });

            // Trigger change on page load to show/hide correctly
            setTimeout(function() {
                $('select[name="lumocr_settings[global_restrictions][visibility]"]').trigger('change');
                $('.lumocr-pt-visibility-select').trigger('change');
            }, 100);
        },

        /**
         * Handle conditional fields
         */
        handleConditionalFields: function() {
            // Show/hide sections based on enable checkbox in post type cards
            $('.lumocr-post-type-card .lumocr-toggle-input').on('change', function() {
                const $checkbox = $(this);
                
                // Skip if this is the role-specific redirects toggle
                if ($checkbox.hasClass('lumocr-enable-role-redirects')) {
                    return;
                }
                
                const $card = $checkbox.closest('.lumocr-post-type-card');
                const enabled = $checkbox.is(':checked');

                // Only toggle the visibility select group, not the roles group or role redirects
                $card.find('.lumocr-settings-group')
                    .not(':first')
                    .not('.lumocr-pt-roles-group')
                    .not('.lumocr-role-redirects-container')
                    .toggle(enabled);
                
                // If disabling, also hide roles group and role redirects
                if (!enabled) {
                    $card.find('.lumocr-pt-roles-group').hide();
                    $card.find('.lumocr-role-redirects-container').hide();
                } else {
                    // If enabling, check if roles should be shown based on visibility select
                    const visibilityValue = $card.find('.lumocr-pt-visibility-select').val();
                    $card.find('.lumocr-pt-roles-group').toggle(visibilityValue === 'roles');
                    
                    // Check if role redirects should be shown
                    const roleRedirectsEnabled = $card.find('.lumocr-enable-role-redirects').is(':checked');
                    $card.find('.lumocr-role-redirects-container').toggle(roleRedirectsEnabled);
                }
            });

            // Handle role-specific redirects toggle
            $('.lumocr-enable-role-redirects').on('change', function() {
                const $toggle = $(this);
                const $card = $toggle.closest('.lumocr-post-type-card');
                const enabled = $toggle.is(':checked');
                
                // Update hidden input
                $card.find('.lumocr-role-redirects-enabled').val(enabled ? '1' : '0');
                
                // Show/hide role redirects container
                $card.find('.lumocr-role-redirects-container').toggle(enabled);
            });

            // Trigger on page load
            setTimeout(function() {
                $('.lumocr-enable-role-redirects').each(function() {
                    const $toggle = $(this);
                    const $card = $toggle.closest('.lumocr-post-type-card');
                    const enabled = $toggle.is(':checked');
                    $card.find('.lumocr-role-redirects-container').toggle(enabled);
                });
            }, 100);
        },

        /**
         * Handle guide popup
         */
        handleGuidePopup: function() {
            const $popup = $('#lumocr-guide-popup');
            const $openBtn = $('#lumocr-docs-btn');
            const $closeBtn = $('#lumocr-popup-close');

            // Open popup
            $openBtn.on('click', function(e) {
                e.preventDefault();
                $popup.fadeIn(200);
                $('body').css('overflow', 'hidden');
            });

            // Close popup
            $closeBtn.on('click', function() {
                $popup.fadeOut(200);
                $('body').css('overflow', '');
            });

            // Close on overlay click
            $popup.on('click', function(e) {
                if ($(e.target).is('.lumocr-popup-overlay')) {
                    $popup.fadeOut(200);
                    $('body').css('overflow', '');
                }
            });

            // Close on ESC key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $popup.is(':visible')) {
                    $popup.fadeOut(200);
                    $('body').css('overflow', '');
                }
            });
        },

        /**
         * Show admin notice
         */
        showNotice: function(type, message) {
            // Remove existing notices first
            $('.lumocr-notice').remove();

            const iconClass = type === 'success' ? 'dashicons-yes-alt' : 'dashicons-warning';
            const alertClass = type === 'success' ? 'lumocr-alert-success' : 'lumocr-alert-danger';

            const $notice = $('<div>', {
                class: 'lumocr-notice lumocr-alert ' + alertClass + ' lumocr-fade-in',
                html: '<span class="dashicons ' + iconClass + '"></span><div>' + message + '</div>'
            }).css({
                'position': 'fixed',
                'top': '50px',
                'right': '20px',
                'z-index': '99999',
                'max-width': '400px',
                'box-shadow': '0 4px 12px rgba(0,0,0,0.15)'
            });

            $('body').append($notice);

            // Auto dismiss after 4 seconds
            setTimeout(function() {
                $notice.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 4000);
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        LUMOCR_Admin.init();
    });

})(jQuery);
