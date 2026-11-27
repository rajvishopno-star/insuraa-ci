<main>
    <style>
        /* ===== Blog Detail Page ===== */
        .blog-detail-banner {
            padding-top: 100px;
            padding-bottom: 100px;
        }

        .blog-breadcrumb {
            font-size: 14px;
            color: #8a8f98;
            text-align: center;
            margin-top: 14px;
        }

        .blog-breadcrumb a {
            color: #8a8f98;
            text-decoration: none;
        }

        .blog-breadcrumb a:hover {
            color: #21a366;
        }

        .blog-breadcrumb span {
            margin: 0 6px;
        }

        .blog-detail-area {
            padding-top: 40px;
            padding-bottom: 100px;
        }

        .blog-detail-thumb {
            position: relative;
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
            background: #f2f2f2;
            margin-bottom: 30px;
        }

        .blog-detail-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .blog-detail-thumb .blog-badge {

            position: absolute;
            top: 14px;
            left: 14px;
            background: #21a366;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            padding: 1px 9px;
            border-radius: 8px;

        }

        .blog-detail-thumb .blog-year {
            position: absolute;
            top: 18px;
            right: 18px;
            background: rgba(0, 0, 0, 0.55);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .blog-detail-title {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 16px;
        }

        .blog-detail-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            /* gap: 20px; */
            font-size: 14px;
            color: #8a8f98;
            padding-bottom: 20px;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
        }

        .blog-detail-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .blog-detail-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 34px;
            margin-bottom: 14px;
        }

        .blog-detail-content h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-top: 28px;
            margin-bottom: 12px;
        }

        .blog-detail-content p {
            font-size: 15px;
            line-height: 1.85;
            color: #444;
            margin-bottom: 18px;
        }

        .blog-detail-content ul {
            margin-bottom: 18px;
            padding-left: 20px;
        }

        .blog-detail-content ul li {
            font-size: 15px;
            line-height: 1.8;
            color: #444;
            margin-bottom: 8px;
        }

        .blog-detail-content blockquote {
            border-left: 4px solid #21a366;
            background: #f7fbf9;
            padding: 18px 22px;
            font-size: 15px;
            font-style: italic;
            color: #333;
            border-radius: 0 8px 8px 0;
            margin: 26px 0;
        }

        .blog-tags {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 34px;
            padding-top: 24px;
            border-top: 1px solid #eee;
        }

        .blog-tags span.label {
            font-weight: 600;
            color: #16181b;
            font-size: 14px;
            margin-right: 4px;
        }

        .blog-tags a {
            background: #f2f4f6;
            color: #444;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 20px;
            text-decoration: none;
        }

        .blog-tags a:hover {
            background: #21a366;
            color: #fff;
        }

        .blog-share {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
        }

        .blog-share span.label {
            font-weight: 600;
            color: #16181b;
            font-size: 14px;
            margin-right: 4px;
        }

        .blog-share a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f2f4f6;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .blog-share a:hover {
            background: #21a366;
            color: #fff;
        }

        .author-box {
            display: flex;
            gap: 18px;
            align-items: flex-start;
            background: #f9faf9;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 22px;
            margin-top: 36px;
        }

        .author-box img {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .author-box h5 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .author-box p {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            margin: 0;
        }

        /* Sidebar */
        .blog-sidebar-widget {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .blog-sidebar-widget h5 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .toc-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .toc-list li {
            margin-bottom: 10px;
        }

        .toc-list a {
            font-size: 14px;
            color: #444;
            text-decoration: none;
            display: block;
            padding-left: 12px;
            border-left: 2px solid #eee;
        }

        .toc-list a:hover {
            color: #21a366;
            border-left-color: #21a366;
        }

        .recent-post-item {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }

        .recent-post-item img {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .recent-post-item h6 {
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 4px;
        }

        .recent-post-item h6 a {
            color: #16181b;
            text-decoration: none;
        }

        .recent-post-item h6 a:hover {
            color: #21a366;
        }

        .recent-post-item span {
            font-size: 12px;
            color: #8a8f98;
        }

        .cta-widget {
            background: #16181b;
            color: #fff;
            text-align: center;
        }

        .cta-widget h5 {
            color: #fff;
            border-bottom-color: rgba(255, 255, 255, 0.15);
        }

        .cta-widget p {
            font-size: 13.5px;
            color: #cfd2d6;
            margin-bottom: 18px;
        }

        .cta-widget a.btn-cta {
            display: inline-block;
            background: #21a366;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 6px;
            text-decoration: none;
        }

        /* Related posts (reuses blog-item styling from blog listing page) */
        .related-posts-area {
            padding-top: 20px;
            padding-bottom: 100px;
            border-top: 1px solid #eee;
        }

        .blog-item {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }

        .blog-item:hover {
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            transform: translateY(-4px);
        }

        .blog-thumb {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #f2f2f2;
        }

        .blog-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .blog-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: #21a366;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            padding: 1px 9px;
            border-radius: 8px;
        }

        .blog-year {
            position: absolute;
            top: 14px;
            right: 14px;
            background: rgba(0, 0, 0, 0.55);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .blog-content {
            padding: 20px 20px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-title {
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .blog-title a {
            color: #16181b;
            text-decoration: none;
        }

        .blog-title a:hover {
            color: #21a366;
        }

        .blog-meta-sm {
            font-size: 13px;
            color: #8a8f98;
            margin-bottom: 14px;
        }

        .blog-readmore {
            font-size: 14px;
            font-weight: 600;
            color: #16181b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            width: fit-content;
        }

        .blog-readmore:hover {
            color: #21a366;
        }

        .blog-readmore i {
            transition: transform 0.2s ease;
        }

        .blog-readmore:hover i {
            transform: translateX(4px);
        }
    </style>

    <!-- Blog Detail Banner -->
    <section class="process-banner-area blog-detail-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 offset-lg-1">
                    <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s">
                        Blog Details
                    </h1>
                    <div class="blog-breadcrumb">
                        <a href="<?php echo base_url(); ?>">Home</a>
                        <span>/</span>
                        <a href="<?php echo base_url('blogs'); ?>">Blog</a>
                        <span>/</span>
                        <?php echo $blog['category']; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Detail Banner -->

    <!-- Blog Detail Content -->
    <section class="blog-detail-area">
        <div class="container">
            <div class="row">

                <!-- Main content -->
                <div class="col-lg-8">

                    <div class="blog-detail-thumb">
                        <span class="blog-badge">
                            <?php echo $blog['category']; ?>
                        </span>
                        <img src="<?php echo base_url($blog['image']); ?>"
                            alt="<?php echo htmlspecialchars($blog['title']); ?>" />
                    </div>

                    <div class="blog-detail-meta">
                        <span><i class="far fa-calendar-alt"></i>
                            <?php echo $blog['date']; ?>
                        </span>
                        <span><i class="far fa-user"></i>
                            <?php echo $blog['author']; ?>
                        </span>
                    </div>
                    <h2 class="banner-title  wow fadeInUp" data-wow-delay="0.1s">
                        <?php echo $blog['title']; ?>
                    </h2>

                    <div class="blog-detail-content">
                        <?php echo $blog['content']; ?>
                    </div>

                    <!-- Tags -->
                    <div class="blog-tags">
                        <span class="label">Tags:</span>
                        <a href="#">Insurance</a>
                        <a href="#">Client Advisory</a>
                        <a href="#">Agent Tips</a>
                        <a href="#">Insuraa</a>
                    </div>

                    <!-- Share -->
                    <div class="blog-share">
                        <span class="label">Share:</span>
                        <a href="#" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                        <!-- <a href="#" aria-label="Share on X"><i class="fab fa-x-twitter"></i></a> -->
                        <a href="#" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" aria-label="Share on Instagram"><i class="fab fa-instagram"></i></a>
                    </div>

                    <!-- Author box -->
                    <!-- <div class="author-box">
                        <img src="<?php echo base_url('assets/website/imgs/author.png'); ?>" alt="Insuraa Team" />
                        <div>
                            <h5>Insuraa Team</h5>
                            <p>The Insuraa editorial team writes practical, no-fluff guides for insurance agents and
                                financial professionals on running a smarter, more organised practice.</p>
                        </div>
                    </div> -->

                </div>
                <!-- Main content -->

                <!-- Sidebar -->
                <div class="col-lg-4 mt-30 mt-lg-0">

                    <!-- <div class="blog-sidebar-widget">
                        <h5>On This Page</h5>
                        <ul class="toc-list">
                            <li><a href="#understand-the-client">Start With the Client's Life Stage</a></li>
                            <li><a href="#assess-needs">Run a Proper Needs Assessment</a></li>
                            <li><a href="#compare-structures">Compare Term, Endowment & ULIP</a></li>
                            <li><a href="#use-tools">Use Insuraa to Stay Data-Driven</a></li>
                            <li><a href="#follow-up">Set the Follow-up Before You Leave</a></li>
                        </ul>
                    </div> -->

                    <div class="blog-sidebar-widget">
                        <h5>Recent Blogs</h5>

                        <?php foreach ($recent_blogs as $post): ?>
                            <div class="recent-post-item">
                                <img src="<?php echo base_url($post['image']); ?>" alt="recent post" />
                                <div>
                                    <h6><a href="<?php echo base_url('blog/' . $post['slug']); ?>">
                                            <?php echo $post['title']; ?>
                                        </a></h6>
                                    <span>
                                        <?php echo $post['date']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- <div class="blog-sidebar-widget cta-widget">
                            <h5>Try Insuraa Free</h5>
                            <p>Manage insurance, investment, loans and CRM in one dashboard.</p>
                            <a href="<?php echo base_url('signup'); ?>" class="btn-cta">Get Started</a>
                        </div> -->

                </div>
                <!-- Sidebar -->

            </div>
        </div>
    </section>
    <!-- Blog Detail Content -->

    <!-- Related Posts -->
    <section class="related-posts-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title-center">
                        <h2 class="mt-n3 mt-md-n4">Related Blogs</h2>
                    </div>
                </div>
            </div>
            <div class="row">

                <?php foreach ($related_blogs as $post): ?>
                    <div class="col-md-6 col-lg-4 mb-30">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <span class="blog-badge">
                                    <?php echo $post['category']; ?>
                                </span>
                                <img src="<?php echo base_url($post['image']); ?>"
                                    alt="<?php echo htmlspecialchars($post['title']); ?>" />
                            </div>
                            <div class="blog-content">
                                <h4 class="blog-title"><a href="<?php echo base_url('blog/' . $post['slug']); ?>">
                                        <?php echo $post['title']; ?>
                                    </a></h4>
                                <div class="blog-meta-sm">
                                    <?php echo $post['date']; ?>
                                </div>
                                <a href="<?php echo base_url('blog/' . $post['slug']); ?>" class="blog-readmore">Read More
                                    <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
    <!-- Related Posts -->

</main>