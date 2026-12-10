<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>"><label class="sr-only" for="<?php $id = wp_unique_id('signal-search-');
                                                                                                                                    echo esc_attr($id); ?>">Search</label><input type="search" id="<?php echo esc_attr($id); ?>" name="s" value="<?php echo esc_attr(get_search_query(false)); ?>" placeholder="Search articles…" required><button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20" aria-hidden="true">
            <circle cx="10.5" cy="10.5" r="6.5" />
            <path d="m16 16 4 4" />
        </svg></button></form>