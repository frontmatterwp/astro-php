<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4054 {
public static function f4054($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
$l1 = $l1 & 255;
$t0 = ($l1 !== 5);
if ($t0) { break 1; }
$t1 = $l2 & 4;
if ($t1) { break 2; }
} while (false);
$t2 = ($l1 !== 88);
if ($t2) { break 2; }
$t3 = (($l2 & 2) === 0);
if ($t3) { break 2; }
C3985::f3985($l5, $l0);
$l2 = 0;
do {
$t4 = $l5 + 9; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 1; }
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = C4060::f4060(ord($__astroCompiler_M[$t6]));
$l2 = $t7;
} while (false);
$t8 = C4132::f4132(1115357, 5, $l3, $l4, $l2);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t8);
break 2;
} while (false);
$t9 = C4133::f4133(1115352, 5, $l3, $l4);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t9);
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
