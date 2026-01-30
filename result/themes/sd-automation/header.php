<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- TailwindCSS CDN for rapid development -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#003366",
                        "accent": "#ff6600",
                        "navy-dark": "#0a192f",
                        "soft-blue": "#f0f7ff",
                        "soft-grey": "#f8fafc",
                    },
                    fontFamily: {
                        "sans": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "modern": "16px",
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .modern-card {
            @apply bg-white rounded-modern border border-gray-100 shadow-sm;
        }
        .modern-button {
            @apply rounded-modern px-6 py-3 font-bold;
        }
        .section-padding {
            @apply py-28;
        }
        .content-container {
            @apply max-w-[1280px] mx-auto px-12;
        }
        @media (max-width: 768px) {
            .content-container {
                @apply px-6;
            }
        }
    </style>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-white font-sans text-[#1e293b] antialiased'); ?>>

<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link sr-only" href="#primary"><?php esc_html_e('Skip to content', 'sd-automation'); ?></a>

    <header id="masthead" class="sticky top-0 z-50 w-full border-b border-gray-100 bg-white/90 backdrop-blur-md">
        <div class="content-container flex items-center justify-between py-4">
            <!-- Site Branding -->
            <div class="flex items-center gap-3">
                <div class="size-11 bg-primary rounded-modern flex items-center justify-center text-white shadow-lg shadow-primary/20">
                    <span class="material-symbols-outlined text-2xl">smart_toy</span>
                </div>
                <h2 class="text-primary text-2xl font-extrabold tracking-tight">Ai <span class="text-accent">Nexts</span></h2>
            </div>
            
            <!-- Primary Navigation -->
            <nav id="site-navigation" class="hidden md:flex items-center gap-8">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'menu_class'     => 'flex items-center gap-8',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'link_before'    => '',
                        'link_after'     => '',
                    ));
                } else {
                    ?>
                    <a class="text-sm font-semibold text-slate-600 hover:text-primary transition-colors" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Trang chủ', 'sd-automation'); ?></a>
                    <a class="text-sm font-semibold text-slate-600 hover:text-primary transition-colors" href="#products"><?php esc_html_e('Sản phẩm', 'sd-automation'); ?></a>
                    <a class="text-sm font-semibold text-slate-600 hover:text-primary transition-colors" href="#benefits"><?php esc_html_e('Lợi ích', 'sd-automation'); ?></a>
                    <a class="text-sm font-semibold text-slate-600 hover:text-primary transition-colors" href="#reviews"><?php esc_html_e('Đánh giá', 'sd-automation'); ?></a>
                    <a class="text-sm font-semibold text-slate-600 hover:text-primary transition-colors" href="#consultation"><?php esc_html_e('Tư vấn 1:1', 'sd-automation'); ?></a>
                    <?php
                }
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="flex gap-4">
                <a href="#consultation" class="modern-button bg-primary text-white hover:bg-navy-dark shadow-lg shadow-primary/10">
                    <?php esc_html_e('Liên hệ ngay', 'sd-automation'); ?>
                </a>
            </div>
        </div>
    </header>

    <main id="primary" class="site-main">

