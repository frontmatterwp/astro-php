<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9779 {
public static function f9779($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C11222::f11222(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1]);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
break 2;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('g', $__astroCompiler_M, $t5)[1];
$l3 = (($l3 == (0.0))) ? (__copysign((0.0), $l3)) : ((($l3 != $l3)) ? (NAN) : (__copysign((1.0), $l3)));
$l1 = 1;
} while (false);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
__stb($__astroCompiler_M, $t8, pack('g', $t9));
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
