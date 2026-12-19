<?php

require_once "config/db.php";

$page_title = "Explore — SkillLance";

$q = trim($_GET['q'] ?? '');
$cat = trim($_GET['category'] ?? '');
$type = trim($_GET['type'] ?? 'all');

$categories = [
    'Web Development',
    'Graphic Design',
    'Video Editing',
    'Writing',
    'Digital Marketing',
    'Data & AI',
    'Business'
];

include "partials/header.php";

?>

<section class="page-hero">

    <span class="eyebrow">DISCOVER TALENT</span>

    <h1>
        Find opportunities that move
        <br>
        <span>your ideas forward.</span>
    </h1>

    <p>
        Explore freelance services and exciting job opportunities.
    </p>

</section>


<!-- SEARCH -->

<form class="searchbar" method="get">

    <input
        type="text"
        name="q"
        value="<?= e($q) ?>"
        placeholder="Search jobs, services, skills or creators..."
    >

    <select name="category">

        <option value="">
            All categories
        </option>

        <?php foreach ($categories as $c): ?>

            <option
                value="<?= e($c) ?>"
                <?= $cat === $c ? 'selected' : '' ?>
            >
                <?= e($c) ?>
            </option>

        <?php endforeach; ?>

    </select>


    <select name="type">

        <option value="all" <?= $type === 'all' ? 'selected' : '' ?>>
            Everything
        </option>

        <option value="services" <?= $type === 'services' ? 'selected' : '' ?>>
            Services
        </option>

        <option value="jobs" <?= $type === 'jobs' ? 'selected' : '' ?>>
            Jobs
        </option>

    </select>


    <button class="btn">
        Search
    </button>

</form>


<!-- CATEGORY BUTTONS -->

<div class="category-row">

    <a
        class="chip <?= $cat === '' ? 'active' : '' ?>"
        href="?type=<?= urlencode($type) ?>"
    >
        All
    </a>

    <?php foreach ($categories as $c): ?>

        <a
            class="chip <?= $cat === $c ? 'active' : '' ?>"
            href="?category=<?= urlencode($c) ?>&type=<?= urlencode($type) ?>"
        >
            <?= e($c) ?>
        </a>

    <?php endforeach; ?>

</div>


<?php if ($type === 'all' || $type === 'jobs'): ?>


    <!-- ================= JOBS ================= -->

    <div class="section-heading">

        <div>
            <span class="eyebrow">JOB OPPORTUNITIES</span>

            <h2>
                Latest Jobs
            </h2>

            <p>
                Find projects posted by clients and send your best proposal.
            </p>
        </div>

    </div>


    <?php

    $sql = "
        SELECT
            jobs.*,
            users.name AS client_name
        FROM jobs
        JOIN users
            ON users.id = jobs.client_id
        WHERE 1=1
    ";

    $params = [];
    $types = "";

    if ($q !== '') {

        $sql .= "
            AND (
                jobs.title LIKE ?
                OR jobs.description LIKE ?
                OR jobs.category LIKE ?
                OR users.name LIKE ?
            )
        ";

        $like = "%$q%";

        $params = [
            $like,
            $like,
            $like,
            $like
        ];

        $types = "ssss";
    }


    if ($cat !== '') {

        $sql .= " AND jobs.category = ?";

        $params[] = $cat;

        $types .= "s";
    }


    $sql .= "
        ORDER BY jobs.created_at DESC
    ";


    $stmt = $conn->prepare($sql);


    if ($params) {

        $stmt->bind_param(
            $types,
            ...$params
        );

    }


    $stmt->execute();

    $jobs = $stmt->get_result();

    ?>


    <div class="service-grid">

        <?php while ($job = $jobs->fetch_assoc()): ?>

            <article class="service-card">

                <div class="service-cover">

                    <span class="category-tag">
                        <?= e($job['category']) ?>
                    </span>

                    <div class="cover-symbol">
                        <?= strtoupper(
                            substr($job['category'], 0, 1)
                        ) ?>
                    </div>

                </div>


                <div class="service-body">


                    <div class="seller-line">

                        <span class="avatar">
                            <?= strtoupper(
                                substr($job['client_name'], 0, 1)
                            ) ?>
                        </span>


                        <span>

                            <b>
                                <?= e($job['client_name']) ?>
                            </b>

                            <small>
                                Client
                            </small>

                        </span>

                    </div>


                    <h3>
                        <?= e($job['title']) ?>
                    </h3>


                    <p>
                        <?= e(
                            mb_strimwidth(
                                $job['description'],
                                0,
                                150,
                                '...'
                            )
                        ) ?>
                    </p>


                    <div class="service-bottom">

                        <span>

                            Budget

                            <b>
                                ₹<?= number_format(
                                    $job['budget'],
                                    2
                                ) ?>
                            </b>

                        </span>


                        <a
                            href="client/job.php?id=<?= $job['id'] ?>"
                        >
                            View Job →
                        </a>

                    </div>


                </div>

            </article>

        <?php endwhile; ?>

    </div>


    <?php if ($jobs->num_rows === 0): ?>

        <div class="empty">

            <h3>
                No jobs found
            </h3>

            <p>
                Try another search or category.
            </p>

        </div>

    <?php endif; ?>


