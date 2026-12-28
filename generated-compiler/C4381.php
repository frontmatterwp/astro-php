<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4381 {
public static function f4381($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t1) { break 1; }
do {
do {
$l5 = $l4 & 255;
$t2 = ($l5 + 4294967245) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 2; } elseif ($t2 === 8) { break 2; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 3; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 3; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 3; } elseif ($t2 === 17) { break 3; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 3; } elseif ($t2 === 20) { break 3; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 3; } elseif ($t2 === 23) { break 3; } elseif ($t2 === 24) { break 2; } elseif ($t2 === 25) { break 3; } elseif ($t2 === 26) { break 2; } elseif ($t2 === 27) { break 3; } elseif ($t2 === 28) { break 2; } elseif ($t2 === 29) { break 2; } elseif ($t2 === 30) { break 2; } elseif ($t2 === 31) { break 2; } elseif ($t2 === 32) { break 2; } elseif ($t2 === 33) { break 2; } elseif ($t2 === 34) { break 2; } elseif ($t2 === 35) { break 2; } elseif ($t2 === 36) { break 2; } elseif ($t2 === 37) { break 2; } elseif ($t2 === 38) { break 3; } elseif ($t2 === 39) { break 3; } elseif ($t2 === 40) { break 3; } elseif ($t2 === 41) { break 3; } else { break 1; }
} while (false);
do {
$l6 = ($l5 + 4294967290) & 0xFFFFFFFF;
$t3 = ($l6 > 30);
if ($t3) { break 1; }
$t4 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 1378091009;
if ($t4) { break 3; }
$t5 = ($l6 !== 16);
if ($t5) { break 1; }
$l3 = $l1 ^ 1;
break 3;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t6 === 0) { break 8; } elseif ($t6 === 1) { break 8; } elseif ($t6 === 2) { break 8; } elseif ($t6 === 3) { break 2; } elseif ($t6 === 4) { break 7; } elseif ($t6 === 5) { break 3; } elseif ($t6 === 6) { break 7; } elseif ($t6 === 7) { break 7; } elseif ($t6 === 8) { break 7; } elseif ($t6 === 9) { break 7; } elseif ($t6 === 10) { break 7; } elseif ($t6 === 11) { break 7; } elseif ($t6 === 12) { break 8; } else { break 1; }
} while (false);
$l0 = ($l5 + 4294967153) & 0xFFFFFFFF;
$t7 = ($l0 > 20);
if ($t7) { break 5; }
$t8 = ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 1703937) === 0);
if ($t8) { break 5; }
break 7;
} while (false);
$t9 = $l1;
if ($t9) { break 2; }
$t10 = C3631::f3631($l0);
$l3 = $t10;
break 6;
} while (false);
$t11 = ($l1 === 0);
if ($t11) { break 2; }
} while (false);
$l3 = 0;
break 4;
} while (false);
C3985::f3985($l2, $l0);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l3 = (int)((((((ord($__astroCompiler_M[$t12])) + 107) & 0xFFFFFFFF) & 255) < 11));
break 3;
} while (false);
$t13 = ($l5 === 102);
if ($t13) { break 2; }
$t14 = ($l5 === 126);
if ($t14) { break 2; }
} while (false);
$t15 = C4097::f4097($l4);
$l3 = $t15;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
