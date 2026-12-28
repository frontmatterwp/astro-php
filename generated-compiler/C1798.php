<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1798 {
public static function f1798($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C3289::f3289(($l0 + 852) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) < 2);
if ($t4) { break 1; }
$t5 = $l1 + 32; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
$t7 = $l3 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = ((unpack('V', $__astroCompiler_M, $t7)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l1 === 0);
if ($t9) { break 3; }
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l1 + $l4) & 0xFFFFFFFF;
$t10 = $l0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 6);
if ($t11) { continue 1; }
break;
}
$l1 = ($l0 + 4) & 0xFFFFFFFF;
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 352; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1]);
$t14 = $l2 + 352; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C2773::f2773(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], 0, 0, ord($__astroCompiler_M[$t15]), unpack('V', $__astroCompiler_M, $t16)[1]);
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = 12; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11769::f11769(1110921, 191, 1111016);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
