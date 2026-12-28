<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10390 {
public static function f10390($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = (int)(($l4 > 1));
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l5) ? $l4 : 1;
$l4 = ($l5) ? (unpack('V', $__astroCompiler_M, $t1)[1]) : $l4;
$t3 = ((($t2 - $l4) & 0xFFFFFFFF) < $l2);
if ($t3) { break 1; }
$l1 = 4294967295;
break 2;
} while (false);
$l2 = ($l4 + $l2) & 0xFFFFFFFF;
C5246::f5246(($l3 + 8) & 0xFFFFFFFF, (int)(($l2 >= $l4)), $l2);
do {
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 1);
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C10842::f10842($l3, $l1, unpack('V', $__astroCompiler_M, $t6)[1]);
$t7 = $l3 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
} while (false);
$t9 = $l0 + 4; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
