<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2564 {
public static function f2564($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C1075::f1075(($l3 + 32) & 0xFFFFFFFF, $l0, $l2);
$t0 = $l3 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 40; $t2 = 0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l3 + 60; $t4 = 4294967295; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 48; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 56; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 352; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C2472::f2472(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1], 0, 0, 7, $l0, ($l3 + 40) & 0xFFFFFFFF, 0);
$t12 = $l3 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l0 = unpack('V', $__astroCompiler_M, $t12)[1];
C1075::f1075(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t13 = $l2 + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C1394::f1394(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1], 0, 0, 49, $l0, 7, unpack('V', $__astroCompiler_M, $t14)[1]);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
