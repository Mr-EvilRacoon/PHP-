<?php
// 佈告修改處理：接收表單傳入的修改資料，更新 bulletin 資料表中指定佈告
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "請登入帳號";  // 顯示請登入帳號
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{   // 如果已登入
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        if (!mysqli_query($conn, "update bulletin set title='{$_POST['title']}',content='{$_POST['content']}',time='{$_POST['time']}',type={$_POST['type']} where bid='{$_POST['bid']}'")){  // 更新佈告的 SQL 指令
            echo "修改錯誤";  // 顯示修改錯誤
            echo "<meta http-equiv=REFRESH content='3, url=11.bulletin.php'>";  // 3 秒後跳轉至佈告欄列表
        }else{  // 如果更新成功
            echo "修改成功，三秒鐘後回到佈告欄列表";  // 顯示修改成功訊息
            echo "<meta http-equiv=REFRESH content='3, url=11.bulletin.php'>";  // 3 秒後跳轉至佈告欄列表
        }
    }

?>
