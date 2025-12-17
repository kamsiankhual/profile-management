<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex items-center justify-center px-5">
    <div class="md:w-1/3 w-full bg-gray-500 rounded-xl flex flex-col space-y-16 overflow-hidden shadow-[5px_10px_3px_rgba(0,0,0,0.3)] relative">
        
        <a href="<?php echo ROOTURL; ?>/tutorials/index" class="text-sm font-semibold absolute left-10 top-16"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>

        <h1 class="font-bold text-xl text-center">Update Profile</h1>

        <!-- form -->
        <div class="w-full border bg-white rounded-[100px_0px_0px_0px] px-10 py-10">
            <form action="<?php echo ROOTURL;?>/users/edit/<?php echo $_SESSION['user_email']; ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3 flex flex-col">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-orange-500 px-2 py-2 text-sm transition-colors" placeholder="Enter your name" value="<?php echo $datas['name']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['nameerr']; ?></span>
                </div>


                <div class="mb-3 flex flex-col">
                    <label for="oldpassword">Old Password</label>
                    <input type="password" name="oldpassword" id="oldpassword" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-orange-500 px-2 py-2 text-sm transition-colors" placeholder="Enter your Old password" value="<?php echo $datas['oldpassword']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['oldpassworderr']; ?></span>
                </div>

                <div class="mb-3 flex flex-col">
                    <label for="newpassword">New Password</label>
                    <input type="password" name="newpassword" id="newpassword" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-orange-500 px-2 py-2 text-sm transition-colors" placeholder="Enter your New password" value="<?php echo $datas['newpassword']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['newpassworderr']; ?></span>
                </div>

                <div class="mb-3 flex flex-col">
                    <label for="cfmpassword">Confirm Password</label>
                    <input type="password" name="cfmpassword" id="cfmpassword" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-orange-500 px-2 py-2 text-sm transition-colors" placeholder="Confirm your password" value="<?php echo $datas['cfmpassword']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['cfmpassworderr']; ?></span>
                </div>

                <!-- profile -->
                <div class="mb-6 flex items-center justify-between space-x-2">
                    <img src="<?php echo ROOTURL."/public/assets/img/".$datas['profile']; ?>" class="w-12 h-12 object-cover" alt="profile">
                    <input type="file" name="profile" id="profile" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-orange-500 px-2 py-2 text-sm transition-colors" value="<?php echo $datas['profile']; ?>">
                </div>                    

                <div class="w-full flex flex-col items-center space-y-1">
                    <button type="submit" name="submit" class="w-full bg-orange-500 text-white font-semibold text-normal py-2 hover:bg-orange-600 transition-all duration-300">Update</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!-- 

CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'viewer',
    profile VARCHAR(255),
    created_at TIMESTAMP DEFAULT now(),
    updated_at TIMESTAMP DEFAULT now() ON UPDATE now()
);

DESC users;

-->