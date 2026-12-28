<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5002 {
public static function f5002($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l4, 96);
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
do {
$t2 = $l3 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 === 0);
if ($t3) { break 1; }
$t4 = $l3 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l6 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4829::f4829($l1, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5003::f5003(($l3 + 24) & 0xFFFFFFFF, $l0, ($l0 + (((unpack('V', $__astroCompiler_M, $t9)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF, ($l6 + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t10 = $l3 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l0 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 40; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$l6 = ($l0 - $l5) & 0xFFFFFFFF;
$l6 = (($l6 > $l0)) ? 0 : $l6;
$t12 = $l3 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l0 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = $l3 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l6 === 0);
if ($t14) { break 2; }
C5201::f5201($l4, 1141600, 2);
C4845::f4845($l1, $l5);
C4747::f4747($l4, 125);
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (($l0 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1]);
$t17 = (($l0 + 8) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (($l0 + 12) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C4829::f4829($l1, unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 32) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4747::f4747($l4, 96);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1141584);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
