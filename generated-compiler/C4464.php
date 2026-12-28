<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4464 {
public static function f4464($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4112::f4112(($l4 + 12) & 0xFFFFFFFF, $l0);
$l5 = 0;
$t0 = $l4 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = C3601::f3601($l0, 101);
$t3 = $t2;
if ($t3) { break 1; }
$l5 = 1;
$t4 = C4454::f4454($l0);
$l6 = $t4;
break 2;
} while (false);
$t5 = $l0 + 288; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 60; $t7 = 0; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l4 + 44; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C4464::f4464($l0, $l6, $l2, ($l4 + 44) & 0xFFFFFFFF);
$l6 = $t10;
} while (false);
C3735::f3735($l0, $l3, 1, 1);
$t11 = $l0 + 544; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 548; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$t14 = C4468::f4468(unpack('V', $__astroCompiler_M, $t11)[1], $l1, unpack('V', $__astroCompiler_M, $t12)[1], ($l4 + 8) & 0xFFFFFFFF, $l5, $l6, $l2, ((ord($__astroCompiler_M[$t13]) | (ord($__astroCompiler_M[$t13 + 1]) << 8))) & 1);
$l0 = $t14;
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
