<?php
/*
Template Name: Course Page
*/
?>

<?php get_header(); ?>
<style>
</style>
<div class="course-page-layout">
    <aside class="course-sidebar" aria-label="Course themes">
        <ul class="theme-list">
            <?php
            // Try to load a hierarchical taxonomy named 'theme'. Adjust the taxonomy name if yours differs.
            $parents = array();
            if ( taxonomy_exists( 'theme' ) ) {
                $parents = get_terms( array(
                    'taxonomy' => 'theme',
                    'parent' => 0,
                    'hide_empty' => false,
                ) );
            }
            // Fallback: if there are no terms, optionally populate an example list.
                if ( empty( $parents ) ) {
                // Example static fallback list
                $example = array(
                    'Introduction' => array( 'Algorithmes', 'PHP', 'C' ),
                    'Les fondamentaux'     => array( 'Algorithmes', 'PHP', 'C++' ),
                    'Fonctions'     => array( 'Algorithmes', 'PHP', 'C++' ),
                    'Orienté Objet'        => array( 'Algorithmes', 'PHP', 'C++ ' ),
                );
                foreach ( $example as $title => $subs ) : ?>
                    <li class="theme-item">
                        <button class="theme-toggle" aria-expanded="false" type="button"><?php echo esc_html( $title ); ?></button>
                        <ul class="subtheme-list" hidden>
                            <?php foreach ( $subs as $s ) : 
                                // Try to find a post or page for this parent+child combination first
                                $found_id = 0;
                                $child_slug = sanitize_title( $s );
                                $parent_slug = sanitize_title( $title );
                                $combined_slug = sanitize_title( $parent_slug . '-' . $child_slug );

                                // 1) look for post with combined parent-child slug
                                $posts = get_posts( array( 'name' => $combined_slug, 'post_type' => 'any', 'post_status' => 'publish', 'numberposts' => 1 ) );
                                if ( ! empty( $posts ) ) {
                                    $found_id = $posts[0]->ID;
                                } else {
                                    // 2) look for post with child slug alone
                                    $posts = get_posts( array( 'name' => $child_slug, 'post_type' => 'any', 'post_status' => 'publish', 'numberposts' => 1 ) );
                                    if ( ! empty( $posts ) ) {
                                        $found_id = $posts[0]->ID;
                                    } else {
                                        // 3) try matching by combined title (parent + space + child)
                                        $by_title = get_page_by_title( $title . ' ' . $s, OBJECT, 'any' );
                                        if ( $by_title ) {
                                            $found_id = $by_title->ID;
                                        } else {
                                            // 4) fallback: try matching by child title alone
                                            $by_title = get_page_by_title( $s, OBJECT, 'any' );
                                            if ( $by_title ) {
                                                $found_id = $by_title->ID;
                                            }
                                        }
                                    }
                                }
                            ?>
                                <li>
                                    <?php if ( $found_id ) : ?>
                                        <a href="?course=<?php echo intval( $found_id ); ?>" data-course-id="<?php echo intval( $found_id ); ?>"><?php echo esc_html( $s ); ?></a>
                                    <?php else : ?>
                                        <a href="#" data-course-title="<?php echo esc_attr( $s ); ?>"><?php echo esc_html( $s ); ?></a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach;
            } else {
                foreach ( $parents as $parent ) :
                    $children = get_terms( array(
                        'taxonomy' => $parent->taxonomy,
                        'parent' => $parent->term_id,
                        'hide_empty' => false,
                    ) );
                ?>
                    <li class="theme-item">
                        <button class="theme-toggle" aria-expanded="false" type="button"><?php echo esc_html( $parent->name ); ?></button>
                        <ul class="subtheme-list" hidden>
                            <?php if ( ! empty( $children ) ) : ?>
                                <?php foreach ( $children as $child ) : 
                                    // Try to find a post/page that corresponds to this child term (try parent-child slug first)
                                    $found_id = 0;
                                    $child_slug = sanitize_title( $child->slug );
                                    $parent_slug = sanitize_title( $parent->slug );
                                    $combined_slug = sanitize_title( $parent_slug . '-' . $child_slug );

                                    // 1) combined parent-child slug
                                    $posts = get_posts( array( 'name' => $combined_slug, 'post_type' => 'any', 'post_status' => 'publish', 'numberposts' => 1 ) );
                                    if ( ! empty( $posts ) ) {
                                        $found_id = $posts[0]->ID;
                                    } else {
                                        // 2) child slug alone
                                        $posts = get_posts( array( 'name' => $child_slug, 'post_type' => 'any', 'post_status' => 'publish', 'numberposts' => 1 ) );
                                        if ( ! empty( $posts ) ) {
                                            $found_id = $posts[0]->ID;
                                        } else {
                                            // 3) try combined title (parent name + space + child name)
                                            $by_title = get_page_by_title( $parent->name . ' ' . $child->name, OBJECT, 'any' );
                                            if ( $by_title ) {
                                                $found_id = $by_title->ID;
                                            } else {
                                                // 4) child title alone
                                                $by_title = get_page_by_title( $child->name, OBJECT, 'any' );
                                                if ( $by_title ) {
                                                    $found_id = $by_title->ID;
                                                }
                                            }
                                        }
                                    }
                                ?>
                                    <li>
                                        <?php if ( $found_id ) : ?>
                                            <a href="?course=<?php echo intval( $found_id ); ?>" data-course-id="<?php echo intval( $found_id ); ?>"><?php echo esc_html( $child->name ); ?></a>
                                        <?php else : ?>
                                            <a href="<?php echo esc_url( get_term_link( $child ) ); ?>" data-term-link="<?php echo esc_url( get_term_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?></a>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <li><span style="color:#666;">(no subthemes)</span></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endforeach;
            }
            ?>
        </ul>
    </aside>

    <main class="course-main" role="main">
        <?php
        // If a course id is provided via ?course=ID show that post, otherwise show a default placeholder message.
        if ( ! empty( $_GET['course'] ) && is_numeric( $_GET['course'] ) ) {
            $course_id = intval( $_GET['course'] );
            $post_obj = get_post( $course_id );
            if ( $post_obj && 'publish' === $post_obj->post_status ) {
                setup_postdata( $post_obj );
                // Do not output the title here — only the post content will be shown in the course-main.
                echo apply_filters( 'the_content', $post_obj->post_content );
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__( 'Cours introuvable.', 'slam-hub' ) . '</p>';
            }
        } else {
            echo '<p class="course-placeholder">' . esc_html__( "selectionne un cours sur le coté pour le voir affiché ici.", 'slam-hub' ) . '</p>';
        }
        ?>
    </main>
