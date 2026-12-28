<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4386 {
public static function f4386($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 31);
if ($t2) { break 1; }
C4082::f4082(($l2 + 8) & 0xFFFFFFFF, $l1);
$l4 = 0;
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C3672::f3672(unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], ($l2 + 16) & 0xFFFFFFFF);
$l5 = $t6;
break 2;
} while (false);
C3604::f3604($l1);
$l4 = 2;
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 548; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4088::f4088(unpack('V', $__astroCompiler_M, $t7)[1], $l3, unpack('V', $__astroCompiler_M, $t8)[1]);
$l5 = $t9;
} while (false);
do {
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 101);
if ($t11) { break 1; }
C4394::f4394($l2, $l1, $l3, $l4, $l5);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l4 = ord($__astroCompiler_M[$t13]);
} while (false);
$t14 = $l0; $t15 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
