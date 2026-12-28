<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4106 {
public static function f4106($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
$l7 = $l4 & 255;
$t0 = ((($l7 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t0) { break 1; }
do {
$t1 = ($l7 === 37);
if ($t1) { break 1; }
$t2 = ($l7 !== 15);
if ($t2) { break 3; }
$l4 = 16;
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C2779::f2779(unpack('V', $__astroCompiler_M, $t3)[1], $l2, $l3, 0, $l5);
$l5 = $t4;
break 3;
} while (false);
$l4 = 16;
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C2779::f2779(unpack('V', $__astroCompiler_M, $t5)[1], $l2, $l3, 1, $l5);
$l5 = $t6;
break 2;
} while (false);
C4107::f4107(($l6 + 8) & 0xFFFFFFFF, $l4, $l5);
$l4 = 16;
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l6 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l6 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C2779::f2779(unpack('V', $__astroCompiler_M, $t7)[1], $l2, $l3, ord($__astroCompiler_M[$t8]), unpack('V', $__astroCompiler_M, $t9)[1]);
$l5 = $t10;
} while (false);
$t11 = $l0 + 4; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$__astroCompiler_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
