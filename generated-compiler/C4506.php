<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4506 {
public static function f4506($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = ($l0 + 76) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 2; }
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = ord($__astroCompiler_M[$t3]);
$t4 = ($l2 !== 95);
if ($t4) { break 1; }
$t5 = C3776::f3776($l0);
$t6 = $l1; $t7 = 1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
do {
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l2 === (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (((((ord($__astroCompiler_M[$t11])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { break 3; }
} while (false);
C3981::f3981($l0);
break 4;
} while (false);
$t13 = (((($l2 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t13) { break 3; }
} while (false);
$t14 = C3776::f3776($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
