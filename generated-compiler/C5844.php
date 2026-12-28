<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5844 {
public static function f5844($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = C5794::f5794($l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
$t2 = $l0 + 28; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 6; } elseif ($t3 === 3) { break 4; } else { break 6; }
} while (false);
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C5845::f5845(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$t7 = ($t6 === 0);
if ($t7) { break 5; }
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C5845::f5845(unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$t11 = ($t10 === 0);
if ($t11) { break 4; }
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = C5313::f5313(1150614, 58);
$t15 = C6882::f6882($t14, 1150672, 23);
$t16 = C6877::f6877($t15, $l0, $l2);
$l0 = $t16;
break 2;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C5845::f5845(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
$t20 = ($t19 === 0);
if ($t20) { break 2; }
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C5810::f5810(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
$l0 = $t23;
} while (false);
C5648::f5648($l1, $l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
