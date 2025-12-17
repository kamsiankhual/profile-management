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

            <!-- Search -->
            <form action="" method="" class="w-96 md:flex hidden items-center relative">

                <input type="text" name="search" id="search" placeholder="Search" class="w-full text-sm px-4 py-2 rounded-full placeholder-gray-500 bg-white border border-gray-300 shadow focus:outline-none">

                <div class="flex items-center space-x-1 absolute right-2">
                    <button type="reset" name="reset" class="hover:text-black text-gray-500 transition-color duration-300"><i class="fas fa-sync"></i></button>
                    <button type="submit" name="submit" class="hover:text-black text-gray-500 transition-color duration-300"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <!-- Profile -->
            <div class="relative ml-3 md:block hidden">
    
                <button onclick="toggleUserMenu()" class="flex rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800">
                    <img class="h-8 w-8 rounded-full object-cover" src="<?php echo ROOTURL."/public/assets/img/".$datas['user']['profile']; ?>" alt="profile">
                </button>

                <div id="user-menu-dropdown" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 hidden">
                    
                    <div class="px-4 py-2 text-sm text-gray-500 border-b border-gray-100">
                        <i class="far fa-user mr-2"></i>  Hi, <?php echo $datas['user']['name']; ?>
                    </div>

                    <a href="<?php echo ROOTURL; ?>/users/edit/<?php echo $_SESSION['user_email']; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-pencil-alt mr-2 text-gray-400"></i> Edit Profile
                    </a>
                    
                    <a href="" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-heart mr-2 text-red-500"></i> My Likes
                    </a>

                    <div class="border-t border-gray-100 my-1"></div>

                    <a href="<?php echo ROOTURL; ?>/users/logout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-sign-out-alt mr-2 text-gray-400"></i> Logout
                    </a>

                </div>

            </div>


            
            <!-- Humburger menu -->
            <a href="#" class="text-xl md:hidden burgermenu"><i class="fas fa-bars"></i></a>
        </nav>

        <!-- small screen navbar -->
        <nav class="w-72 h-screen fixed left-0 top-0 z-40 pt-10 bg-gray-100 md:translate-x-[-100%] translate-x-[-100%] transition-transform duration-300 ease-in-out smallnavitems">

            <!-- Navitems -->
            <div class="w-full mt-10 flex flex-col space-y-5">

                <!-- profile -->
                <div class="flex flex-col items-center">
                    <img class="h-20 w-20 rounded-full object-cover" src="<?php echo ROOTURL."/public/assets/img/".$datas['user']['profile']; ?>" alt="profile">
                    <span class="font-semibold text-gray-500">Hi, <?php echo $datas['user']['name']; ?></span>
                </div>
                
                <!-- Search -->
                <form action="" method="" class="flex items-center relative mt-10 mx-5">
                    <input type="text" name="search" id="search" placeholder="Search" class="w-full text-sm px-4 py-2 rounded-full placeholder-gray-500 bg-white border border-gray-300 shadow focus:outline-none">

                    <div class="flex items-center space-x-1 absolute right-2">
                        <button type="reset" name="reset" class="hover:text-black text-gray-500 transition-color duration-300"><i class="fas fa-sync"></i></button>
                        <button type="submit" name="submit" class="hover:text-black text-gray-500 transition-color duration-300"><i class="fas fa-search"></i></button>
                    </div>
                </form>

                <!-- Profile -->
                <div class="mx-5 md:hidden block">

                    <a href="<?php echo ROOTURL; ?>/users/edit/<?php echo $_SESSION['user_email']; ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-pencil-alt mr-2 text-gray-400"></i> Edit Profile
                    </a>
                        
                    <a href="" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-heart mr-2 text-red-500"></i> My Likes
                    </a>

                    <div class="border-t border-gray-100 my-1"></div>

                    <a href="<?php echo ROOTURL; ?>/users/logout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-sign-out-alt mr-2 text-gray-400"></i> Logout
                    </a>

                </div>

            </div>
        </nav>
    </header>

    <?php flash($sessionname="update_error") ?>
    <?php flash($sessionname="update_success") ?>

    

    <script>
        
        //burgermenu 
        const menu = document.querySelector('.burgermenu');
        const smnavitems = document.querySelector('.smallnavitems');
        menu.addEventListener('click',()=>{
            //console.log('hi');
            menu.querySelector('i').classList.toggle('fa-bars');
            menu.querySelector('i').classList.toggle('fa-x');

            smnavitems.classList.toggle('translate-x-0');
        });

        //listen window size, and reset the menu
        window.addEventListener('resize',()=>{
            //console.log('hi');
            const mdsize = 768;
            //console.log(window.innerWidth)

            if(window.innerWidth > mdsize){
                menu.querySelector('i').classList.add('fa-bars');
                menu.querySelector('i').classList.remove('fa-x');

                smnavitems.classList.add('translate-x-[-100%]');
                smnavitems.classList.remove('translate-x-0');
            }
        });

        //close when clicking outside the smallnavitems
        document.addEventListener('click', (e) => {
            const isMenuOpen = smnavitems.classList.contains('translate-x-0');

            if (isMenuOpen){
                const clickedInsideNav = e.target.closest('.smallnavitems');
                const clickedInsideButton = e.target.closest('.burgermenu');

                if (!clickedInsideNav && !clickedInsideButton) {
                    menu.querySelector('i').classList.add('fa-bars');
                    menu.querySelector('i').classList.remove('fa-x');
                    smnavitems.classList.remove('translate-x-0');
                }
            }
        });


        //-----------------------------------------------------------------------------------

        function toggleUserMenu() {
            const menu = document.getElementById('user-menu-dropdown');
            menu.classList.toggle('hidden');
        }

        // Optional: Close menu when clicking outside
        window.onclick = function(event) {
            if (!event.target.closest('.relative')) {
                document.getElementById('user-menu-dropdown').classList.add('hidden');
            }
        }
        
    </script>
</body>
</html>