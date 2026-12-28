<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5152 {
public static function f5152($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 402; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$l5 = (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8));
$l6 = __mul32($l3, 12);
$l1 = ((__mul32($l5, 12)) - $l6) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = ((($l4 + $l6) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF;
$l6 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l1;
if ($t2) { break 1; }
$l7 = $l5;
break 3;
} while (false);
$l1 = ($l1 + 4294967284) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t3 = C5153::f5153($l2, $l3);
$l4 = $t3;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
do {
$t4 = $l4 & 255;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { continue 2; } else { break 3; }
} while (false);
break;
}
$l6 = 0;
} while (false);
$t5 = $l0 + 4; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
