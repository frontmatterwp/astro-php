<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11754 {
public static function f11754($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l15 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = ($l15 === 0);
if ($t1) { break 1; }
$t2 = !__ltu64($l15, 2305843009213693952);
if ($t2) { break 2; }
$t3 = ($l3 === 0);
if ($t3) { break 3; }
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$l16 = __clz64($l15);
$l6 = (((ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8))) - (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = __divs32((((__mul32((__s16_32(((4294967200 - $l6) & 0xFFFFFFFF) & 65535)), 80)) + 86960) & 0xFFFFFFFF), 2126);
$t5 = ($l1 > 80);
if ($t5) { break 4; }
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$t6 = $l1 + 1277392; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
C11867::f11867($l5, unpack('P', $__astroCompiler_M, $t6)[1], 0, $l15 << ($l16 & 63), 0);
$t7 = $l5; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l15 = __add64((__shru64((unpack('P', $__astroCompiler_M, $t7)[1]), 63)), (unpack('P', $__astroCompiler_M, $t8)[1]));
$t9 = $l1 + 1277400; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$l7 = (4294967232 - (($l6 + ((ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8)))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = $l7;
$l8 = ((__shru64($l15, $l16)) & 0xFFFFFFFF);
$t10 = $l1 + 1277402; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$l1 = (ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8));
do {
$l17 = 1 << ($l16 & 63);
$l18 = __add64($l17, -1);
$l16 = $l18 & $l15;
$t11 = (((int)(($l16 === 0))) === 0);
if ($t11) { break 1; }
$t12 = ($l3 > 10);
if ($t12) { break 8; }
$t13 = (((($l3 << (2 & 31)) & 0xFFFFFFFF) + 1279544) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) > $l8);
if ($t14) { break 8; }
} while (false);
$l9 = $l7 & 63;
do {
$t15 = ($l8 < 10000);
if ($t15) { break 1; }
$t16 = ($l8 < 1000000);
if ($t16) { break 6; }
do {
$t17 = ($l8 < 100000000);
if ($t17) { break 1; }
$l6 = (int)(($l8 < 1000000000));
$l10 = ($l6) ? 8 : 9;
$l6 = ($l6) ? 100000000 : 1000000000;
break 8;
} while (false);
$l6 = (int)(($l8 < 10000000));
$l10 = ($l6) ? 6 : 7;
$l6 = ($l6) ? 1000000 : 10000000;
break 7;
} while (false);
do {
$t18 = ($l8 < 100);
if ($t18) { break 1; }
$l6 = (int)(($l8 < 1000));
$l10 = ($l6) ? 2 : 3;
$l6 = ($l6) ? 100 : 1000;
break 7;
} while (false);
$l10 = (int)(($l8 > 9));
$l6 = ($l10) ? 10 : 1;
break 6;
} while (false);
C11753::f11753(1278688, 28, 1278716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278732, 36, 1278768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1259684, 33, 1278784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, 81, 1278800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (int)(($l8 < 100000));
$l10 = ($l6) ? 4 : 5;
$l6 = ($l6) ? 10000 : 100000;
} while (false);
$l19 = $l9;
do {
do {
$l11 = __s16_32((((($l10 - $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) & 65535);
$l1 = __s16_32($l4 & 65535);
$t19 = (__s32($l11) <= __s32($l1));
if ($t19) { break 1; }
$l12 = $l7 & 65535;
$l13 = (((($l11 - $l1) & 0xFFFFFFFF) < $l3)) ? (__s16_32((($l11 - $l4) & 0xFFFFFFFF) & 65535)) : $l3;
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l9 = __remu($l8, $l6);
$l1 = 0;
break 2;
} while (false);
C11833::f11833($l0, $l2, $l3, 0, $l11, $l4, __divu64($l15, 10), $l6 << ($l19 & 63), $l17);
break 3;
} while (false);
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l9;
$t20 = (($l2 + $l1) & 0xFFFFFFFF); $t21 = ((__divu($l8, $l6)) + 48) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = ($l14 === $l1);
if ($t22) { break 4; }
$t23 = ($l10 === $l1);
if ($t23) { break 2; }
do {
$t24 = ($l6 < 10);
if ($t24) { break 1; }
$l6 = __divu($l6, 10);
$l9 = __remu($l7, $l6);
$l8 = $l7;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t25 = ($l3 === $l1);
if ($t25) { break 4; }
continue 2;
} while (false);
break;
}
C11819::f11819(1278816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l20 = ((($l12 + 4294967295) & 0xFFFFFFFF) & 63);
$l15 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t26 = ((__shru64($l15, $l20)) === 0);
if ($t26) { break 1; }
$t27 = $l0; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 7;
} while (false);
$t29 = ($l1 >= $l3);
if ($t29) { break 4; }
$l16 = __mul64($l16, 10);
$t30 = (($l2 + $l1) & 0xFFFFFFFF); $t31 = ((((__shru64($l16, $l19)) & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$l15 = __mul64($l15, 10);
$l16 = $l16 & $l18;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t32 = ($l13 !== $l1);
if ($t32) { continue 1; }
break;
}
C11833::f11833($l0, $l2, $l3, $l13, $l11, $l4, $l16, $l17, $l15);
break 5;
} while (false);
C11779::f11779($l3, $l3, 1278832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11833::f11833($l0, $l2, $l3, $l13, $l11, $l4, __add64(($l7 << ($l19 & 63)), $l16), $l6 << ($l19 & 63), $l17);
break 3;
} while (false);
C11779::f11779($l1, $l3, 1278848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l0; $t34 = 0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
