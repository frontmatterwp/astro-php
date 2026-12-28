<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1562 {
public static function f1562($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 848; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
C3006::f3006(($l0 + 720) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$t2 = $l0 + 476; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
C3227::f3227(($l0 + 476) & 0xFFFFFFFF, $l1, $l3);
} while (false);
C3228::f3228(($l0 + 644) & 0xFFFFFFFF, $l1, $l2);
do {
$t4 = $l0 + 848; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l0 + 784; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = 0 + 1095248; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 784; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l0 + 792; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = 0 + 1095256; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 792; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 56; $t15 = $l5; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 48; $t17 = $l4; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$l0 = ($l2 + 128) & 0xFFFFFFFF;
C3219::f3219($l3, ($l3 + 48) & 0xFFFFFFFF);
$l1 = ($l3 + 52) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C3220::f3220(($l3 + 48) & 0xFFFFFFFF, $l3);
$t18 = $l3 + 52; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 4294967295);
if ($t19) { break 2; }
$t20 = $l3 + 48; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C1321::f1321($l0, unpack('V', $__astroCompiler_M, $t20)[1], $l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3217::f3217($l3);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
