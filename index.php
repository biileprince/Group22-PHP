<?php

$members = [
    [
        'id' => 'PS/ITC/22/0120',
        'name' => 'Prince Biile Yennuyar',
        'picture' => 'images\flyerImage.png',
    ],
    [
        'id' => 'PS/ITC/22/0244',
        'name' => 'GOZO MAWUKO JUNIOR
',
        'picture' => 'images\123.jpg',
    ],
    [
        'id' => ' PS/ITC/22/0256',
        'name' => ' ARTHUR CHARITY ONIBIYO',
        'picture' => 'images\charity.jpg',
    ],
    [
        'id' => 'PS/ITC/22/0060',
        'name' => 'Collins Adomako',
        'picture' => 'images/collins.jpg',
    ],
    [
        'id' => 'PS/ITC/22/0100',
        'name' => 'Dibalani Michael Bakosaatana',
        'picture' => 'images\michael.jpg',
    ],
    [
        'id' => 'PS/ITC/22/0183',
        'name' => 'Japheth Kofi Acquah',
        'picture' => 'images/111.jpg',
    ],


    [
        'id' => 'PS/ITC/22/140',
        'name' => 'Victor E. Attah',
        'picture' => 'images/1234.jpg',
    ],

];
include("header.php");
echo "<br />";
?>



<!-- Main Content -->
<main class="content">
    <br><br>

    <!-- Members Profile Section -->
    <div class="members-container">


        <h1>Members Profile</h1>
        <div class="cards">

            <?php foreach ($members as $member): ?>

                <div class="card">
                    <img src="<?php echo $member['picture']; ?>" alt="<?php echo $member['name']; ?>" class="card-image">
                    <div class="card-body">
                        <h3 class="card-title"><?php echo $member['name']; ?></h3>
                        <p class="card-text">ID: <?php echo $member['id']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <section class="scrolling-text-container">
        <div class="scrolling-text">
            <span>🚀 Latest News: We just launched our new AI-powered platform! • Special offer: 20% off for first-time users • </span>
        </div>
    </section>

    <!-- image slider -->
    <div class="slider-container">
        <div class="slider">
            <div class="slide active">
                <img src="images/flyerImage.png" alt="Slide 1">
            </div>
            <div class="slide">
                <img src="images/charity.jpg" alt="Slide 2">
            </div>
            <div class="slide">
                <img src="images/collins.jpg" alt="Slide 3">
            </div>
            <div class="slide">
                <img src="images/123.jpg" alt="Slide 4">
            </div>
            <div class="slide">
                <img src="images/111.jpg" alt="Slide 5">
            </div>
            <div class="slide">
                <img src="images/michael.jpg" alt="Slide 5">
            </div>

            <!-- Navigation Arrows -->
            <button class="slider-btn prev" aria-label="Previous slide">&#10094;</button>
            <button class="slider-btn next" aria-label="Next slide">&#10095;</button>

            <!-- Dots Navigation -->
            <div class="dots-container"></div>
        </div>
    </div>

    <!-- pop ups -->

    <div class="popup-container">
        <h1 class="popup-heading">Javascript Popups </h1>
        <!-- Buttons trigger the built-in dialogs -->
        <button class="popup-btn" onclick="showAlert()">Show Alert</button>
        <button class="popup-btn" onclick="showConfirm()">Show Confirm</button>
        <button class="popup-btn" onclick="showPrompt()">Show Prompt</button>

        <!-- Result area for confirm and prompt responses -->
        <div class="popup-result" id="result"></div>
    </div>
</main>

<?php
include('footer.php') ?>