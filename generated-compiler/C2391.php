<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2391 {
public static function f2391($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 1;
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l4 = 1;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 268435455);
if ($t2) { break 1; }
C3152::f3152(($l3 + 8) & 0xFFFFFFFF, $l0, 4, ($l2 << (3 & 31)) & 0xFFFFFFFF);
do {
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
$t5 = $l3 + 9; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
break 2;
} while (false);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l0 + 8; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l4 = 2;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
