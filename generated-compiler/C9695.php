<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9695 {
public static function f9695($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 28; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = 0;
do {
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C11396::f11396(($l3 + 16) & 0xFFFFFFFF, $l0, $l1, 1204977, 2);
do {
do {
do {
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5;
if ($t6) { break 1; }
do {
$t7 = C9693::f9693(($l3 + 24) & 0xFFFFFFFF, 1204980);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C9676::f9676($l2, 1205036, 2);
break 5;
} while (false);
do {
$t10 = $l0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l4 = ord($__astroCompiler_M[$t10]);
$t11 = ($l4 !== 45);
if ($t11) { break 1; }
$t12 = C9676::f9676($l2, 1198528, 1);
C9686::f9686(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, 1, 1204988);
$t13 = $l3 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l1 === 0);
if ($t14) { break 3; }
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l0; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l4 = ord($__astroCompiler_M[$t16]);
} while (false);
$t17 = (((($l4 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t17) { break 3; }
$t18 = C9675::f9675($l4, $l2);
C9686::f9686($l3, $l0, $l1, 1, 1205020);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l0 = unpack('V', $__astroCompiler_M, $t20)[1];
break 3;
} while (false);
$t21 = $l3 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = C9676::f9676($l2, 1204977, 2);
$t23 = C9688::f9688($l5, $l1, $l2);
$l4 = $t23;
break 3;
} while (false);
C11779::f11779(0, 0, 1205004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = C9688::f9688($l0, $l1, $l2);
$l4 = $t24;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
