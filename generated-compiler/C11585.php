<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11585 {
public static function f11585($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
(__indirect($l4, 'I32,I32->'))($l3, $l1);
$l2 = 4;
$l5 = $l1;
do {
do {
$t1 = $l3; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = ((((unpack('P', $__astroCompiler_M, $t1)[1]) ^ -5046843186896832932) | ((unpack('P', $__astroCompiler_M, $t2)[1]) ^ 2648505749699871217)) === 0);
if ($t3) { break 1; }
(__indirect($l4, 'I32,I32->'))($l3, $l1);
do {
$t4 = $l3; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = ((((unpack('P', $__astroCompiler_M, $t4)[1]) ^ -8013314823250896153) | ((unpack('P', $__astroCompiler_M, $t5)[1]) ^ -2929774132220510801)) === 0);
if ($t6) { break 1; }
$l1 = 1235320;
$l2 = 12;
break 3;
} while (false);
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l2 = 8;
} while (false);
$t7 = (($l1 + $l2) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
} while (false);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
