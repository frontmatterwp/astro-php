<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3860 {
public static function f3860($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
do {
$l2 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = C3866::f3866($l2);
$t1 = (($t0 & 16776961) === 3026433);
if ($t1) { break 1; }
$l2 = 101;
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 52; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ($l3 === (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 2; }
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((((ord($__astroCompiler_M[$t5])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t6) { break 2; }
$t7 = C4479::f4479($l0);
$l2 = $t7;
break 2;
} while (false);
C4480::f4480(($l1 + 8) & 0xFFFFFFFF, $l2);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967295);
if ($t9) { break 2; }
$l2 = 102;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
C11809::f11809(1115060);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
