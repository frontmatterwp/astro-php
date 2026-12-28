<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10761 {
public static function f10761($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) <= 1);
if ($t1) { break 1; }
$l3 = 2;
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l3 = 2;
$t2 = $l2 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 30) & 0xFFFFFFFF, 2, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
do {
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l5 = ($l4) ? $l4 : 1198568;
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t5)[1]) : 1;
$t6 = C716::f716($l5, $l4, 1207295, 1);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = C716::f716($l5, $l4, 1207296, 2);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('g', $__astroCompiler_M, $t10)[1];
$l3 = 1;
break 2;
} while (false);
$t11 = $l1 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('g', $__astroCompiler_M, $t11)[1];
$l3 = 0;
} while (false);
$t12 = $l0 + 4; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
__stb($__astroCompiler_M, $t12, pack('g', $t13));
$t14 = $l0; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
