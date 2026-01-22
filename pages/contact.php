<?php
/**
 * Page contact
 */

$pageTitle = 'Contact';
$pageDescription = 'Contactez-moi pour discuter de votre projet web.';
$currentPage = 'contact';

include_template('header', compact('pageTitle', 'pageDescription'));
include_template('navbar', compact('currentPage'));
?>

<main>
    <section class="section">
        <div class="container-content">
            <div class="section-header">
                <h1 class="section-title">Contact</h1>
                <p class="section-subtitle">
                    Discutons de votre projet
                </p>
            </div>

            <p class="text-text-secondary text-center">
                Page en construction - Epic 5
            </p>
        </div>
    </section>
</main>

<?php include_template('footer'); ?>
