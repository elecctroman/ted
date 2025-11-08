<div class="wrap">
    <h1><?php esc_html_e('Kategori ve Alan Eşlemeleri', 'supplier-integration'); ?></h1>
    <p><?php esc_html_e('Bu sayfa, tedarikçi kategorilerini WooCommerce kategorileri ile eşlemeniz için yer tutucudur.', 'supplier-integration'); ?></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('supplier_integration_manual_sync'); ?>
        <input type="hidden" name="action" value="supplier_integration_manual_sync" />
        <?php submit_button(__('Şimdi Senkronize Et', 'supplier-integration'), 'primary'); ?>
    </form>
    <?php if (isset($_GET['synced'])) : ?>
        <div class="updated"><p><?php esc_html_e('Senkron başlatıldı.', 'supplier-integration'); ?></p></div>
    <?php endif; ?>
</div>
