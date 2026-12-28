<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3949 {
public static function f3949($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = 0;
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = (((unpack('P', $__astroCompiler_M, $t1)[1]) & 256) !== 0);
if ($t2) { break 1; }
$t3 = $l3;
if ($t3) { break 2; }
} while (false);
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 308; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C3784::f3784(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], $l3, 1117392);
do {
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = C7186::f7186($l1, $l5, 1117408, 7);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = C7186::f7186($l1, $l5, 1117415, 7);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = C7186::f7186($l1, $l5, 1117422, 7);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = C7186::f7186($l1, $l5, 1117429, 7);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$t16 = $l0 + 4; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 8; $t19 = ($l3 + 7) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l4 = 1;
} while (false);
$t20 = $l0; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
