<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6040 {
public static function f6040($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
} while (false);
do {
do {
do {
$l5 = $l2 & 255;
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$t5 = C6048::f6048($l1);
$t6 = $l3 + 8; $t7 = $t5; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3 + 16; $t9 = $l2 & 255; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = C6087::f6087(($l3 + 8) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$l11 = $t10;
C6034::f6034(($l3 + 16) & 0xFFFFFFFF, (__ltu64($l11, 4294967296)) ? (($l11 & 0xFFFFFFFF)) : 4294967295);
C6039::f6039($l3, $l1);
$l5 = __divu(32, $l5);
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l6 > $l7);
if ($t12) { break 3; }
$l4 = $l2 & 31;
$l8 = ((4294967295 << ($l2 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
$l10 = ($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 2;
} while (false);
C11819::f11819(1155652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t14 = ($l9 === $l10);
if ($t14) { break 1; }
$t15 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = (($l1 & 255) >= $l5);
if ($t16) { break 3; }
C3077::f3077(($l3 + 16) & 0xFFFFFFFF, $l2 & $l8);
$l2 = $l2 >> ($l4 & 31);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t17 = ($l6 >= $l7);
if ($t17) { break 1; }
$t18 = $l10; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l1 === 0);
if ($t19) { break 3; }
C3077::f3077(($l3 + 16) & 0xFFFFFFFF, $l1 & $l8);
$l1 = $l1 >> ($l4 & 31);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l6, $l7, 1155684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 16; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l6, $l7, 1155668);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
