<div class="wrap">
    <?php do_action('disable_comments_notice'); ?>
    <div id="disablecommentswrap" class="disablecommentswrap background__grey">
        <div class="disable__comment__block">
            <!-- Header con Logo y Versión -->
            <div class="disable__comment__header">
                <div class="header__left">
                    <img src="<?php echo esc_url(DC_ASSETS_URI . 'img/icon-logo.png'); ?>" alt="SG Disable Comments" class="plugin__logo">
                    <h1 class="plugin__title"><?php esc_html_e('SG Disable Comments', 'disable-comments'); ?></h1>
                </div>
                <div class="header__right">
                    <p class="plugin__version"><?php echo esc_html__('Version', 'disable-comments') . ' ' . esc_html(DC_VERSION); ?></p>
                </div>
            </div>

            <div class="dc-row">
                <div class="dc-col-lg-9">
                    <div class="disable__comment__content">
                        <?php include DC_PLUGIN_VIEWS_PATH . '_disable.php'; ?>
                    </div>
                </div>
                <div class="dc-col-lg-3">
                    <?php include DC_PLUGIN_VIEWS_PATH . '_sidebar.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>
