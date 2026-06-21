<?php
// 使用者修改處理：接收表單傳入的新密碼，更新指定使用者的密碼
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "請登入帳號";  // 顯示請登入帳號
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{   // 如果已登入
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        if (!mysqli_query($conn, "update user set pwd='{$_POST['pwd']}' where id='{$_POST['id']}'")){  // 更新密碼的 SQL 指令
            echo "修改錯誤";  // 顯示修改錯誤
            echo "<meta http-equiv=REFRESH content='3, url=18.user.php'>";  // 3 秒後跳轉至使用者管理頁面
        }else{  // 如果更新成功
            echo "修改成功，三秒鐘後回到網頁";  // 顯示修改成功訊息
            echo "<meta http-equiv=REFRESH content='3, url=18.user.php'>";  // 3 秒後跳轉至使用者管理頁面
        }
    }

?>
