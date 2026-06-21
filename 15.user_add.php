<?php
// 使用者新增處理：接收表單傳入的帳號密碼，寫入 user 資料表
error_reporting(0);  // 關閉錯誤訊息顯示
session_start();  // 啟動 session
if (!$_SESSION["id"]) {  // 如果沒有登入
    echo "請登入帳號";  // 顯示請登入帳號
    echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
}
else{    // 如果已登入

   #mysqli_connect() 建立資料庫連結
   $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
   #mysqli_query() 從資料庫查詢資料
   #新增資料SQL命令：insert into 表格名稱(欄位1,欄位2) values(欄位1的值,欄位2的值)
   $sql="insert into user(id,pwd) values('{$_POST['id']}', '{$_POST['pwd']}')";  // 新增使用者的 SQL 指令
   #echo $sql;
   if (!mysqli_query($conn, $sql)) {  // 如果執行 SQL 失敗
     echo "新增命令錯誤";  // 顯示新增命令錯誤
   }
   else{  // 如果執行 SQL 成功
     echo "新增使用者成功，三秒鐘後回到網頁";  // 顯示新增成功訊息
     echo "<meta http-equiv=REFRESH content='3, url=18.user.php'>";  // 3 秒後跳轉至使用者管理頁面
   }
}
?>
