<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4470 {
public static function f4470($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = ($l1 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = C3776::f3776($l1);
C4471::f4471($l1, $l2, $l3 & 1);
$t1 = $l1 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = C3791::f3791($l5);
$l6 = $t2;
$t3 = C3509::f3509($l6);
$t4 = $t3;
if ($t4) { break 1; }
C3774::f3774(($l4 + 8) & 0xFFFFFFFF, $l5, $l3);
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ((((unpack('V', $__astroCompiler_M, $t6)[1]) - $l8) & 0xFFFFFFFF) >= $l3);
if ($t9) { break 1; }
C7213::f7213($l2, $l3);
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('V', $__astroCompiler_M, $t10)[1];
} while (false);
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
__copy($__astroCompiler_M, $l8, $l7, $l3);
} while (false);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l8 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + $l3) & 0xFFFFFFFF;
$t13 = $l2 + 4; $t14 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
$t15 = ($l6 === 92);
if ($t15) { continue 3; }
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$l6 = ($l8 - $l5) & 0xFFFFFFFF;
C3796::f3796($l1, $l5, $l6);
$t17 = $l0 + 4; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t21 = C3776::f3776($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
