<?php

require_once "config/db.php";

$page_title = "How It Works — SkillLance";

include "partials/header.php";

?>


<section class="how-hero page-hero">

    <div class="eyebrow">
        ✦ SIMPLE. PROFESSIONAL. POWERFUL.
    </div>

    <h1>
        How <span>SkillLance</span><br>
        works.
    </h1>

    <p>
        SkillLance makes it simple for clients to find talented
        freelancers and for freelancers to discover real project
        opportunities.
    </p>

</section>


<section class="how-steps">

    <div class="how-card">

        <div class="step-number">01</div>

        <div class="step-icon">✦</div>

        <h2>Choose your path</h2>

        <p>
            Create your SkillLance account as a client or freelancer.
            Clients can hire talent, while freelancers can showcase
            their skills and find work.
        </p>

    </div>


    <div class="how-card">

        <div class="step-number">02</div>

        <div class="step-icon">↗</div>

        <h2>Find an opportunity</h2>

        <p>
            Clients can post their requirements as jobs. Freelancers
            can explore available jobs and find projects that match
            their skills.
        </p>

    </div>


    <div class="how-card">

        <div class="step-number">03</div>

        <div class="step-icon">◇</div>

        <h2>Send a proposal</h2>

        <p>
            Freelancers can submit a bid with their proposed price
            and explain why they are the right person for the project.
        </p>

    </div>


    <div class="how-card">

        <div class="step-number">04</div>

        <div class="step-icon">✓</div>

        <h2>Choose the right freelancer</h2>

        <p>
            Clients can review incoming proposals and select the
            freelancer whose skills, proposal and budget best match
            their project.
        </p>

    </div>


    <div class="how-card">

        <div class="step-number">05</div>

        <div class="step-icon">⌁</div>

        <h2>Work together</h2>

        <p>
            Once a freelancer is selected, both sides can move
            forward with the project and work toward completing
            the agreed requirements.
        </p>

    </div>


    <div class="how-card">

        <div class="step-number">06</div>

        <div class="step-icon">★</div>

        <h2>Build your reputation</h2>

        <p>
            Complete projects successfully, gain experience and
            create more opportunities for future work on SkillLance.
        </p>

    </div>

</section>


<section class="role-section">

    <div class="role-card">

        <span class="eyebrow">
            FOR CLIENTS
        </span>

        <h2>
            Need someone<br>
            <span>talented?</span>
        </h2>

        <p>
            Turn your idea into a project. Post a job, receive
            proposals from freelancers and choose the right person
            for your work.
        </p>

        <a href="client/dashboard.php" class="btn">
            Post a Job →
        </a>

    </div>


    <div class="role-card">

        <span class="eyebrow">
            FOR FREELANCERS
        </span>

        <h2>
            Ready to turn<br>
            <span>skills into work?</span>
        </h2>

        <p>
            Explore available jobs, submit proposals and find
            projects where your skills can make a real difference.
        </p>

        <a href="explore.php?type=jobs" class="btn">
            Explore Jobs →
        </a>

    </div>

</section>


<section class="how-cta">

    <h2>
        Your next opportunity<br>
        <span>starts here.</span>
    </h2>

    <p>
        Whether you need talented people or want to turn your skills
        into meaningful work, SkillLance brings both sides together.
    </p>

    <a href="auth/register.php" class="btn">
        Join SkillLance →
    </a>

</section>


<?php include "partials/footer.php"; ?>