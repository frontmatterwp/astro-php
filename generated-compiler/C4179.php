<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4179 {
public static function f4179($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 255);
if ($t1) { break 1; }
$t2 = $l0 + 553; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (ord($__astroCompiler_M[$t2])) & 64;
if ($t3) { break 1; }
$l3 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 0);
if ($t5) { break 1; }
C6306::f6306(($l2 + 24) & 0xFFFFFFFF, $l3);
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C4180::f4180(unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
$l1 = $t8;
break 2;
} while (false);
do {
$t9 = $l1 + 32; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l1 = ord($__astroCompiler_M[$t9]);
$t10 = ($l1 === 2);
if ($t10) { break 1; }
$t11 = C6196::f6196($l1);
$t12 = ($t11 === 0);
if ($t12) { break 3; }
C6306::f6306(($l2 + 16) & 0xFFFFFFFF, $l3);
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4181::f4181(unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$l1 = $t15;
break 2;
} while (false);
C6306::f6306(($l2 + 8) & 0xFFFFFFFF, $l3);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C4182::f4182(unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1]);
$l1 = $t18;
} while (false);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $l1);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
