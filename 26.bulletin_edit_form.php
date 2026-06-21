<?php
// 佈告修改表單：查詢指定佈告資料，顯示各欄位供管理員修改
    error_reporting(0);  // 關閉錯誤訊息顯示
    session_start();  // 啟動 session
    if (!$_SESSION["id"]) {  // 如果沒有登入
        echo "please login first";  // 顯示請先登入
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";  // 3 秒後跳轉至登入頁面
    }
    else{  // 如果已登入
        
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");  // 連接到資料庫
        $result=mysqli_query($conn, "select * from bulletin where bid={$_GET["bid"]}");  // 查詢指定佈告資料
        $row=mysqli_fetch_array($result);  // 取得查詢結果的資料列
        $checked1="";  // 初始化類型 1 的勾選狀態
        $checked2="";  // 初始化類型 2 的勾選狀態
        $checked3="";  // 初始化類型 3 的勾選狀態
        if ($row['type']==1)  // 如果類型為 1（系上公告）
            $checked1="checked";  // 設定類型 1 為勾選
        if ($row['type']==2)  // 如果類型為 2（獲獎資訊）
            $checked2="checked";  // 設定類型 2 為勾選
        if ($row['type']==3)  // 如果類型為 3（徵才資訊）
            $checked3="checked";  // 設定類型 3 為勾選
        echo "
        <html>
            <head><title>新增佈告</title></head>  <!-- 設定網頁標題 -->
            <body>
                <form method=post action=27.bulletin_edit.php>  <!-- 表單傳送至 bulletin_edit.php -->
                    佈告編號：{$row['bid']}<input type=hidden name=bid value={$row['bid']}><br>  <!-- 顯示佈告編號，隱藏欄位傳送編號 -->
                    標    題：<input type=text name=title value={$row['title']}><br>  <!-- 標題修改欄位 -->
                    內    容：<br><textarea name=content rows=20 cols=20>{$row['content']}</textarea><br>  <!-- 內容修改區域 -->
                    佈告類型：<input type=radio name=type value=1 {$checked1}>系上公告   <!-- 類型選項：系上公告 -->
                            <input type=radio name=type value=2 {$checked2}>獲獎資訊  <!-- 類型選項：獲獎資訊 -->
                            <input type=radio name=type value=3 {$checked3}>徵才資訊<br>  <!-- 類型選項：徵才資訊 -->
                    發布時間：<input type=date name=time value={$row['time']}><p></p>  <!-- 發布時間日期選擇 -->
                    <input type=submit value=修改佈告> <input type=reset value=清除>  <!-- 修改佈告與清除按鈕 -->
                </form>
            </body>
        </html>
        ";
    }
?>
