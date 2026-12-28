<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5567 {
public static function f5567($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 6);
if ($t1) { break 1; }
do {
do {
do {
$t2 = C6182::f6182(($l0 + 8) & 0xFFFFFFFF);
$l2 = $t2;
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l0 = ord($__astroCompiler_M[$t3]);
$t4 = ($l0 === 7);
if ($t4) { break 1; }
$t5 = ($l0 === 16);
if ($t5) { break 2; }
$t6 = ($l0 !== 50);
if ($t6) { break 4; }
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C5814::f5814(unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$l0 = $t10;
break 3;
} while (false);
$t11 = C5794::f5794($l1);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 3; }
$t13 = $l2 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l2 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = C5313::f5313(1150806, 51);
$t17 = C6877::f6877($t16, $l0, $l2);
$l0 = $t17;
break 2;
} while (false);
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l0 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l0 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 50);
if ($t20) { break 2; }
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l0 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l0 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C5814::f5814(unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
$l0 = $t24;
} while (false);
C5648::f5648($l1, $l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
