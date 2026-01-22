<?php
/**
 * Page à propos
 */

$pageTitle = 'À propos';
$pageDescription = 'Découvrez mon parcours, mes motivations et ce qui me passionne.';
$currentPage = 'a-propos';

include_template('header', compact('pageTitle', 'pageDescription'));
include_template('navbar', compact('currentPage'));
?>

<main>
    <section class="section">
        <div class="container-content">
            <div class="section-header">
                <h1 class="section-title">À propos</h1>
                <p class="section-subtitle">
                    Mon parcours et mes motivations
                </p>
            </div>

            <p class="text-text-secondary text-center">
                Page en construction - Epic 4
            </p>
        </div>
    </section>
</main>

<?php include_template('footer'); ?>
