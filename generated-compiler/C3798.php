<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3798 {
public static function f3798($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 1; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l3 = ((ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8))) & 65279;
$t3 = ($l3 === 43136);
if ($t3) { break 1; }
$l0 = ($l2 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3799::f3799(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t6)[1], ($l2 - $l0) & 0xFFFFFFFF, $l0, ((unpack('V', $__astroCompiler_M, $t9)[1]) - $l0) & 0xFFFFFFFF);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l0 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 3) & 0xFFFFFFFF;
} while (false);
$t11 = $l1; $t12 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return (int)(($l3 !== 43136));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
