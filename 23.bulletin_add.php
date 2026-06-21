<?php
// 佈告新增處理：接收表單傳入的佈告資料，寫入 bulletin 資料表
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "please login first";  // 顯示請先登入
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{  // 如果已登入
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        $sql="insert into bulletin(title, content, type, time) 
        values('{$_POST['title']}','{$_POST['content']}', {$_POST['type']},'{$_POST['time']}')";  // 新增佈告的 SQL 指令
        if (!mysqli_query($conn, $sql)){  // 如果執行 SQL 失敗
            echo "新增命令錯誤";  // 顯示新增命令錯誤
        }
        else{  // 如果執行 SQL 成功
            echo "新增佈告成功，三秒鐘後回到網頁";  // 顯示新增成功訊息
            echo "<meta http-equiv=REFRESH content='3, url=11.bulletin.php'>";  // 3 秒後跳轉至佈告欄列表
        }
    }
?>
