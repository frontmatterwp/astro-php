<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7488 {
public static function f7488($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('g', $__astroCompiler_M, $t2)[1];
$l5 = 1206447;
$l6 = 3;
break 5;
} while (false);
$l5 = 1206447;
$l6 = 3;
$t3 = C7470::f7470($l1);
$l3 = $t3;
$t4 = C11697::f11697(__f32($l3 * (100000.0)));
$l4 = $t4;
$t5 = ((__f32($l4 - $l4)) == (0.0));
if ($t5) { break 4; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('g', $__astroCompiler_M, $t6)[1];
$l5 = 1206450;
break 4;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('g', $__astroCompiler_M, $t7)[1];
$l5 = 1206453;
break 2;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('g', $__astroCompiler_M, $t8)[1];
$l5 = 1206457;
} while (false);
$l6 = 4;
} while (false);
C9007::f9007($l0, (($l3 == (0.0))) ? (0.0) : $l3, $l5, $l6, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
