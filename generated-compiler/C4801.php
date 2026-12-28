<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4801 {
public static function f4801($l0, $l1, $l2) {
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
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4808::f4808(unpack('V', $__astroCompiler_M, $t2)[1], $l1, $l1);
break 4;
} while (false);
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4887::f4887($l1, unpack('V', $__astroCompiler_M, $t3)[1], 0);
break 3;
} while (false);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 91);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4887::f4887($l1, unpack('V', $__astroCompiler_M, $t4)[1], 0);
C4747::f4747($l4, 93);
break 2;
} while (false);
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 2; }
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l4 === 0);
if ($t9) { break 2; }
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l5, 1141740, 2);
$t12 = $l4 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C5201::f5201($l5, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
C5201::f5201($l5, 1141742, 2);
} while (false);
do {
$t14 = $l0 + 16; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 255);
if ($t15) { break 1; }
C4748::f4748($l1);
C4867::f4867($l1);
C4748::f4748($l1);
C4759::f4759(($l0 + 16) & 0xFFFFFFFF, $l1, 0, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1141724);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
