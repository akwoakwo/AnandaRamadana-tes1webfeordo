<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slicing Test</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/js/app.js', 'resources/scss/main.scss'])

</head>
<body>
    <div class="background-blur">
        <div class="blur-circle circle1"></div>
        <div class="blur-circle circle2"></div>
        <div class="blur-circle circle3"></div>
        <div class="blur-circle circle4"></div>
        <div class="blur-circle circle5"></div>
        <div class="blur-circle circle6"></div>
    </div>

    @yield('content')
</body>

<!-- Navbar -->
<script>
    window.addEventListener("scroll", function() {
        const navbar = document.getElementById("navbar");
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const supportWrapper = document.querySelector(".support__wrapper");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    supportWrapper.classList.add("visible");
                }
            });
        }, { threshold: 0.3 });
        observer.observe(supportWrapper);
    });
</script>

<!-- Card Features -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const featuresSection = document.querySelector(".features__wrapper");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    featuresSection.classList.add("visible");
                }
            });
        }, { threshold: 0.3 });
        observer.observe(featuresSection);
    });
</script>

<!-- Benefit -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const benefitWrapper = document.querySelector(".benefit__wrapper");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    benefitWrapper.classList.add("visible");
                }
            })
        }, { threshold: 0.3 });
        observer.observe(benefitWrapper)
    });
</script>

<!-- Plan -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const planWrapper = document.querySelector(".plan__wrapper");
        const planCards = document.querySelectorAll(".plan__card");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    planWrapper.classList.add("visible");
                }
            })
        }, { threshold: 0.3 });
        observer.observe(planWrapper)

        planCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add("visible");
            }, 400 + index * 150);
        });
    });
</script>


</html>
