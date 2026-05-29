<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    
    session_start();

    $db = getDatabaseConnection();    
    $user;    
    $profilePicture = "";
    $userRole = "";
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $user = getUserById($db, $userId);
        $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : "./images/profilePlaceholder.png";
        $userRole = $user["role"] ?? "";
    }

    $popupInfo = '';
    if (isset($_SESSION['updatePlanError'])) {
        $popupInfo = $_SESSION['updatePlanError'];
        unset($_SESSION['updatePlanError']);
    }
    if (isset($_SESSION['updatePlanSuccess'])) {
        $popupInfo = $_SESSION['updatePlanSuccess'];
        unset($_SESSION['updatePlanSuccess']);
    }
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/components.css">
    <link rel="stylesheet" href="./css/pages/homepage.css">
    <link rel="stylesheet" href="./css/responsive.css">

    <script src="./js/components.js" defer></script>

    <title>Calibre Gymnasium</title>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const popUp = document.getElementById("plan-pop-up");
        
        const planForms = document.querySelectorAll("#pricing form");

        planForms.forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                const formData = new FormData(this);

                fetch(this.action, {
                    method: this.method,
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Network error occurred");
                    }
                    return response.json(); 
                })
                .then(data => {
                    console.log(data);
                    if (data.status === 'redirect'){
                        window.location.href = './logIn.php';
                        return;
                    }
                    const popupText = document.querySelector("#plan-pop-up p");
                    popupText.textContent = data.message; 
                    popUp.showModal();
                })
                .catch(error => {
                    console.error("Error:", error);
                });
            });
        });

        popUp.addEventListener('click', () => {
            popUp.close();
        });
    });
    </script>
</head>

<body>
    <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

    <main id="homepage-main">

        <section id="intro">
            
            <section id="intro-text">
                <h1 id="slogan">
                    A gymnasium you can <span id="trust">Trust</span>
                </h1>

                <p id="intro-desc">
                    Welcome to the world's greatest gym, home to the best equipment and training environment.
                </p>
            </section>
            
            <section id="expo-image-frame">
                <img id="expo-image" src="./images/MainPhoto.png" alt="Calibre Gymnasium Logo">
            </section>

        </section>

        <section id="show-statistics" class="unessential">
            <h2>Proof of Merit</h2>
            <section id="stats">
                <article class="stat">
                    <span class="stat-value">5.0</span>
                    <span class="stat-text">
                    Rating</span>
                </article>
                <article class="stat">
                    <span class="stat-value"> 100,000+</span>
                    <span class="stat-text">Subscribers</span>
                </article>
                <article class="stat">
                    <span class="stat-value"> 500+</span>
                    <span class="stat-text">Locations</span>
                </article>
            </section>
        </section>

        <article class="quote mid-topic ">
            <h2>It's About Power</h2>
        </article>
        
        <section id="about-us" class="topic">
            <div class="content">
                <h2 class="section-title">Check out our gyms</h2>
                <p id="desc">We have all equipment you might need</p>
                <c-button1 textvalue="About Us" onclick="window.location.href='trainersList.php';"/>
            </div>
            
            <img src="./images/gymPhoto.png" alt="Gym Interior">
        </section>

        <article class="quote mid-topic unessential">
            <h2>Discipline is the Best Teacher</h2>
        </article>

        <section id="join-classes" class="topic">
            <div class="content">
                <h2 class="section-title">Join Classes</h2>
                <p id="desc">Get together with like-minded people</p>
                <c-button1 textvalue="Classes" onclick="window.location.href='groupLessons.php';"/>
            </div>
            <img src="./images/gymPhoto.png" alt="Group of people on treadmills">
        </section>

        <article class="quote mid-topic unessential">
            <h2>Rome wasn't Built in a Day</h2>
        </article>

        <section id="train" class="topic">
            <div class="content">
                <h2 class="section-title">Start Training</h2>
                <p id="desc">Ready to pump some iron?</p>
                <c-button1 textvalue="Train" onclick="window.location.href='equipmentList_pov.php';"></c-button1>
                
            </div>
            <img src="./images/gymPhoto.png" alt="Exercise machines section">
            
        </section>

        <article class="quote  mid-topic unessential">
            <h2>Fight Today, Win Tomorrow</h2>
        </article>

        <section id="plans" class="<?= ($userRole === 'admin' || $userRole === 'trainer') ? 'hidden-elements' : '' ?>">
            <h3>Choose your Plan</h3>
            
            <div id="pricing">
                <article id="silver" class="price-card">
                    <h4 class="pricing-title">Silver</h4>
                    <ul>
                        <li>Access to facility</li>
                        <li>1 free class per week</li>
                        <li>1 equipment resevation at a time</li>
                    </ul>
                    <form id="coisa" method="POST" action="./php/update_plan_action.php">
                        <input type="hidden" name="plan" value="1">
                        <button id="plan1" type="submit" class="button1">XX/mo</button>
                    </form>
                </article>
                <article id="gold" class="price-card">
                    <h4 class="pricing-title">Gold</h4>
                    <ul>
                        <li>Access to facility</li>
                        <li>3 free classes per week</li>
                        <li>5 equipment resevations at a time</li>
                    </ul>
                    <form method="POST" action="./php/update_plan_action.php">
                        <input type="hidden" name="plan" value="2">
                        <button id="plan2" type="submit" class="button1">XX/mo</button>
                    </form>
                </article>
                <article id="platinum" class="price-card featured">
                    <h4 class="pricing-title">Platinum</h4>
                    <ul>
                        <li>Access to facility</li>
                        <li>Unlimited free classes per week</li>
                        <li>Unlimited equipment resevations at a time</li>
                    </ul>
                    <form method="POST" action="./php/update_plan_action.php">
                        <input type="hidden" name="plan" value="3">
                        <button id="plan3" type="submit" class="button1">XX/mo</button>
                    </form>
                </article>
                <dialog class="" id="plan-pop-up">
                    <p><?= htmlspecialchars($popupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                </dialog>
            </div>
        </section>
        
    </main>

    <c-footer> </c-footer>
</body>
</html>