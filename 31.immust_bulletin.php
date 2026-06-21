<?php
// 系所首頁佈告欄：呈現明新科技大學資訊管理系公開頁面，含輪播圖、師資介紹、最新公告列表
?>
<html>
    <head><title>明新科技大學資訊管理系</title>  <!-- 設定網頁標題 -->
    <meta charset="utf-8">  <!-- 設定字元編碼為 utf-8 -->
    <link href="https://cdn.bootcss.com/flexslider/2.6.3/flexslider.min.css" rel="stylesheet">  <!-- 載入 flexslider 的 CSS 樣式 -->
    <script src="https://cdn.bootcss.com/jquery/2.2.2/jquery.min.js"></script>  <!-- 載入 jQuery 函式庫 -->
    <script src="https://cdn.bootcss.com/flexslider/2.6.3/jquery.flexslider-min.js"></script>  <!-- 載入 flexslider 的 JavaScript -->
    <script>
        $(window).load(function() {  // 當視窗載入完成時執行
            $('.flexslider').flexslider({  // 初始化 flexslider 輪播功能
                animation: "slide",  // 設定輪播動畫為滑動效果
                rtl: true  // 設定由右至左輪播方向
            });
        });
    </script>
    <style>
        *{  /* 全域樣式設定 */
            margin:0;  /* 移除所有元素的外邊距 */
            color:gray;  /* 字體顏色設為灰色 */
            text-align:center;  /* 文字水平置中 */
        }
        /* top */
        .top{  /* 頂部區域樣式 */
             background-color: white;  /* 背景色為白色 */
        }
        .top .container{  /* 頂部容器樣式 */
            display: flex;  /* 使用 flex 彈性布局 */
            align-items: center;  /* 垂直置中對齊 */
            justify-content: space-between;  /* 水平分散對齊 */
            padding:10px;  /* 內邊距 10 像素 */
        }
        .top .logo{  /* 標誌區域樣式 */
            /*border:1px solid red;*/
            font-size: 35px;  /* 字體大小 35 像素 */
            font-weight: bold;  /* 粗體字 */
        }
        .top .logo img{  /* 標誌圖片樣式 */
            width: 100px;  /* 圖片寬度 100 像素 */
            vertical-align: middle;  /* 垂直置中對齊 */
        }
        .top .top-nav{  /* 頂部導覽列樣式 */
            /*border:1px solid red;*/
            font-size: 25px;  /* 字體大小 25 像素 */
            font-weight: bold;  /* 粗體字 */
        }
        .top .top-nav a{  /* 頂部導覽列連結樣式 */
            text-decoration: none;  /* 移除底線 */
        }
        /* nav */
        .nav {  /* 導覽列樣式 */
            background-color:#333;  /* 背景色為深灰色 */
            display: flex;  /* 使用 flex 彈性布局 */
            justify-content: center;  /* 水平置中 */
        }
        .nav ul {  /* 導覽列無序列表樣式 */
            list-style-type: none;  /* 移除項目符號 */
            margin: 0;   /* 移除外部邊距 */
            padding: 0;  /* 移除內部邊距 */
            overflow: hidden;  /* 隱藏超出內容 */
            background-color: #333;  /* 背景色為深灰色 */
        }
        .nav li {  /* 導覽列項目樣式 */
            float: left;  /* 向左浮動 */
        }
        .nav li a {    /* 導覽列項目連結樣式 */
            display: block;  /* 區塊顯示 */
            color: white;  /* 字體顏色為白色 */
            text-align: center;  /* 文字置中 */
            padding: 14px 16px;  /* 內邊距上下 14 像素、左右 16 像素 */
            text-decoration: none;  /* 移除底線 */
        }
        .nav li a:hover {  /* 滑鼠懸停時樣式 */
            background-color: #111;  /* 背景色變為更深的黑色 */
        }
        /*下拉式選單*/
        .dropdown:hover .dropdown-content {  /* 滑鼠懸停時顯示下拉選單內容 */
            display: block;   /*使用block呈現上下排列*/
        }
        li.dropdown:hover{  /* 下拉選單項目滑鼠懸停樣式 */
            background-color: #333;  /*設定背景顏色*/
        }
        .dropdown-content {  /*設定下拉選單內容格式*/
            display: none;  /* 預設隱藏 */
            position: absolute;  /* 絕對定位 */
            background-color: #333;  /* 背景色為深灰色 */
            min-width: 160px;  /* 最小寬度 160 像素 */
            z-index: 1;  /* 疊加層級為 1 */
        }
        .dropdown-content a {/*設定下拉選單連結內容格式*/
            color: black;  /* 字體顏色為黑色 */
            padding: 12px 16px;  /* 內邊距上下 12 像素、左右 16 像素 */
            text-decoration: none;  /* 移除底線 */
            display: block;  /* 區塊顯示 */
            text-align: left;  /* 文字靠左對齊 */
        }

        /* slider */
        .slider{  /* 輪播區域樣式 */
            background-color: black;  /* 背景色為黑色 */
        }
        /* banner*/
        .banner{  /* 橫幅區域樣式 */
            background-image: linear-gradient(#ABDCFF,#0396FF);  /* 漸層背景由淺藍到深藍 */
            padding:30px;  /* 內邊距 30 像素 */
        }
        .banner h1{  /* 橫幅標題樣式 */
            padding: 20px;  /* 內邊距 20 像素 */
        }        
        /*faculty*/
        .faculty {  /* 師資區域樣式 */
            display: block;  /* 區塊顯示 */
            justify-content: center;  /* 水平置中 */
            background-color:white;  /* 背景色為白色 */
            padding:40px;  /* 內邊距 40 像素 */
        }
        .faculty h2 {  /* 師資標題樣式 */
            font-size: 25px;  /* 字體大小 25 像素 */
            color: rgb(50,51,52);  /* 字體顏色 */
            padding-bottom:40px;  /* 下方內邊距 40 像素 */
        }
        .faculty .container {  /* 師資容器樣式 */
            /*border:1px solid red;*/
            display: flex;  /* 使用 flex 彈性布局 */
            justify-content: space-around;  /* 均勻分散對齊 */
            align-items: center;  /* 垂直置中 */
        }
        .faculty .teacher{  /* 老師個別卡片樣式 */
            /*border:1px solid blue;*/
            display:block;  /* 區塊顯示 */
            text-decoration: none;  /* 移除底線 */
        }
        .faculty .teacher img{  /* 老師照片樣式 */
            height: 200px;  /* 高度 200 像素 */
            width: 200px;  /* 寬度 200 像素 */
        }
        .faculty .teacher h3{  /* 老師姓名樣式 */
            color: White;  /* 字體顏色為白色 */
            background-color: rgba(39,40,34,.500);  /* 半透明黑色背景 */
            text-align: center;  /* 文字置中 */
        }
        /*contact*/
        .contact {  /* 聯絡資訊區域樣式 */
            display: block;  /* 區塊顯示 */
            justify-content: center;  /* 水平置中 */
            margin-top: 30px;  /* 上方外邊距 30 像素 */
            margin-bottom: 30px;  /* 下方外邊距 30 像素 */
        }
        .contact h2{  /* 聯絡資訊標題樣式 */
            color: rgb(54, 82, 110);  /* 字體顏色 */
            font-size: 25px;  /* 字體大小 25 像素 */
        }
        .contact .infos{  /* 聯絡資訊內容容器樣式 */
            display:flex;  /* 使用 flex 彈性布局 */
            margin-top: 30px;  /* 上方外邊距 30 像素 */
            justify-content: center;  /* 水平置中 */
        }
        .contact .infos .left{  /* 左側資訊樣式 */
            display:block;  /* 區塊顯示 */
            text-align: left;  /* 文字靠左對齊 */
            margin-right: 30px;  /* 右方外邊距 30 像素 */
        }
        .contact .infos .left b{  /* 左側粗體文字樣式 */
            display:block;  /* 區塊顯示 */
            text-align: left;  /* 文字靠左對齊 */
            margin-top: 10px;  /* 上方外邊距 10 像素 */
            text-decoration: bold;  /* 粗體字 */
            color: Gray;  /* 字體顏色為灰色 */
            font-size: 18px;  /* 字體大小 18 像素 */
            line-height: 18px;  /* 行高 18 像素 */
        }
        .contact .infos .left span{  /* 左側一般文字樣式 */
            display:block;  /* 區塊顯示 */
            text-align: left;  /* 文字靠左對齊 */
            margin-top: 10px;  /* 上方外邊距 10 像素 */
            color: rgba(39,40,34,0.5);  /* 半透明深灰色 */
            font-size: 16px;  /* 字體大小 16 像素 */
            padding-left: 27px;  /* 左方內邊距 27 像素 */
        }
        .contact .infos .right{  /* 右側地圖區域樣式 */
            height: 200px;  /* 高度 200 像素 */
        }
        .contact .infos .right iframe{  /* 右側嵌入地圖樣式 */
            width: 100%;  /* 寬度 100% */
            height: 100%;  /* 高度 100% */
            border: 1px solid rgba(39,40,34,0.50);  /* 半透明邊框 */
        }
        /*footer*/
        .footer{  /* 頁尾區域樣式 */
            display: flex;  /* 使用 flex 彈性布局 */
            justify-content: center;  /* 水平置中 */
            background-color: rgb(25,26,30);  /* 深色背景 */
            padding: 30px 0;  /* 上下內邊距 30 像素 */
        }
        /*登入畫面css*/
        .modal {  /* 登入彈窗樣式 */
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            right: 50;  /* 距離右方 50 像素 */
            top: 50;  /* 距離上方 50 像素 */
            width: 20%; /* Full width */
            height: 20%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(255,255,255,0.9); /* Black w/ opacity */
            padding-top: 50px;  /* 上方內邊距 50 像素 */
        }  /*登入畫面css*/
        /*佈告欄*/
        .bulletin{  /* 佈告欄區域樣式 */
            display: block;  /* 區塊顯示 */
            justify-content: center;  /* 水平置中 */
            background-color: rgb(255,204,153);  /* 淺橘色背景 */
            padding: 30px 0;  /* 上下內邊距 30 像素 */

        }
        .bulletin h1{  /* 佈告欄標題樣式 */
            padding:10px;  /* 內邊距 10 像素 */
        }
        .bulletin table{  /* 佈告欄表格樣式 */
            border-collapse:collapse;  /* 合併表格邊框 */
            font-family: 微軟正黑體;  /* 設定字型為微軟正黑體 */
            font-size:16px;  /* 字體大小 16 像素 */
            border:1px solid #000;  /* 黑色邊框 */
        }
        .bulletin table th{  /* 表格表頭樣式 */
            background-color: #abdcff;  /* 淺藍色背景 */
            color: #ffffff;  /* 白色字體 */
        }
        .bulletin table td{  /* 表格儲存格樣式 */
            background-color: #ffffff;  /* 白色背景 */
            color: #0396ff;  /* 藍色字體 */
        }
    </style>
    </head>
    <body>
        <div class="top">  <!-- 頂部區域 -->
            <div class="container">  <!-- 頂部容器 -->
                <div class="logo">  <!-- 系所標誌 -->
                  <img src="https://github.com/shhuangmust/html/raw/111-1/IMMUST_LOGO.JPG">  <!-- 系徽圖片 -->
                  明新科技大學資訊管理系  <!-- 系所名稱文字 -->
                </div>
                <div class="top-nav">  <!-- 頂部導覽列 -->
                  <a href=>明新科大</a>  <!-- 明新科大外部連結 -->
                  <a href=>明新管理學院</a>  <!-- 管理學院外部連結 -->
                  <!---跳出登入畫面-->
                  <label onclick="document.getElementById('login').style.display='block'">登入</label>  <!-- 點擊顯示登入彈窗 -->
                  <div id="login" class="modal">  <!-- 登入彈窗 -->
                    <span onclick="document.getElementById('login').style.display='none'">&times; 管理系統登入</span>  <!-- 關閉按鈕與標題 -->
                    <form method=post action="10.login.php">  <!-- 登入表單傳送至 login.php -->
                        帳號：<input type=text name="id"><br />  <!-- 帳號輸入欄位 -->
                        密碼：<input type=password name="pwd"><p></p>  <!-- 密碼輸入欄位 -->
                        <input type=submit value="登入"> <input type=reset value="清除">  <!-- 登入與清除按鈕 -->
                    </form>
                  </div>  
                  <!---登入畫面-->
                </div>
              </div>
        </div>
        <div class="nav">   <!-- 主導覽列 -->
            <ul>
                <li><a href="#home">首頁</a></li>  <!-- 首頁連結 -->
                <li><a href="#introduction">系所簡介</a></li>  <!-- 系所簡介連結 -->
                <li  class="dropdown"><a href="#faculty">成員簡介</a>  <!-- 成員簡介下拉選單 -->
                    <div class="dropdown-content">  <!-- 下拉選單內容 -->
                        <a href="#faculty">黃老師</a>  <!-- 黃老師連結 -->
                        <a href="#faculty">李老師</a>  <!-- 李老師連結 -->
                        <a href="#faculty">應老師</a>  <!-- 應老師連結 -->
                    </div>                       
                </li>
                <li><a href="#about">相關資訊</a></li>  <!-- 相關資訊連結 -->
            </ul>
        </div>
        <div class="slider">  <!-- 輪播區域 -->
            <div class="flexslider">  <!-- flexslider 輪播容器 -->
                <ul class="slides">  <!-- 輪播圖片清單 -->
                    <li><img src="https://github.com/shhuangmust/html/raw/111-1/slider1.JPG" /></li>  <!-- 輪播圖片 1 -->
                    <li><img src="https://github.com/shhuangmust/html/raw/111-1/slider2.JPG" /></li>  <!-- 輪播圖片 2 -->
                    <li><img src="https://github.com/shhuangmust/html/raw/111-1/slider3.JPG" /></li>  <!-- 輪播圖片 3 -->
                </ul>
            </div>
        </div>
        <!---佈告欄--->
        <div class="bulletin">  <!-- 佈告欄區域 -->
           <h1>最新公告</h1>  <!-- 佈告欄標題 -->
            <?php
                $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
                $result=mysqli_query($conn, "select * from bulletin");  // 查詢所有佈告資料
                echo "<table border=2><tr><th>佈告編號</th><th>佈告類別</th><th>標題</th><th>佈告內容</th><th>發佈時間</th></tr>";  // 輸出表格表頭
                while ($row=mysqli_fetch_array($result)){  // 逐筆讀取佈告資料
                    echo "<tr><td>";  // 輸出表格列與佈告編號儲存格
                    echo $row["bid"];  // 顯示佈告編號
                    echo "</td><td>";  // 關閉儲存格，開啟類別儲存格
                    if ($row["type"]==1) echo "系上公告";  // 若類型為 1 顯示系上公告
                    if ($row["type"]==2) echo "獲獎資訊";  // 若類型為 2 顯示獲獎資訊
                    if ($row["type"]==3) echo "徵才資訊";  // 若類型為 3 顯示徵才資訊
                    echo "</td><td>";  // 關閉儲存格，開啟標題儲存格
                    echo $row["title"];  // 顯示佈告標題
                    echo "</td><td>";  // 關閉儲存格，開啟內容儲存格
                    echo $row["content"];  // 顯示佈告內容
                    echo "</td><td>";  // 關閉儲存格，開啟時間儲存格
                    echo $row["time"];  // 顯示發布時間
                    echo "</td></tr>";  // 關閉時間儲存格與表格列
                }
                echo "</table>";  // 關閉表格
            ?>
        </div>
        <!---佈告欄--->
        <div class="banner" id="introduction">  <!-- 系所簡介橫幅區域 -->
            <h1>系所簡介</h1>  <!-- 系所簡介標題 -->
            <h1>歷年教育部評鑑皆榮獲一等</h1>  <!-- 評鑑成績顯示 -->
            <h1>明新科技大學資訊管理系</h1>  <!-- 系所名稱 -->
            <h1>全國私立科大第一資管系</h1>  <!-- 系所成就標語 -->
        </div>
        <div class="faculty" id="faculty">  <!-- 師資介紹區域 -->
            <h2>師資介紹</h2>  <!-- 師資介紹標題 -->
            <div class="container">  <!-- 師資卡片容器 -->
                <a class="teacher" href="">  <!-- 黃老師卡片 -->
                    <img src="https://github.com/shhuangmust/html/raw/111-1/faculty1.jpg" />  <!-- 黃老師照片 -->
                    <h3>黃老師</h3>  <!-- 黃老師姓名 -->
                </a>
                <a class="teacher" href="">  <!-- 李老師卡片 -->
                    <img src="https://github.com/shhuangmust/html/raw/111-1/faculty2.jpg" />  <!-- 李老師照片 -->
                    <h3>李老師</h3>  <!-- 李老師姓名 -->
                </a>
                <a class="teacher" href="">  <!-- 應老師卡片 -->
                    <img src="https://github.com/shhuangmust/html/raw/111-1/faculty3.jpg" />  <!-- 應老師照片 -->
                    <h3>應老師</h3>  <!-- 應老師姓名 -->
                </a>        
            </div>
        </div>
        <div class="contact" id="about">  <!-- 相關資訊區域 -->
                <h2>相關資訊</h2>  <!-- 相關資訊標題 -->
                <div class="infos">  <!-- 資訊內容容器 -->
                    <div class="left">  <!-- 左側聯絡資訊 -->
                        <b>明新科技大學管理學院大樓二樓</b>  <!-- 地址 -->
                        <span>304新竹縣新豐鄉新興路1號</span>  <!-- 詳細地址 -->
                        <b> 電話:03-5593142</b>  <!-- 電話號碼 -->
                        <span>分機:3431、3432、3433</span>  <!-- 分機號碼 -->
                        <b> 傳真:03-5593142</b>  <!-- 傳真號碼 -->
                        <span>分機:3440</span>  <!-- 傳真分機 -->
                    </div>
                    <div class="right">  <!-- 右側 Google 地圖 -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3044.185885150929!2d120.98912333466727!3d24.86332844316392!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x34683154faa8283b%3A0x92cb1c5564a574ef!2z5piO5paw56eR5oqA5aSn5a24!5e0!3m2!1szh-TW!2stw!4v1536665837954" frameborder="0" style="border:0" allowfullscreen></iframe>  <!-- 嵌入 Google 地圖 -->
                    </div>
                </div>
        </div>
        <div class="footer">  <!-- 頁尾區域 -->
            &copy;Copyright 2022 Department of Information Management, MUST. All rights reserved. 維護者 Tony SHHuang  <!-- 版權聲明 -->
        </div>
     </body>
</html>
