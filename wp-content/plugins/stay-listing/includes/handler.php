<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reference']) && $_POST['action'] === 'save_payment_reference') {
        $reference = sanitize_text_field($_POST['reference']);

        // Store the reference in a session, database, or WordPress options
        update_option('saved_payment_reference', $reference);

        // Respond to the client
        echo 'Payment reference saved successfully.';
    }
}