<?php
// 佈告新增表單：顯示標題、內容、類型、發布時間等欄位，供管理員填寫後送出
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "please login first";  // 顯示請先登入
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{  // 如果已登入
        echo "
        <html>
            <head><title>新增佈告</title></head>  <!-- 設定網頁標題 -->
            <body>
                <form method=post action=23.bulletin_add.php>  <!-- 表單傳送至 bulletin_add.php -->
                    標    題：<input type=text name=title><br>  <!-- 標題輸入欄位 -->
                    內    容：<br><textarea name=content rows=20 cols=20></textarea><br>  <!-- 內容輸入區域 -->
                    佈告類型：<input type=radio name=type value=1>系上公告   <!-- 類型選項：系上公告 -->
                            <input type=radio name=type value=2>獲獎資訊  <!-- 類型選項：獲獎資訊 -->
                            <input type=radio name=type value=3>徵才資訊<br>  <!-- 類型選項：徵才資訊 -->
                    發布時間：<input type=date name=time><p></p>  <!-- 發布時間日期選擇 -->
                    <input type=submit value=新增佈告> <input type=reset value=清除>  <!-- 新增佈告與清除按鈕 -->
                </form>
            </body>
        </html>
        ";
    }
?>
