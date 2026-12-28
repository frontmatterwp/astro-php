<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11740 {
public static function f11740($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
$l4 = $l2 >> (1 & 31);
break 2;
} while (false);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$l5 = 0;
$l6 = $l1;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l6 + 1) & 0xFFFFFFFF;
do {
do {
$t3 = (__s32((__s8_32($l4 & 255))) > __s32(4294967295));
if ($t3) { break 1; }
do {
$t4 = (($l4 & 255) !== 128);
if ($t4) { break 1; }
$t5 = $l6; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l4 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
$l5 = ($l5 + $l4) & 0xFFFFFFFF;
$l6 = ((($l6 + $l4) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
break 3;
} while (false);
$l8 = __rotl32(($l4 & 3), 32 - (8 & 31));
$l6 = ((((($l6 + ((((($l8 << (5 & 31)) & 0xFFFFFFFF) & 1073741824) | (($l8 << (7 & 31)) & 0xFFFFFFFF)) >> (29 & 31))) & 0xFFFFFFFF) + (($l4 >> (1 & 31)) & 2)) & 0xFFFFFFFF) + (($l4 >> (2 & 31)) & 2)) & 0xFFFFFFFF;
$l7 = ((int)(($l5 === 0))) | $l7;
break 2;
} while (false);
$l4 = $l4 & 255;
$l6 = ($l6 + $l4) & 0xFFFFFFFF;
$l5 = ($l5 + $l4) & 0xFFFFFFFF;
} while (false);
$t6 = $l6; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
$t7 = $l4;
if ($t7) { continue 1; }
break;
}
$l4 = 0;
$t8 = $l7 & ((int)(($l5 < 16)));
if ($t8) { break 1; }
$l7 = 0;
$l4 = ($l5 << (1 & 31)) & 0xFFFFFFFF;
$t9 = (__s32($l4) < __s32(0));
if ($t9) { break 5; }
} while (false);
$t10 = $l4;
if ($t10) { break 2; }
} while (false);
$l6 = 1;
$l4 = 0;
break 2;
} while (false);
C73::f73();
$l7 = 1;
$t11 = C69::f69($l4, 1);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 8; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 4; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = C11768::f11768($l3, 1253580, $l1, $l2);
$t20 = ($t19 === 0);
if ($t20) { break 2; }
C11813::f11813(1253620, 86, ($l3 + 15) & 0xFFFFFFFF, 1253604, 1253708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11727::f11727($l7, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
