<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.css')); ?>">
    <style>
        body {
            font-family: 'Kinoble';
        }

        @font-face {
            font-family: 'Kinoble';
            src: url("<?php echo e(asset('/fonts/kinoble/Kinoble-Medium.ttf')); ?>") format('truetype'), url("<?php echo e(asset('/fonts/kinoble/Kinoble-MediumItalic.ttf')); ?>") format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            z-index: -1;
        }

        main {
            flex-grow: 1;
        }

        .custom-toggler.navbar-toggler {
            border-color: #64A4D6;
        }

        .custom-toggler .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg' %3E%3Cpath stroke='rgba(100, 164, 214, 1)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 8h24M4 16h24M4 24h24' /%3E%3C/svg%3E");
        }

        input[type="search"]::-webkit-input-placeholder {
            color: #1AA7EC;
        }

        input[type="search"]::-moz-placeholder {
            color: #1AA7EC;
        }

        .area {
            background: -webkit-linear-gradient(top, #8f94fb 60%, #d6cffc);
            width: 100%;
            height: 100vh;
            min-height: 100vh;
            height: auto;
            z-index: 1;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
        }

        .circles {
            position: absolute;
            z-index: 0;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .circles li {
            position: absolute;
            display: block;
            list-style: none;
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.2);
            animation: animate 25s linear infinite;
            bottom: -150px;

        }

        .circles li:nth-child(1) {
            left: 25%;
            width: 70px;
            height: 7%;
            animation-delay: 0s;
        }


        .circles li:nth-child(2) {
            left: 10%;
            width: 20px;
            height: 20px;
            animation-delay: 2s;
            animation-duration: 12s;
        }

        .circles li:nth-child(3) {
            left: 70%;
            width: 20px;
            height: 20px;
            animation-delay: 4s;
        }

        .circles li:nth-child(4) {
            left: 40%;
            width: 60px;
            height: 60px;
            animation-delay: 0s;
            animation-duration: 18s;
        }

        .circles li:nth-child(5) {
            left: 65%;
            width: 20px;
            height: 20px;
            animation-delay: 0s;
        }

        .circles li:nth-child(6) {
            left: 75%;
            width: 90px;
            height: 90px;
            animation-delay: 3s;
        }

        .circles li:nth-child(7) {
            left: 35%;
            width: 100px;
            height: 100px;
            animation-delay: 7s;
        }

        .circles li:nth-child(8) {
            left: 50%;
            width: 25px;
            height: 25px;
            animation-delay: 15s;
            animation-duration: 45s;
        }

        .circles li:nth-child(9) {
            left: 20%;
            width: 15px;
            height: 15px;
            animation-delay: 2s;
            animation-duration: 35s;
        }

        .circles li:nth-child(10) {
            left: 85%;
            width: 100px;
            height: 100px;
            animation-delay: 0s;
            animation-duration: 11s;
        }

        @keyframes animate {

            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
                border-radius: 0;
            }

            100% {
                transform: translateY(-1000px) rotate(720deg);
                opacity: 0;
                border-radius: 50%;
            }

        }

        .btn {
            text-decoration: none;
            border: 1px solid rgb(146, 148, 248);
            position: relative;
            overflow: hidden;
        }

        tbody .btn {
            border: none;
        }

        .btn:hover {
            box-shadow: 1px 1px 25px 10px rgba(146, 148, 248, 0.4);
        }

        .btn:before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg,
                    transparent,
                    rgba(146, 148, 248, 0.4),
                    transparent);
            transition: all 650ms;
        }

        .btn:hover:before {
            left: 100%;
        }

        .modal-backdrop {
            --bs-backdrop-zindex: 0;
        }
    </style>
</head>

<body style="background: linear-gradient(to top, #DAF1FE, white 20%)">

    <div class="area">
        <div class="wrapper">
            <header class="border-bottom border-secondary p-3" style="background:#6967da; z-index: 1;">
                <nav class="navbar navbar-dark navbar-expand-md">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="<?php echo e(route('main')); ?>" style="color: #eaf0f1">
                            <img src="<?php echo e(asset('logo.png')); ?>" alt="" width="45" height="50"
                                class="d-inline-block align-center-top">
                            Q&A Hub
                        </a>
                        <button class="navbar-toggler custom-toggler" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <div class="navbar-nav">
                                <?php if(auth()->guard()->guest()): ?>
                                    <a class="nav-link" style="font-size: 20px" href="<?php echo e(route('login')); ?>">Вход</a>
                                    <a class="nav-link" style="font-size: 20px" href="<?php echo e(route('reg')); ?>">Регистрация</a>
                                <?php endif; ?>
                                <?php if(auth()->guard()->check()): ?>
                                    <a class="nav-link" style="font-size: 20px" href="<?php echo e(route('client.index')); ?>">Личный
                                        кабинет</a>
                                    <a class="nav-link" style="font-size: 20px"
                                        href="<?php echo e(route('client.forms')); ?>">Голосования</a>
                                    <?php if(Auth::user()->level == '10'): ?>
                                        <a class="nav-link" style="font-size: 20px" href="<?php echo e(route('admin.aindex')); ?>">Админ
                                            панель</a>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('logout')); ?>" method="get">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="nav-link" style="font-size: 20px">Добрый день,
                                            <?php echo e(Auth::user()->name); ?>,
                                            Выйти?</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </nav>
            </header>
            <main class="container" style="z-index: 1;"><?php echo $__env->yieldContent('content'); ?></main>
            <footer class="text-center text-secondary p-3" style=" z-index: 1;">
                <div class="container-fluid">
                    <span style="color: #6967da;">Q&A Hub <br>2025</span>
                </div>
            </footer>
        </div>
        <ul class="circles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
    <script src="<?php echo e(asset('js/bootstrap.js')); ?>"></script>
    <script src="<?php echo e(asset('js/stars.js')); ?>" type="text/javascript"></script>
    <script>
        const searchInput = document.querySelector('input[name="search"]');
        const pollContainers = document.querySelectorAll('.poll-container');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            pollContainers.forEach(container => {
                const pollName = container.querySelector('h2').textContent.toLowerCase();
                if (pollName.includes(searchTerm) || searchTerm === "") {
                    container.style.display = 'block';
                } else {
                    container.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>
<?php /**PATH D:\OSPanel\home\diplom\resources\views/layouts/main_layout.blade.php ENDPATH**/ ?>