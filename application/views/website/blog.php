<main>
    <style>
        /* ===== Blog Page ===== */
        .blog-banner-area {
            padding-top: 100px;
            padding-bottom: 100px;
        }

        .blog-area {
            padding-top: 40px;
            padding-bottom: 100px;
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
            letter-spacing: 0.05em;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .blog-content {
            padding: 22px 22px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-title {
            font-size: 1.15rem;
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

        .blog-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 13px;
            color: #8a8f98;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #eee;
        }

        .blog-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .blog-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 18px;
            flex: 1;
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

    <!-- Blog Banner -->
    <section class="process-banner-area blog-banner-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s">Latest Blogs</h1>
                    <p class="text-center font-small mt-3">Insights on insurance, investment and CRM to help you
                        run your business smarter.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Banner -->

    <!-- Blog Listing -->
    <section class="blog-area">
        <div class="container">
            <div class="row">

                <?php foreach ($blogs as $blog): ?>
                    <div class="col-md-6 col-lg-4 mb-30">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <span class="blog-badge"><?php echo $blog['category']; ?></span>
                                <img src="<?php echo base_url($blog['image']); ?>"
                                    alt="<?php echo htmlspecialchars($blog['title']); ?>" />
                            </div>
                            <div class="blog-content">
                                <h4 class="blog-title"><a
                                        href="<?php echo base_url('blog/' . $blog['slug']); ?>"><?php echo $blog['title']; ?></a>
                                </h4>
                                <div class="blog-meta">
                                    <span><i class="far fa-calendar-alt"></i> <?php echo $blog['date']; ?></span>
                                    <span><i class="far fa-user"></i> <?php echo $blog['author']; ?></span>
                                </div>
                                <p class="blog-desc"><?php echo $blog['excerpt']; ?></p>
                                <a href="<?php echo base_url('blog/' . $blog['slug']); ?>" class="blog-readmore">Read More
                                    <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

          
        </div>
    </section>
    <!-- Blog Listing -->

</main>