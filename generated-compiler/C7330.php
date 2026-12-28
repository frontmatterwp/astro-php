<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7330 {
public static function f7330($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroCompiler_G0 - 2048) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C7326::f7326(($l1 + 8) & 0xFFFFFFFF, $l1);
$l2 = ($l0 + 8) & 0xFFFFFFFF;
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = 1;
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 1; }
C7338::f7338(((($l1 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
C7271::f7271($l1, $l2);
$l5 = 0;
$t4 = $l1 + 1040; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l0 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C7268::f7268(($l1 + 1040) & 0xFFFFFFFF, $l0, ($l0 + (unpack('V', $__astroCompiler_M, $t7)[1])) & 0xFFFFFFFF);
__copy($__astroCompiler_M, ((($l1 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, ($l1 + 1040) & 0xFFFFFFFF, 1008);
} while (false);
$t8 = $l1 + 24; $t9 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
__copy($__astroCompiler_M, ($l3 + ((($l4 + 7) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, 1016);
$t10 = C7327::f7327(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t10;
$__astroCompiler_G0 = ($l1 + 2048) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
