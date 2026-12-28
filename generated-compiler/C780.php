<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C780 {
public static function f780($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l1 + 66; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1083690, 6);
} while (false);
$l2 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l2, 1083696, 8);
do {
$t2 = $l1 + 65; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
C11382::f11382($l2, 1083704, 1);
} while (false);
do {
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
C11382::f11382($l2, 1082335, 1);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C11382::f11382($l2, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
} while (false);
C11382::f11382($l2, 1083705, 1);
$t8 = $l1 + 44; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C775::f775($l0, unpack('V', $__astroCompiler_M, $t8)[1]);
C11382::f11382($l2, 1083706, 2);
do {
$t9 = $l1 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l1 === 0);
if ($t10) { break 1; }
C776::f776($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
