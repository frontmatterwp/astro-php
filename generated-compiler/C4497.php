<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4497 {
public static function f4497($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l0 + 80) & 0xFFFFFFFF;
do {
$t0 = $l0 + 136; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 2);
if ($t1) { break 1; }
C3685::f3685(($l2 + 8) & 0xFFFFFFFF);
__copy($__astroCompiler_M, $l3, ($l2 + 8) & 0xFFFFFFFF, 72);
} while (false);
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
C4498::f4498($l2, $l3, $l1, ($l4 - $l1) & 0xFFFFFFFF);
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$l3 = 2;
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = ((($l1 + (unpack('V', $__astroCompiler_M, $t5)[1])) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
$t6 = $l0 + 56; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 64; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 48; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l0 + 176) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
C4496::f4496($t10, unpack('V', $__astroCompiler_M, $t8)[1], ($l1 - $l0) & 0xFFFFFFFF, 2, $l0, ($l4 - $l0) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l0 + 56; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 48; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4495::f4495(unpack('V', $__astroCompiler_M, $t13)[1], ($l4 - (unpack('V', $__astroCompiler_M, $t14)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t15);
$l3 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
