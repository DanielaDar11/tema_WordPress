<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>

    <?php wp_head(); ?>
</head>

<body>
    <header>
        <div class="header-top">
            <h1><?php bloginfo('name'); ?></h1>

            <nav>
                <?php wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'main-menu'
                )); ?>
            </nav>
        </div>

        <p class="tagline">Inspirație pentru fiecare zi în bucătărie</p>
    </header>