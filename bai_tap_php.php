<?php
// Câu 8: Hàm giải phương trình bậc 2: ax^2 + bx + c = 0
function giaiPTB2($a, $b, $c) {
    if ($a == 0) {
        if ($b == 0) {
            return ($c == 0) ? "Vô số nghiệm" : "Vô nghiệm";
        }
        return "Nghiệm: x = " . (-$c / $b);
    }

    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) {
        return "Phương trình vô nghiệm";
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        return "Nghiệm kép: x1 = x2 = $x";
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        return "Hai nghiệm phân biệt: x1 = $x1, x2 = $x2";
    }
}

// Câu 9: Hàm in ra màn hình chữ nhật rỗng kích thước m x n bằng dấu *
function inChuNhatRong($dai, $rong) {
    for ($i = 0; $i < $dai; $i++) {
        for ($j = 0; $j < $rong; $j++) {
            if ($i == 0 || $i == $dai - 1 || $j == 0 || $j == $rong - 1) {
                echo "* ";
            } else {
                echo "  ";
            }
        }
        echo "\n";
    }
}

// Câu 10: Hàm tính trung bình cộng của một mảng
function tinhTrungBinh($arr) {
    if (count($arr) == 0) return 0;
    $tong = array_sum($arr);
    return $tong / count($arr);
}

// ================== TEST ==================

// Test Câu 8
echo "Câu 8: " . giaiPTB2(1, -3, 2) . "\n"; // x1=2, x2=1

// Test Câu 9
echo "Câu 9:\n";
inChuNhatRong(5, 7);

// Test Câu 10
$numbers = [2, 4, 6, 8, 10];
echo "Câu 10: Trung bình cộng = " . tinhTrungBinh($numbers) . "\n";
?>
