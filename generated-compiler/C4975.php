<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4975 {
public static function f4975($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 61; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139802, 8);
} while (false);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
C5201::f5201($l3, ($l4) ? 1140794 : 1140788, ($l4) ? 9 : 6);
C4754::f4754($l1);
C5026::f5026(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t3 = $l0 + 44; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = ($l4 === 2);
if ($t4) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t5 = (($l4 & 1) === 0);
if ($t5) { break 1; }
C4748::f4748($l1);
$t6 = $l0 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C5027::f5027(unpack('V', $__astroCompiler_M, $t6)[1], $l1, $l2);
break 4;
} while (false);
C4747::f4747($l3, 46);
$t7 = $l0 + 48; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C5026::f5026(((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
$t8 = $l0 + 48; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 44; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l4 = ord($__astroCompiler_M[$t9]);
$t10 = ($l4 !== 2);
if ($t10) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4799::f4799($l1);
} while (false);
$t11 = $l1 + 400; $t12 = 0; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
