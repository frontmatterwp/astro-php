<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11765 {
public static function f11765($l0, $l1, $l2) {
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
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 8; $t1 = 2047; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$l7 = 0;
$t2 = $l0; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$l4 = 0;
do {
do {
$t4 = ($l1 < -342);
if ($t4) { break 1; }
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = ($l1 > 308);
if ($t6) { break 2; }
$l7 = 0;
$l5 = ($l1 & 0xFFFFFFFF);
$l6 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$t7 = (($l6 + 1272352) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l8 = __clz64($l2);
$l9 = $l2 << ($l8 & 63);
C11867::f11867(($l3 + 16) & 0xFFFFFFFF, unpack('P', $__astroCompiler_M, $t7)[1], 0, $l9, 0);
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l10 = unpack('P', $__astroCompiler_M, $t8)[1];
do {
$t9 = $l3 + 24; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = (($l2 & 511) !== 511);
if ($t10) { break 1; }
$t11 = (((($l6 + 1266880) & 0xFFFFFFFF) + 5480) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
C11867::f11867($l3, unpack('P', $__astroCompiler_M, $t11)[1], 0, $l9, 0);
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('P', $__astroCompiler_M, $t12)[1];
$l10 = __add64($l9, $l10);
$l2 = __add64((((int)(__ltu64($l10, $l9)))), $l2);
} while (false);
do {
$t13 = __ltu64((__add64($l1, 27)), 83);
if ($t13) { break 1; }
$t14 = ($l10 !== -1);
if ($t14) { break 1; }
$l4 = 4294967295;
break 2;
} while (false);
$l11 = __shru64($l2, 63);
$l12 = __add64($l11, 9);
$l9 = __shru64($l2, $l12);
do {
$l5 = (((((((__s32((__mul32($l5, 217706))) >> (16 & 31)) & 0xFFFFFFFF) - (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 63) & 0xFFFFFFFF;
$t15 = (__s32($l5) < __s32(4294966274));
if ($t15) { break 1; }
$l1 = (__ltu64((__add64($l1, 4)), 28)) ? ((__ltu64($l10, 2)) ? (((($l9 & 3) === 1)) ? (((($l9 << ($l12 & 63)) === $l2)) ? ($l9 & 72057594037927932) : $l9) : $l9) : $l9) : $l9;
$l1 = __add64(($l1 & 1), $l1);
$l6 = (int)(__ltu64(18014398509481983, $l1));
$l4 = ((($l6) ? 1024 : 1023) + $l5) & 0xFFFFFFFF;
$t16 = ($l4 > 2046);
if ($t16) { break 3; }
$l7 = ($l6) ? 0 : ((__shru64($l1, 1)) & 9218868437227405311);
break 2;
} while (false);
$t17 = ($l5 < 4294966211);
if ($t17) { break 1; }
$l1 = __shru64($l9, (((4294966274 - $l5) & 0xFFFFFFFF)));
$l1 = __add64(($l1 & 1), $l1);
$l4 = (int)(__ltu64(9007199254740991, $l1));
$l7 = __shru64($l1, 1);
} while (false);
$t18 = $l0 + 8; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l7; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
