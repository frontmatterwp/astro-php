<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5230 {
public static function f5230($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = ((($l2 & 0xFFFFFFFF)) + 4294966221) & 0xFFFFFFFF;
$l6 = __mul32($l5, 315653);
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l3 = (__s32((($l6 + 4294836224) & 0xFFFFFFFF)) >> (20 & 31)) & 0xFFFFFFFF;
C5231::f5231(($l4 + 48) & 0xFFFFFFFF, $l3 ^ 4294967295);
$t1 = $l4 + 48; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 56; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l5 = (((((__mul32($l3, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
C5232::f5232(($l4 + 48) & 0xFFFFFFFF, $l2, unpack('P', $__astroCompiler_M, $t2)[1], $l1 << (((($l5 + 7) & 0xFFFFFFFF)) & 63));
$t3 = $l4 + 48; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 56; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l1 = ($l9 << (58 & 63)) | (__shru64((unpack('P', $__astroCompiler_M, $t4)[1]), 6));
C11867::f11867(($l4 + 32) & 0xFFFFFFFF, $l1, 0, 10, 0);
$l2 = __shru64($l2, (((0 - $l5) & 0xFFFFFFFF)));
$l10 = __shru64($l2, 1);
C11867::f11867(($l4 + 16) & 0xFFFFFFFF, __sub64($l1, $l10), 0, 10, 0);
$l7 = (int)(__ltu64(($l1 ^ -1), $l2));
$l5 = $l7 | ((int)(__ltu64($l1, $l10)));
$t5 = $l4 + 40; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 32; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('P', $__astroCompiler_M, $t6)[1];
$l6 = (((__add64((unpack('P', $__astroCompiler_M, $t5)[1]), (((int)(__ltu64((__add64($l1, 9223372036854775806)), $l1)))))) & 0xFFFFFFFF)) & 255;
$t7 = $l4 + 24; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('P', $__astroCompiler_M, $t8)[1];
$l8 = (((__add64((unpack('P', $__astroCompiler_M, $t7)[1]), (((int)(__ltu64((__add64($l1, -2)), $l1)))))) & 0xFFFFFFFF)) & 255;
$l6 = (($l6 > $l8)) ? $l6 : $l8;
$l1 = __add64((__shru64($l9, 6)), $l7);
break 2;
} while (false);
$l3 = (__s32($l6) >> (20 & 31)) & 0xFFFFFFFF;
C5231::f5231(($l4 + 48) & 0xFFFFFFFF, $l3 ^ 4294967295);
$t9 = $l4 + 48; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 56; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l5 = (((((__mul32($l3, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
C5232::f5232(($l4 + 48) & 0xFFFFFFFF, $l9, unpack('P', $__astroCompiler_M, $t10)[1], $l1 << (((($l5 + 7) & 0xFFFFFFFF)) & 63));
$t11 = $l4 + 48; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 56; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l2 = ($l10 << (58 & 63)) | (__shru64((unpack('P', $__astroCompiler_M, $t12)[1]), 6));
C11867::f11867($l4, $l2, 0, 10, 0);
$l1 = __add64((__shru64($l9, (((0 - $l5) & 0xFFFFFFFF)))), (($l1 ^ -1) & 1));
$l6 = (int)(__ltu64(($l2 ^ -1), $l1));
$l5 = $l6 | ((int)(__ltu64($l2, $l1)));
$l1 = __add64((__shru64($l10, 6)), $l6);
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l4; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l9 = unpack('P', $__astroCompiler_M, $t14)[1];
$l6 = (($l2 === 4611686018427387904)) ? 2 : (((__add64((unpack('P', $__astroCompiler_M, $t13)[1]), (((int)(__ltu64((__add64($l9, -9223372036854775802)), $l9)))))) & 0xFFFFFFFF));
} while (false);
$t15 = $l0 + 12; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 8; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l0 + 13; $t22 = $l5 ^ 1; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
