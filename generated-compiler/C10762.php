<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10762 {
public static function f10762($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) > 1);
if ($t1) { break 1; }
C244::f244(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t2 = $l2 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, 4, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
do {
do {
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$l4 = ($l3) ? $l3 : 1198568;
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t5)[1]) : 1;
$t6 = C716::f716($l4, $l3, 1205796, 3);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = C716::f716($l4, $l3, 1205799, 4);
$t9 = $t8;
if ($t9) { break 2; }
do {
$t10 = C716::f716($l4, $l3, 1205803, 4);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = C716::f716($l4, $l3, 1205807, 1);
$t13 = ($t12 === 0);
if ($t13) { break 4; }
} while (false);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('g', $__astroCompiler_M, $t14)[1];
$l1 = 2;
break 4;
} while (false);
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('g', $__astroCompiler_M, $t15)[1];
$l1 = 0;
break 3;
} while (false);
$t16 = $l1 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('g', $__astroCompiler_M, $t16)[1];
$l1 = 1;
break 2;
} while (false);
$l1 = 4294967295;
} while (false);
$t17 = $l0 + 4; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
__stb($__astroCompiler_M, $t17, pack('g', $t18));
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
