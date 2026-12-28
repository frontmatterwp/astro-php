<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2800 {
public static function f2800($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l8 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
do {
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
C1075::f1075(($l8 + 40) & 0xFFFFFFFF, $l4, $l7);
$t1 = $l8 + 44; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
C1075::f1075(($l8 + 32) & 0xFFFFFFFF, $l3, $l7);
$l4 = 15;
$t3 = $l8 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C2801::f2801(unpack('V', $__astroCompiler_M, $t3)[1], $l5, $l6, $l7);
C2802::f2802(($l8 + 24) & 0xFFFFFFFF, $l2, 15, $t4, 0, 0, $l7);
$t5 = $l8 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
break 3;
} while (false);
C2803::f2803(($l8 + 16) & 0xFFFFFFFF, $l2, $l5, $l6, 0, 0, $l7);
$l4 = 15;
$t6 = $l8 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
break 2;
} while (false);
C2804::f2804(($l8 + 8) & 0xFFFFFFFF, $l1, $l2, $l5, $l6, 0, 0, $l7);
$l4 = 25;
$t7 = $l8 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
} while (false);
$t8 = $l0; $t9 = $l4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l0 + 4; $t11 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$__astroCompiler_G0 = ($l8 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
