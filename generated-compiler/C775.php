<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C775 {
public static function f775($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 48);
$l5 = 0;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$l7 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t2 = ($l4 === $l5);
if ($t2) { break 1; }
do {
$t3 = $l7 & 1;
if ($t3) { break 1; }
C11382::f11382($l3, 1081542, 2);
} while (false);
$l7 = ($l6 + $l5) & 0xFFFFFFFF;
C5931::f5931($l2, ($l7 + 8) & 0xFFFFFFFF);
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C771::f771($l0, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = (($l7 + 45) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 4; } else { break 5; }
} while (false);
do {
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 1; }
do {
$t10 = $l7 & 1;
if ($t10) { break 1; }
C11382::f11382($l3, 1081542, 2);
} while (false);
C11382::f11382($l3, 1083711, 3);
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C794::f794($l0, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 32) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11382::f11382($l3, 1083943, 8);
break 3;
} while (false);
C11382::f11382($l3, 1083951, 10);
break 2;
} while (false);
C11382::f11382($l3, 1083961, 7);
} while (false);
do {
$t12 = (($l7 + 47) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 1; }
C11382::f11382($l3, 1083968, 9);
} while (false);
do {
$t14 = (($l7 + 46) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 0);
if ($t15) { break 1; }
C11382::f11382($l3, 1083977, 9);
} while (false);
C794::f794($l0, ($l7 + 24) & 0xFFFFFFFF);
do {
$l7 = ($l7 + 36) & 0xFFFFFFFF;
$t16 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) === 0);
if ($t17) { break 1; }
C11382::f11382($l3, 1083930, 3);
$t18 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C772::f772($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
} while (false);
$l5 = ($l5 + 48) & 0xFFFFFFFF;
$l7 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