<?php endif; ?>


<?php if ($type === 'all' || $type === 'services'): ?>


    <!-- ================= SERVICES ================= -->

    <div class="section-heading">

        <div>
            <span class="eyebrow">FREELANCE SERVICES</span>

            <h2>
                Featured Services
            </h2>

            <p>
                Hire talented freelancers for your next project.
            </p>
        </div>

    </div>


    <?php

    $sql = "
        SELECT
            s.*,
            u.name,
            u.skills
        FROM services s
        JOIN users u
            ON u.id = s.user_id
        WHERE s.status = 'approved'
    ";

    $params = [];
    $types = "";


    if ($q !== '') {

        $sql .= "
            AND (
                s.title LIKE ?
                OR s.description LIKE ?
                OR s.category LIKE ?
                OR u.name LIKE ?
            )
        ";

        $like = "%$q%";

        $params = [
            $like,
            $like,
            $like,
            $like
        ];

        $types = "ssss";
    }


    if ($cat !== '') {

        $sql .= " AND s.category = ?";

        $params[] = $cat;

        $types .= "s";
    }


    $sql .= "
        ORDER BY s.created_at DESC
    ";


    $stmt = $conn->prepare($sql);


    if ($params) {

        $stmt->bind_param(
            $types,
            ...$params
        );

    }


    $stmt->execute();

    $services = $stmt->get_result();

    ?>


    <div class="service-grid">

        <?php while ($s = $services->fetch_assoc()): ?>

            <article class="service-card">

                <div class="service-cover">

                    <span class="category-tag">
                        <?= e($s['category']) ?>
                    </span>


                    <div class="cover-symbol">
                        <?= strtoupper(
                            substr($s['category'], 0, 1)
                        ) ?>
                    </div>

                </div>


                <div class="service-body">


                    <div class="seller-line">

                        <span class="avatar">
                            <?= strtoupper(
                                substr($s['name'], 0, 1)
                            ) ?>
                        </span>


                        <span>

                            <b>
                                <?= e($s['name']) ?>
                            </b>


                            <small>
                                <?= e(
                                    $s['skills']
                                    ?: 'Independent creator'
                                ) ?>
                            </small>

                        </span>

                    </div>


                    <h3>
                        <?= e($s['title']) ?>
                    </h3>


                    <p>
                        <?= e(
                            mb_strimwidth(
                                $s['description'],
                                0,
                                115,
                                '...'
                            )
                        ) ?>
                    </p>


                    <div class="service-bottom">

                        <span>

                            From

                            <b>
                                ₹<?= number_format(
                                    $s['price'],
                                    2
                                ) ?>
                            </b>

                        </span>


                        <a
                            href="service.php?id=<?= $s['id'] ?>"
                        >
                            View →
                        </a>

                    </div>


                </div>

            </article>

        <?php endwhile; ?>

    </div>


    <?php if ($services->num_rows === 0): ?>

        <div class="empty">

            <h3>
                No services found
            </h3>

            <p>
                Try another search or category.
            </p>

        </div>

    <?php endif; ?>


<?php endif; ?>


<?php include "partials/footer.php"; ?>