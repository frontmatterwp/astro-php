<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6912 {
public static function f6912($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l6 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
do {
do {
do {
$t2 = ($l2 < $l4);
if ($t2) { break 1; }
$t3 = ($l7 !== $l1);
if ($t3) { break 1; }
$t4 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t4) { break 2; }
$l8 = ($l5 - $l3) & 0xFFFFFFFF;
$t5 = ($l8 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t5) { break 2; }
$t6 = ($l8 > $l1);
if ($t6) { break 1; }
$l2 = (($l7 - $l8) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l2 < (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l6 + 16; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l3 === 0);
if ($t11) { break 5; }
break 4;
} while (false);
do {
$t12 = ($l5 > $l7);
if ($t12) { break 1; }
$l2 = (($l7 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t13 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l2 < (unpack('V', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l6 + 16; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 3;
} while (false);
$t17 = C7214::f7214($l0, $l4, $l5);
$l2 = $t17;
$t18 = $l2;
if ($t18) { break 2; }
} while (false);
C11732::f11732($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = ($l3 === 0);
if ($t19) { break 2; }
} while (false);
__copy($__astroCompiler_M, $l2, $l1, $l3);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
