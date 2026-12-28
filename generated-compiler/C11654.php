<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11654 {
public static function f11654($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C11645::f11645();
do {
$t0 = C11703::f11703($l0, 61);
$l1 = $t0;
$t1 = ($l1 !== $l0);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = 0;
do {
$l3 = ($l1 - $l0) & 0xFFFFFFFF;
$t2 = (($l0 + $l3) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 1; }
$t4 = 0 + 1280476; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$l4 = ($l4 + 4) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t8 = C11712::f11712($l0, $l1, $l3);
$t9 = $t8;
if ($t9) { break 1; }
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$t10 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 61);
if ($t11) { break 3; }
} while (false);
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t13 = $l1;
if ($t13) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
