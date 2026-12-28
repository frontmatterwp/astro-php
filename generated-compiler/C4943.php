<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4943 {
public static function f4943($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l4 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l5, 60);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4936::f4936(((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 20) & 0xFFFFFFFF);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$t8 = $l4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { break 2; }
C4748::f4748($l1);
break 3;
} while (false);
do {
$t10 = $l0 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 1; }
C4748::f4748($l1);
C4747::f4747($l5, 47);
} while (false);
C4747::f4747($l5, 62);
C5931::f5931($l3, ($l0 + 12) & 0xFFFFFFFF);
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l4 === 0);
if ($t14) { break 2; }
C4948::f4948($l6, $l1, $l2);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t15 = $l0 + 28; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$t17 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
C5201::f5201($l5, 1141528, 2);
$t19 = $l0 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C4936::f4936(((unpack('V', $__astroCompiler_M, $t19)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
C4747::f4747($l5, 62);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C4769::f4769($l1);
} while (false);
C4947::f4947($l4, $l1, $l2);
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
