<?php
// 使用者刪除處理：根據 GET 參數 id 刪除對應的使用者紀錄
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "請登入帳號";  // 顯示請登入帳號
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{   // 如果已登入
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        $sql="delete from user where id='{$_GET["id"]}'";  // 刪除指定使用者的 SQL 指令
        #echo $sql;
        if (!mysqli_query($conn,$sql)){  // 如果執行 SQL 失敗
            echo "使用者刪除錯誤";  // 顯示使用者刪除錯誤
        }else{  // 如果執行 SQL 成功
            echo "使用者刪除成功";  // 顯示使用者刪除成功
        }
        echo "<meta http-equiv=REFRESH content='3, url=18.user.php'>";  // 3 秒後跳轉至使用者管理頁面
    }
?>
