<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10473 {
public static function f10473($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
$t0 = $l0 + 128; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = (int)(($l5 > 16));
$t1 = (($l0 + (($l6) ? 4 : 128)) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l7 === (($l6) ? $l5 : 16));
if ($t2) { break 1; }
$l4 = ($l6) ? $l4 : (($l0 + 128) & 0xFFFFFFFF);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = ($l6) ? (unpack('V', $__astroCompiler_M, $t3)[1]) : $l0;
break 2;
} while (false);
C10844::f10844($l0);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
} while (false);
do {
$t6 = ($l7 < $l1);
if ($t6) { break 1; }
$l0 = ($l0 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t7 = ($l7 <= $l1);
if ($t7) { break 1; }
$l1 = ((($l7 - $l1) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, ($l0 + 8) & 0xFFFFFFFF, $l0, $l1);
} while (false);
$t9 = $l4; $t10 = ($l7 + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
return;
} while (false);
C11753::f11753(1215200, 20, 1215220);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
