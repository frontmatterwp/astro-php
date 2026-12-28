<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10505 {
public static function f10505($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = C8674::f8674($l0, $l1);
$l3 = $t0;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$t2 = $l5; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l6 = ord($__astroCompiler_M[$t2]);
$l7 = (($l1 & 0xFFFFFFFF)) >> (25 & 31);
$t3 = $l5; $t4 = $l7; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (((($l4 + ((unpack('V', $__astroCompiler_M, $t5)[1]) & (($l3 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t7 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 8; $t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) - ($l6 & 1)) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l3 = ($l4 + (__mul32(((0 - $l3) & 0xFFFFFFFF), 40))) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l3 + 4294967256) & 0xFFFFFFFF, $l2, 40);
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 12; $t13 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