</div>

<script>
(function(){
    document.addEventListener('click', function(e){
        var btn = e.target.closest && e.target.closest('.theme-toggle');
        if (!btn) return;
        var list = btn.nextElementSibling;
        if (!list) return;
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', (!expanded).toString());
        if (expanded) {
            list.hidden = true;
        } else {
            list.hidden = false;
        }
    });
})();
</script>
<script>
(function(){
    // Utility: set loading state on main
    var main = document.querySelector('.course-main');
    function setLoading(state){
        if (!main) return;
        main.setAttribute('aria-busy', state ? 'true' : 'false');
        if (state) {
            // small visual indicator
            var el = document.createElement('div');
            el.className = 'course-loading';
            el.textContent = 'Chargement...';
            el.style.opacity = '0.85';
            el.style.padding = '1rem';
            el.style.background = '#fff';
            el.style.border = '1px solid #eee';
            el.dataset.loader = '1';
            main.innerHTML = '';
            main.appendChild(el);
        }
    }

    // Render post object (content only)
    function renderPost(data){
        if (!main) return;
        var container = document.createElement('div');
        container.className = 'course-content';
        var c = document.createElement('div');
        c.innerHTML = data.content && data.content.rendered ? data.content.rendered : '';
        container.appendChild(c);
        main.innerHTML = '';
        main.appendChild(container);
    }

    // Try to fetch a post by ID, then page if not found
    async function fetchPostById(id){
        var base = window.location.origin;
        // try posts endpoint
        try{
            var res = await fetch(base + '/wp-json/wp/v2/posts/' + id, {credentials:'same-origin'});
            if (res.ok){
                return await res.json();
            }
        }catch(e){ /* continue to try pages */ }
        try{
            var res2 = await fetch(base + '/wp-json/wp/v2/pages/' + id, {credentials:'same-origin'});
            if (res2.ok) return await res2.json();
        }catch(e){ /* ignore */ }
        throw new Error('Post not found');
    }

    // Click handler for subtheme links
    document.addEventListener('click', function(e){
        var a = e.target.closest && e.target.closest('.subtheme-list a');
        if (!a) return;

        var courseId = a.getAttribute('data-course-id');
        var termLink = a.getAttribute('data-term-link');
        var courseTitle = a.getAttribute('data-course-title');

        // If link is a regular navigation to a term and no post id, allow default navigation
        if (!courseId && termLink) {
            // Let the browser navigate to the term archive
            return;
        }

        // Prevent default navigation for posts and for titles where we try to resolve via REST search
        e.preventDefault();
        setLoading(true);

        (async function(){
            try{
                var data;
                if (courseId) {
                    data = await fetchPostById(courseId);
                    renderPost(data);
                    // update URL and history
                    var url = new URL(window.location.href);
                    url.searchParams.set('course', courseId);
                    history.pushState({course:courseId}, data.title && data.title.rendered ? data.title.rendered : '', url.toString());
                } else if (courseTitle) {
                    // Try to search posts by slug/title using REST search
                    var search = encodeURIComponent(courseTitle);
                    var res = await fetch(window.location.origin + '/wp-json/wp/v2/search?search=' + search + '&per_page=1', {credentials:'same-origin'});
                    if (res.ok){
                        var hits = await res.json();
                        if (hits && hits.length){
                            var hit = hits[0];
                            // hit.type and hit.id tell us where to fetch
                            var postRes = await fetch(window.location.origin + '/wp-json/wp/v2/' + (hit.type === 'post' ? 'posts' : 'pages') + '/' + hit.id, {credentials:'same-origin'});
                            if (postRes.ok){
                                var obj = await postRes.json();
                                renderPost(obj);
                                var url = new URL(window.location.href);
                                url.searchParams.set('course', obj.id);
                                history.pushState({course:obj.id}, obj.title && obj.title.rendered ? obj.title.rendered : '', url.toString());
                                setLoading(false);
                                return;
                            }
                        }
                    }
                    // fallback: show placeholder message
                    main.innerHTML = '<p>' + (courseTitle ? 'Aucun contenu trouvé pour « ' + courseTitle + ' ».' : 'Aucun contenu trouvé.') + '</p>';
                }
            }catch(err){
                main.innerHTML = '<p>Erreur lors du chargement du cours.</p>';
                console.error(err);
            } finally{
                setLoading(false);
            }
        })();
    });

    // Handle back/forward navigation
    window.addEventListener('popstate', function(e){
        var state = e.state;
        if (state && state.course){
            // load that course id
            setLoading(true);
            fetchPostById(state.course).then(function(d){ renderPost(d); }).catch(function(){ document.querySelector('.course-main').innerHTML = '<p>Cours introuvable.</p>'; }).finally(function(){ setLoading(false); });
        } else {
            // no state: show placeholder
            document.querySelector('.course-main').innerHTML = '<p class="course-placeholder">selectionne un cours sur le coté pour le voir affiché ici.</p>';
        }
    });
})();
</script>
<?php get_footer(); ?>