<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11506 {
public static function f11506($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 10;
$l4 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l2 + 12; $t3 = 999; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
$t4 = C11502::f11502(($l2 + 8) & 0xFFFFFFFF, 1233364);
$t5 = ($l4 > $t4);
if ($t5) { break 1; }
do {
do {
$t6 = ($l4 > 9);
if ($t6) { break 1; }
$l5 = $l4;
break 2;
} while (false);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l5 = (__mul32($l4, 5243)) >> (19 & 31);
$t7 = (((((__mul32($l5, 2147483548)) + $l4) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1233058; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$t8 = (($l3 + $l1) & 0xFFFFFFFF); $t9 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8)); if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
} while (false);
do {
do {
$t10 = ($l0 === 0);
if ($t10) { break 1; }
$t11 = ($l5 === 0);
if ($t11) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t12 = (($l1 + $l3) & 0xFFFFFFFF); $t13 = ($l5 & 15) | 48; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
$t14 = $l2 + 8; $t15 = 0; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l2 + 12; $t17 = 10000; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
$t18 = C11502::f11502(($l2 + 8) & 0xFFFFFFFF, 1233416);
$l5 = $t18;
$t19 = ($l5 === 0);
if ($t19) { break 1; }
$l6 = ($l1 + $l3) & 0xFFFFFFFF;
$l7 = __divu($l4, $l5);
$l4 = ($l4 - (__mul32($l7, $l5))) & 0xFFFFFFFF;
$l5 = (__mul32($l4, 5243)) >> (19 & 31);
$t20 = (($l5 << (1 & 31)) & 0xFFFFFFFF) + 1233058; if ($t20 < 0 || $t20 + 2 > $__astroCompiler_N) __oob($t20);
$t21 = (($l6 + 4294967292) & 0xFFFFFFFF); $t22 = (ord($__astroCompiler_M[$t20]) | (ord($__astroCompiler_M[$t20 + 1]) << 8)); if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = (((((__mul32($l5, 2147483548)) + $l4) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + 1233058; if ($t23 < 0 || $t23 + 2 > $__astroCompiler_N) __oob($t23);
$t24 = (($l6 + 4294967294) & 0xFFFFFFFF); $t25 = (ord($__astroCompiler_M[$t23]) | (ord($__astroCompiler_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l4 = $l7;
continue 2;
} while (false);
break;
}
C11820::f11820(1233468);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
