<?php
// 佈告刪除處理：根據 GET 參數 bid 刪除對應的佈告紀錄
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "請登入帳號";  // 顯示請登入帳號
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{   // 如果已登入
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        $sql="delete from bulletin where bid='{$_GET["bid"]}'";  // 刪除指定佈告的 SQL 指令
        #echo $sql;
        if (!mysqli_query($conn,$sql)){  // 如果執行 SQL 失敗
            echo "佈告刪除錯誤";  // 顯示佈告刪除錯誤
        }else{  // 如果執行 SQL 成功
            echo "佈告刪除成功";  // 顯示佈告刪除成功
        }
        echo "<meta http-equiv=REFRESH content='3, url=11.bulletin.php'>";  // 3 秒後跳轉至佈告欄列表
    }
?>
