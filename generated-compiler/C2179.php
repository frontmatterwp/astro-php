<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2179 {
public static function f2179($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 + 4294967284) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 7; } elseif ($t1 === 2) { break 7; } elseif ($t1 === 3) { break 3; } else { break 1; }
} while (false);
do {
$t2 = ($l2 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 6; } else { break 1; }
} while (false);
$t3 = ($l2 === 29);
if ($t3) { break 3; }
break 6;
} while (false);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C3170::f3170(($l0 + 4) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t4)[1]);
break 5;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C3166::f3166(($l0 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
break 4;
} while (false);
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C3169::f3169(($l0 + 4) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t7)[1]);
break 3;
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C3161::f3161(($l0 + 4) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t8)[1]);
break 2;
} while (false);
$t9 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3159::f3159(($l0 + 4) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t9)[1]);
} while (false);
C2323::f2323($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
