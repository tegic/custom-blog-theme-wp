<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?></title>
    <?php wp_head(); // Required for CSS and scripts ?>
    <script>
        function onload(){
            let theme = localStorage.getItem('theme')
            theme ? theme = theme : theme = ''
            jQuery('body').attr('theme', theme)
            setTimeout(() => {
                jQuery('*').css('transition', 'all 0.5s ease')
            }, 1000);
        }

        const change_mode = () => {
            let curTheme = localStorage.getItem('theme')
            if (!curTheme) {
                jQuery('body').attr('theme', 'dark')
            }
            else{
                jQuery('body').attr('theme', '')
            }
            localStorage.setItem('theme', jQuery('body').attr('theme'))
        }
        
    </script>
</head>
<body onload="onload()">
<div class="site-wrapper">
    <header id="site-header">
        <a href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png"  class="header-logo" id="logo">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo_dark.png"  class="header-logo" id="logo_dark">
        </a>
        <input type="button" class="btn btn-outline-secondary night-mode-btn" value="🌛 Night Mode" onclick="change_mode()"/>
    </header>