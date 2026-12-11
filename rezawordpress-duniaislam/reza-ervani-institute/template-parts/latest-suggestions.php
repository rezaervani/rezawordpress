<?php

the_widget(
    Reza_Ervani_Latest_Posts::class,
    array(
        'title' => __('Artikel Terbaru', 'mh-healthmag'),
        'posts_per_column' => 2,
    ),
    array(
        'before_widget' => '<section class="reza-latest-posts">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="reza-latest-posts-heading">',
        'after_title' => '</h2>',
    )
);
