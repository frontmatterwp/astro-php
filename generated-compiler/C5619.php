<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5619 {
public static function f5619($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C5663::f5663($l0);
C5664::f5664(($l2 + 8) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $t1);
do {
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 < 2);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = (($l4 + 4294967276) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((ord($__astroCompiler_M[$t5])) & 32) === 0);
if ($t6) { break 1; }
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (($l4 + 4294967268) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (($l4 + 4294967272) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l0 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C5647::f5647(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
C5648::f5648($l3, $t14);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
