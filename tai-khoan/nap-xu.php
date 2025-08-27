<?php
// Bắt đầu session ngay từ đầu
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>Nạp xu || AnimeHay</title>
    <meta name="description" content="Trang nạp xu tài khoản" />
    <link rel="canonical" href="https://animehay.sbs//tai-khoan/nap-xu" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Nạp xu || AnimeHay" />
    <meta property="og:description" content="Trang nạp xu tài khoản" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:url" content="https://animehay.sbs//tai-khoan/nap-xu" />
    <meta property="og:locale" content="vi_VN" />
    <meta name="robots" content="index, follow, noodp">
    <link href="https://animehay.sbs/themes/styles/css.css?v=1.5.8" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/polyfill/v3/polyfill.js"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/axios.min.js?v=1.7.9"></script>
    <link href="https://animehay.sbs/themes/styles/dark.css?v=1.5.8" rel="stylesheet" />
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/sweetalert2.min.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/object.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/class.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/function.js?v=1.7.9"></script>
</head>

<body class="scroll-bar">
    <div id="fb-root"></div>
    <div id="ah_wrapper">
        <?php include_once '../header.php'; ?>
        
        <div class="ah_content">
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi bị chặn</p>
            </div>

            <div class="ah-frame-bg border-radius-0 flex flex-space-auto fw-700 fs-15">
                <div>
                    Hello <span class="color-red-2"><?php echo htmlspecialchars($currentUser['nickname']); ?></span>
                </div>
                <div>
                    <div class="flex flex-hozi-center flex-ver-right">
                        <span class="fs-19 margin-r-5 fw-500">0</span>
                        <img src="https://animehay.sbs/themes/img/coins.png?v=1.1.9" class="w-20" />
                    </div>
                </div>
            </div>
            
            <div class="flex">
                <div class="list-menu-account flex-column bg-black" style="display: inline-block;">
                    <a href="ho-so.php" class="flex flex-hozi-center">
                        <span class="material-icons-round margin-0-5">account_box</span>
                        <div class='name-menu'>Hồ sơ</div>
                    </a>
                    <a href="nap-xu.php" class="flex flex-hozi-center active">
                        <span class="material-icons-round margin-0-5">price_change</span>
                        <div class='name-menu'>Nạp xu</div>
                    </a>
                    <a href="lich-su-giao-dich.php" class="flex flex-hozi-center">
                        <span class="material-icons-round margin-0-5">receipt_long</span>
                        <div class='name-menu'>Lịch sử giao dịch</div>
                    </a>
                    <a href="cua-hang.php" class="flex flex-hozi-center">
                        <span class="material-icons-round margin-0-5">store</span>
                        <div class='name-menu'>Cửa hàng</div>
                    </a>
                </div>
                
                <div class="flex-1">
                    <div class="recharge-page">
                        <div id="message-line"></div>
                        <div class="frame-recharge">
                            <div class="tab-links">
                                <a href="#" class="item-tab-link active" bind="tab_1">
                                    <span class="material-icons-round margin-0-5">paypal</span>Paypal/Visa
                                </a>
                                <a href="#" class="item-tab-link" bind="tab_2">
                                    <span class="material-icons-round margin-0-5">credit_card</span>Thẻ cào
                                </a>
                            </div>
                            <div>
                                <form action="" method="post" class="ah-frame-bg">
                                    <div class="tab-content">
                                        <div id="tab_1" class="item-tab-content display-block">
                                            <div class="noti-info color-white flex flex-hozi-center">
                                                <span class="material-icons-round margin-0-5">info</span> 
                                                Nạp bằng paypal/visa ít nhất là 10$, vì bên paypal thu phí cố định nên nạp 1 lúc càng nhiều sẽ càng đỡ phí so với nạp chia nhỏ
                                            </div>
                                            <div class="right margin-l-5">
                                                <div class="input-zero">
                                                    <div class="label">Số tiền muốn nạp</div>
                                                    <div><input name="amount_recharge" value="10" type="number" min="10"></div>
                                                </div>
                                                <div class="input-zero">
                                                    <div class="label">Loại tiền</div>
                                                    <div><input name="type_money" value="USD" type="email" placeholder="Nhập email của bạn" disabled></div>
                                                </div>
                                                <div class="input-zero">
                                                    <div class="label">Số xu nhận được</div>
                                                    <div><input name="paypal_coin_receive" value="2300" type="number" placeholder="Nhập biệt danh của bạn" disabled></div>
                                                </div>
                                                <div class="input-zero">
                                                    <div class="label">Số Kinh nghiệm nhận được</div>
                                                    <div><input name="paypal_exp_receive" value="230" type="number" disabled></div>
                                                </div>
                                            </div>
                                            <div class="flex flex-ver-center">
                                                <button type="submit" name="submit_paypal" value="ok" class="button-default bg-red color-white">Thanh toán</button>
                                            </div>
                                        </div>
                                        <div id="tab_2" class="item-tab-content">
                                            Bảo trì
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                        window.addEventListener("DOMContentLoaded", function() {
                            document.querySelector(".frame-recharge .tab-links .active").click();
                        });
                        
                        $elem.amount_charge = document.getElementsByName("amount_recharge").item(0);
                        $elem.paypal_exp_receive = document.getElementsByName("paypal_exp_receive").item(0);
                        $elem.paypal_coin_receive = document.getElementsByName("paypal_coin_receive").item(0);

                        $elem.card_value = document.getElementsByName("card_value").item(0);
                        $elem.card_exp_receive = document.getElementsByName("card_exp_receive").item(0);
                        $elem.card_coin_receive = document.getElementsByName("card_coin_receive").item(0);

                        $elem.card_value.addEventListener("input", function() {
                            let amount = parseInt(this.value);
                            let coin = parseInt(amount / 1000) * 8;
                            let exp = parseInt(amount / 1000) * 0.8;
                            $elem.card_exp_receive.value = exp;
                            $elem.card_coin_receive.value = coin;
                        })
                        
                        $elem.amount_charge.addEventListener("input", function() {
                            let amount = this.value;
                            let coin = parseInt(amount * 230);
                            let exp = parseInt(amount * 23);
                            $elem.paypal_exp_receive.value = exp;
                            $elem.paypal_coin_receive.value = coin;
                        })
                    </script>
                </div>
            </div>
            
            <script type="text/javascript">
                const $list_menu_account = document.getElementsByClassName("name-menu");
                if (window.innerWidth < 350) {
                    [...$list_menu_account].forEach(item => {
                        item.style.display = "none";
                    })
                }
            </script>
            
            <div id="ah_toast"></div>
        </div>

        <div class="ah_footer">
            <div class="flex flex-hozi-center flex-space-auto">
                <div class="logo-footer">
                    <img src="https://animehay.sbs/themes/img/logo-footer.png?v=1.1.9" />
                </div>
                <div>
                    <a href="https://www.youtube.com/@tophhai">
                        <img src="https://animehay.sbs/themes/img/ads_click.png?v=1.1.9">
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>