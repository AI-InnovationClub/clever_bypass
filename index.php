<?php
error_reporting(0);
function base32_decode($input)
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $output = '';
    $v = 0;
    $vbits = 0;
    $input = rtrim($input, "=\x00\t\n\r\0\x0B");
    $input = strtoupper($input);

    for ($i = 0, $j = strlen($input); $i < $j; $i++) {
        $char = $input[$i];
        $pos = strpos($alphabet, $char);
        if ($pos === false) {
            continue;
        }
        $v <<= 5;
        $v |= $pos;
        $vbits += 5;

        if ($vbits >= 8) {
            $vbits -= 8;
            $output .= chr(($v & (0xFF << $vbits)) >> $vbits);
        }
    }
    return $output;
}//仅仅只是个加密逻辑，php库没装载，所以加上，无需分析

header("Content-Type: text/html; charset=utf-8");

if (!isset($_GET['img']))
    header('Refresh:0;url=./index.php?img=LFLVUMC2LBEXKY2HGVXA====');

$file = base64_decode(base32_decode($_GET['img']));
$file = preg_replace("/[^a-zA-Z0-9.]+/", "", $file);
if (preg_match("/flag/i", $file)) {
    die("别妄想偷取flag");
} else {
    $txt = base64_encode(file_get_contents($file));
    echo "<img src='data:image/gif;base64," . $txt . "'></img>";
}

if (isset($_GET['a']) && isset($_GET['b'])) {
    $a = $_GET['a'];
    $b = $_GET['b'];
    if ($a != $b) {
        if (md5($a) === md5($b)) {
            echo "Very good, you're just one step away.";
            if (isset($_POST['cmd'])) {
                $cmd = $_POST['cmd'];
                system($cmd);
            }
        }
    }
}
?>
<html>
<style>
    body {
        background: url(./bj.png) no-repeat center center;
        background-size: cover;
        background-attachment: fixed;
        background-color: #CCCCCC;
        margin: 0;
        padding: 20px;
        /* 添加内边距确保内容不被背景覆盖 */
    }

    .adaptive-image {
        max-width: 100%;
        /* 图片最大宽度为容器宽度 */
        height: auto;
        /* 高度自动保持比例 */
        display: block;
        /* 避免图片下方出现空隙 */
        margin: 0 auto;
        /* 水平居中 */
        border-radius: 8px;
        /* 可选：添加圆角美观 */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        /* 可选：添加轻微阴影 */
    }
</style>

<body>
    <!-- 新增：显示同目录下的 noflag.png 图片并自动适配大小 -->
    <img src="noflag.png" alt="No Flag Image" class="adaptive-image">
</body>

</html>