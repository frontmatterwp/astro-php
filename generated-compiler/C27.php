<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C27 {
public static function f27($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = ($l4 !== $l6);
if ($t0) { break 1; }
do {
$t1 = ($l4 === 0);
if ($t1) { break 1; }
C26::f26($l0, $l1, $l3, $l4);
break 4;
} while (false);
$t2 = $l0; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
break 3;
} while (false);
$l7 = ($l3 + $l6) & 0xFFFFFFFF;
$l8 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l8;
$t4 = $l7; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l9 = ord($__astroCompiler_M[$t4]);
$t5 = $l9 + 1143213; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
$t6 = ($l7 === 0);
if ($t6) { continue 1; }
break;
}
do {
$t7 = ($l8 === 1);
if ($t7) { break 1; }
C26::f26($l0, $l1, $l3, ($l8 + 4294967295) & 0xFFFFFFFF);
$t8 = $l0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 255);
if ($t9) { break 2; }
} while (false);
do {
do {
$t10 = ($l7 !== 117);
if ($t10) { break 1; }
$t11 = $l5 + 8; $t12 = 808482140; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l9 & 15) + 1143469; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l5 + 13; $t15 = ord($__astroCompiler_M[$t13]); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = ($l9 >> (4 & 31)) + 1143469; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l5 + 12; $t18 = ord($__astroCompiler_M[$t16]); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
C26::f26($l0, $l1, ($l5 + 8) & 0xFFFFFFFF, 6);
break 2;
} while (false);
$t19 = $l5 + 15; $t20 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l5 + 14; $t22 = 92; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
C26::f26($l0, $l1, ($l5 + 14) & 0xFFFFFFFF, 2);
} while (false);
$l4 = ($l4 - $l8) & 0xFFFFFFFF;
$l3 = ($l3 + $l8) & 0xFFFFFFFF;
$t23 = $l0; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) === 255);
if ($t24) { continue 2; }
} while (false);
break;
}
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
