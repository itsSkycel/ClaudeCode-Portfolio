<?php
/**
 * Page projet individuel
 */

$slug = $GLOBALS['routeParams'][0] ?? null;
$project = getProjectBySlug($slug);

if (!$project) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

$pageTitle = $project['title'];
$pageDescription = $project['context'];
$currentPage = 'projets';

include_template('header', compact('pageTitle', 'pageDescription'));
include_template('navbar', compact('currentPage'));
?>

<main>
    <section class="section">
        <div class="container-content">
            <div class="section-header">
                <h1 class="section-title"><?= htmlspecialchars($project['title']) ?></h1>
                <p class="section-subtitle">
                    <?= htmlspecialchars($project['duration']) ?>
                </p>
            </div>

            <p class="text-text-secondary text-center">
                Page en construction - Story 3.4
            </p>
        </div>
    </section>
</main>

<?php include_template('footer'); ?>
