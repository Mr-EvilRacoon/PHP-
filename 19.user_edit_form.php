<?php
// 使用者修改表單：查詢指定使用者資料，顯示帳號與密碼欄位供管理員修改
?>
<html>
    <head><title>修改使用者</title></head>  <!-- 設定網頁標題 -->
    <body>
    <?php
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "請登入帳號";  // 顯示請登入帳號
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{   // 如果已登入
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        $result=mysqli_query($conn, "select * from user where id='{$_GET['id']}'");  // 查詢指定使用者資料
        $row=mysqli_fetch_array($result);  // 取得查詢結果的資料列
        echo "
        <form method=post action=20.user_edit.php>  <!-- 表單傳送至 user_edit.php -->
            <input type=hidden name=id value={$row['id']}>  <!-- 隱藏欄位傳送使用者帳號 -->
            帳號：{$row['id']}<br>  <!-- 顯示使用者帳號（不可修改） -->
            密碼：<input type=text name=pwd value={$row['pwd']}><p></p>  <!-- 密碼修改欄位 -->
            <input type=submit value=修改>  <!-- 修改按鈕 -->
        </form>
        ";
    }
    ?>
    </body>
</html>
