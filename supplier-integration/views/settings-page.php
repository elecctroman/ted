<?php
/** @var array $options */
?>
<div class="wrap">
    <h1><?php esc_html_e('Tedarikçi Entegrasyonu Ayarları', 'supplier-integration'); ?></h1>
    <form method="post" action="options.php">
        <?php
        settings_fields(\SupplierIntegration\Data\Options::OPTION_KEY);
        do_settings_sections(\SupplierIntegration\Data\Options::OPTION_KEY);
        submit_button();
        ?>
    </form>
</div>
