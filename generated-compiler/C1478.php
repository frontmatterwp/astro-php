<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1478 {
public static function f1478($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l4 = ((($l2 - $l1) & 0xFFFFFFFF) + 4294967260) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
do {
$t3 = (($l1 + 33) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = ($l5 === 2);
if ($t4) { break 1; }
$t5 = (($l1 + 34) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l6 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
__copy($__astroCompiler_M, ($l3 + 12) & 0xFFFFFFFF, $l1, 33);
do {
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l7 !== (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$l8 = ((__divs32($l4, 36)) + 1) & 0xFFFFFFFF;
C1479::f1479($l0, ($l8) ? $l8 : 4294967295);
} while (false);
$l1 = ($l1 + 36) & 0xFFFFFFFF;
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + (__mul32($l7, 36))) & 0xFFFFFFFF;
__copy($__astroCompiler_M, $l8, ($l3 + 12) & 0xFFFFFFFF, 33);
$t10 = $l8 + 34; $t11 = $l6; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l8 + 33; $t13 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l0 + 8; $t15 = ($l7 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l4 = ($l4 + 4294967260) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = ($l1 + 36) & 0xFFFFFFFF;
} while (false);
$t16 = $l3 + 4; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C1480::f1480(($l3 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
