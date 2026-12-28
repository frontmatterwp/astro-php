<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6591 {
public static function f6591($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 7; } else { break 1; }
} while (false);
$t2 = C6720::f6720($l3, $l2);
$l2 = $t2;
break 7;
} while (false);
$t3 = C6337::f6337($l3, $l2);
$l2 = $t3;
break 6;
} while (false);
$t4 = C6338::f6338($l3, $l2);
$l2 = $t4;
break 5;
} while (false);
$t5 = C6718::f6718($l3, $l2);
$l2 = $t5;
break 4;
} while (false);
$t6 = C6341::f6341($l3, $l2);
$l2 = $t6;
break 3;
} while (false);
$t7 = C6721::f6721($l3, $l2);
$l2 = $t7;
break 2;
} while (false);
$t8 = C6722::f6722($l3, $l2);
$l2 = $t8;
} while (false);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
