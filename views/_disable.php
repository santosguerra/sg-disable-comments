<form id="disableCommentSaveSettings" action="#" aria-label="<?php esc_attr_e('Disable Comments Settings', 'disable-comments'); ?>">
    <div class="disable__comment__option mb50" role="group" aria-labelledby="settings-heading">
        <h3 id="settings-heading" class="title"><?php esc_html_e('Settings', 'disable-comments'); ?></h3>
        <p class="subtitle"><?php esc_html_e('Configure the settings below to disable comments globally on your website.', 'disable-comments'); ?></p>

        <div class="disable_option dc-text__block mb30 mt30" role="group" aria-labelledby="disable-everywhere-heading">
            <h4 id="disable-everywhere-heading" class="visually-hidden">
                <?php esc_html_e('Global Comment Settings', 'disable-comments'); ?>
            </h4>

            <div class="dissable__switch__item">
                <input type="hidden" name="mode" value="0">
                <input type="checkbox"
                    name="mode"
                    id="remove_everywhere"
                    value="remove_everywhere"
                    aria-describedby="everywhere-description"
                    <?php checked($this->options['remove_everywhere']); ?>>

                <label for="remove_everywhere">
                    <span class="switch" role="presentation" tabindex="0">
                        <span class="switch__text on" aria-hidden="true"><?php esc_html_e('On', 'disable-comments'); ?></span>
                        <span class="switch__text off" aria-hidden="true"><?php esc_html_e('Off', 'disable-comments'); ?></span>
                    </span>
                    <strong><?php esc_html_e('Disable Comments Everywhere', 'disable-comments'); ?></strong>
                </label>

                <p id="everywhere-description" class="disable__option__description">
                    <span class="danger" aria-hidden="true"><?php esc_html_e('Warning:', 'disable-comments'); ?></span>
                    <?php esc_html_e('This will disable comments from every page and post on your website. Use this setting if you do not want to show comments anywhere.', 'disable-comments'); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Box 2: Delete Comments -->
    <?php $total_comments = $this->get_all_comments_number(); ?>
    <div class="disable__comment__option mb50" role="group" aria-labelledby="delete-comments-heading">
	<h3 id="delete-comments-heading" class="title"><?php esc_html_e('Delete Comments', 'disable-comments'); ?></h3>
        <?php if ($total_comments > 0) : ?>
            <div class="disable_option dc-text__block mb30 mt30" role="group" aria-labelledby="delete-location-heading">
				<p class="subtitle" id="delete-warning"><?php esc_html_e('This setting will permanently delete all comments from your entire website.', 'disable-comments'); ?></p>
				<p id="delete-everywhere-warning" class="disable__option__description"><span class="danger" aria-hidden="true"><?php esc_html_e('Warning:', 'disable-comments'); ?></span>
						<?php esc_html_e('Clicking the button below will permanently delete all comments and comment types from your Posts, Pages, and Custom Post Types. If you have WooCommerce installed, your order notes will also be deleted. This action cannot be undone.', 'disable-comments'); ?></p>
				<h4 class="total-comments"><?php esc_html_e('Total Comments:', 'disable-comments'); ?><span><?php echo esc_html($total_comments); ?></span></h4>
				<input type="hidden" name="delete_mode" value="delete_everywhere">
				<button type="button"
                    id="deleteCommentsBtn"
                    class="button button__delete button__fade"
                    aria-label="<?php esc_attr_e('Permanently delete all comments', 'disable-comments'); ?>"
                    data-confirm="<?php esc_attr_e('Are you sure you want to delete all comments? This action cannot be undone.', 'disable-comments'); ?>" tabindex="0">
                    <?php esc_html_e('Delete Comments', 'disable-comments'); ?>
                </button>
            </div>
        <?php else: ?>
        <div class="delete-comments-not-found mb50" role="alert" aria-live="assertive">          
            <p class="error-message"><strong><?php esc_html_e('No comments are available for deletion.', 'disable-comments'); ?></strong> </p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Box 3: Disable Comments With API -->
    <div class="disable__comment__option mb50" role="group" aria-labelledby="api-settings-heading">
        <h3 id="api-settings-heading" class="title">
            <?php esc_html_e('Disable Comments With API', 'disable-comments'); ?>
        </h3>
        <p class="subtitle" id="api-description">
            <?php esc_html_e('You can disable comments made on your website using WordPress specifications.', 'disable-comments'); ?>
        </p>

        <div class="disable_option dc-text__block mt30">
            <div class="disable__switchs" role="group" aria-labelledby="api-settings-heading">
                <div class="dissable__switch__item">
                    <input type="checkbox"
                        id="switch-xml"
                        name="remove_xmlrpc_comments"
                        value="1"
                        aria-describedby="xmlrpc-description"
                        <?php checked((isset($this->options['remove_xmlrpc_comments']) ? $this->options['remove_xmlrpc_comments'] : 0)); ?>>
                    <label for="switch-xml">
                        <span class="switch" role="presentation" tabindex="0">
                            <span class="switch__text on" aria-hidden="true"><?php esc_html_e('On', 'disable-comments'); ?></span>
                            <span class="switch__text off" aria-hidden="true"><?php esc_html_e('Off', 'disable-comments'); ?></span>
                        </span>
                        <?php esc_html_e('Disable Comments via XML-RPC', 'disable-comments'); ?>
                    </label>
                </div>

                <div class="dissable__switch__item">
                    <input type="checkbox"
                        id="switch-api"
                        name="remove_rest_API_comments"
                        value="1"
                        aria-describedby="rest-api-description"
                        <?php checked((isset($this->options['remove_rest_API_comments']) ? $this->options['remove_rest_API_comments'] : 0)); ?>>
                    <label for="switch-api">
                        <span class="switch" role="presentation" tabindex="0">
                            <span class="switch__text on" aria-hidden="true"><?php esc_html_e('On', 'disable-comments'); ?></span>
                            <span class="switch__text off" aria-hidden="true"><?php esc_html_e('Off', 'disable-comments'); ?></span>
                        </span>
                        <?php esc_html_e('Disable Comments via REST API', 'disable-comments'); ?>
                    </label>
                </div>
            </div>

            <div class="api-descriptions">
                <p id="xmlrpc-description" class="visually-hidden">
                    <?php esc_html_e('Toggle XML-RPC comments. When enabled, this will prevent comments from being submitted through XML-RPC.', 'disable-comments'); ?>
                </p>
                <p id="rest-api-description" class="visually-hidden">
                    <?php esc_html_e('Toggle REST API comments. When enabled, this will prevent comments from being submitted through the REST API.', 'disable-comments'); ?>
                </p>
                <p class="disable__option__description" id="api-settings-description">
                    <?php esc_html_e('Turning on these settings will disable any comments made on your website via XML-RPC or REST API specifications.', 'disable-comments'); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <button type="submit"
        class="button button__success button__fade"
        aria-label="<?php esc_attr_e('Save all disable comments settings', 'disable-comments'); ?>" tabindex="0">
        <span><?php esc_html_e('Save Changes', 'disable-comments'); ?></span>
    </button>
</form>
