<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3873 {
public static function f3873($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 60; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t3 = ($l4 >= $l5);
if ($t3) { break 1; }
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$t4 = ($l7 === $l3);
if ($t4) { break 10; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t5 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
$t6 = $l7 + 1132992; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 0);
if ($t7) { continue 1; }
break;
}
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l5 + 32) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l6 === 32);
if ($t8) { break 3; }
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$l9 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l9;
$t9 = $l7; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l7 = ord($__astroCompiler_M[$t9]);
$t10 = $l7 + 1132992; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l6 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l6 = ($l5 + $l6) & 0xFFFFFFFF;
$t12 = ($l7 === 36);
if ($t12) { break 4; }
$t13 = ($l7 === 13);
if ($t13) { break 3; }
$t14 = ($l7 !== 96);
if ($t14) { break 2; }
$l7 = 1;
break 6;
} while (false);
$l5 = $l8;
continue 4;
} while (false);
$t15 = C4528::f4528($l0, $l6, $l1, $l2);
$s0 = $t15;
return $s0;
} while (false);
$t16 = C4529::f4529($l0, $l6, $l1, $l2);
$s0 = $t16;
return $s0;
} while (false);
$l5 = ($l6 + 1) & 0xFFFFFFFF;
$t17 = ($l5 === $l3);
if ($t17) { continue 1; }
$t18 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 123);
if ($t19) { continue 1; }
break;
}
$l7 = 2;
$l2 = $l1;
} while (false);
$t20 = $l0 + 56; $t21 = ($l6 + $l7) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$s0 = $l2;
return $s0;
} while (false);
$t22 = $l0 + 56; $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 64; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 48; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = C3777::f3777(unpack('V', $__astroCompiler_M, $t24)[1], ($l3 - (unpack('V', $__astroCompiler_M, $t25)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t26);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
