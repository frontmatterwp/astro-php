<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11245 {
public static function f11245($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l3) >> (31 & 31)) & 0xFFFFFFFF) & (($l3 + 2147483649) & 0xFFFFFFFF);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
$t2 = $l2 + 12; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = C11795::f11795($l1, 1217304, 28, 1212818, 3, ($l2 + 12) & 0xFFFFFFFF, 1217288);
$l0 = $t4;
break 5;
} while (false);
$t5 = C11800::f11800($l1, 1217332, 8);
$l0 = $t5;
break 4;
} while (false);
$t6 = C11800::f11800($l1, 1217340, 22);
$l0 = $t6;
break 3;
} while (false);
$t7 = C11800::f11800($l1, 1217362, 23);
$l0 = $t7;
break 2;
} while (false);
$t8 = C11800::f11800($l1, 1217385, 30);
$l0 = $t8;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
