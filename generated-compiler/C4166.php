<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4166 {
public static function f4166($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l2 = $l0 & 255;
$t2 = ($l2 + 4294967182) & 0xFFFFFFFF;
if ($t2 === 0) { break 6; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 7; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 10; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 11; } else { break 1; }
} while (false);
do {
$t3 = ($l2 + 4294967160) & 0xFFFFFFFF;
if ($t3 === 0) { break 12; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 13; } elseif ($t3 === 4) { break 14; } elseif ($t3 === 5) { break 2; } elseif ($t3 === 6) { break 15; } elseif ($t3 === 7) { break 2; } elseif ($t3 === 8) { break 2; } elseif ($t3 === 9) { break 16; } elseif ($t3 === 10) { break 17; } else { break 1; }
} while (false);
$l0 = 14;
$t4 = ($l2 + 4294967202) & 0xFFFFFFFF;
if ($t4 === 0) { break 17; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } elseif ($t4 === 3) { break 1; } elseif ($t4 === 4) { break 3; } elseif ($t4 === 5) { break 1; } elseif ($t4 === 6) { break 1; } elseif ($t4 === 7) { break 1; } elseif ($t4 === 8) { break 1; } elseif ($t4 === 9) { break 4; } else { break 1; }
} while (false);
$t5 = $l1 + 12; $t6 = 108; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; $t8 = ($l1 + 7) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C11769::f11769(1050206, ($l1 + 8) & 0xFFFFFFFF, 1129840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 12;
break 15;
} while (false);
$l0 = 11;
break 14;
} while (false);
$l0 = 0;
break 13;
} while (false);
$l0 = 2;
break 12;
} while (false);
$l0 = 5;
break 11;
} while (false);
$l0 = 13;
break 10;
} while (false);
$l0 = 10;
break 9;
} while (false);
$l0 = 1;
break 8;
} while (false);
$l0 = 15;
break 7;
} while (false);
$l0 = 7;
break 6;
} while (false);
$l0 = 9;
break 5;
} while (false);
$l0 = 8;
break 4;
} while (false);
$l0 = 4;
break 3;
} while (false);
$l0 = 6;
break 2;
} while (false);
$l0 = 3;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
