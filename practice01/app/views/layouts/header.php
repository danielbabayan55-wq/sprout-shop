<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/app/public/css/global.css">
    <link rel="stylesheet" href="/app/public/css/sprout.css">
    <link rel="stylesheet" href="https://cloudflare.com">
    <link rel="icon" href="/public/image/images.png">
    <meta name="referrer" content="no-referrer">
</head>

<body>
    <header class="header">
        <div class="top-bar">
            <p>Get 15% off your first purchase</p>
            <a href="/register" class="top-btn">Sign Up</a>
        </div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="wrapper">
                        <nav>
                            <ul>
                                <li>
                                    <a href="/plants">Plants</a>
                                </li>
                                <li>
                                    <a href="/pots">Pots</a>
                                </li>
                                <li>
                                    <a href="/sale">Sale</a>
                                </li>
                                <li>
                                    <a href="/subscriptions">Subscriptions</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col">
                    <div class="wrapper">
                        <div class="logo">
                            <a href="/">
                                <picture>
                                    <img src="https://static.wixstatic.com/shapes/c837a6_5bb979af6e4547baa7cdd9567a0bcd50.svg"
                                        alt="">
                                </picture>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="wrapper search">
                        <div class="header-actions">
                           <?php if (isset($_SESSION['user'])): ?>
                            <span><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                            <a href="/admin">Admin</a>
                            <?php endif; ?>
                            <a href="/logout">Log Out</a>
                            <?php else: ?>
                                <a href="/login"><svg xmlns="http://w3.org"
            viewBox="0 0 512 512">
            <path
                d="M406.5 399.6C387.4 352.9 341.5 320 288 320l-64 0c-53.5 0-99.4 32.9-118.5 79.6C69.9 362.2 48 311.7 48 256C48 141.1 141.1 48 256 48s208 93.1 208 208c0 55.7-21.9 106.2-57.5 143.6zm-40.1 32.7C334.4 452.4 296.6 464 256 464s-78.4-11.6-110.5-31.7c7.3-36.7 39.7-64.3 78.5-64.3l64 0c38.8 0 71.2 27.6 78.5 64.3zM256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zm0-272a40 40 0 1 1 0-80 40 40 0 1 1 0 80zm-88-40a88 88 0 1 0 176 0 88 88 0 1 0 -176 0z" />
        </svg> Log In</a>
<?php endif; ?>
                            <a href="/subscriptions"><svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 512 512"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                                    <path
                                        d="M321.5 68.8C329.1 55.9 342.9 48 357.8 48l2.2 0c22.1 0 40 17.9 40 40s-17.9 40-40 40l-73.3 0 34.8-59.2zm-131 0l34.8 59.2-73.3 0c-22.1 0-40-17.9-40-40s17.9-40 40-40l2.2 0c14.9 0 28.8 7.9 36.3 20.8zm89.6-24.3l-24.1 41-24.1-41C215.7 16.9 186.1 0 154.2 0L152 0c-48.6 0-88 39.4-88 88 0 14.4 3.5 28 9.6 40L32 128c-17.7 0-32 14.3-32 32l0 32c0 17.7 14.3 32 32 32l448 0c17.7 0 32-14.3 32-32l0-32c0-17.7-14.3-32-32-32l-41.6 0c6.1-12 9.6-25.6 9.6-40 0-48.6-39.4-88-88-88l-2.2 0c-31.9 0-61.5 16.9-77.7 44.4zM480 272l-200 0 0 208 136 0c35.3 0 64-28.7 64-64l0-144zm-248 0l-200 0 0 144c0 35.3 28.7 64 64 64l136 0 0-208z" />
                                </svg></a>
                            <a href="/cart"><svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 640 512"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                                    <path
                                        d="M24-16C10.7-16 0-5.3 0 8S10.7 32 24 32l45.3 0c3.9 0 7.2 2.8 7.9 6.6l52.1 286.3c6.2 34.2 36 59.1 70.8 59.1L456 384c13.3 0 24-10.7 24-24s-10.7-24-24-24l-255.9 0c-11.6 0-21.5-8.3-23.6-19.7l-5.1-28.3 303.6 0c30.8 0 57.2-21.9 62.9-52.2L568.9 69.9C572.6 50.2 557.5 32 537.4 32l-412.7 0-.4-2c-4.8-26.6-28-46-55.1-46L24-16zM208 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm224 0a48 48 0 1 0 0-96 48 48 0 1 0 0 96z" />
                                </svg><span class="cart-count"><?= array_sum(array_column($_SESSION['cart'] ?? [], 'qty')) ?></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>