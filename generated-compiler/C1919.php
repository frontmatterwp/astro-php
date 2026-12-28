<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1919 {
public static function f1919($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 6; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1920::f1920($l0, unpack('V', $__astroCompiler_M, $t2)[1]);
break 5;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1921::f1921($l0, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 20) & 0xFFFFFFFF);
break 4;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1922::f1922($l0, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1847::f1847($l0, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 100; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C7115::f7115(unpack('V', $__astroCompiler_M, $t7)[1]);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = C6132::f6132(($l1 + 8) & 0xFFFFFFFF);
} while (false);
C1845::f1845($l0, ($l1 + 96) & 0xFFFFFFFF);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 60) & 0xFFFFFFFF);
C1850::f1850($l0, ($l1 + 76) & 0xFFFFFFFF);
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l1 === (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l0; $t15 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
