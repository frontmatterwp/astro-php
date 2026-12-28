<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7955 {
public static function f7955($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0.0;
$l4 = 0.0;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('g', $__astroCompiler_M, $t1)[1];
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$l3 = __f32($l3 * $l3);
$l1 = 1;
break 3;
} while (false);
do {
do {
$t6 = ($l2 === 0);
if ($t6) { break 1; }
$l3 = __f32(__fdiv($l3, (1000.0)));
$l3 = __f32($l3 * $l3);
break 2;
} while (false);
$l3 = __f32($l3 * $l3);
} while (false);
$l1 = 0;
break 2;
} while (false);
$l3 = __f32($l3 * (1000.0));
$l3 = __f32($l3 * $l3);
$l1 = 1;
} while (false);
$t7 = $l0; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = __f32($l4 + $l3); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
__stb($__astroCompiler_M, $t9, pack('g', $t10));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
