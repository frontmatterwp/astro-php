<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7215 {
public static function f7215($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l6 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l7 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
do {
$t3 = ($l2 < $l4);
if ($t3) { break 1; }
$t4 = ($l8 !== $l1);
if ($t4) { break 1; }
$l0 = 0;
$t5 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t5) { break 3; }
$l9 = ($l5 - $l3) & 0xFFFFFFFF;
$t6 = ($l9 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t6) { break 3; }
$t7 = ($l9 > $l1);
if ($t7) { break 1; }
$l0 = (($l8 - $l9) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ($l0 < (unpack('V', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l7 + 16; $t11 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l3 === 0);
if ($t12) { break 3; }
break 2;
} while (false);
do {
do {
$t13 = ($l5 > $l8);
if ($t13) { break 1; }
$l0 = (($l8 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t14 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ($l0 < (unpack('V', $__astroCompiler_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l7 + 16; $t17 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = C7214::f7214($l6, $l4, $l5);
$l0 = $t18;
$t19 = $l0;
if ($t19) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t20 = ($l3 === 0);
if ($t20) { break 2; }
} while (false);
__copy($__astroCompiler_M, $l0, $l1, $l3);
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
