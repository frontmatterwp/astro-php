<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4102 {
public static function f4102($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 + 4294967262) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 4; } else { break 1; }
} while (false);
do {
$t3 = ($l0 !== 14);
if ($t3) { break 1; }
$l0 = 6;
break 9;
} while (false);
$t4 = ($l0 === 96);
if ($t4) { break 4; }
$t5 = ($l0 === 112);
if ($t5) { break 5; }
$t6 = ($l0 === 123);
if ($t6) { break 6; }
$t7 = ($l0 === 147);
if ($t7) { break 7; }
} while (false);
$t8 = $l1 + 12; $t9 = 108; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 8; $t11 = ($l1 + 7) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C11769::f11769(1050145, ($l1 + 8) & 0xFFFFFFFF, 1129776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 4;
break 6;
} while (false);
$l0 = 5;
break 5;
} while (false);
$l0 = 2;
break 4;
} while (false);
$l0 = 1;
break 3;
} while (false);
$l0 = 0;
break 2;
} while (false);
$l0 = 3;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
