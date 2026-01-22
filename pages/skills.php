<?php
/**
 * Page compétences
 */

$pageTitle = 'Compétences';
$pageDescription = 'Mes compétences techniques : langages, frameworks et outils maîtrisés.';
$currentPage = 'competences';

include_template('header', compact('pageTitle', 'pageDescription'));
include_template('navbar', compact('currentPage'));
?>

<main>
    <section class="section">
        <div class="container-content">
            <div class="section-header">
                <h1 class="section-title">Compétences</h1>
                <p class="section-subtitle">
                    Technologies et outils maîtrisés
                </p>
            </div>

            <p class="text-text-secondary text-center">
                Page en construction - Epic 4
            </p>
        </div>
    </section>
</main>

<?php include_template('footer'); ?>
