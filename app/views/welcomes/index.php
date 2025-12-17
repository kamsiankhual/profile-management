<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Navbar</title>
    <!-- Fontapi -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&family=Source+Sans+3:ital,wght@0,200..900;1,200..900&family=Stack+Sans+Headline:wght@200..700&display=swap" rel="stylesheet">
    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme:{
                extend:{
                    fontFamily:{
                        'roboto' : "Roboto"
                    },
                }
            }
        }
    </script>
</head>
<body class="font-roboto">
    
    <!-- Start Header Section -->
    <header id="header" class="w-full">
        <!-- Nav Section -->
        <nav class="w-full h-14 bg-gray-200 text-black flex items-center justify-between px-5 fixed z-50">
            <!-- Logo and title -->
            <a href="#" class="text-lg font-bold flex items-center space-x-2">
                <img src="<?php echo ROOTURL; ?>/public/assets/img/logo.png" alt="logo" class="w-12 h-12 rounded-full">
                <span>Script<span class="text-orange-500">Hub</span></span>
            </a>

            <!-- Navitem -->
            <div class="flex">
                <ul class="flex items-center space-x-7">
                    <li class="relative font-semibold  before:absolute before:content-[''] before:bg-orange-500 before:h-[2px] before:w-full before:bottom-0 before:left-0 before:scale-x-0 before:origin-right hover:before:origin-left hover:before:scale-x-100 before:transition-transform before:duration-300 before:ease-in-out navitems"><a href="<?php echo ROOTURL; ?>/users/login">Login</a></li>
                    <li class="relative font-semibold before:absolute before:content-[''] before:bg-orange-500 before:h-[2px] before:w-full before:bottom-0 before:left-0 before:scale-x-0 before:origin-right hover:before:origin-left hover:before:scale-x-100 before:transition-transform before:duration-300 before:ease-in-out navitems"><a href="<?php echo ROOTURL; ?>/users/register">Register</a></li>
                </ul>
            </div>

        </nav>

    </header>

    <!-- Start Body -->
    <section class="w-full h-screen flex flex-col space-y-10 items-center justify-center md:px-20 px-5">

        <h1 class="font-bold md:text-4xl text-2xl">Welcom to Script<span class="text-orange-500">Hub</span></h1>

        <p class="text-center md:text-base text-sm">"Welcome to ScriptHub, your comprehensive destination for mastering web development through practical, real-world examples. Whether you are a beginner looking to understand the basics or an experienced developer seeking efficient code snippets, this library is designed for you. Explore a curated collection of tutorials, deeply analyze the source code, and track the community's top-rated resources. Let's turn complex logic into clean, usable code—together."</p>

        <button class="bg-orange-500 text-white px-5 py-3 font-semibold group active:scale-90 transition-transform duration-300 ease-in-out">
            <a href="<?php echo ROOTURL; ?>/users/login">Explore Tutorials</a>
            <span class="relative">
                <i class="fa-solid fa-arrow-trend-up group-hover:opacity-0 transition-opacity duration-300"></i>
                <i class="fa-solid fa-arrow-up absolute left-0 top-[50%] translate-y-[-50%] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
            </span>
        </button>
    </section>
    <!-- End body -->

    
</body>
</html>
