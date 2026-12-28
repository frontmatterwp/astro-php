<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3043 {
public static function f3043($l0, $l1) {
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
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C2972::f2972($l0);
$l3 = $t0;
$t1 = $l0 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + 24) & 0xFFFFFFFF;
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = ($l6 + (__mul32((unpack('V', $__astroCompiler_M, $t4)[1]), 48))) & 0xFFFFFFFF;
$t5 = $l0 + 32; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l8 = ord($__astroCompiler_M[$t5]);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t6 = ($l6 === $l7);
if ($t6) { break 1; }
$l5 = ($l6 + 24) & 0xFFFFFFFF;
$l9 = ($l6 + 48) & 0xFFFFFFFF;
$l6 = $l9;
$t7 = C3044::f3044($l5);
$t8 = ($t7 === 0);
if ($t8) { continue 3; }
$t9 = (($l8 & 1) === 0);
if ($t9) { break 2; }
$t10 = $l0 + 32; $t11 = 0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
C2739::f2739(($l2 + 8) & 0xFFFFFFFF, $l4);
do {
do {
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
$t13 = ($l6 === 6);
if ($t13) { break 1; }
$t14 = ($l6 !== 255);
if ($t14) { break 2; }
C11809::f11809(1101412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l1 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l6 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l6 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = $l6 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C2773::f2773($l2, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1], ord($__astroCompiler_M[$t19]), unpack('V', $__astroCompiler_M, $t20)[1]);
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C2734::f2734($l4, 12, unpack('V', $__astroCompiler_M, $t21)[1]);
break 3;
} while (false);
C11769::f11769(1101428, 237, 1101548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l8 = 0;
C3045::f3045(0, ($l9 + 4294967272) & 0xFFFFFFFF, $l4, $l3, $l1);
$l6 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
