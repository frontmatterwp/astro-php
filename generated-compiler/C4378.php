<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4378 {
public static function f4378($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 1;
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 2; } else { break 1; }
} while (false);
$t2 = ($l3 === 27);
if ($t2) { break 5; }
$t3 = ($l3 !== 49);
if ($t3) { break 4; }
C3612::f3612($l1, $l0);
C3604::f3604($l0);
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 27);
if ($t5) { break 2; }
break 3;
} while (false);
C3612::f3612($l1, $l0);
C3604::f3604($l0);
$t6 = $l0 + 296; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l3 = ord($__astroCompiler_M[$t6]);
$t7 = ($l3 === 102);
if ($t7) { break 1; }
$t8 = ($l3 === 133);
if ($t8) { break 1; }
$t9 = C4417::f4417($l0);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
do {
$t11 = $l0 + 296; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l3 = ((ord($__astroCompiler_M[$t11])) + 4294967197) & 0xFFFFFFFF;
$t12 = ($l3 > 27);
if ($t12) { break 1; }
$t13 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 134217747;
if ($t13) { break 2; }
} while (false);
$t14 = C3601::f3601($l0, 133);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
$t16 = $l0 + 296; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) !== 148);
if ($t17) { break 2; }
} while (false);
C3614::f3614($l0, $l1);
break 3;
} while (false);
C3614::f3614($l0, $l1);
} while (false);
$l2 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
