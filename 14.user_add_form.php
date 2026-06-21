<?php
// 使用者新增表單：顯示帳號密碼輸入欄位，供管理員填寫後送出新增
?>
<html>
    <head><title>新增使用者</title></head>  <!-- 設定網頁標題 -->
    <body>
<?php        
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "請登入帳號";  // 顯示請登入帳號
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{    // 如果已登入
        echo "
            <form action=15.user_add.php method=post>  <!-- 表單傳送至 user_add.php -->
                帳號：<input type=text name=id><br>  <!-- 帳號輸入欄位 -->
                密碼：<input type=text name=pwd><p></p>  <!-- 密碼輸入欄位 -->
                <input type=submit value=新增> <input type=reset value=清除>  <!-- 新增與清除按鈕 -->
            </form>
        ";
    }
?>
    </body>
</html>
