<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4819 {
public static function f4819($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = $l1 + 14; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = (($l4 & 1) === 0);
if ($t2) { break 1; }
C4831::f4831(($l3 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 0);
if ($t4) { break 2; }
do {
$t5 = $l3 + 9; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((ord($__astroCompiler_M[$t5])) & 255) + 4294967287) & 0xFFFFFFFF;
if ($t6 === 0) { break 3; } elseif ($t6 === 1) { break 2; } else { break 1; }
} while (false);
C4830::f4830($l0);
} while (false);
C4745::f4745($l0);
} while (false);
C4828::f4828($l0, $l1);
do {
do {
$t7 = ($l2 === 1);
if ($t7) { break 1; }
$l5 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l4 = ($l5 + 4294967264) & 0xFFFFFFFF;
$l2 = ($l1 + 16) & 0xFFFFFFFF;
$l1 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967264) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = (($l2 + 14) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (ord($__astroCompiler_M[$t9])) & 1;
if ($t10) { break 2; }
$t11 = C4832::f4832($l2);
$t12 = $t11;
if ($t12) { break 3; }
C4748::f4748($l0);
break 4;
} while (false);
$t13 = (($l1 + 4294967278) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = ord($__astroCompiler_M[$t13]);
$t14 = $l2 & 1;
if ($t14) { break 5; }
do {
$t15 = C4832::f4832($l5);
$t16 = $t15;
if ($t16) { break 1; }
C4748::f4748($l0);
break 7;
} while (false);
C4830::f4830($l0);
break 6;
} while (false);
C4830::f4830($l0);
C4745::f4745($l0);
break 2;
} while (false);
C4830::f4830($l0);
} while (false);
C4828::f4828($l0, $l2);
$l4 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4830::f4830($l0);
C4745::f4745($l0);
} while (false);
C4828::f4828($l0, $l5);
$t17 = (($l1 + 4294967276) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) === 0);
if ($t18) { break 2; }
$t19 = $l2 & 2;
if ($t19) { break 2; }
$t20 = $l0 + 398; $t21 = 1; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
break 3;
} while (false);
$t22 = $l1 + 12; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 0);
if ($t23) { break 1; }
$t24 = $l4 & 2;
if ($t24) { break 1; }
$t25 = $l0 + 398; $t26 = 1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
break 2;
} while (false);
C4830::f4830($l0);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
