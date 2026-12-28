<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5054 {
public static function f5054($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 7; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = ($l4 > 16);
if ($t3) { break 1; }
$t4 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 798;
if ($t4) { break 1; }
do {
$t5 = ($l4 === 0);
if ($t5) { break 1; }
$t6 = ($l4 !== 16);
if ($t6) { break 2; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4971::f4971(unpack('V', $__astroCompiler_M, $t7)[1], $l1, $l2);
break 3;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4916::f4916(((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF, 1141912);
$l2 = $t9;
$t10 = $l3 + 8; $t11 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 12; $t13 = ($l3 + 7) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
$t14 = $l2;
if ($t14) { break 1; }
C4809::f4809(($l3 + 8) & 0xFFFFFFFF, $l1);
break 3;
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l0, 40);
C4809::f4809(($l3 + 8) & 0xFFFFFFFF, $l1);
C4747::f4747($l0, 41);
break 2;
} while (false);
$t15 = C4810::f4810($l0);
C4780::f4780($t15, $l1, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
