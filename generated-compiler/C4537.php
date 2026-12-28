<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4537 {
public static function f4537($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = C3776::f3776($l0);
$t1 = $l0 + 60; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t3 = ($l2 >= $l3);
if ($t3) { break 1; }
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$t5 = ($l6 === $l4);
if ($t5) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t6 = $l6; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
$t7 = $l6 + 1134528; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 0);
if ($t8) { continue 1; }
break;
}
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t9 = $l0 + 56; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 4;
} while (false);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t11 = ($l5 !== 32);
if ($t11) { break 1; }
$l3 = $l7;
continue 3;
} while (false);
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l4;
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
$t13 = $l6 + 1134528; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
break;
}
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t15 = $l0 + 56; $t16 = ($l3 + $l5) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = ($l6 !== 60);
if ($t17) { break 1; }
$t18 = C3866::f3866($l1);
$l5 = $t18;
$t19 = (($l5 & 1) === 0);
if ($t19) { break 1; }
$l5 = $l5 >> (16 & 31);
$t20 = ((((($l5 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t20) { break 1; }
$l5 = (($l5 & 255) + 4294967263) & 0xFFFFFFFF;
$t21 = ($l5 > 29);
if ($t21) { continue 2; }
$t22 = ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 536887297) === 0);
if ($t22) { continue 2; }
} while (false);
break;
}
return 167;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
